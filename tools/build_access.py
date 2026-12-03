#!/usr/bin/env python3
"""Make modern copies of mirrored recordings that no browser plays any more.

The mirror keeps every file exactly as it was captured, and the site serves
them so. But some are in formats nothing plays now: Wilf Rigter's 2001
lecture is Sorenson Video with QCELP sound, or Windows Media. For those, this
makes a copy that plays in any browser, kept beside the originals, never in
their place:

  archive/access/<file>      the copy (committed, so GitHub Pages serves it)
  data/archive/access.json   what each copy is, how it was made, and the
                             original files it stands for

build_archive.py marks those originals in their host's listing. The viewer
then plays the copy wherever a page links to one of them, says what it is,
and links the originals.

A copy is made once. ffmpeg's output changes from version to version, and
every new encoding would add its whole size to the repository's history, so
it is made again only if its recipe changes.

  python3 tools/build_access.py
"""
import hashlib, json, os, shutil, sqlite3, subprocess, sys, time

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
RAW = os.path.join(ROOT, "archive", "raw")
OUT = os.path.join(ROOT, "archive", "access")
MANIFEST = os.path.join(ROOT, "data", "archive", "access.json")
DB = os.path.join(ROOT, "data", "archive.db")

LECTURE = "http://downloads.solarbotics.net/{}/wcrg2001_lecture_WilfRigter.{}"
COPIES = [
    dict(
        file="wcrg2001_lecture_WilfRigter.mp4",
        title="Wilf Rigter's lecture at the 2001 Western Canadian Robot Games",
        about="A lecture on BEAM circuit design, 83 minutes long. Its picture survives only at one "
              "frame a second, as Solarbotics published it; its sound is whole.",
        # The QuickTime file is the master, edited in Adobe Premiere in June
        # 2001. Its picture is crisper than the Windows Media file's, and its
        # sound is whole where the Windows Media file's, at 20 kbps, has
        # gaps above 5 kHz.
        source=LECTURE.format("Videos", "mov"),
        how="H.264 video and AAC sound, re-encoded with ffmpeg from the QuickTime original, "
            "which is Sorenson Video 1 with QCELP sound, at 320 by 240 as it was. So that the picture "
            "doesn't jump once a second, each frame dissolves into the next, which shows nothing "
            "the original frames don't hold. The Windows Media file holds the same lecture, with "
            "less detail in picture and sound.",
        stands_for=[LECTURE.format("Videos", "mov"), LECTURE.format("Videos", "wmv"),
                    LECTURE.format("videos", "wma")],
        # Solarbotics' front page linked the same three files (70, 47 and 5.3
        # MB, as there) from its FTP folder, which the catalogue has no
        # capture of.
        also=[f"http://www.solarbotics.net/ftp/wcrg2001_lecture_WilfRigter.{x}" for x in ("mov", "wmv", "wma")],
        # A dissolve, not motion interpolation: with a second between real
        # frames, interpolation warps faces and hands.
        ffmpeg=["-map", "0:v:0", "-map", "0:a:0",
                "-vf", "framerate=fps=24:interp_start=0:interp_end=255:scene=100",
                "-c:v", "libx264", "-preset", "veryslow", "-crf", "28", "-g", "240",
                "-pix_fmt", "yuv420p", "-profile:v", "high",
                "-c:a", "aac", "-b:a", "32k", "-ac", "1",
                "-movflags", "+faststart"],
    ),
]

def recipe_id(c):
    key = json.dumps([c["source"], c["ffmpeg"], c["title"]], separators=(",", ":"))
    return hashlib.sha256(key.encode()).hexdigest()[:16]

def load_manifest():
    try:
        with open(MANIFEST, encoding="utf-8") as f:
            return {c["file"]: c for c in json.load(f)["copies"]}
    except (OSError, ValueError, KeyError):
        return {}

def source_file(conn, url):
    """(path in the mirror, capture time) of a URL, or None if not mirrored yet."""
    r = conn.execute("SELECT path, ts FROM items WHERE url=? AND state IN ('ok','dup') "
                     "AND path IS NOT NULL", (url,)).fetchone()
    if r and os.path.isfile(os.path.join(RAW, r[0])):
        return r
    return None

