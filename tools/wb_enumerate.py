#!/usr/bin/env python3
"""Enumerate archived URLs for BEAM seed sites and build a fetch manifest.

Strategy: for every seed we run two CDX passes --
  A) the BEAM heyday window (default 1996-2010), collapsed by content digest,
     so we see every distinct *version* of a page and can pick the fattest
     (most complete) capture;
  B) the full time range, collapsed by URL, to catch pages that were only ever
     captured later (several BEAM sites limped on into the 2010s).
Heyday wins when both exist. Post-heyday-only URLs pass through a squatter-spam
filter, because many of these domains were later stuffed with SEO junk.

Usage: wb_enumerate.py [--db DB] [--seeds FILE] [--from 1996] [--to 2010]
                       [--gap 8] [seed ...]

The CDX server is stricter than playback: a burst of queries gets the whole IP
refused for a while, crawler included. Pause the mirror while this runs, and
leave --gap alone unless you have measured otherwise.
"""
import argparse, json, os, re, sys, time, urllib.parse
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
import wb_lib as W

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))

# Filenames like bab10657.html / babezeki42463.html -- classic link-farm spam
SPAM_NAME = re.compile(r"^[a-z]{1,14}\d{3,8}\.(html?|php|asp)$", re.I)
SPAM_NAME2 = re.compile(r"^[a-z]{1,6}\d{1,4}[a-z]{1,6}\d{2,8}\.(html?|php)$", re.I)
JUNK_URL = re.compile(
    r"(\?|&)(C=[NMSD];O=[AD])|/cgi-bin/|[?&](PHPSESSID|sid|utm_)=|"
    r"/wp-(admin|includes|content/plugins)/|\.(exe|dll|msi)$|"
    r"groups\.yahoo\.com/group/[^/]+/(calendar|members|member_detail|database|rss|post|join|subscribe)", re.I)
WIKI_JUNK = re.compile(
    r"(title=[^&]*&(action=(edit|history|raw|info|purge|watch|unwatch|credits|delete)|"
    r"diff=|oldid=|printable=|redirect=no|feed=)|"
    r"Special:(Random|RecentChanges|RecentChangesLinked|WhatLinksHere|Search|Export|"
    r"UserLogin|Userlogin|Contributions|Watchlist|NewPages|Log|Upload|MovePage|"
    r"EmailUser|Preferences|BlockIP|ListUsers|Statistics|Version|Allpages\?)|"
    r"Talk:|User_talk:|&action=|index\.php5?\?search=)", re.I)

def is_spam(url):
    s = url.split("?")[0]
    name = s.rstrip("/").rsplit("/", 1)[-1]
    return bool(SPAM_NAME.match(name) or SPAM_NAME2.match(name))

def is_junk(url):
    return bool(JUNK_URL.search(url)) or bool(WIKI_JUNK.search(url))

def in_seed(url, seed):
    """Does this URL belong to the seed? The CDX server canonicalises away a
    trailing slash, so the prefix group/beam/ also matches group/beamrobotics
    and group/beAmerica. A seed ending in / means that directory, not every
    path that happens to start with the same letters."""
    if not seed.endswith("/"):
        return True
    s = urllib.parse.urlsplit(url if "://" in url else "http://" + url)
    host = s.netloc.lower()
    if host.endswith(":80"): host = host[:-3]
    if host.startswith("www."): host = host[4:]
    want = seed.lower()
    if want.startswith("www."): want = want[4:]
    got = host + (s.path or "/").lower()
    return got.startswith(want) or got + "/" == want

def fetch_range(seed, match, frm, to, collapse, limit=150000, depth=0):
    """CDX query with automatic range-splitting when results look truncated."""
    p = {"url": seed, "matchType": match, "fl": "urlkey,timestamp,original,mimetype,statuscode,digest,length",
         "filter": "statuscode:200", "limit": str(limit), "collapse": collapse}
    if frm: p["from"] = str(frm)
    if to:  p["to"] = str(to)
    for attempt in range(3):
        try:
            rows = W.cdx(p); break
        except W.CdxError as e:
            print(f"    !! {e}; retry in {20*(attempt+1)}s", flush=True)
            time.sleep(20 * (attempt + 1))
    else:
        raise W.CdxError(f"gave up on {seed} {frm}..{to}")
    if len(rows) >= limit - 2 and depth < 4 and frm and to and int(to) - int(frm) >= 1:
        mid = (int(frm) + int(to)) // 2
        a = fetch_range(seed, match, frm, mid, collapse, limit, depth + 1)
        b = fetch_range(seed, match, mid + 1, to, collapse, limit, depth + 1)
        return a + b
    return rows

