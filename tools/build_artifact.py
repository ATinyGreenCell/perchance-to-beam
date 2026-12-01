#!/usr/bin/env python3
"""Generate an Artifact build of the Studio from the site source.

An Artifact page is wrapped in its own document skeleton at publish time, so
the page file must not carry <!doctype>, <html>, <head> or <body> of its own.
Everything else -- the stylesheet, the ES modules -- ships as supporting files
at the same relative paths, so the source needs no path rewriting.

Usage: build_artifact.py [outdir]
"""
import os, re, shutil, sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
OUT = sys.argv[1] if len(sys.argv) > 1 else os.path.join(ROOT, "build", "artifact")

FILES = [
    "css/studio.css",
    "js/app.js", "js/parts.js", "js/presets.js", "js/netlist.js",
    "js/doc.js", "js/render.js", "js/buildsheet.js",
    "js/sim/linalg.js", "js/sim/circuit.js", "js/sim/devices.js", "js/sim/models.js",
    "js/mech/world.js",
]

def main():
    src = os.path.join(ROOT, "studio")
    os.makedirs(OUT, exist_ok=True)
    html = open(os.path.join(src, "index.html"), encoding="utf-8").read()

    # strip the document skeleton the artifact runtime supplies itself
    html = re.sub(r"^<!doctype html>\s*", "", html, flags=re.I)
    html = re.sub(r"</?html[^>]*>\s*", "", html, flags=re.I)
    html = re.sub(r"</?head>\s*", "", html, flags=re.I)
    html = re.sub(r"</?body>\s*", "", html, flags=re.I)
    html = re.sub(r'<meta charset[^>]*>\s*', "", html, flags=re.I)
    html = re.sub(r'<meta name="viewport"[^>]*>\s*', "", html, flags=re.I)
    html = re.sub(r'<link rel="icon"[^>]*>\s*', "", html, flags=re.I)
    # the artifact stands alone: no parent site to link back to
    html = html.replace(
        '<a class="logo" href="../index.html"><span class="dot"></span> BEAM&nbsp;Studio</a>',
        '<span class="logo"><span class="dot"></span> BEAM&nbsp;Studio</span>')
    html = html.strip() + "\n"
    open(os.path.join(OUT, "index.html"), "w", encoding="utf-8").write(html)

    for rel in FILES:
        dst = os.path.join(OUT, rel)
        os.makedirs(os.path.dirname(dst), exist_ok=True)
        shutil.copy2(os.path.join(src, rel), dst)

    total = sum(os.path.getsize(os.path.join(OUT, f)) for f in ["index.html"] + FILES)
    print(f"artifact build -> {OUT}")
    print(f"  index.html + {len(FILES)} supporting files, {total/1024:.0f} kB total")
    return 0

if __name__ == "__main__":
    sys.exit(main())
