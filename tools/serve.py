#!/usr/bin/env python3
"""Run Perchance To BEAM on your own computer, with the whole archive.

    python3 serve.py              (Windows: py serve.py)

then read it at the address it prints. It only answers this computer.

The public site leaves out what GitHub Pages has no room for. A full copy
serves every mirrored file itself, from archive/pub and archive/local. A file
this copy doesn't have is fetched from the Wayback Machine instead.

In the download, run it from the folder you unzipped: it first unpacks any
other parts of the download it finds beside that folder (or inside it).
In the repository: python3 tools/serve.py, after tools/build_copies.py.

  --port N        the port to listen on (default 8000, or the next free one)
  --no-browser    don't open a browser
"""
import argparse, glob, http.server, json, os, posixpath, re, socketserver, sys, threading
import urllib.parse, webbrowser, zipfile

HERE = os.path.dirname(os.path.abspath(__file__))

def find_root():
    for d in (HERE, os.path.dirname(HERE)):
        if all(os.path.exists(os.path.join(d, p)) for p in ("index.html", "archive", "data")):
            return d
    sys.exit("serve.py: can't find the site next to this script.")

ROOT = find_root()
PACKAGE = os.path.join(ROOT, "PACKAGE.json")    # written into the download by tools/package.py

TYPES = {".html": "text/html", ".htm": "text/html", ".js": "text/javascript",
         ".mjs": "text/javascript", ".json": "application/json", ".css": "text/css",
         ".svg": "image/svg+xml", ".txt": "text/plain", ".md": "text/plain",
         ".mp4": "video/mp4", ".m4a": "audio/mp4"}

# --------------------------------------------------------------- the download
def unpack_parts():
    """Unpack the download's other parts into this folder, once each."""
    if not os.path.exists(PACKAGE):
        return
    with open(PACKAGE, encoding="utf-8") as f:
        prefix = json.load(f).get("prefix", "perchance-to-beam/")
    done_dir = os.path.join(ROOT, "archive", "local", ".unpacked")
    zips = sorted(set(glob.glob(os.path.join(os.path.dirname(ROOT), "perchance-to-beam*.zip")) +
                      glob.glob(os.path.join(ROOT, "perchance-to-beam*.zip"))))
    for z in zips:
        st = os.stat(z)
        stamp = f"{st.st_size}:{int(st.st_mtime)}"
        marker = os.path.join(done_dir, os.path.basename(z) + ".done")
        try:
            with open(marker, encoding="utf-8") as f:
                if f.read() == stamp:
                    continue
        except OSError:
            pass
        try:
            zf = zipfile.ZipFile(z)
        except zipfile.BadZipFile:
            print(f"  {os.path.basename(z)} is damaged or incomplete; download it again.")
            continue
        names = [i for i in zf.infolist() if not i.is_dir()]
        print(f"  unpacking {os.path.basename(z)} ({len(names):,} files)...", flush=True)
        root = os.path.realpath(ROOT)
        for i, info in enumerate(names, 1):
            name = info.filename
            if name.startswith(prefix):
                name = name[len(prefix):]
            dest = os.path.realpath(os.path.join(ROOT, *name.split("/")))
            if not dest.startswith(root + os.sep):
                continue                    # not a path inside this folder
            try:
                if os.path.getsize(dest) == info.file_size:
                    continue                # already there
            except OSError:
                pass
            os.makedirs(os.path.dirname(dest), exist_ok=True)
            with zf.open(info) as src, open(dest + ".part", "wb") as out:
                while True:
                    chunk = src.read(1 << 20)
                    if not chunk:
                        break
                    out.write(chunk)
            os.replace(dest + ".part", dest)
            if i % 5000 == 0:
                print(f"    {i:,}", flush=True)
        os.makedirs(done_dir, exist_ok=True)
        with open(marker, "w", encoding="utf-8") as f:
            f.write(stamp)

# ------------------------------------------------------------------ the server
_files = None
_files_lock = threading.Lock()

def mirrored(path):
    """(original URL, capture time, type) for a path under archive/pub or
    archive/local, from the hosts' listings."""
    global _files
    with _files_lock:
        if _files is None:
            _files = {}
            for fn in glob.glob(os.path.join(ROOT, "data", "archive", "h", "*.json")):
                try:
                    with open(fn, encoding="utf-8") as f:
                        for it in json.load(f)["items"]:
                            _files[it["p"]] = (it["u"], it.get("t") or "2004", it.get("c") or "")
                except (OSError, ValueError, KeyError):
                    pass
    return _files.get(path)

