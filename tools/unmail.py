"""Shorten the email addresses in what the site publishes.

Pages of the era signed off with their author's address, and the mailing
lists' archives print every poster's at the head of each post. The mirror
keeps them exactly as captured (archive/raw, which is never published), but
everything the site serves -- its copies of the pages, the listings and the
search index -- shortens each address to the name before the @:
wilf@example.com becomes wilf@…. The Wayback Machine's original is a link
away for anyone who needs the rest.

  unmail(text)                 for extracted text, titles and snippets
  mask_file(data, kind)        for a file's bytes; kind from classify()
"""
import re

# The lists' own addresses (beam@yahoogroups.com and the like) belong to no
# one, and keep the archive readable.
KEEP_DOMAINS = {"yahoogroups.com", "egroups.com", "onelist.com"}

# A "domain" that ends in a file extension is a file name (logo@2x.gif).
# (Not .pl: that is Poland, and the lists had Polish members.)
NOT_TLDS = set("""png gif jpg jpeg jpe bmp tif tiff ico pcx htm html shtml php asp aspx jsp
cgi css js txt pdf zip gz tgz exe doc wav mid mp3 mov avi mpg mpeg swf""".split())

# Where a copy differs from the capture, the file says so: the Open Content
# License that much of solarbotics.net was published under asks that a
# changed file carry a notice of the change and its date. The date is the
# day these rules were set, so a rebuild writes identical files.
MASK_DATE = "2026-12-02"
NOTICE = ("\n<!-- Perchance To BEAM, " + MASK_DATE + ": in this copy each email address is"
          " shortened to the name before the @. Otherwise it is the page exactly as the"
          " Wayback Machine captured it. -->\n").encode()

def _keep(domain, tld):
    d = domain.lower().rstrip(".")
    return tld.lower() in NOT_TLDS or any(d == k or d.endswith("." + k) for k in KEEP_DOMAINS)

# An address, with the spellings found in the mirror: plain, or with a space
# or line break before the @ (the Yahoo archive's pages turned "<a@B.COM>"
# into a tag, <a @B.COM="">), or with the @ written as an HTML entity or
# URL-encoded. Digits may follow the top-level domain: a list's statistics
# pages run a count straight on after the address (joe@aol.com193).
_TEXT = re.compile(
    r"([A-Za-z0-9._%+-]{1,64})((?:[ \t ]|\r?\n)?@[ \t ]?)"
    r"((?:[A-Za-z0-9-]{1,63}\.)+([A-Za-z]{2,24}))(?![A-Za-z-])")
_FILE = re.compile(
    rb"([A-Za-z0-9._%+-]{1,64})"
    rb"((?:[ \t]|&nbsp;|\xc2\xa0|\xa0|\r?\n)?(?:@|&#0*64;|&#[xX]0*40;|&commat;|%40)(?:[ \t]|&nbsp;|\xc2\xa0|\xa0)?)"
    rb"((?:[A-Za-z0-9-]{1,63}\.)+([A-Za-z]{2,24}))(?![A-Za-z-])")
_ATS = (b"@", b"&#64;", b"&#064;", b"&#x40;", b"&#X40;", b"&commat;", b"%40")
_TRAIL = re.compile(rb"(?:[ \t]|&nbsp;|\xc2\xa0|\xa0)+$")

def unmail(s):
    """wilf@example.com -> wilf@… in a piece of text."""
    def sub(m):
        if _keep(m.group(3), m.group(4)):
            return m.group(0)
        return m.group(1) + m.group(2).rstrip(" \t ") + "…"
    return _TEXT.sub(sub, s or "")

def mask_bytes(data, ellipsis=b"&#8230;"):
    """(masked bytes, number of addresses shortened)."""
    if not any(a in data for a in _ATS):
        return data, 0
    n = 0
    def sub(m):
        nonlocal n
        if _keep(m.group(3).decode("ascii"), m.group(4).decode("ascii")):
            return m.group(0)
        n += 1
        return m.group(1) + _TRAIL.sub(b"", m.group(2)) + ellipsis
    out = _FILE.sub(sub, data)
    return out, n

# ------------------------------------------------------------- file kinds
_HTML_EXT = {"htm", "html", "shtml", "shtm", "xhtml", "asp", "aspx", "php", "php3", "jsp",
             "cfm", "cgi", "pl", "xml", "rss"}
_TEXT_EXT = {"txt", "text", "asc", "js", "css", "c", "h", "cpp", "asm", "bas", "pas", "s",
             "inc", "bat", "ini", "cfg", "log", "csv", "tex", "ps", "eps", "rtf", "me", "1st"}
_MAGIC = (b"%PDF", b"GIF8", b"\x89PNG", b"\xff\xd8\xff", b"PK\x03\x04", b"Rar!", b"\x1f\x8b",
          b"BZh", b"OggS", b"ID3", b"FWS", b"CWS", b"\xd0\xcf\x11\xe0", b"MZ", b"\x7fELF",
          b"StuffIt", b"SIT!")
_TAGS = re.compile(rb"<(?:!doctype|html|head|body|title|p|br|a\s|table|font|div|center|pre|h[1-6])\b",
                   re.I)

def classify(data, ctype="", path=""):
    """'html', 'text' or 'binary', from the bytes first, then the type the
    server gave, then the file name. Binary files are published as captured:
    an address can't be taken out of a PDF or a GIF without breaking it."""
    head = data[:8192]
    if b"\x00" in head or head.startswith(_MAGIC):
        return "binary"
    c = (ctype or "").lower()
    if c.startswith(("image/", "video/", "audio/")) or any(
            k in c for k in ("pdf", "zip", "compress", "shockwave", "msword", "stuffit", "binhex")):
        return "binary"
    leaf = path.rsplit("/", 1)[-1]
    ext = leaf.rsplit(".", 1)[-1].lower() if "." in leaf else ""
    ext = ext.split("__q_")[0]
    if "html" in c or "xml" in c or ext in _HTML_EXT:
        return "html"
    if ext in _TEXT_EXT or c.startswith(("text/plain", "application/x-javascript",
                                         "application/javascript", "text/css")):
        return "text"
    return "html" if _TAGS.search(head) else "text"

def mask_file(data, kind):
    """(bytes to publish, addresses shortened). An HTML file that changed
    gets a note at its end saying how; a plain text one gets "..." for the
    ellipsis, which reads the same in every encoding."""
    if kind == "binary":
        return data, 0
    if kind == "html":
        out, n = mask_bytes(data, b"&#8230;")
        return (out + NOTICE if n else out), n
    return mask_bytes(data, b"...")
