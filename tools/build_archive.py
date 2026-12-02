#!/usr/bin/env python3
"""Build the browsable, searchable archive from the mirror.

Produces:
  data/archive/hosts.json          one row per host, with counts
  data/archive/published.json      hosts whose mirrored files are committed
  data/archive/h/<host>.json       url -> {path, ts, title, type, size}
  data/search/docs-<n>.json        document records for the search UI
  data/search/idx/<aa>.json        inverted index, sharded by term prefix
  archive/index.html               overview + host directory
  archive/host.html                per-host listing (client side, from JSON)
  archive/view.html                the page viewer
  archive/search.html              full text search

The index is plain static JSON so the whole thing works on GitHub Pages with
no backend: a query loads only the shards for the terms you typed.
"""
import argparse, collections, glob, hashlib, html, json, math, os, re, sqlite3, subprocess, sys, unicodedata
import urllib.parse

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
DATA = os.path.join(ROOT, "data")
OUTA = os.path.join(ROOT, "archive")

STOP = set("""a an and are as at be been but by can could did do does for from had has have he
her here him his how i if in into is it its just me more most my no not of on once one only or
other our out over own same she should so some such than that the their them then there these
they this those through to too under up very was we were what when where which while who why
will with would you your about after again all also am any because before being below between
both down during each few further got had having however into itself like make many may might
much must never now off only onto other ought ours ourselves shall since still then those
through until upon used using via want way well went whether within without yet yours""".split())

TOKEN = re.compile(r"[a-z0-9][a-z0-9+#._-]{0,23}")

def tokens(text):
    t = unicodedata.normalize("NFKD", text.lower())
    for m in TOKEN.finditer(t):
        w = m.group(0).strip("._-")
        if len(w) < 2 or w in STOP: continue
        if w.isdigit() and len(w) > 6: continue
        yield w

def shard_for(term):
    a = term[0]
    b = term[1] if len(term) > 1 else "_"
    a = a if a.isalnum() else "0"
    b = b if b.isalnum() else "_"
    return f"{a}{b}"

# Pages of the era signed off with their author's address, and list posts
# open with it. The published index should not be a harvesting ground for
# them, so a snippet keeps the name and drops the domain: bushbo@xtdl.com
# becomes bushbo@… (the archived page itself is left exactly as it was).
EMAIL = re.compile(r"([A-Za-z0-9._%+-]+)@(?:[A-Za-z0-9-]+\.)+[A-Za-z]{2,}")

def unmail(s):
    return EMAIL.sub(lambda m: m.group(1) + "@\u2026", s or "")

def snippet(text, n=240):
    s = unmail(" ".join(text.split()))
    return s[:n] + ("…" if len(s) > n else "")

def message_key(url):
    """Yahoo Groups' ?unwrap= / ?source= / ?threaded= renderings of a post
    are one post."""
    s = urllib.parse.urlsplit(url)
    host = s.netloc.lower()
    host = host[4:] if host.startswith("www.") else host
    if host in ("groups.yahoo.com", "egroups.com") and "/message/" in s.path:
        return host + s.path.rstrip("/")
    return None

def shingles(text, k=4):
    # words only: two captures of one page differ mostly in stray markup
    # (a ">" here, a counter there), which must not count as a difference
    w = re.findall(r"[a-z0-9]+", text.lower())
    return {hash(" ".join(w[i:i + k])) for i in range(max(1, len(w) - k + 1))}

def distinct_pages(rows):
    """Search shows each page once. The same page was often captured several
    times over: www and bare host, a directory and its index.html, the
    solarbotics.net subdomains that mirrored one another, an article on both
    of its author's sites -- each copy a word or two different from the next.
    Pages with the same title whose four-word shingles overlap by 80% are one
    page; the plainest URL stands for it."""
    rank = lambda r: ("?" in r[0], len(r[0]), r[0])
    posts, by_title = {}, collections.defaultdict(list)
    for r in rows:
        k = message_key(r[0])
        if k:
            if k not in posts or rank(r) < rank(posts[k]): posts[k] = r
        else:
            by_title[" ".join((r[2] or "").lower().split())].append(r)
    keep = list(posts.values())
    for group in by_title.values():
        reps = []                     # (words, shingles, row) already kept
        for r in sorted(group, key=rank):
            n = len((r[4] or "").split())
            sh = shingles(r[4] or "") if n >= 25 else None
            dup = sh is not None and any(
                s is not None and abs(m - n) <= 0.1 * max(m, n) and len(sh & s) >= 0.8 * len(sh | s)
                for m, s, _ in reps)
            if not dup:
                reps.append((n, sh, r))
        keep.extend(r for _, _, r in reps)
    return sorted(keep, key=lambda r: r[0])

def clear(pattern):
    """Remove the previous build's files, so none can outlive the documents
    they describe (a stale shard would point a query at the wrong page)."""
    for f in glob.glob(pattern):
        os.remove(f)

def published_hosts():
    """Hosts whose mirrored files are committed, and so served by the public
    site. The raw mirror is gitignored; `git add -f archive/raw/<host>`
    publishes one. Outside a git checkout, assume everything mirrored is
    served (None)."""
    try:
        out = subprocess.run(["git", "-C", ROOT, "ls-files", "--", "archive/raw"],
                             capture_output=True, text=True, check=True).stdout
    except (OSError, subprocess.CalledProcessError):
        return None
    return sorted({p.split("/")[2] for p in out.splitlines() if p.count("/") >= 3})

