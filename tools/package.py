#!/usr/bin/env python3
"""Pack the whole archive as a download that opens on anyone's computer.

  python3 tools/package.py                 build the zips in build/package
  python3 tools/package.py --publish       ...and publish them as a GitHub release
  python3 tools/package.py --publish --if-finished
                                           ...but only once the mirror has
                                           finished, and only if the latest
                                           release doesn't have it all yet
  python3 tools/package.py --due           exit 0 if that would publish

GitHub Pages has room for only part of the mirror (tools/build_copies.py),
so the whole of it goes out as a release instead: files of up to 2 GiB
each, and no limit on how many. The site and everything Pages carries go
first, then the rest of the mirror (archive/local), split into parts under
1.9 GB. Whoever downloads it unzips part 1 and runs serve.py inside it, which
unpacks the other parts and opens the archive in a browser.

The copies are the ones the site serves, email addresses shortened. The raw
mirror never leaves this computer.
"""
import argparse, datetime, hashlib, json, os, shutil, sqlite3, subprocess, sys, time, zipfile

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
OUT = os.path.join(ROOT, "build", "package")
LOCAL = os.path.join(ROOT, "archive", "local")
STATE = os.path.join(LOCAL, ".release-state.json")
REPO = "ATinyGreenCell/perchance-to-beam"
PREFIX = "perchance-to-beam/"
PART_MAX = 1_900_000_000
STORED = {".gif", ".jpg", ".jpeg", ".png", ".zip", ".gz", ".tgz", ".pdf", ".mp3", ".mov", ".mp4",
          ".avi", ".wmv", ".mpg", ".mpeg", ".rar", ".sit", ".jar", ".swf", ".ogg", ".wav", ".wma",
          ".rm", ".ram", ".asf", ".bz2", ".7z", ".tif", ".tiff", ".bmp"}

def git(*args):
    return subprocess.run(["git", "-C", ROOT, *args], capture_output=True, text=True, check=True).stdout

# What the build writes, taken from disk so a package made before the commit
# still has the newest copies and index.
GENERATED = ["archive/pub", "archive/access", "data/search", "data/archive", "compendium"]

def walk(top):
    out = []
    for d, dirs, files in os.walk(os.path.join(ROOT, top)):
        dirs[:] = sorted(x for x in dirs if not x.startswith("."))
        for f in sorted(files):
            if not f.startswith(".") and not f.endswith(".part"):
                out.append(os.path.relpath(os.path.join(d, f), ROOT).replace(os.sep, "/"))
    return out

def site_files():
    """The site as the public one serves it: everything committed, with the
    generated folders as they are on disk."""
    files = {p for p in git("ls-files", "-z").split("\0") if p and os.path.isfile(os.path.join(ROOT, p))}
    for top in GENERATED:
        files.update(walk(top))
    return sorted(files)

def local_files():
    return walk("archive/local")

def readme(parts, files, nbytes, date, done):
    names = "\n".join(f"  perchance-to-beam-part{i}.zip" for i in range(1, parts + 1))
    what = (f"The whole archive: {files:,} files, {nbytes / 1e9:.1f} GB, packed {date}."
            if done is None else
            f"A snapshot, packed {date} when the mirror had fetched {done:.0%} of the archive:\n"
            f"{files:,} files, {nbytes / 1e9:.1f} GB. Wilf Rigter's sites and the BEAM mailing "
            f"lists are complete in it.")
    return f"""Perchance To BEAM, to keep and to read offline
==============================================

The BEAM robotics web of the 1990s and 2000s as the Wayback Machine kept it,
with a searchable index, the compendium and the circuit studio.

{what}

To open it:

1. Download every part into one folder:
{names}
2. Unzip perchance-to-beam-part1.zip. That makes a folder, perchance-to-beam.
3. Run serve.py in it, with Python 3:
     macOS and Linux:  python3 perchance-to-beam/serve.py
     Windows:          py perchance-to-beam\\serve.py
   (No Python? It's free from python.org, or the Microsoft Store on Windows.)
   The first time, serve.py unpacks the other parts. Then it opens the archive
   in your browser at http://localhost:8000/. It only answers your computer.
   Press Ctrl+C in its window to stop it.

Opening index.html straight from the folder doesn't work: browsers won't let a
page read the search index from your disk. serve.py is a small web server
written for this.

If you leave a part out, its files come from the Wayback Machine instead, as on
the public site, https://atinygreencell.github.io/perchance-to-beam/

Everything archived here was published openly by its authors. Email addresses
in the archived pages are shortened to the name before the @. Much of
solarbotics.net was offered under the Open Content License, and these copies
are passed on under it, free of charge. The originals are at the Wayback
Machine, and each archived page links to its own.
"""

