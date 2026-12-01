#!/usr/bin/env python3
"""Shared helpers for the BEAM heritage Wayback archiver.

Design notes
------------
* We fetch with the Wayback ``id_`` modifier, which returns the ORIGINAL
  archived bytes with no toolbar injection and no URL rewriting. That keeps
  the archive faithful; link rewriting happens later, at render time.
* Everything is funnelled through one token-bucket rate limiter and a modest
  thread pool so we stay a good citizen of a nonprofit archive.
* All state lives in SQLite so the crawl is interruptible and resumable.
"""
import hashlib, json, os, queue, re, sqlite3, threading, time, urllib.error
import urllib.parse, urllib.request

UA = "BEAM-Heritage-Archive/1.0 (noncommercial preservation of BEAM robotics history)"
CDX = "https://web.archive.org/cdx/search/cdx"
WB = "https://web.archive.org/web/"

# ---------------------------------------------------------------- rate limiting
class RateLimiter:
    """Token bucket: at most `rate` requests/sec, small burst allowance."""
    def __init__(self, rate=4.0, burst=4):
        self.rate, self.burst = rate, burst
        self.tokens, self.last = float(burst), time.monotonic()
        self.lock = threading.Lock()
        self.penalty_until = 0.0

    def penalize(self, seconds):
        with self.lock:
            self.penalty_until = max(self.penalty_until, time.monotonic() + seconds)

    def acquire(self):
        while True:
            with self.lock:
                now = time.monotonic()
                if now < self.penalty_until:
                    wait = self.penalty_until - now
                else:
                    self.tokens = min(self.burst, self.tokens + (now - self.last) * self.rate)
                    self.last = now
                    if self.tokens >= 1.0:
                        self.tokens -= 1.0
                        return
                    wait = (1.0 - self.tokens) / self.rate
            time.sleep(min(wait, 5.0))

LIMITER = RateLimiter()

# ---------------------------------------------------------------- http
def http_get(url, timeout=60, tries=7, limiter=None, accept=None):
    """GET with backoff. Returns (status, headers, body_bytes, final_url)."""
    lim = limiter or LIMITER
    last = None
    for attempt in range(tries):
        lim.acquire()
        req = urllib.request.Request(url, headers={
            "User-Agent": UA,
            "Accept": accept or "*/*",
            "Accept-Encoding": "identity",
        })
        try:
            with urllib.request.urlopen(req, timeout=timeout) as r:
                return r.status, dict(r.headers), r.read(), r.geturl()
        except urllib.error.HTTPError as e:
            body = b""
            try: body = e.read()
            except Exception: pass
            if e.code in (429, 503, 502, 504, 500):
                ra = e.headers.get("Retry-After") if e.headers else None
                delay = float(ra) if (ra and ra.isdigit()) else min(90, 5 * (2 ** attempt))
                lim.penalize(delay)
                last = f"HTTP {e.code}"
                time.sleep(1)
                continue
            return e.code, dict(e.headers or {}), body, url
        except Exception as e:
            # archive.org sheds connections in short bursts, so a refusal is
            # usually over within seconds. Retry briskly instead of sleeping
            # straight through the recovery window.
            last = f"{type(e).__name__}: {e}"
            time.sleep(min(20, 1.0 * (2 ** attempt)))
    return 0, {}, b"", f"__FAILED__ {last}"

class CdxError(RuntimeError):
    pass

def cdx(params, timeout=300, tries=6):
    """Query the CDX index. Returns rows as dicts.

    Raises CdxError on transport failure, so a dead query can never be
    mistaken for 'this site has no captures'.
    """
    p = dict(params); p.setdefault("output", "json")
    url = CDX + "?" + urllib.parse.urlencode(p)
    st, _, body, final = http_get(url, timeout=timeout, tries=tries)
    if st != 200:
        raise CdxError(f"CDX {st} for {p.get('url')} ({final[:120]})")
    if not body.strip():
        return []
    try:
        rows = json.loads(body.decode("utf-8", "replace"))
    except Exception:
        return []
    if rows and isinstance(rows[0], list) and rows[0] and rows[0][0] in ("urlkey", "original", "timestamp"):
        hdr, rows = rows[0], rows[1:]
        return [dict(zip(hdr, r)) for r in rows]
    return rows

# ---------------------------------------------------------------- path mapping
_SAFE = re.compile(r"[^A-Za-z0-9._\-]")

def local_path(url):
    """Map an archived URL to a stable, filesystem-safe relative path."""
    s = urllib.parse.urlsplit(url)
    host = (s.netloc or "unknown").lower()
    if host.endswith(":80"): host = host[:-3]
    if host.startswith("www."): host_dir = host
    else: host_dir = host
    segs = [seg for seg in s.path.split("/") if seg]
    if not segs or s.path.endswith("/"):
        segs.append("index.html")
    clean = []
    for seg in segs:
        seg = urllib.parse.unquote(seg)
        seg = _SAFE.sub("_", seg)[:110] or "_"
        clean.append(seg)
    if s.query:
        qh = hashlib.sha1(s.query.encode()).hexdigest()[:8]
        qs = _SAFE.sub("_", urllib.parse.unquote(s.query))[:50]
        base = clean[-1]
        stem, dot, ext = base.rpartition(".")
        if dot and len(ext) <= 5:
            clean[-1] = f"{stem}__q_{qs}_{qh}.{ext}"
        else:
            clean[-1] = f"{base}__q_{qs}_{qh}"
    # guard: a bare extensionless leaf that is really a page
    return os.path.join(host_dir, *clean)

def norm_url(url):
    """Canonical form used as the primary key (drops :80, lowercases host)."""
    s = urllib.parse.urlsplit(url)
    host = s.netloc.lower()
    if host.endswith(":80"): host = host[:-3]
    return urllib.parse.urlunsplit(("http", host, s.path or "/", s.query, ""))

def host_of(url):
    h = urllib.parse.urlsplit(url).netloc.lower()
    return h[:-3] if h.endswith(":80") else h

# ---------------------------------------------------------------- database
SCHEMA = """
CREATE TABLE IF NOT EXISTS items (
  url       TEXT PRIMARY KEY,
  host      TEXT NOT NULL,
  ts        TEXT,            -- chosen wayback timestamp
  ts_alt    TEXT,            -- fallback timestamp (other era)
  mime      TEXT,
  digest    TEXT,            -- CDX content digest
  length    INTEGER,
  era       TEXT,            -- 'heyday' | 'late'
  seed      TEXT,
  path      TEXT,            -- local relative path once fetched
  status    INTEGER,         -- http status of our fetch (200 ok)
  state     TEXT DEFAULT 'pending',  -- pending|ok|dup|fail|skip
  bytes     INTEGER,
  sha256    TEXT,
  ctype     TEXT,
  note      TEXT,
  fetched_at TEXT
);
CREATE INDEX IF NOT EXISTS i_items_state ON items(state);
CREATE INDEX IF NOT EXISTS i_items_host  ON items(host);
CREATE INDEX IF NOT EXISTS i_items_era   ON items(era);
CREATE TABLE IF NOT EXISTS digests (
  digest TEXT PRIMARY KEY, url TEXT, path TEXT
);
CREATE TABLE IF NOT EXISTS meta (k TEXT PRIMARY KEY, v TEXT);
"""

def db_open(path):
    conn = sqlite3.connect(path, timeout=120, check_same_thread=False)
    conn.execute("PRAGMA journal_mode=WAL")
    conn.execute("PRAGMA synchronous=NORMAL")
    conn.executescript(SCHEMA)
    conn.commit()
    return conn
