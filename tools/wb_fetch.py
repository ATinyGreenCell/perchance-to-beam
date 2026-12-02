#!/usr/bin/env python3
"""Fetch the enumerated Wayback captures into a faithful local mirror.

* Uses the ``id_`` modifier so we store the ORIGINAL archived bytes --
  no Wayback toolbar, no rewritten links. Provenance lives in the database.
* Global content-digest dedupe. This is what collapses the ``*.solarbotics.net``
  wildcard mirroring (dozens of subdomains that served identical pages) into
  one copy, while keeping every URL resolvable.
* One token-bucket limiter shared by all workers; 429/503 penalises everybody.
* Fully resumable: re-running only picks up 'pending' and 'fail' rows.
"""
import argparse, hashlib, os, re, sqlite3, sys, threading, time, queue
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
import wb_lib as W

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
RAW = os.path.join(ROOT, "archive", "raw")

# Hosts whose content is the heart of the compendium -- fetched first.
# The canon first. archive.org allows roughly two concurrent connections per
# IP, which holds the mirror to about a third of an item a second, so ORDER is
# the only lever that matters: whatever is at the front of this list is what
# exists if the crawl is interrupted.
#
# An entry is a host, or a URL prefix for one site on a shared host (GeoCities
# hosted thousands of people; only one of them is Wilf).
#
# Wilf Rigter's own sites and the BEAM mailing lists come first and whole,
# pictures and all. His articles are drawn as much as written (the Nv neuron
# diagrams that Nervous Neurons explains are GIFs), and the lists' file areas
# held members' schematics. So does his lecture at the 2001 Western Canadian
# Robot Games, on video and in sound. Everywhere else, words come before
# pictures.
WHOLE = """
wilf.solarbotics.net
http://www.geocities.com/wilf_nv/ http://geocities.com/wilf_nv/
http://downloads.solarbotics.net/Videos/wcrg2001_lecture_WilfRigter.
http://downloads.solarbotics.net/videos/wcrg2001_lecture_WilfRigter.
groups.yahoo.com egroups.com www.egroups.com
""".split()
PRIORITY = WHOLE + """
bftgu.solarbotics.net encyclobeamia.solarbotics.net
faq.solarbotics.net microcore.solarbotics.net library.solarbotics.net
beam-online.com www.beam-online.com beam-wiki.org www.beam-wiki.org
tnewton.solarbotics.net solorb.com www.solorb.com
bestiary.solarbotics.net beam-online.solarbotics.net wiki.solarbotics.net
chat.solarbotics.net sbdev.solarbotics.net beamlinks.solarbotics.net
solarbotics.net www.solarbotics.net downloads.solarbotics.net
""".split()
PRIO = {h: i for i, h in enumerate(PRIORITY) if not h.startswith("http")}
PRIO_URL = [(p, i) for i, p in enumerate(PRIORITY) if p.startswith("http")]

def priority(url, host):
    """Place in PRIORITY by URL prefix, then by host; unlisted hosts last."""
    for p, i in PRIO_URL:
        if url.startswith(p):
            return i
    return PRIO.get(host, len(PRIORITY))

def fetch_order(r):
    """Queue order for an items row (url, host, ts, ts_alt, mime, digest, era)."""
    p = priority(r[0], r[1])
    return (p >= len(WHOLE), mime_rank(r[4]), p, 0 if r[6] == "heyday" else 1, r[0])

def mime_rank(mime, ctype=None):
    """Words before pictures. A half-finished mirror of the prose is a
    readable archive; a half-finished mirror of the GIFs is not."""
    m = (mime or "").lower()
    if "html" in m or "text" in m or "pdf" in m or "xml" in m:
        return 0
    if m.startswith("image/"):
        return 1
    return 2

# Wayback's own error/placeholder pages served with HTTP 200
STUB_SIGS = [
    b"Got an HTTP 30", b"Got an HTTP 40", b"Got an HTTP 50",
    b"The Wayback Machine has not archived that URL",
    b"Hrm.</h2>", b"wayback-error", b"This content is not available",
    b"Blocked Site Error", b"robots.txt",
]

def looks_stub(body, ctype):
    if not body: return "empty"
    if len(body) < 1400 and (b"html" in (ctype or "").encode() or body.lstrip()[:15].lower().startswith(b"<!doctype") or body.lstrip()[:6].lower().startswith(b"<html")):
        low = body
        for sig in STUB_SIGS:
            if sig in low:
                return "wayback-stub"
    return None