def plan_parts(tracked, local):
    """The site and everything Pages carries in part 1, then the rest of the
    mirror in path order, a new part whenever one would pass PART_MAX."""
    parts, cur, size = [], list(tracked), sum(os.path.getsize(os.path.join(ROOT, r)) for r in tracked)
    for rel in local:
        n = os.path.getsize(os.path.join(ROOT, rel))
        if cur and size + n > PART_MAX:
            parts.append(cur)
            cur, size = [], 0
        cur.append(rel)
        size += n
    if cur:
        parts.append(cur)
    return parts

def write_zip(path, members, extras):
    tmp = path + ".part"
    with zipfile.ZipFile(tmp, "w", allowZip64=True) as z:
        for name, data in extras:
            z.writestr(zipfile.ZipInfo(PREFIX + name, time.localtime()[:6]), data,
                       compress_type=zipfile.ZIP_DEFLATED)
        for i, rel in enumerate(members, 1):
            src = os.path.join(ROOT, rel)
            ext = os.path.splitext(rel)[1].lower()
            z.write(src, PREFIX + rel,
                    compress_type=zipfile.ZIP_STORED if ext in STORED else zipfile.ZIP_DEFLATED,
                    compresslevel=None if ext in STORED else 6)
            if i % 10000 == 0:
                print(f"    {i:,} files...", flush=True)
    os.replace(tmp, path)

def sha256(path):
    h = hashlib.sha256()
    with open(path, "rb") as f:
        for chunk in iter(lambda: f.read(1 << 20), b""):
            h.update(chunk)
    return h.hexdigest()

def build(done=None):
    """done: None for the finished mirror, else the share fetched so far."""
    tracked, local = site_files(), local_files()
    if "archive/local/full.json" not in local:
        sys.exit("package: archive/local/full.json is missing; run tools/build_copies.py first")
    parts = plan_parts(tracked, local)
    files = len(tracked) + len(local)
    nbytes = sum(os.path.getsize(os.path.join(ROOT, r)) for r in tracked + local)
    date = datetime.date.today().isoformat()
    shutil.rmtree(OUT, ignore_errors=True)
    os.makedirs(OUT)
    with open(os.path.join(ROOT, "tools", "serve.py"), "rb") as f:
        serve = f.read()
    meta = json.dumps({"prefix": PREFIX, "parts": len(parts), "files": files,
                       "bytes": nbytes, "packed": date}, indent=1).encode()
    extras = [("serve.py", serve), ("README.txt", readme(len(parts), files, nbytes, date, done).encode()),
              ("PACKAGE.json", meta)]
    paths = []
    for i, members in enumerate(parts, 1):
        path = os.path.join(OUT, f"perchance-to-beam-part{i}.zip")
        print(f"  part {i} of {len(parts)}: {len(members):,} files", flush=True)
        write_zip(path, members, extras if i == 1 else [])
        paths.append(path)
    with open(os.path.join(OUT, "SHA256SUMS.txt"), "w", encoding="utf-8") as f:
        for p in paths:
            f.write(f"{sha256(p)}  {os.path.basename(p)}\n")
    for p in paths:
        print(f"  {os.path.basename(p)}  {os.path.getsize(p) / 1e6:,.0f} MB")
    return paths, dict(files=files, bytes=nbytes, date=date, parts=len(parts))

def mirror_state():
    """(finished, a stamp of what the mirror holds, the share of it done).
    Finished means nothing is left in the queue; files that failed for want
    of a connection wait for the mirror's next start, and aren't worth holding
    the download back for."""
    conn = sqlite3.connect(f"file:{os.path.join(ROOT, 'data', 'archive.db')}?mode=ro", uri=True)
    pending = conn.execute("SELECT COUNT(*) FROM items WHERE state='pending'").fetchone()[0]
    left, n = conn.execute("SELECT SUM(state IN ('pending','netfail')), COUNT(*) FROM items").fetchone()
    ok, total = conn.execute("SELECT COUNT(*), COALESCE(SUM(bytes),0) FROM items WHERE state='ok'").fetchone()
    return pending == 0, f"{ok}:{total}", 1 - (left or 0) / max(n, 1)

