#!/usr/bin/env python3
"""The copies the site serves: email addresses shortened, files placed on
GitHub Pages or kept local, the rest linked rather than copied.

    python3 tools/test/test_copies.py
"""
import os, shutil, sqlite3, sys, tempfile, time

HERE = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, os.path.dirname(HERE))
import build_copies as B
from unmail import classify, mask_file, unmail

passed = failed = 0
def ok(label, cond, extra=""):
    global passed, failed
    if cond:
        passed += 1
        print("  ok  ", label, extra)
    else:
        failed += 1
        print("  FAIL", label, extra)

print("--- addresses in text (titles, snippets)")
ok("a plain address keeps its name", unmail("mail wilf@example.com today") == "mail wilf@… today")
ok("a space before the @", unmail("Alex Roy <sroy @YAHOO.COM>") == "Alex Roy <sroy @…>")
ok("spaces on both sides", unmail("c.s @ solorb.com, Oct 31") == "c.s @…, Oct 31")
ok("Poland is a country, not a Perl script", unmail("jakub@free.com.pl") == "jakub@…")
ok("a count run on after the address", unmail("joe@aol.com193") == "joe@…193")
ok("a list's own address stays", unmail("To: beam@yahoogroups.com") == "To: beam@yahoogroups.com")
ok("so does one at eGroups", unmail("alt-beam-subscribe@egroups.com") == "alt-beam-subscribe@egroups.com")
ok("a file name isn't an address", unmail("logo@2x.gif") == "logo@2x.gif")
ok("prose with no address is untouched", unmail("5 @ 3.3 V, 10 mA") == "5 @ 3.3 V, 10 mA")

print("\n--- addresses in files")
html = (b'<html><body><a href="mailto:Wilf.Rigter@powertechlabs.com">Email</a>'
        b' joe&#64;isp.net <a href="mailto:ann%40isp.org">x</a>'
        b' <sroy @YAHOO.COM=""> beam@egroups.com</body></html>')
out, n = mask_file(html, "html")
ok("every personal address is shortened", n == 4, f"{n} shortened")
ok("…to the name and an entity ellipsis",
   b'mailto:Wilf.Rigter@&#8230;"' in out and b"joe&#64;&#8230;" in out and b"ann%40&#8230;" in out
   and b"<sroy @&#8230;" in out)
ok("the domains are gone", not any(d in out for d in (b"powertechlabs", b"isp.net", b"isp.org", b"YAHOO.COM")))
ok("the list's address stays", b"beam@egroups.com" in out)
ok("a changed page says so at its end", out.rstrip().endswith(b"-->") and b"shortened" in out[-200:])
same, n0 = mask_file(b"<html><p>No addresses here.</p></html>", "html")
ok("an unchanged page is byte for byte the same", n0 == 0 and same == b"<html><p>No addresses here.</p></html>")
txt, nt = mask_file(b"Contact: bob@example.co.uk\n", "text")
ok("plain text gets three dots, readable in any encoding", txt == b"Contact: bob@...\n" and nt == 1)

print("\n--- telling files apart")
ok("a PDF is left alone", classify(b"%PDF-1.4\n bob@example.com") == "binary")
ok("so is a GIF", classify(b"GIF89a\x01\x00\x01\x00\x00\xff") == "binary")
ok("HTML by its type", classify(b"hello", "text/html; charset=iso-8859-1") == "html")
ok("HTML by its tags", classify(b"\r\n<HTML><HEAD><TITLE>x</TITLE>", "", "site/page") == "html")
ok("a script by its name", classify(b"var a = '<p>';", "", "site/menu.js") == "text")
mangled = mask_file(b"<html>joe@example.com</html>", classify(b"%PDF", "text/html"))[0]
ok("magic beats a wrong type", mangled == b"<html>joe@example.com</html>")

print("\n--- what goes on GitHub Pages")
ok("Wilf's files whatever their size", B.for_pages(0, "video/quicktime", 70_000_000))
ok("…short of what GitHub refuses", not B.for_pages(0, "video/quicktime", 100 * 2**20))
ok("a reference site's PDF", B.for_pages(1, "application/pdf", 2_000_000))
ok("…but not a big one", not B.for_pages(1, "application/pdf", 30_000_000))
ok("…nor its videos", not B.for_pages(1, "video/x-ms-wmv", 300_000))
ok("everyone else's pages", B.for_pages(2, "text/html", 50_000))
ok("…but not their pictures", not B.for_pages(2, "image/jpeg", 50_000))

