#!/usr/bin/env python3
"""Build the browsable, searchable archive from the mirror.

Produces:
  data/archive/hosts.json          one row per host, with counts
  data/archive/h/<host>.json       url -> {path, ts, title, type, size, and
                                   whether the public site carries the file}
  data/search/docs-<n>.json        document records for the search UI
  data/search/idx/<aa>.json        inverted index, sharded by term prefix:
                                   term -> [document frequency, postings]
  data/search/lens.json, meta.json page lengths, and the index's totals

which the hand-written pages in archive/ (index, host, view and search
.html) read in the browser.

The index is plain static JSON so the whole thing works on GitHub Pages with
no backend: a query loads only the shards for the terms you typed.
"""
import argparse, collections, glob, json, os, re, sqlite3, sys, unicodedata
import urllib.parse

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from unmail import unmail

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
DATA = os.path.join(ROOT, "data")
PUB = os.path.join(ROOT, "archive", "pub")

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

# Titles and snippets shorten email addresses as the site's copies of the
# pages do (tools/unmail.py): bushbo@xtdl.com becomes bushbo@….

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

def previous_ids(folder):
    """url -> page number, from the index this build is about to replace."""
    ids = {}
    for f in glob.glob(os.path.join(folder, "docs-*.json")):
        try:
            with open(f, encoding="utf-8") as fh:
                for row in json.load(fh):
                    ids[row[1]] = row[0]
        except (OSError, ValueError, TypeError, IndexError, KeyError):
            return {}           # unreadable: number everything afresh
    return ids

