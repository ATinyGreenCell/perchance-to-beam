#!/usr/bin/env python3
"""Make the copies of mirrored files that the site serves.

The mirror (archive/raw) keeps every file exactly as the Wayback Machine
captured it, and is never published. The site serves copies made from it,
with each email address shortened to the name before the @ (tools/unmail.py):

  archive/pub/<path>     the part GitHub Pages carries; committed
  archive/local/<path>   everything else; gitignored, served by a local copy
                         of the site (tools/serve.py) and packed into the
                         download (tools/package.py)

GitHub Pages serves a site of at most 1 GB, and the whole mirror is several
times that. So the published part is what matters most, in this order, up to
CAP bytes:
  1. Wilf Rigter's sites and the BEAM mailing lists, whole, and the video
     of his lecture at the 2001 Western Canadian Robot Games;
  2. the reference sites (BFTGU, EncycloBEAMia, the library...), all but
     their other videos;
  3. the pages of everyone else's sites. Their pictures, PDFs and videos
     are in the download; on the public site they come from the Wayback
     Machine.

A file that needs no change is hard-linked to the mirror's copy rather than
copied, so the copies cost almost no disk. Run this before build_archive.py,
which marks in each host's listing the files that archive/pub holds.

  python3 tools/build_copies.py           build, then say what's where
  python3 tools/build_copies.py --plan    what the finished mirror will need
"""
import argparse, json, os, sqlite3, sys, time

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from unmail import MASK_DATE, classify, mask_file
from wb_fetch import PRIORITY, WHOLE, priority

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
RAW = os.path.join(ROOT, "archive", "raw")
TREES = {"pub": os.path.join(ROOT, "archive", "pub"),
         "local": os.path.join(ROOT, "archive", "local")}
STATE = os.path.join(TREES["local"], ".copies-state.json")
SUMMARY = os.path.join(ROOT, "data", "archive", "copies.json")

# Bump when the masking changes, so every copy is made again.
MASK_VERSION = 1
# Mirrored files GitHub Pages carries. Its limit is 1 GB for the whole site;
# the index, listings and pages take the rest, with room to spare.
CAP = 800_000_000
# Past this size a file stays off Pages (Git warns at 50 MB), unless it is
# one of Wilf's: the video of his lecture is 70 MB.
BIG = 20_000_000
# GitHub refuses any file of 100 MiB or more.
GIT_MAX = 100 * 2**20
TIER_NAMES = ("Wilf Rigter and the mailing lists", "the reference sites", "everyone else")

def tier(url, host):
    p = priority(url, host)
    return 0 if p < len(WHOLE) else (1 if p < len(PRIORITY) else 2)

def for_pages(t, ctype, size):
    """Does a file of this tier and type belong on the public site?"""
    c = (ctype or "").lower()
    if size >= GIT_MAX:
        return False
    if t == 0:
        return True
    if size > BIG:
        return False
    if t == 1:
        return not c.startswith("video/")
    return "html" in c or (c.startswith("text/plain") and size <= 256_000)

def load_state():
    try:
        with open(STATE, encoding="utf-8") as f:
            s = json.load(f)
        return s if s.get("version") == MASK_VERSION else {"version": MASK_VERSION, "masked": {}, "fresh": False}
    except (OSError, ValueError):
        return {"version": MASK_VERSION, "masked": {}, "fresh": False}

def save_json(path, obj):
    os.makedirs(os.path.dirname(path), exist_ok=True)
    tmp = path + ".part"
    with open(tmp, "w", encoding="utf-8") as f:
        json.dump(obj, f, separators=(",", ":"), sort_keys=True)
    os.replace(tmp, path)

def place_paths(conn):
    """path -> (tree, tier, ctype): where each mirrored file's copy goes.
    Paths are taken in order of importance, so if the cap is ever reached it
    is the least important files that stay off the public site."""
    rows = conn.execute(
        "SELECT url, host, path, COALESCE(NULLIF(ctype,''), mime, ''), state FROM items "
        "WHERE state IN ('ok','dup') AND path IS NOT NULL").fetchall()
    paths = {}
    for url, host, path, ctype, state in rows:
        if "mailto:" in url.lower():
            continue                    # a relative mailto: link, crawled as if a page
        t = tier(url, host)
        cur = paths.get(path)
        if cur is None:
            paths[path] = [t, url, ctype, ctype if state == "ok" else None]
        else:
            if (t, url) < (cur[0], cur[1]):
                cur[0], cur[1] = t, url
            if state == "ok":
                cur[3] = ctype
    placed, used, capped = {}, 0, 0
    for path, (t, url, ctype, okctype) in sorted(paths.items(), key=lambda kv: (kv[1][0], kv[1][1])):
        ctype = okctype or ctype
        try:
            size = os.path.getsize(os.path.join(RAW, path))
        except OSError:
            size = None                 # not on disk here (a clone without the mirror)
        tree = "local"
        if size is not None and for_pages(t, ctype, size):
            if used + size <= CAP:
                tree, used = "pub", used + size
            else:
                capped += 1
        placed[path] = (tree, t, ctype, size)
    return placed, capped