class Health:
    """Circuit breaker. web.archive.org has outages; when the transport starts
    refusing connections we must park the whole crawl instead of burning
    through the queue marking everything 'fail'."""
    def __init__(self, threshold=14, pause=75):
        self.lock = threading.Lock()
        self.consecutive = 0
        self.threshold = threshold
        self.pause = pause
        self.resume_at = 0.0
        self.pauses = 0

    def ok(self):
        with self.lock:
            self.consecutive = 0

    def transport_error(self):
        with self.lock:
            self.consecutive += 1
            if self.consecutive >= self.threshold and time.time() >= self.resume_at:
                self.resume_at = time.time() + self.pause
                self.pauses += 1
                print(f"  !! {self.consecutive} transport failures in a row -- "
                      f"parking the crawl for {self.pause}s (pause #{self.pauses})", flush=True)

    def gate(self):
        """Block until the archive looks reachable again."""
        while True:
            with self.lock:
                wait = self.resume_at - time.time()
            if wait <= 0:
                return
            time.sleep(min(wait, 10))


class Fetcher:
    def __init__(self, db, workers, rate, limit, hosts, era, retry_fail):
        self.health = Health()
        self._last_commit = 0.0
        self.conn = W.db_open(db)
        self.dblock = threading.Lock()
        self.workers = workers
        W.LIMITER.rate = rate
        W.LIMITER.burst = max(2, int(rate))
        self.counts = dict(ok=0, dup=0, fail=0, stub=0, skip=0, bytes=0)
        self.t0 = time.time()
        self.q = queue.Queue()
        states = "('pending','fail','netfail')" if retry_fail else "('pending','netfail')"
        sql = f"SELECT url,host,ts,ts_alt,mime,digest,era FROM items WHERE state IN {states}"
        args = []
        if hosts:
            sql += " AND host IN (" + ",".join("?" * len(hosts)) + ")"; args += hosts
        if era:
            sql += " AND era=?"; args.append(era)
        rows = self.conn.execute(sql, args).fetchall()
        rows.sort(key=fetch_order)
        if limit: rows = rows[:limit]
        self.total = len(rows)
        for r in rows: self.q.put(r)
        print(f"queued {self.total} items; workers={workers} rate={rate}/s", flush=True)

    def mark(self, url, **kw):
        cols = ",".join(f"{k}=?" for k in kw)
        with self.dblock:
            self.conn.execute(f"UPDATE items SET {cols} WHERE url=?", (*kw.values(), url))
            # Commit on a timer: without this the whole crawl is one giant
            # transaction -- invisible to other readers and lost on a crash.
            now = time.time()
            if now - self._last_commit > 4.0:
                self.conn.commit()
                self._last_commit = now

    def seen_digest(self, digest):
        if not digest: return None
        with self.dblock:
            r = self.conn.execute("SELECT path FROM digests WHERE digest=?", (digest,)).fetchone()
        return r[0] if r else None

    def claim_digest(self, digest, url, path):
        if not digest: return True
        with self.dblock:
            try:
                self.conn.execute("INSERT INTO digests(digest,url,path) VALUES(?,?,?)", (digest, url, path))
                return True
            except sqlite3.IntegrityError:
                return False

    def save(self, relpath, body):
        dest = os.path.join(RAW, relpath)
        try:
            os.makedirs(os.path.dirname(dest), exist_ok=True)
        except (NotADirectoryError, FileExistsError, OSError):
            h = hashlib.sha1(relpath.encode()).hexdigest()[:10]
            relpath = os.path.join("_collide", h + "_" + os.path.basename(relpath))
            dest = os.path.join(RAW, relpath)
            os.makedirs(os.path.dirname(dest), exist_ok=True)
        tmp = dest + ".part"
        try:
            with open(tmp, "wb") as f: f.write(body)
            os.replace(tmp, dest)
        except (IsADirectoryError, NotADirectoryError, OSError):
            h = hashlib.sha1(relpath.encode()).hexdigest()[:10]
            relpath = os.path.join("_collide", h + "_" + os.path.basename(relpath))
            dest = os.path.join(RAW, relpath)
            os.makedirs(os.path.dirname(dest), exist_ok=True)
            with open(dest, "wb") as f: f.write(body)
        return relpath

    def work(self):
        while True:
            try: url, host, ts, ts_alt, mime, digest, era = self.q.get_nowait()
            except queue.Empty: return
            self.health.gate()
            try: self.one(url, host, ts, ts_alt, mime, digest)
            except Exception as e:
                self.mark(url, state="fail", note=f"{type(e).__name__}: {e}"[:300])
                self.counts["fail"] += 1
            finally:
                self.q.task_done()
                n = sum(v for k, v in self.counts.items() if k != "bytes")
                if n and n % 100 == 0:
                    el = time.time() - self.t0
                    print(f"  [{n}/{self.total}] ok={self.counts['ok']} dup={self.counts['dup']} "
                          f"stub={self.counts['stub']} fail={self.counts['fail']} "
                          f"{self.counts['bytes']/1e6:.0f}MB  {n/max(el,1):.1f}/s  {el/60:.0f}min",
                          flush=True)

    def one(self, url, host, ts, ts_alt, mime, digest):
        existing = self.seen_digest(digest)
        if existing:
            self.mark(url, state="dup", path=existing, status=200, fetched_at=time.strftime("%Y-%m-%dT%H:%M:%S"))
            self.counts["dup"] += 1
            return
        relpath = W.local_path(url)
        attempts = [t for t in (ts, ts_alt, "2004") if t]
        last = ""
        transport = 0
        for i, t in enumerate(attempts):
            wb = f"{W.WB}{t}id_/{url}"
            st, hdr, body, final = W.http_get(wb, timeout=90, tries=5)
            if st == 0:
                transport += 1
                self.health.transport_error()
                self.health.gate()
            ctype = (hdr.get("Content-Type") or "").split(";")[0].strip()
            if st:
                self.health.ok()
            if st == 200:
                bad = looks_stub(body, ctype)
                if bad and i < len(attempts) - 1:
                    last = bad; continue
                if bad:
                    self.mark(url, state="stub", status=st, note=bad, ctype=ctype, bytes=len(body),
                              fetched_at=time.strftime("%Y-%m-%dT%H:%M:%S"))
                    self.counts["stub"] += 1
                    return
                if not self.claim_digest(digest, url, relpath):
                    p = self.seen_digest(digest)
                    self.mark(url, state="dup", path=p, status=200)
                    self.counts["dup"] += 1
                    return
                relpath = self.save(relpath, body)
                with self.dblock:
                    self.conn.execute("UPDATE digests SET path=? WHERE digest=?", (relpath, digest))
                self.mark(url, state="ok", status=200, path=relpath, bytes=len(body),
                          sha256=hashlib.sha256(body).hexdigest(), ctype=ctype, ts=t,
                          fetched_at=time.strftime("%Y-%m-%dT%H:%M:%S"))
                self.counts["ok"] += 1
                self.counts["bytes"] += len(body)
                return
            last = f"HTTP {st}" if st else final[:120]
        # A transport failure is the archive's problem, not this URL's: keep it
        # retryable so a plain re-run picks it up once the archive is back.
        state = "netfail" if transport == len(attempts) else "fail"
        self.mark(url, state=state, note=last[:300], fetched_at=time.strftime("%Y-%m-%dT%H:%M:%S"))
        self.counts["fail"] += 1

    def run(self):
        ths = [threading.Thread(target=self.work, daemon=True) for _ in range(self.workers)]
        for t in ths: t.start()
        for t in ths: t.join()
        with self.dblock: self.conn.commit()
        el = time.time() - self.t0
        print(f"\nDONE ok={self.counts['ok']} dup={self.counts['dup']} stub={self.counts['stub']} "
              f"fail={self.counts['fail']} {self.counts['bytes']/1e6:.1f}MB in {el/60:.1f}min", flush=True)

if __name__ == "__main__":
    ap = argparse.ArgumentParser()
    ap.add_argument("--db", default=os.path.join(ROOT, "data", "archive.db"))
    # Measured against web.archive.org: 1 connection succeeds 100% of the
    # time, 2 gives the best throughput, and 3 or more is refused outright.
    # Sustained over hours, 2 workers average ~0.35 items/s (the rate cap
    # below is a burst limit, not the bottleneck). Do not raise these
    # without re-measuring.
    ap.add_argument("--workers", type=int, default=2)
    ap.add_argument("--rate", type=float, default=2.5)
    ap.add_argument("--limit", type=int, default=0)
    ap.add_argument("--host", action="append", default=[])
    ap.add_argument("--era", default=None)
    ap.add_argument("--retry-fail", action="store_true")
    a = ap.parse_args()
    os.makedirs(RAW, exist_ok=True)
    Fetcher(a.db, a.workers, a.rate, a.limit, a.host, a.era, a.retry_fail).run()
