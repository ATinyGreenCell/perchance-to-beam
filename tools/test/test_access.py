#!/usr/bin/env python3
"""Modern copies of recordings no browser plays: made from the mirror's file,
described in access.json, made once, made again only for a new recipe.

    python3 tools/test/test_access.py

Needs ffmpeg; without it, it skips.
"""
import json, os, shutil, sqlite3, subprocess, sys, tempfile, time

HERE = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, os.path.dirname(HERE))
import build_access as B

if not shutil.which("ffmpeg"):
    print("SKIP: ffmpeg not installed")
    sys.exit(0)

passed = failed = 0
def ok(label, cond, extra=""):
    global passed, failed
    if cond:
        passed += 1
        print("  ok  ", label, extra)
    else:
        failed += 1
        print("  FAIL", label, extra)

tmp = tempfile.mkdtemp(prefix="beam-access-")
try:
    B.RAW = os.path.join(tmp, "raw")
    B.OUT = os.path.join(tmp, "access")
    B.MANIFEST = os.path.join(tmp, "data", "access.json")
    B.DB = os.path.join(tmp, "a.db")
    src_url = "http://example.solarbotics.net/talk.mov"
    src = os.path.join(B.RAW, "example.solarbotics.net", "talk.mov")
    os.makedirs(os.path.dirname(src))
    # three seconds of picture and tone, one frame a second
    subprocess.run(["ffmpeg", "-nostdin", "-v", "error", "-f", "lavfi", "-i", "testsrc=size=64x48:rate=1",
                    "-f", "lavfi", "-i", "sine=frequency=440:sample_rate=22050", "-t", "3",
                    "-c:v", "mjpeg", "-c:a", "pcm_s16le", src], check=True)
    conn = sqlite3.connect(B.DB)
    conn.execute("CREATE TABLE items (url TEXT, path TEXT, ts TEXT, state TEXT)")
    conn.commit()
    recipe = dict(
        file="talk.mp4", title="A talk", about="A talk about robots.", how="H.264 and AAC.",
        source=src_url, stands_for=[src_url], also=["http://www.example.solarbotics.net/ftp/talk.mov"],
        ffmpeg=["-c:v", "libx264", "-preset", "ultrafast", "-pix_fmt", "yuv420p", "-c:a", "aac", "-b:a", "32k"])
    B.COPIES = [dict(recipe)]
    manifest = lambda: json.load(open(B.MANIFEST, encoding="utf-8"))["copies"]
    dst = os.path.join(B.OUT, "talk.mp4")

    print("--- before the mirror has the file")
    B.main()
    ok("nothing is made", not os.path.exists(dst))
    ok("…and access.json lists nothing", manifest() == [])

    print("\n--- once it has")
    conn.execute("INSERT INTO items VALUES (?,?,?,?)", (src_url, "example.solarbotics.net/talk.mov", "20010607021357", "ok"))
    conn.commit()
    B.main()
    ok("the copy is made", os.path.isfile(dst) and os.path.getsize(dst) > 0)
    m = manifest()
    ok("access.json describes it", len(m) == 1 and m[0]["file"] == "access/talk.mp4"
       and m[0]["bytes"] == os.path.getsize(dst) and m[0]["stands_for"] == [src_url]
       and m[0]["also"] == recipe["also"] and m[0]["seconds"] == 3, str(m[0]) if m else "")
    tags = subprocess.run(["ffprobe", "-v", "error", "-show_entries", "format_tags=title,comment",
                           "-of", "default=nw=1", dst], capture_output=True, text=True).stdout
    ok("the file says what it is and where it came from",
       "TAG:title=A talk" in tags and "modern copy" in tags and src_url in tags and "2001-06-07" in tags)
    codecs = subprocess.run(["ffprobe", "-v", "error", "-show_entries", "stream=codec_name",
                             "-of", "csv=p=0", dst], capture_output=True, text=True).stdout.split()
    ok("…in formats a browser plays", codecs == ["h264", "aac"], " ".join(codecs))

    print("\n--- made once")
    before = os.stat(dst).st_mtime_ns
    time.sleep(0.05)
    B.main()
    ok("a second run leaves it alone", os.stat(dst).st_mtime_ns == before and manifest() == m)
    B.COPIES[0]["about"] = "A talk about solar robots."
    B.main()
    ok("new words about it don't make it again", os.stat(dst).st_mtime_ns == before
       and manifest()[0]["about"] == "A talk about solar robots.")
    B.COPIES[0]["ffmpeg"] = recipe["ffmpeg"] + ["-crf", "35"]
    B.main()
    ok("a new recipe does", os.stat(dst).st_mtime_ns != before and manifest()[0]["recipe"] != m[0]["recipe"])

    print("\n--- dropped")
    B.COPIES = []
    B.main()
    ok("a copy no recipe asks for goes", not os.path.exists(dst) and manifest() == [])
    ok("no temporary files are left", os.listdir(B.OUT) == [] and
       not any(f.endswith(".part") for f in os.listdir(os.path.dirname(B.MANIFEST))))
finally:
    shutil.rmtree(tmp, ignore_errors=True)

print(f"\n{'=' * 58}\n  {passed} passed, {failed} failed\n{'=' * 58}")
sys.exit(1 if failed else 0)