def build(placed, state):
    fresh = state.get("fresh", False)
    masked = state.setdefault("masked", {})
    counts = dict(kept=0, linked=0, masked=0, moved=0, missing=0)
    for i, (rel, (tree, t, ctype, size)) in enumerate(sorted(placed.items()), 1):
        if size is None:
            counts["missing"] += 1
            continue
        src = os.path.join(RAW, rel)
        dst = os.path.join(TREES[tree], rel)
        other = os.path.join(TREES["local" if tree == "pub" else "pub"], rel)
        if os.path.lexists(other):
            os.remove(other)
            counts["moved"] += 1
        sst = os.stat(src)
        if fresh:
            try:
                if os.stat(dst).st_mtime_ns == sst.st_mtime_ns:
                    counts["kept"] += 1
                    continue
            except OSError:
                pass
        with open(src, "rb") as f:
            data = f.read()
        out, n = mask_file(data, classify(data, ctype, rel))
        os.makedirs(os.path.dirname(dst), exist_ok=True)
        if n:
            masked[rel] = n
            counts["masked"] += 1
        else:
            masked.pop(rel, None)
            counts["linked"] += 1
            # The same file, so no extra disk. (Linking to a temporary name
            # and renaming it over dst would do nothing when dst is already
            # a link to src: rename() leaves two links to one file alone.)
            if os.path.lexists(dst):
                os.remove(dst)
            try:
                os.link(src, dst)
                continue
            except OSError:
                pass                    # another filesystem: copy it instead
        tmp = dst + ".part"
        with open(tmp, "wb") as f:
            f.write(out)
        os.utime(tmp, ns=(sst.st_atime_ns, sst.st_mtime_ns))
        os.replace(tmp, dst)
        if i % 5000 == 0:
            print(f"    {i} files...", flush=True)
    return counts

def summarise(placed, state):
    tot = {"pub": [0, 0], "local": [0, 0]}
    for rel, (tree, t, ctype, size) in placed.items():
        if size is None:
            continue
        tot[tree][0] += 1
        tot[tree][1] += size
    masked = {k: v for k, v in state["masked"].items() if k in placed}
    return {
        "pages": {"files": tot["pub"][0], "bytes": tot["pub"][1]},
        "all": {"files": tot["pub"][0] + tot["local"][0], "bytes": tot["pub"][1] + tot["local"][1]},
        "masked": {"files": len(masked), "addresses": sum(masked.values()), "date": MASK_DATE},
    }

def plan(conn):
    """What the finished mirror needs, from the sizes the Wayback Machine's
    index gives for what isn't fetched yet."""
    ratio = {}
    for k, b, l in conn.execute(
            "SELECT CASE WHEN mime LIKE '%html%' THEN 'html' WHEN mime LIKE 'image/%' THEN 'image' "
            "ELSE 'other' END, SUM(bytes), SUM(length) FROM items "
            "WHERE state='ok' AND bytes>0 AND length>0 GROUP BY 1"):
        ratio[k] = b / l
    acc = {}
    for url, host, mime, length, nbytes, state in conn.execute(
            "SELECT url, host, COALESCE(NULLIF(ctype,''), mime, ''), length, bytes, state FROM items "
            "WHERE state IN ('ok','pending','netfail')"):
        k = "html" if "html" in mime else ("image" if mime.startswith("image/") else "other")
        size = nbytes if state == "ok" else int((length or 0) * ratio.get(k, 1.0))
        t = tier(url, host)
        tree = "pub" if for_pages(t, mime, size) else "local"
        a = acc.setdefault((t, tree), [0, 0])
        a[0] += 1
        a[1] += size
    pub = sum(v[1] for (t, tree), v in acc.items() if tree == "pub")
    for (t, tree), (n, b) in sorted(acc.items()):
        print(f"  {TIER_NAMES[t]:34} {'Pages' if tree == 'pub' else 'download':8} {n:7,} files {b / 1e6:9,.0f} MB")
    allb = sum(v[1] for v in acc.values())
    print(f"  on GitHub Pages {pub / 1e6:,.0f} MB (cap {CAP / 1e6:,.0f} MB); everything {allb / 1e6:,.0f} MB")

def main():
    ap = argparse.ArgumentParser(description=__doc__.split("\n\n")[0])
    ap.add_argument("--db", default=os.path.join(ROOT, "data", "archive.db"))
    ap.add_argument("--plan", action="store_true", help="estimate what the finished mirror needs")
    a = ap.parse_args()
    if not os.path.exists(a.db):
        print("  no mirror database here, so the copies are left as they are")
        return 0
    conn = sqlite3.connect(f"file:{a.db}?mode=ro", uri=True)
    if a.plan:
        plan(conn)
        return 0
    t0 = time.time()
    placed, capped = place_paths(conn)
    state = load_state()
    counts = build(placed, state)
    state["fresh"] = True
    save_json(STATE, state)
    summary = summarise(placed, state)
    save_json(SUMMARY, summary)
    save_json(os.path.join(TREES["local"], "full.json"),
              dict(summary["all"], built=time.strftime("%Y-%m-%d %H:%M")))
    p, al = summary["pages"], summary["all"]
    print(f"  copies: {p['files']:,} files ({p['bytes'] / 1e6:,.0f} MB) for GitHub Pages, "
          f"{al['files'] - p['files']:,} ({(al['bytes'] - p['bytes']) / 1e6:,.0f} MB) local only; "
          f"{summary['masked']['addresses']:,} addresses shortened in {summary['masked']['files']:,} files")
    print(f"  this run: {counts['masked']} masked, {counts['linked']} linked, {counts['kept']} unchanged, "
          f"{counts['moved']} moved" + (f", {counts['missing']} not in this mirror" if counts['missing'] else "")
          + f" ({time.time() - t0:.0f}s)")
    if capped:
        print(f"  note: {capped} files stayed off GitHub Pages because its share reached "
              f"{CAP / 1e6:,.0f} MB")
    return 0

if __name__ == "__main__":
    sys.exit(main())
