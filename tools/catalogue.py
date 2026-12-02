#!/usr/bin/env python3
"""Export / import the URL catalogue.

The crawl database holds two different things: the catalogue of what exists in
the Wayback Machine (expensive to produce -- it takes a long CDX enumeration --
and small), and the extracted text of everything fetched so far (cheap to
reproduce, and large). Only the first belongs in version control.

  catalogue.py export     -> data/catalogue.jsonl.gz
  catalogue.py import      <- rebuilds items table in a fresh clone
  catalogue.py stats
"""
import argparse, gzip, io, json, os, sqlite3, sys
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
import wb_lib as W

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
CAT = os.path.join(ROOT, "data", "catalogue.jsonl.gz")
FIELDS = ["url", "host", "ts", "ts_alt", "mime", "digest", "length", "era", "seed"]

def committed_urls(path):
    urls = set()
    with gzip.open(path, "rt", encoding="utf-8") as f:
        for line in f:
            o = json.loads(line)
            if "url" in o: urls.add(o["url"])
    return urls

def do_export(db, path, if_new_urls=False):
    conn = sqlite3.connect(f"file:{db}?mode=ro", uri=True)
    if if_new_urls and os.path.exists(path):
        # The fetcher sometimes settles on a different capture of a URL than
        # the one catalogued, which changes its row; that alone isn't worth
        # another 3 MB of repository history. New URLs, from a discovery
        # run, are.
        have = {r[0] for r in conn.execute("SELECT url FROM items")}
        if have == committed_urls(path):
            print(f"catalogue unchanged: {len(have):,} URLs")
            return 0
    n = 0
    # mtime=0 and no file name in the gzip header, so that the same rows
    # always make the same bytes
    with open(path + ".part", "wb") as raw, \
         gzip.GzipFile(filename="", mode="wb", fileobj=raw, compresslevel=9, mtime=0) as gz, \
         io.TextIOWrapper(gz, encoding="utf-8") as f:
        f.write(json.dumps({"_meta": "BEAM archive catalogue", "fields": FIELDS}) + "\n")
        for row in conn.execute(f"SELECT {','.join(FIELDS)} FROM items ORDER BY host, url"):
            f.write(json.dumps(dict(zip(FIELDS, row)), separators=(",", ":")) + "\n")
            n += 1
    os.replace(path + ".part", path)
    print(f"exported {n:,} catalogue rows -> {path} ({os.path.getsize(path)/1e6:.1f} MB)")

def do_import(db, path):
    if not os.path.exists(path):
        print(f"no catalogue at {path}"); return 1
    conn = W.db_open(db)
    cur = conn.cursor()
    have = {r[0] for r in cur.execute("SELECT url FROM items")}
    n = skip = 0
    with gzip.open(path, "rt", encoding="utf-8") as f:
        for line in f:
            o = json.loads(line)
            if "_meta" in o: continue
            if o["url"] in have: skip += 1; continue
            cur.execute(
                "INSERT INTO items(url,host,ts,ts_alt,mime,digest,length,era,seed,state)"
                " VALUES(?,?,?,?,?,?,?,?,?,'pending')",
                tuple(o.get(k) for k in FIELDS))
            n += 1
    conn.commit()
    print(f"imported {n:,} rows ({skip:,} already present). Run tools/mirror.sh start to fetch them.")

def do_stats(db):
    conn = sqlite3.connect(f"file:{db}?mode=ro", uri=True)
    tot = conn.execute("SELECT COUNT(*) FROM items").fetchone()[0]
    print(f"{tot:,} URLs catalogued across "
          f"{conn.execute('SELECT COUNT(DISTINCT host) FROM items').fetchone()[0]} hosts")
    for state, n in conn.execute("SELECT state, COUNT(*) FROM items GROUP BY 1 ORDER BY 2 DESC"):
        print(f"  {state:10} {n:,}")

if __name__ == "__main__":
    ap = argparse.ArgumentParser()
    ap.add_argument("cmd", choices=["export", "import", "stats"])
    ap.add_argument("--db", default=os.path.join(ROOT, "data", "archive.db"))
    ap.add_argument("--file", default=CAT)
    ap.add_argument("--if-new-urls", action="store_true",
                    help="export only if URLs were added or removed since the last export")
    a = ap.parse_args()
    sys.exit(do_export(a.db, a.file, a.if_new_urls) if a.cmd == "export"
             else do_import(a.db, a.file) if a.cmd == "import"
             else do_stats(a.db))