def number_pages(urls, prev):
    """A number for each page that stays the same from one build to the next.

    A page keeps the number it had in the index this build replaces, and a
    new page takes the next unused one. A refresh then adds to the index
    files instead of rewriting them all, so each push, and the repository's
    history, grows by about what was actually added. A page that drops out
    leaves its number unused; once those gaps add up to a fifth of the index,
    everything is renumbered in URL order, once."""
    nxt = max(prev.values(), default=-1) + 1
    ids = []
    for u in urls:
        if u in prev:
            ids.append(prev[u])
        else:
            ids.append(nxt); nxt += 1
    if nxt - len(urls) > max(200, len(urls) // 5):
        ids = list(range(len(urls)))
    return ids

def clear(pattern):
    """Remove the previous build's files, so none can outlive the documents
    they describe (a stale shard would point a query at the wrong page)."""
    for f in glob.glob(pattern):
        os.remove(f)

def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--db", default=os.path.join(DATA, "archive.db"))
    ap.add_argument("--max-postings", type=int, default=4000)
    a = ap.parse_args()
    conn = sqlite3.connect(f"file:{a.db}?mode=ro", uri=True)

    os.makedirs(os.path.join(DATA, "archive", "h"), exist_ok=True)
    os.makedirs(os.path.join(DATA, "search", "idx"), exist_ok=True)

    # ---------------- per-host URL index ----------------
    titles = dict(conn.execute("SELECT url, title FROM docs"))
    # a: a modern copy that plays in a browser stands in for this recording
    # (tools/build_access.py); the viewer plays it and links the original.
    modern = {}
    try:
        with open(os.path.join(DATA, "archive", "access.json"), encoding="utf-8") as f:
            for c in json.load(f)["copies"]:
                for u in c["stands_for"]:
                    modern[u] = c["file"]
    except (OSError, ValueError, KeyError):
        pass
    hosts = collections.defaultdict(list)
    rows = conn.execute(
        "SELECT url, host, path, ts, ctype, bytes, state FROM items "
        "WHERE state IN ('ok','dup') AND path IS NOT NULL").fetchall()
    on_pages = {}
    for url, host, path, ts, ctype, nbytes, state in rows:
        if "mailto:" in url.lower():
            continue        # a relative mailto: link, crawled as if it were a page
        # s: the public site carries this file (tools/build_copies.py put
        # it in archive/pub). Without it, the public site sends the reader
        # to the Wayback Machine for the file, and a full copy of the site
        # serves it from archive/local.
        if path not in on_pages:
            on_pages[path] = os.path.isfile(os.path.join(PUB, path))
        item = dict(u=url, p=path, t=ts, c=(ctype or ""), b=nbytes or 0,
                    n=unmail(titles.get(url, "")))
        if on_pages[path]:
            item["s"] = 1
        if url in modern:
            item["a"] = modern[url]
        hosts[host].append(item)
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
    print(f"  {len(host_rows)} hosts indexed, {len(rows)} files, "
          f"{sum(on_pages.values())} of them carried by the public site")
    stale = os.path.join(DATA, "archive", "published.json")
    if os.path.exists(stale):
        os.remove(stale)    # superseded by the per-file flag above

    # ---------------- search index ----------------
    rows = conn.execute("SELECT url,host,title,headings,text,nwords,ts FROM docs "
                        "WHERE url NOT LIKE '%mailto:%' ORDER BY url").fetchall()
    unique = distinct_pages(rows)
    print(f"  {len(unique)} distinct pages among {len(rows)} extracted")
    pages = []
    for url, host, title, headings, text, nwords, ts in unique:
        tf = collections.Counter(tokens(f"{title}\n{headings}\n{text}"))
        if not tf: continue
        # title words count extra
        for w in tokens(f"{title} {title} {headings}"):
            tf[w] += 2
        pages.append((url, host, title, text, nwords, ts, tf))
    ids = number_pages([p[0] for p in pages], previous_ids(os.path.join(DATA, "search")))

    # Postings go in page-number order, so a page added since the last build
    # lands after the ones already there.
    docs, postings = [], collections.defaultdict(list)
    df = collections.Counter()
    for did, (url, host, title, text, nwords, ts, tf) in sorted(zip(ids, pages), key=lambda x: x[0]):
        docs.append([did, url, unmail(title) or url.rsplit("/", 1)[-1], host, ts or "",
                     nwords or 0, snippet(text)])
        for w, c in tf.items():
            postings[w].append((did, min(c, 255)))
            df[w] += 1

    # Each term carries its document frequency, not its idf: the search page
    # works the idf out from the page count in meta.json. An idf stored here
    # would change for every term whenever a page was added, and with it every
    # shard file.
    ndocs = len(docs)
    shards = collections.defaultdict(dict)
    kept = 0
    for term, plist in postings.items():
        if ndocs > 200 and df[term] > ndocs * 0.45:   # too common to be useful
            continue
        plist.sort(key=lambda p: -p[1])
        plist = plist[:a.max_postings]
        shards[shard_for(term)][term] = [df[term], [x for p in plist for x in p]]
        kept += 1
    clear(os.path.join(DATA, "search", "idx", "*.json"))
    clear(os.path.join(DATA, "search", "docs-*.json"))
    for name, obj in shards.items():
        with open(os.path.join(DATA, "search", "idx", f"{name}.json"), "w", encoding="utf-8") as f:
            json.dump(obj, f, separators=(",", ":"), sort_keys=True)
    CHUNK = 900
    slots = docs[-1][0] + 1 if docs else 0
    nchunks = max(1, (slots + CHUNK - 1) // CHUNK)
    by_chunk = collections.defaultdict(list)
    for d in docs:
        by_chunk[d[0] // CHUNK].append(d)
    for ci in range(nchunks):
        with open(os.path.join(DATA, "search", f"docs-{ci}.json"), "w", encoding="utf-8") as f:
            json.dump(by_chunk[ci], f, separators=(",", ":"))
    # Document lengths, for BM25 normalisation, by page number (0 for a number
    # no page holds any more). Without this a single 45,000-word page (Wilf
    # Rigter's Altbeam, as it happens) wins every query, because it contains
    # every term several times over.
    lens = [0] * slots
    for d in docs:
        lens[d[0]] = d[5] or 1
    avg = sum(d[5] or 1 for d in docs) / max(len(docs), 1)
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