def archived_path(urlpath):
    """(file on disk, path in the mirror) for a URL path into the copies."""
    for tree in ("/archive/pub/", "/archive/local/"):
        if urlpath.startswith(tree):
            rel = urlpath[len(tree):]
            return os.path.join(ROOT, *tree.strip("/").split("/"), *rel.split("/")), rel
    return None

class _Slice:
    """The part of a file a range request asked for."""
    def __init__(self, f, start, length):
        f.seek(start)
        self.f, self.left = f, length
    def read(self, n=-1):
        if self.left <= 0:
            return b""
        data = self.f.read(self.left if n is None or n < 0 else min(n, self.left))
        self.left -= len(data)
        return data
    def close(self):
        self.f.close()

class Handler(http.server.SimpleHTTPRequestHandler):
    def __init__(self, *a, **kw):
        super().__init__(*a, directory=ROOT, **kw)

    def log_message(self, fmt, *args):
        pass                                # quiet: one line per file is noise

    def _urlpath(self):
        return posixpath.normpath(urllib.parse.unquote(urllib.parse.urlsplit(self.path).path))

    def send_head(self):
        p = self._urlpath()
        # never the raw mirror (addresses and all), the crawl database, logs or git
        if (p.startswith(("/archive/raw", "/.")) or "/." in p or p.endswith((".db", ".db-wal", ".db-shm", ".log"))):
            self.send_error(404)
            return None
        copy = archived_path(p)
        if copy is not None and not os.path.isfile(copy[0]):
            hit = mirrored(copy[1])
            if hit:
                url, ts, _ = hit
                self.send_response(302)
                self.send_header("Location", f"https://web.archive.org/web/{ts}id_/{url}")
                self.send_header("Content-Length", "0")
                self.end_headers()
                return None
        # A video player seeks by asking for part of the file.
        m = re.fullmatch(r"bytes=(\d*)-(\d*)", self.headers.get("Range", "").strip())
        if m and (m.group(1) or m.group(2)):
            path = self.translate_path(self.path)
            if os.path.isfile(path):
                return self._send_range(path, m.group(1), m.group(2))
        return super().send_head()

    def _send_range(self, path, first, last):
        size = os.path.getsize(path)
        if first:
            start, end = int(first), min(int(last) if last else size - 1, size - 1)
        else:                               # bytes=-N: the last N bytes
            start, end = max(0, size - int(last)), size - 1
        if start > end:
            self.send_response(416)
            self.send_header("Content-Range", f"bytes */{size}")
            self.send_header("Content-Length", "0")
            self.end_headers()
            return None
        f = open(path, "rb")
        self.send_response(206)
        self.send_header("Content-Type", self.guess_type(path))
        self.send_header("Content-Range", f"bytes {start}-{end}/{size}")
        self.send_header("Content-Length", str(end - start + 1))
        self.send_header("Accept-Ranges", "bytes")
        self.end_headers()
        return _Slice(f, start, end - start + 1)

    def guess_type(self, path):
        ext = os.path.splitext(path)[1].lower()
        if ext in TYPES:
            return TYPES[ext]
        copy = archived_path(self._urlpath())
        if copy is not None:
            hit = mirrored(copy[1])
            if hit and hit[2]:
                return hit[2].split(";")[0].strip()
        return super().guess_type(path)

class Server(socketserver.ThreadingMixIn, http.server.HTTPServer):
    daemon_threads = True
    # On Windows, address reuse would let two servers share a port.
    allow_reuse_address = sys.platform != "win32"

def main():
    ap = argparse.ArgumentParser(description="Run Perchance To BEAM on this computer.")
    ap.add_argument("--port", type=int, default=8000)
    ap.add_argument("--no-browser", action="store_true")
    a = ap.parse_args()
    unpack_parts()
    srv = None
    for port in range(a.port, a.port + 20):
        try:
            srv = Server(("127.0.0.1", port), Handler)
            break
        except OSError:
            continue
    if srv is None:
        sys.exit(f"serve.py: ports {a.port} to {a.port + 19} are all in use; try --port")
    url = f"http://localhost:{srv.server_address[1]}/"
    full = os.path.exists(os.path.join(ROOT, "archive", "local", "full.json"))
    print(f"Perchance To BEAM is at {url}" + ("" if full else
          "  (no archive/local/full.json: only the public site's share of the mirror)"), flush=True)
    print("Press Ctrl+C to stop it.", flush=True)
    if not a.no_browser:
        threading.Timer(0.6, lambda: webbrowser.open(url)).start()
    try:
        srv.serve_forever()
    except KeyboardInterrupt:
        print()
    finally:
        srv.server_close()

if __name__ == "__main__":
    main()