def publish(paths, info, stamp, finished, done):
    tag = f"archive-{info['date']}"
    existing = git("ls-remote", "--tags", "origin").split()
    n = 2
    while f"refs/tags/{tag}" in existing:
        tag = f"archive-{info['date']}-{n}"
        n += 1
    size = (f"{info['files']:,} files, {info['bytes'] / 1e9:.1f} GB, in {info['parts']} "
            f"part{'s' if info['parts'] > 1 else ''}")
    lead = (f"The whole Perchance To BEAM archive, to keep and to read offline: {size}.\n\n"
            if finished else
            f"A snapshot of the Perchance To BEAM archive, to keep and to read offline: {size}. "
            f"The mirror had fetched {done:.0%} of what the Wayback Machine holds when it was "
            "packed: Wilf Rigter's sites and the BEAM mailing lists are complete in it, and the "
            "reference sites nearly so. A release with the whole archive replaces it as the latest "
            "once the mirror has finished.\n\n")
    notes = (lead +
             "**To open it:** download every part into one folder, unzip "
             "`perchance-to-beam-part1.zip`, and run `python3 perchance-to-beam/serve.py` "
             "(on Windows, `py perchance-to-beam\\serve.py`). The first time, it unpacks the other "
             "parts. Then it opens the archive in your browser. README.txt in part 1 says more.\n\n"
             + ("Wilf Rigter's sites, the BEAM mailing lists and the reference sites are complete "
                "in it. So are the pictures, PDFs and videos from everyone else's sites, which the "
                "public site leaves to the Wayback Machine. " if finished else "")
             + "Email addresses in the archived pages are shortened to the name before the @.\n")
    notes_file = os.path.join(OUT, "NOTES.md")
    with open(notes_file, "w", encoding="utf-8") as f:
        f.write(notes)
    title = (f"The whole archive, {info['date']}" if finished
             else f"Snapshot, {info['date']} ({done:.0%} mirrored)")
    # A draft left by an upload that broke off is thrown away and made again.
    view = subprocess.run(["gh", "release", "view", tag, "--repo", REPO, "--json", "isDraft"],
                          cwd=ROOT, capture_output=True, text=True)
    if view.returncode == 0 and json.loads(view.stdout).get("isDraft"):
        subprocess.run(["gh", "release", "delete", tag, "--repo", REPO, "--yes"], cwd=ROOT, check=True)
    # A draft first, so nobody sees a release with half its files uploaded.
    subprocess.run(["gh", "release", "create", tag, *paths, os.path.join(OUT, "SHA256SUMS.txt"),
                    "--repo", REPO, "--target", "main", "--draft", "--title", title,
                    "--notes-file", notes_file], cwd=ROOT, check=True)
    subprocess.run(["gh", "release", "edit", tag, "--repo", REPO, "--draft=false", "--latest"],
                   cwd=ROOT, check=True)
    with open(STATE, "w", encoding="utf-8") as f:
        json.dump({"tag": tag, "stamp": stamp, "finished": finished}, f)
    print(f"  published https://github.com/{REPO}/releases/tag/{tag}")

def main():
    global OUT, PART_MAX
    ap = argparse.ArgumentParser(description=__doc__.split("\n\n")[0])
    ap.add_argument("--publish", action="store_true")
    ap.add_argument("--if-finished", action="store_true")
    ap.add_argument("--due", action="store_true")
    ap.add_argument("--out", help="where to build the zips (default build/package)")
    ap.add_argument("--part-size", type=int, help=f"bytes per part (default {PART_MAX:,})")
    a = ap.parse_args()
    OUT = os.path.abspath(a.out) if a.out else OUT
    PART_MAX = a.part_size or PART_MAX
    finished, stamp, done = mirror_state()
    if a.if_finished or a.due:
        try:
            with open(STATE, encoding="utf-8") as f:
                last = json.load(f)
        except (OSError, ValueError):
            last = {}
        if not finished:
            print("  package: the mirror hasn't finished, so the download waits")
            return 1 if a.due else 0
        if last.get("stamp") == stamp and last.get("finished"):
            print(f"  package: the latest release ({last.get('tag')}) already has the whole mirror")
            return 1 if a.due else 0
        if a.due:
            return 0
    paths, info = build(None if finished else done)
    if a.publish:
        publish(paths, info, stamp, finished, done)
    return 0

if __name__ == "__main__":
    sys.exit(main())
