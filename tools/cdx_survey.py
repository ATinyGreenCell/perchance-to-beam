#!/usr/bin/env python3
"""Survey how much of a candidate BEAM site survives in the Wayback Machine.

Usage: cdx_survey.py targets.txt
Each line: a URL prefix (domain or domain/path). Blank lines / # comments ignored.
Prints: unique-URL count, snapshot span, for text/html 200s.
"""
import sys, time, json, urllib.parse, urllib.request

UA = "BEAM-Heritage-Archive/1.0 (noncommercial preservation research)"
CDX = "https://web.archive.org/cdx/search/cdx"

def q(params, tries=4):
    url = CDX + "?" + urllib.parse.urlencode(params)
    for i in range(tries):
        try:
            r = urllib.request.Request(url, headers={"User-Agent": UA})
            with urllib.request.urlopen(r, timeout=120) as f:
                return f.read().decode("utf-8", "replace")
        except Exception as e:
            if i == tries - 1:
                return f"__ERR__ {e}"
            time.sleep(4 * (i + 1))

def survey(target):
    params = {
        "url": target, "matchType": "prefix", "output": "json",
        "fl": "original,timestamp,mimetype", "collapse": "urlkey",
        "filter": "statuscode:200", "limit": "60000",
    }
    txt = q(params)
    if txt.startswith("__ERR__"):
        return target, -1, txt[:120], None, None
    try:
        rows = json.loads(txt) if txt.strip() else []
    except Exception as e:
        return target, -1, f"parse {e}", None, None
    if rows and rows[0][0] == "original":
        rows = rows[1:]
    html = [r for r in rows if "html" in (r[2] or "") or (r[2] or "") == "text/plain"]
    ts = sorted(r[1] for r in rows) if rows else []
    return target, len(rows), f"{len(html)} html", (ts[0][:6] if ts else None), (ts[-1][:6] if ts else None)

targets = [l.strip() for l in open(sys.argv[1]) if l.strip() and not l.startswith("#")]
print(f"{'TARGET':46} {'URLS':>7} {'HTML':>12}  SPAN")
print("-" * 86)
for t in targets:
    tgt, n, note, lo, hi = survey(t)
    span = f"{lo}..{hi}" if lo else ""
    print(f"{tgt:46} {n:>7} {note:>12}  {span}", flush=True)
    time.sleep(1.5)
