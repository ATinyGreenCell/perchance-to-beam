#!/usr/bin/env python3
"""Build the BEAM compendium site.

Markdown + front matter in content/ becomes HTML in the repo root, ready for
GitHub Pages. Deliberately boring: one pass, no watch mode, no asset pipeline.
The interesting code is in studio/; this just needs to be reliable.
"""
import json, os, re, shutil, sys, datetime
import markdown
from jinja2 import Environment, FileSystemLoader, select_autoescape

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
CONTENT = os.path.join(ROOT, "content")
TPL = os.path.join(ROOT, "site_templates")
OUT = ROOT

FM = re.compile(r"^---\s*\n(.*?)\n---\s*\n", re.S)

def parse(path):
    raw = open(path, encoding="utf-8").read()
    meta, body = {}, raw
    m = FM.match(raw)
    if m:
        body = raw[m.end():]
        for line in m.group(1).split("\n"):
            if not line.strip() or line.strip().startswith("#"):
                continue
            k, _, v = line.partition(":")
            v = v.strip()
            if v.startswith("[") and v.endswith("]"):
                v = [x.strip().strip("'\"") for x in v[1:-1].split(",") if x.strip()]
            else:
                v = v.strip("'\"")
            meta[k.strip()] = v
    return meta, body

MD_EXT = ["extra", "toc", "sane_lists", "smarty", "admonition", "attr_list"]

def render_md(body):
    md = markdown.Markdown(extensions=MD_EXT, extension_configs={
        "toc": {"permalink": "", "toc_depth": "2-3"},
    })
    html = md.convert(body)
    return html, getattr(md, "toc_tokens", [])

def read_archive_stats():
    import sqlite3
    db = os.path.join(ROOT, "data", "archive.db")
    if not os.path.exists(db):
        return None
    try:
        c = sqlite3.connect(f"file:{db}?mode=ro", uri=True)
        tot = c.execute("select count(*) from items").fetchone()[0]
        states = dict(c.execute("select state,count(*) from items group by 1").fetchall())
        byb = c.execute("select sum(bytes) from items where state='ok'").fetchone()[0] or 0
        hosts = c.execute("select count(distinct host) from items").fetchone()[0]
        saved = states.get("ok", 0)
        docs = c.execute("select count(*) from items where state='ok' and ctype like 'text/html%'").fetchone()[0]
        pdfs = c.execute("select count(*) from items where state='ok' and ctype like '%pdf%'").fetchone()[0]
        imgs = c.execute("select count(*) from items where state='ok' and ctype like 'image/%'").fetchone()[0]
        top = c.execute("select host,count(*) from items where state='ok' group by 1 order by 2 desc limit 12").fetchall()
        return dict(total=tot, saved=saved, bytes=byb, hosts=hosts, docs=docs,
                    pdfs=pdfs, imgs=imgs, top=top, states=states)
    except Exception as e:
        print("  (archive stats unavailable:", e, ")")
        return None

def main():
    env = Environment(loader=FileSystemLoader(TPL),
                      autoescape=select_autoescape(["html"]),
                      trim_blocks=True, lstrip_blocks=True)
    env.globals["now"] = datetime.date.today().isoformat()
    env.globals["archive"] = read_archive_stats()

    pages = []
    for dirpath, _dirs, files in os.walk(CONTENT):
        for fn in sorted(files):
            if not fn.endswith(".md"):
                continue
            path = os.path.join(dirpath, fn)
            rel = os.path.relpath(path, CONTENT)
            meta, body = parse(path)
            slug = meta.get("slug") or os.path.splitext(rel)[0].replace(os.sep, "/")
            html, toc = render_md(body)
            pages.append(dict(meta=meta, html=html, toc=toc, slug=slug,
                              title=meta.get("title", slug),
                              section=meta.get("section", "compendium"),
                              order=int(meta.get("order", 999)),
                              blurb=meta.get("blurb", ""),
                              tags=meta.get("tags", []),
                              reading=max(1, len(body.split()) // 220)))
    pages.sort(key=lambda p: (p["order"], p["title"]))
    env.globals["pages"] = pages
    env.globals["sections"] = sorted({p["section"] for p in pages})

    # index
    idx = env.get_template("index.html")
    open(os.path.join(OUT, "index.html"), "w", encoding="utf-8").write(idx.render(pages=pages))
    print(f"  index.html")

    # compendium listing
    lst = env.get_template("list.html")
    os.makedirs(os.path.join(OUT, "compendium"), exist_ok=True)
    open(os.path.join(OUT, "compendium", "index.html"), "w", encoding="utf-8").write(
        lst.render(pages=[p for p in pages if p["section"] == "compendium"]))
    print(f"  compendium/index.html")

    page_tpl = env.get_template("page.html")
    for p in pages:
        dest = os.path.join(OUT, "compendium", p["slug"], "index.html")
        os.makedirs(os.path.dirname(dest), exist_ok=True)
        nav = [q for q in pages if q["section"] == p["section"]]
        i = nav.index(p)
        open(dest, "w", encoding="utf-8").write(page_tpl.render(
            page=p, prev=nav[i - 1] if i > 0 else None,
            next=nav[i + 1] if i < len(nav) - 1 else None))
        print(f"  compendium/{p['slug']}/index.html")

    # a machine-readable index, handy for anyone building on top of this
    open(os.path.join(OUT, "data", "pages.json"), "w", encoding="utf-8").write(
        json.dumps([{k: p[k] for k in ("slug", "title", "section", "blurb", "tags", "order")}
                    for p in pages], indent=1))
    print(f"\n{len(pages)} pages built.")

if __name__ == "__main__":
    sys.exit(main())