def seconds(path):
    try:
        out = subprocess.run(["ffprobe", "-v", "error", "-show_entries", "format=duration",
                              "-of", "default=nw=1:nk=1", path],
                             capture_output=True, text=True, timeout=60).stdout
        return round(float(out.strip()))
    except (OSError, ValueError, subprocess.SubprocessError):
        return None

def encode(c, src, ts, dst):
    made = time.strftime("%Y-%m-%d")
    comment = (f"A modern copy, made by Perchance To BEAM on {made} so that it plays in a browser: "
               f"{c['how']} The original is {c['source']}, as the Wayback Machine captured it on "
               f"{ts[:4]}-{ts[4:6]}-{ts[6:8]}.")
    tmp = dst + ".part"
    cmd = ["ffmpeg", "-nostdin", "-v", "error", "-y", "-i", src, "-map_metadata", "-1",
           *c["ffmpeg"], "-metadata", f"title={c['title']}", "-metadata", f"comment={comment}",
           "-f", "mp4", tmp]
    t0 = time.time()
    try:
        subprocess.run(cmd, check=True)
    except (OSError, subprocess.CalledProcessError) as e:
        if os.path.exists(tmp):
            os.remove(tmp)
        print(f"  {c['file']}: ffmpeg failed ({e})")
        return None
    os.replace(tmp, dst)
    print(f"  made {c['file']} ({os.path.getsize(dst) / 1e6:.1f} MB) in {time.time() - t0:.0f}s")
    return made

def main():
    old = load_manifest()
    conn = sqlite3.connect(f"file:{DB}?mode=ro", uri=True) if os.path.exists(DB) else None
    have_ffmpeg = shutil.which("ffmpeg") is not None
    os.makedirs(OUT, exist_ok=True)
    copies = []
    for c in COPIES:
        rel = "access/" + c["file"]
        dst = os.path.join(OUT, c["file"])
        rid = recipe_id(c)
        prev = old.get(rel)
        made = prev["made"] if prev else None
        current = bool(prev and prev.get("recipe") == rid and os.path.isfile(dst)
                       and os.path.getsize(dst) == prev.get("bytes"))
        rebuilt = False
        if not current:
            found = source_file(conn, c["source"]) if conn else None
            if not found:
                print(f"  {c['file']}: {c['source']} isn't mirrored yet")
            elif not have_ffmpeg:
                print(f"  {c['file']}: ffmpeg isn't installed, so it can't be made here")
            else:
                m = encode(c, os.path.join(RAW, found[0]), found[1] or "", dst)
                if m:
                    made, rebuilt = m, True
        if not os.path.isfile(dst):
            continue                    # nothing to offer yet
        copies.append(dict(
            file=rel, title=c["title"], about=c["about"], how=c["how"],
            source=c["source"], stands_for=c["stands_for"], also=c.get("also", []),
            bytes=os.path.getsize(dst),
            seconds=seconds(dst) if rebuilt or not prev else prev.get("seconds"),
            made=made, recipe=rid if rebuilt or current else (prev or {}).get("recipe")))
    # Copies no recipe asks for any more go, so the site doesn't carry them.
    keep = {os.path.basename(c["file"]) for c in copies}
    for f in os.listdir(OUT):
        if f not in keep:
            os.remove(os.path.join(OUT, f))
    data = {"copies": copies}
    try:
        with open(MANIFEST, encoding="utf-8") as f:
            same = json.load(f) == data
    except (OSError, ValueError):
        same = False
    if not same:
        os.makedirs(os.path.dirname(MANIFEST), exist_ok=True)
        with open(MANIFEST + ".part", "w", encoding="utf-8") as f:
            json.dump(data, f, ensure_ascii=False, indent=1, sort_keys=True)
            f.write("\n")
        os.replace(MANIFEST + ".part", MANIFEST)
    print(f"  modern copies: {len(copies)} ({sum(c['bytes'] for c in copies) / 1e6:.1f} MB)")
    return 0

if __name__ == "__main__":
    sys.exit(main())