def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--db", default=os.path.join(DATA, "archive.db"))
    ap.add_argument("--max-postings", type=int, default=4000)
    a = ap.parse_args()
    conn = sqlite3.connect(f"file:{a.db}?mode=ro", uri=True)

    os.makedirs(os.path.join(DATA, "archive", "h"), exist_ok=True)
    os.makedirs(os.path.join(DATA, "search", "idx"), exist_ok=True)
    os.makedirs(OUTA, exist_ok=True)

    # ---------------- per-host URL index ----------------
    titles = dict(conn.execute("SELECT url, title FROM docs"))
    hosts = collections.defaultdict(list)
    rows = conn.execute(
        "SELECT url, host, path, ts, ctype, bytes, state FROM items "
        "WHERE state IN ('ok','dup') AND path IS NOT NULL").fetchall()
    for url, host, path, ts, ctype, nbytes, state in rows:
        hosts[host].append(dict(u=url, p=path, t=ts, c=(ctype or ""),
                                b=nbytes or 0, n=unmail(titles.get(url, ""))))
    host_rows = []
    for host, items in sorted(hosts.items()):
        items.sort(key=lambda d: d["u"])
        pages = sum(1 for d in items if "html" in d["c"] or d["c"] == "")
        imgs = sum(1 for d in items if d["c"].startswith("image/"))
        pdfs = sum(1 for d in items if "pdf" in d["c"])
        size = sum(d["b"] for d in items)
        safe = re.sub(r"[^a-z0-9.-]", "_", host.lower())
        with open(os.path.join(DATA, "archive", "h", f"{safe}.json"), "w", encoding="utf-8") as f:
            json.dump({"host": host, "items": items}, f, separators=(",", ":"))
        host_rows.append(dict(host=host, file=safe, n=len(items), pages=pages,
                              images=imgs, pdfs=pdfs, bytes=size))
    host_rows.sort(key=lambda h: -h["n"])

    pend = dict(conn.execute("SELECT state, COUNT(*) FROM items GROUP BY 1").fetchall())
    total_catalogued = conn.execute("SELECT COUNT(*) FROM items").fetchone()[0]
    all_hosts = conn.execute("SELECT COUNT(DISTINCT host) FROM items").fetchone()[0]
    with open(os.path.join(DATA, "archive", "hosts.json"), "w", encoding="utf-8") as f:
        json.dump({"hosts": host_rows, "states": pend,
                   "catalogued": total_catalogued, "allHosts": all_hosts}, f, separators=(",", ":"))
    print(f"  {len(host_rows)} hosts indexed, {len(rows)} files")
    pub = published_hosts()
    with open(os.path.join(DATA, "archive", "published.json"), "w", encoding="utf-8") as f:
        json.dump({"hosts": pub}, f, separators=(",", ":"))
    print(f"  mirrored files published for {'every' if pub is None else len(pub)} host(s)")

    # ---------------- search index ----------------
    docs, postings = [], collections.defaultdict(list)
    df = collections.Counter()
    rows = conn.execute("SELECT url,host,title,headings,text,nwords,ts FROM docs ORDER BY url").fetchall()
    unique = distinct_pages(rows)
    print(f"  {len(unique)} distinct pages among {len(rows)} extracted")
    for i, (url, host, title, headings, text, nwords, ts) in enumerate(unique):
        body = f"{title}\n{headings}\n{text}"
        tf = collections.Counter(tokens(body))
        if not tf: continue
        did = len(docs)
        docs.append([did, url, unmail(title) or url.rsplit("/", 1)[-1], host, ts or "",
                     nwords or 0, snippet(text)])
        # title words count extra
        for w in tokens(f"{title} {title} {headings}"):
            tf[w] += 2
        for w, c in tf.items():
            postings[w].append((did, min(c, 255)))
            df[w] += 1

    ndocs = len(docs)
    shards = collections.defaultdict(dict)
    kept = 0
    for term, plist in postings.items():
        if ndocs > 200 and df[term] > ndocs * 0.45:   # too common to be useful
            continue
        plist.sort(key=lambda p: -p[1])
        plist = plist[:a.max_postings]
        idf = math.log(1 + ndocs / max(df[term], 1))
        shards[shard_for(term)][term] = [round(idf, 3), [x for p in plist for x in p]]
        kept += 1
    clear(os.path.join(DATA, "search", "idx", "*.json"))
    clear(os.path.join(DATA, "search", "docs-*.json"))
    for name, obj in shards.items():
        with open(os.path.join(DATA, "search", "idx", f"{name}.json"), "w", encoding="utf-8") as f:
            json.dump(obj, f, separators=(",", ":"))
    CHUNK = 900
    nchunks = max(1, (len(docs) + CHUNK - 1) // CHUNK)
    for ci in range(nchunks):
        with open(os.path.join(DATA, "search", f"docs-{ci}.json"), "w", encoding="utf-8") as f:
            json.dump(docs[ci * CHUNK:(ci + 1) * CHUNK], f, separators=(",", ":"))
    # Document lengths, for BM25 normalisation. Without this a single
    # 45,000-word page (Wilf Rigter's Altbeam, as it happens) wins every query,
    # because it contains every term several times over.
    lens = [d[5] or 1 for d in docs]
    avg = sum(lens) / max(len(lens), 1)
    with open(os.path.join(DATA, "search", "lens.json"), "w", encoding="utf-8") as f:
        json.dump(lens, f, separators=(",", ":"))
    with open(os.path.join(DATA, "search", "meta.json"), "w", encoding="utf-8") as f:
        json.dump({"ndocs": ndocs, "nterms": kept, "chunk": CHUNK,
                   "chunks": nchunks, "shards": sorted(shards),
                   "avgdl": round(avg, 1)}, f, separators=(",", ":"))
    print(f"  search index: {ndocs} documents, {kept} terms, {len(shards)} shards")
    return 0

if __name__ == "__main__":
    sys.exit(main())