def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--db", default=os.path.join(ROOT, "data", "archive.db"))
    ap.add_argument("--seeds", default=None)
    ap.add_argument("--from", dest="frm", default="1996")
    ap.add_argument("--to", dest="to", default="2010")
    ap.add_argument("--no-late", action="store_true", help="skip the full-range pass")
    ap.add_argument("--gap", type=float, default=8.0,
                    help="minimum seconds between CDX queries")
    ap.add_argument("seed", nargs="*")
    a = ap.parse_args()

    seeds = list(a.seed)
    if a.seeds:
        for line in open(a.seeds):
            line = line.split("#")[0].strip()
            if line: seeds.append(line)
    if not seeds:
        print("no seeds"); return 1

    W.LIMITER.rate, W.LIMITER.burst = 1.0 / max(a.gap, 0.1), 1
    W.LIMITER.tokens = 1.0
    conn = W.db_open(a.db)
    cur = conn.cursor()
    grand = dict(new=0, spam=0, junk=0, dup=0, seen=0)
    failed = []

    for seed in seeds:
        match = "prefix" if "/" in seed else "domain"
        t0 = time.time()
        # One unreachable seed must not cost the rest of the list.
        try:
            rows_h = fetch_range(seed, match, a.frm, a.to, "digest")
            rows_l = [] if a.no_late else fetch_range(seed, match, None, None, "urlkey")
        except W.CdxError as e:
            print(f"[{seed}] FAILED: {e}", flush=True)
            failed.append(seed)
            continue
        n_rows = len(rows_h) + len(rows_l)
        rows_h = [r for r in rows_h if in_seed(r["original"], seed)]
        rows_l = [r for r in rows_l if in_seed(r["original"], seed)]
        outside = n_rows - len(rows_h) - len(rows_l)
        best = {}   # norm_url -> row dict (heyday, fattest capture)
        for r in rows_h:
            u = W.norm_url(r["original"])
            try: ln = int(r.get("length") or 0)
            except Exception: ln = 0
            prev = best.get(u)
            if prev is None or ln > prev["_len"]:
                best[u] = {"ts": r["timestamp"], "mime": r.get("mimetype"), "digest": r.get("digest"),
                           "_len": ln, "era": "heyday"}
        late = {}
        for r in rows_l:
            u = W.norm_url(r["original"])
            if u in best:
                best[u].setdefault("ts_alt", r["timestamp"]); continue
            try: ln = int(r.get("length") or 0)
            except Exception: ln = 0
            if u not in late or ln > late[u]["_len"]:
                late[u] = {"ts": r["timestamp"], "mime": r.get("mimetype"), "digest": r.get("digest"),
                           "_len": ln, "era": "late"}
        stats = dict(new=0, spam=0, junk=0, seen=0)
        for u, rec in list(best.items()) + list(late.items()):
            if is_junk(u):
                stats["junk"] += 1; continue
            if rec["era"] == "late" and is_spam(u):
                stats["spam"] += 1; continue
            cur.execute("SELECT era FROM items WHERE url=?", (u,))
            row = cur.fetchone()
            if row:
                # upgrade a 'late' record if we now have a heyday capture
                if row[0] == "late" and rec["era"] == "heyday":
                    cur.execute("UPDATE items SET ts=?,era='heyday',digest=?,length=?,state='pending' "
                                "WHERE url=? AND state<>'ok'", (rec["ts"], rec["digest"], rec["_len"], u))
                stats["seen"] += 1; continue
            cur.execute(
                "INSERT INTO items(url,host,ts,ts_alt,mime,digest,length,era,seed,state) "
                "VALUES(?,?,?,?,?,?,?,?,?,'pending')",
                (u, W.host_of(u), rec["ts"], rec.get("ts_alt"), rec.get("mime"),
                 rec.get("digest"), rec["_len"], rec["era"], seed))
            stats["new"] += 1
        conn.commit()
        for k in stats: grand[k] = grand.get(k, 0) + stats[k]
        print(f"[{seed}] heyday_rows={len(rows_h)} late_rows={len(rows_l)} "
              f"-> new={stats['new']} already={stats['seen']} spam_skip={stats['spam']} "
              f"junk_skip={stats['junk']} outside_seed={outside}  ({time.time()-t0:.0f}s)", flush=True)

    tot = cur.execute("SELECT COUNT(*) FROM items").fetchone()[0]
    pend = cur.execute("SELECT COUNT(*) FROM items WHERE state='pending'").fetchone()[0]
    print(f"\nTOTAL items={tot} pending={pend}  (new={grand['new']} spam_skip={grand['spam']} junk_skip={grand['junk']})")
    if failed:
        print(f"{len(failed)} seed(s) failed; re-run them: {' '.join(failed)}")
        return 1
    return 0

if __name__ == "__main__":
    sys.exit(main())