print("\n--- building the copies")
tmp = tempfile.mkdtemp(prefix="beam-copies-")
try:
    B.RAW = os.path.join(tmp, "raw")
    B.TREES = {"pub": os.path.join(tmp, "pub"), "local": os.path.join(tmp, "local")}
    B.STATE = os.path.join(tmp, "local", ".copies-state.json")
    B.SUMMARY = os.path.join(tmp, "copies.json")
    files = {
        # (url, host, ctype, body)
        "wilf.solarbotics.net/index.html": ("http://wilf.solarbotics.net/", "wilf.solarbotics.net",
                                            "text/html", b"<html>Wilf.Rigter@example.com</html>"),
        "wilf.solarbotics.net/nv.gif": ("http://wilf.solarbotics.net/nv.gif", "wilf.solarbotics.net",
                                        "image/gif", b"GIF89a\x00\x00"),
        "downloads.solarbotics.net/talk.mov": ("http://downloads.solarbotics.net/talk.mov",
                                               "downloads.solarbotics.net", "video/quicktime", b"\x00\x00\x00 ftypqt"),
        "downloads.solarbotics.net/Videos/wcrg2001_lecture_WilfRigter.mov": (
            "http://downloads.solarbotics.net/Videos/wcrg2001_lecture_WilfRigter.mov",
            "downloads.solarbotics.net", "video/quicktime", b"\x00\x00\x00 ftypqt wilf"),
        "someone.solarbotics.net/index.html": ("http://someone.solarbotics.net/", "someone.solarbotics.net",
                                               "text/html", b"<html>my robots</html>"),
        "someone.solarbotics.net/bot.jpg": ("http://someone.solarbotics.net/bot.jpg", "someone.solarbotics.net",
                                            "image/jpeg", b"\xff\xd8\xff\xe0\x00JFIF"),
    }
    db = os.path.join(tmp, "a.db")
    conn = sqlite3.connect(db)
    conn.execute("CREATE TABLE items (url TEXT, host TEXT, path TEXT, ctype TEXT, mime TEXT, state TEXT, bytes INTEGER)")
    for rel, (url, host, ctype, body) in files.items():
        os.makedirs(os.path.dirname(os.path.join(B.RAW, rel)), exist_ok=True)
        with open(os.path.join(B.RAW, rel), "wb") as f:
            f.write(body)
        conn.execute("INSERT INTO items VALUES (?,?,?,?,?,?,?)", (url, host, rel, ctype, ctype, "ok", len(body)))
    conn.execute("INSERT INTO items VALUES (?,?,?,?,?,?,?)",
                 ("http://someone.solarbotics.net/mailto:x@example.com", "someone.solarbotics.net",
                  "someone.solarbotics.net/index.html", "text/html", "text/html", "dup", 0))
    conn.commit()

    def run():
        placed, capped = B.place_paths(conn)
        state = B.load_state()
        counts = B.build(placed, state)
        state["fresh"] = True
        B.save_json(B.STATE, state)
        return placed, counts, B.summarise(placed, state)

    placed, counts, summary = run()
    where = {rel: placed[rel][0] for rel in files}
    ok("Wilf's page and pictures go to Pages", where["wilf.solarbotics.net/index.html"] == "pub"
       and where["wilf.solarbotics.net/nv.gif"] == "pub")
    ok("a reference site's video stays local", where["downloads.solarbotics.net/talk.mov"] == "local")
    ok("…but Wilf's lecture goes to Pages",
       where["downloads.solarbotics.net/Videos/wcrg2001_lecture_WilfRigter.mov"] == "pub")
    ok("everyone else's page goes to Pages, their pictures stay local",
       where["someone.solarbotics.net/index.html"] == "pub" and where["someone.solarbotics.net/bot.jpg"] == "local")
    pub_page = open(os.path.join(B.TREES["pub"], "wilf.solarbotics.net/index.html"), "rb").read()
    ok("the copy of Wilf's page is masked", b"Wilf.Rigter@&#8230;" in pub_page and b"example.com" not in pub_page)
    a = os.stat(os.path.join(B.RAW, "someone.solarbotics.net/bot.jpg"))
    b = os.stat(os.path.join(B.TREES["local"], "someone.solarbotics.net/bot.jpg"))
    ok("an unchanged file is a link to the mirror's, not a copy", (a.st_ino, a.st_dev) == (b.st_ino, b.st_dev))
    ok("the counts add up", summary["pages"]["files"] == 4 and summary["all"]["files"] == 6
       and summary["masked"] == {"files": 1, "addresses": 1, "date": B.MASK_DATE}, str(summary))
    ok("no temporary files are left", not any(f.endswith(".part") for _, _, fs in os.walk(tmp) for f in fs))

    placed, counts, _ = run()
    ok("a second run changes nothing", counts["kept"] == 6 and counts["linked"] + counts["masked"] == 0, str(counts))

    time.sleep(0.01)
    src = os.path.join(B.RAW, "someone.solarbotics.net/bot.jpg")
    with open(src + ".part", "wb") as f:
        f.write(b"\xff\xd8\xff\xe0\x00JFIF2")
    os.replace(src + ".part", src)          # as the mirror writes a file
    placed, counts, _ = run()
    ok("a file the mirror fetched again is linked again", counts["linked"] == 1 and counts["kept"] == 5, str(counts))

    cap = B.CAP
    B.CAP = 10
    placed, counts, _ = run()
    B.CAP = cap
    ok("past the cap, files move off Pages, most important kept",
       placed["wilf.solarbotics.net/nv.gif"][0] == "pub" and placed["someone.solarbotics.net/index.html"][0] == "local"
       and counts["moved"] >= 1, str(counts))
    ok("…and nothing is left behind in the tree it left",
       not os.path.exists(os.path.join(B.TREES["pub"], "someone.solarbotics.net/index.html")))
finally:
    shutil.rmtree(tmp, ignore_errors=True)

print(f"\n{'=' * 58}\n  {passed} passed, {failed} failed\n{'=' * 58}")
sys.exit(1 if failed else 0)
