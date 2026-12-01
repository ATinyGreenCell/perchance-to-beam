#!/usr/bin/env python3
"""Pull readable text and metadata out of the mirrored pages.

Stdlib only, on purpose: this runs over tens of thousands of files of
1990s HTML -- frames, FONT tags, nested tables, unclosed everything -- and
the stdlib parser is forgiving in exactly the way that material needs.

Writes one row per document into the `docs` table so the search index and the
archive browser can be rebuilt without re-reading the mirror.
"""
import argparse, html, os, re, sqlite3, sys, unicodedata
from html.parser import HTMLParser

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
import wb_lib as W

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
RAW = os.path.join(ROOT, "archive", "raw")

SKIP_TAGS = {"script", "style", "noscript", "head"}
BLOCK = {"p", "div", "br", "tr", "td", "th", "li", "h1", "h2", "h3", "h4", "h5", "h6",
         "blockquote", "pre", "table", "hr", "center", "font"}

class Extract(HTMLParser):
    def __init__(self):
        super().__init__(convert_charrefs=True)
        self.parts, self.skip, self.title, self.in_title = [], 0, "", False
        self.links, self.images = [], []
        self.headings = []
        self._h = None

    def handle_starttag(self, tag, attrs):
        t = tag.lower()
        a = dict(attrs)
        if t in SKIP_TAGS: self.skip += 1
        elif t == "title": self.in_title = True
        elif t == "a" and a.get("href"): self.links.append(a["href"])
        elif t == "img":
            if a.get("src"): self.images.append(a["src"])
            if a.get("alt"): self.parts.append(a["alt"] + " ")
        elif t == "frame" and a.get("src"): self.links.append(a["src"])
        elif t in ("h1", "h2", "h3"): self._h = []
        if t in BLOCK: self.parts.append("\n")

    def handle_endtag(self, tag):
        t = tag.lower()
        if t in SKIP_TAGS: self.skip = max(0, self.skip - 1)
        elif t == "title": self.in_title = False
        elif t in ("h1", "h2", "h3") and self._h is not None:
            h = " ".join("".join(self._h).split())
            if h: self.headings.append(h)
            self._h = None
        if t in BLOCK: self.parts.append("\n")

    def handle_data(self, data):
        if self.in_title: self.title += data
        elif not self.skip:
            self.parts.append(data)
            if self._h is not None: self._h.append(data)

    def text(self):
        t = "".join(self.parts)
        t = unicodedata.normalize("NFKC", t)
        t = re.sub(r"[ \t\r\f\v]+", " ", t)
        t = re.sub(r"\n\s*\n\s*", "\n\n", t)
        return t.strip()

def decode(b):
    for enc in ("utf-8", "cp1252", "latin-1"):
        try: return b.decode(enc)
        except Exception: continue
    return b.decode("utf-8", "replace")

SCHEMA = """
CREATE TABLE IF NOT EXISTS docs (
  url TEXT PRIMARY KEY, host TEXT, path TEXT, ts TEXT, title TEXT,
  headings TEXT, text TEXT, nwords INTEGER, nlinks INTEGER, nimages INTEGER,
  links TEXT, images TEXT
);
CREATE INDEX IF NOT EXISTS i_docs_host ON docs(host);
"""

def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--db", default=os.path.join(ROOT, "data", "archive.db"))
    ap.add_argument("--limit", type=int, default=0)
    ap.add_argument("--rebuild", action="store_true")
    a = ap.parse_args()
    conn = W.db_open(a.db)
    conn.executescript(SCHEMA)
    if a.rebuild:
        conn.execute("DELETE FROM docs"); conn.commit()
    done = {r[0] for r in conn.execute("SELECT url FROM docs")}
    rows = conn.execute(
        "SELECT url,host,path,ts,ctype FROM items "
        "WHERE state='ok' AND (ctype LIKE 'text/html%' OR ctype LIKE 'text/plain%' "
        "   OR ctype LIKE '%xhtml%' OR ctype IS NULL OR ctype='')"
    ).fetchall()
    n = ok = 0
    for url, host, path, ts, ctype in rows:
        if url in done: continue
        if a.limit and n >= a.limit: break
        n += 1
        fp = os.path.join(RAW, path or "")
        if not path or not os.path.exists(fp): continue
        try:
            raw = open(fp, "rb").read()
        except Exception: continue
        if raw[:4] in (b"\x89PNG", b"GIF8", b"\xff\xd8\xff\xe0", b"%PDF"): continue
        txt = decode(raw)
        p = Extract()
        try: p.feed(txt)
        except Exception: pass
        body = p.text()
        title = " ".join(html.unescape(p.title).split())[:300]
        if not title and p.headings: title = p.headings[0][:300]
        conn.execute(
            "INSERT OR REPLACE INTO docs(url,host,path,ts,title,headings,text,nwords,nlinks,nimages,links,images)"
            " VALUES(?,?,?,?,?,?,?,?,?,?,?,?)",
            (url, host, path, ts, title, "\n".join(p.headings[:40]), body,
             len(body.split()), len(p.links), len(p.images),
             "\n".join(p.links[:400]), "\n".join(p.images[:200])))
        ok += 1
        if ok % 500 == 0:
            conn.commit(); print(f"  extracted {ok}...", flush=True)
    conn.commit()
    tot = conn.execute("SELECT COUNT(*) FROM docs").fetchone()[0]
    words = conn.execute("SELECT SUM(nwords) FROM docs").fetchone()[0] or 0
    print(f"extracted {ok} new documents ({tot} total, {words:,} words)")

if __name__ == "__main__":
    sys.exit(main())
