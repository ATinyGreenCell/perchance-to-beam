/* ===========================================================================
   The archive: browsing, searching and viewing a mirrored web that no longer
   exists. Everything here is static JSON served from the repository, so it
   works on GitHub Pages with no backend -- a query loads only the index
   shards for the words you actually typed.
   =========================================================================== */
const DATA = '../data/';
export const esc = s => String(s == null ? '' : s).replace(/[&<>"']/g, c =>
  ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const qs = k => new URLSearchParams(location.search).get(k);

const cache = new Map();
async function getJSON(path) {
  if (cache.has(path)) return cache.get(path);
  const p = fetch(DATA + path).then(r => (r.ok ? r.json() : null)).catch(() => null);
  cache.set(path, p);
  return p;
}
const hostFile = h => h.toLowerCase().replace(/[^a-z0-9.-]/g, '_');
export const fmtBytes = n =>
  n > 1e9 ? (n / 1e9).toFixed(1) + ' GB' : n > 1e6 ? (n / 1e6).toFixed(1) + ' MB'
  : n > 1e3 ? (n / 1e3).toFixed(0) + ' kB' : (n || 0) + ' B';
export const fmtTs = ts => (ts && ts.length >= 8)
  ? `${ts.slice(0, 4)}-${ts.slice(4, 6)}-${ts.slice(6, 8)}` : '';

/* ------------------------------------------------------------------ search */
const STOPISH = new Set(['the','a','an','and','or','of','to','in','is','it','for','on','with']);
function queryTerms(q) {
  return (q.toLowerCase().match(/[a-z0-9][a-z0-9+#._-]{0,23}/g) || [])
    .map(w => w.replace(/^[._-]+|[._-]+$/g, ''))
    .filter(w => w.length >= 2 && !STOPISH.has(w));
}
const shardFor = t => {
  const a = /[a-z0-9]/.test(t[0]) ? t[0] : '0';
  const b = t.length > 1 ? (/[a-z0-9]/.test(t[1]) ? t[1] : '_') : '_';
  return a + b;
};

export async function search(q, limit = 80) {
  const meta = await getJSON('search/meta.json');
  if (!meta) return { hits: [], meta: null, terms: [] };
  const terms = queryTerms(q);
  if (!terms.length) return { hits: [], meta, terms };
  const phrase = /"/.test(q) ? (q.match(/"([^"]+)"/) || [])[1] : null;

  // BM25. The length normalisation is the part that matters here: this corpus
  // contains a handful of enormous single-page documents that otherwise win
  // every query simply by containing everything.
  const lens = (await getJSON('search/lens.json')) || [];
  const avgdl = meta.avgdl || 1200;
  const K1 = 1.2, B = 0.75;
  const scores = new Map();
  const matchedTermsPerDoc = new Map();
  for (const t of terms) {
    const shard = await getJSON(`search/idx/${shardFor(t)}.json`);
    if (!shard) continue;
    // exact term, plus simple prefix expansion so "neuron" finds "neurons"
    const keys = shard[t] ? [t] : Object.keys(shard).filter(k => k.startsWith(t)).slice(0, 12);
    for (const k of keys) {
      // The index stores each term's document frequency rather than its idf,
      // so that adding pages doesn't change every entry in it.
      const [df, flat] = shard[k];
      const idf = Math.log(1 + meta.ndocs / Math.max(df, 1));
      const weight = idf * (k === t ? 1 : 0.6);
      for (let i = 0; i < flat.length; i += 2) {
        const did = flat[i], tf = flat[i + 1];
        const dl = lens[did] || avgdl;
        const norm = tf * (K1 + 1) / (tf + K1 * (1 - B + B * dl / avgdl));
        scores.set(did, (scores.get(did) || 0) + weight * norm);
        if (!matchedTermsPerDoc.has(did)) matchedTermsPerDoc.set(did, new Set());
        matchedTermsPerDoc.get(did).add(t);
      }
    }
  }
  // documents matching more of the query rank higher
  for (const [did, s] of scores) {
    const got = matchedTermsPerDoc.get(did).size;
    scores.set(did, s * (1 + 0.65 * (got - 1)));
  }
  const ranked = [...scores.entries()].sort((a, b) => b[1] - a[1]).slice(0, limit * 3);
  const need = new Set(ranked.map(([d]) => Math.floor(d / meta.chunk)));
  const chunks = {};
  for (const c of need) chunks[c] = await getJSON(`search/docs-${c}.json`);
  const hits = [];
  for (const [did, score] of ranked) {
    const chunk = chunks[Math.floor(did / meta.chunk)];
    if (!chunk) continue;
    const row = chunk.find(r => r[0] === did);
    if (!row) continue;
    if (phrase && !(row[2] + ' ' + row[6]).toLowerCase().includes(phrase.toLowerCase())) continue;
    // A page titled with every word of the query is almost always the one
    // being looked for, however long it is -- BM25's length penalty would
    // otherwise bury a 6,000-word article under its own glossary entry.
    const title = row[2].toLowerCase();
    const titled = terms.every(t => title.includes(t)) ? 1.8 : 1;
    hits.push({ id: did, url: row[1], title: row[2], host: row[3], ts: row[4], words: row[5], snippet: row[6],
                score: score * titled });
  }
  hits.sort((a, b) => b.score - a.score);
  return { hits: hits.slice(0, limit), meta, terms };
}

export function highlight(text, terms) {
  let out = esc(text);
  for (const t of terms) {
    if (t.length < 2) continue;
    out = out.replace(new RegExp(`(${t.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'ig'), '<mark>$1</mark>');
  }
  return out;
}

/* ------------------------------------------------------------- host listing */
export async function hostsIndex() { return getJSON('archive/hosts.json'); }
export async function hostItems(host) { return getJSON(`archive/h/${hostFile(host)}.json`); }
/** How many of the mirrored files this site carries, and the whole mirror's size. */
export async function copiesInfo() { return getJSON('archive/copies.json'); }

/* ------------------------------------------------------------------ viewer */
/** Resolve a URL recorded in an archived page against its original address. */
function resolveOriginal(href, baseUrl) {
  try { return new URL(href, baseUrl).href; } catch { return null; }
}

const normalise = u => {
  try {
    const s = new URL(u);
    let h = s.host.toLowerCase();
    if (h.endsWith(':80')) h = h.slice(0, -3);
    return `http://${h}${s.pathname || '/'}${s.search || ''}`;
  } catch { return u; }
};

/* Solarbotics' server ran Windows, which ignores the case of letters in an
   address, and its pages link to files under any spelling: /BIOBugs/ and
   /biobugs/, /PDF/ and /pdf/ were one folder there. The Wayback Machine
   captured each file under one spelling, so where an exact address misses
   on those sites, it is tried again ignoring case. Elsewhere case mattered
   (on the BEAM wiki, /wiki/skins/ held the stylesheets and /wiki/Skins/ was
   a page), and a miss stays a miss. */
const CASELESS = /(^|\.)solarbotics\.net$/i;
const caseless = n => { try { return CASELESS.test(new URL(n).hostname); } catch { return false; } };
/** The one of several captures differing only in case to use: ours, if any. */
const better = (had, it) => (!had || (!had.s && it.s) ? it : had);

/** Load the index for every host an archived page refers to, so links can be
 *  resolved to local copies where we have them. */
async function indexFor(urls) {
  const hosts = new Set();
  for (const u of urls) { try { hosts.add(new URL(u).host.toLowerCase().replace(/:80$/, '')); } catch {} }
  const exact = new Map(), folded = new Map();
  for (const h of hosts) {
    const data = await hostItems(h);
    if (!data) continue;
    for (const it of data.items) {
      const n = normalise(it.u);
      exact.set(n, it);
      if (CASELESS.test(h)) folded.set(n.toLowerCase(), better(folded.get(n.toLowerCase()), it));
    }
  }
  return { get: n => exact.get(n) || (caseless(n) ? folded.get(n.toLowerCase()) : undefined) };
}

const WAYBACK = (ts, url) => `https://web.archive.org/web/${ts || '2004'}/${url}`;
/** The original bytes of a capture, without the Wayback Machine's frame. */
export const waybackFile = (ts, url) => `https://web.archive.org/web/${ts || '2004'}id_/${url}`;
/** A capture made to sit in an iframe (Wayback's if_ mode). */
export const waybackFramed = (ts, url) => `https://web.archive.org/web/${ts || '2004'}if_/${url}`;

/* ----------------------------------------------------- what is served here */
// The site serves copies of the mirrored files, with each email address
// shortened to the name before the @ (tools/build_copies.py). archive/pub
// holds the part GitHub Pages carries, and a host's listing marks each of
// those files with s. archive/local holds the rest, too big for Pages. A
// full copy of the site has both: run by tools/serve.py on your own
// computer, or unpacked from the download. It says so with
// archive/local/full.json.
let full;   // undefined until loadCopies() has looked
export async function loadCopies() {
  if (full === undefined) {
    full = await fetch('local/full.json').then(r => r.ok).catch(() => false);
  }
  return full;
}
/** After loadCopies(): does this copy of the site serve this listed file? */
export const served = it => !!it && (!!it.s || full === true);
/** Where it does, relative to archive/. */
export const fileUrl = it => (it.s ? 'pub/' : 'local/') + it.p;

/* ---------------------------------------------------------- modern copies */
// A few recordings are in formats no browser plays any more. For those,
// tools/build_access.py made a copy that does, kept beside the originals; a
// listing marks each original with a, the copy's path relative to archive/.
// The viewer plays the copy and links the originals.
export async function accessCopies() { return getJSON('archive/access.json'); }

/** Other addresses a page may link a recording by, which the mirror has no
 *  capture of (Solarbotics' front page linked the lecture from its FTP
 *  folder): address -> the original the copy was made from. */
async function alsoKnownAs() {
  const data = await accessCopies(), map = new Map();
  for (const c of (data && data.copies) || [])
    for (const u of c.also || []) map.set(normalise(u).toLowerCase(), c.source);
  return map;
}

/** The modern copy that stands in for a listed recording, and its originals. */
export async function modernCopy(it) {
  if (!it || !it.a) return null;
  const data = await accessCopies();
  const copy = data && data.copies.find(c => c.file === it.a);
  if (!copy) return null;
  const originals = [];
  for (const u of copy.stands_for) {
    const o = await lookup(u);
    if (o) originals.push(o);
  }
  return { copy, originals };
}

const KINDS = { 'video/quicktime': 'QuickTime video', 'video/x-ms-wmv': 'Windows Media video',
                'audio/x-ms-wma': 'Windows Media, sound only' };
/** The player for a modern copy (after loadCopies()), saying what it is. */
export function playerHtml({ copy, originals }) {
  const links = originals.map(o => {
    const ext = ((o.u.match(/\.([a-z0-9]{2,4})$/i) || [])[1] || '').toUpperCase();
    const href = served(o) ? fileUrl(o) : waybackFile(o.t, o.u);
    return `<li><a href="${esc(href)}"${served(o) ? ' download' : ' target="_blank" rel="noopener"'}>` +
      `${esc(KINDS[o.c] || o.c)}${ext ? ' (' + ext + ')' : ''}</a>` +
      `<span>${fmtBytes(o.b)}, captured ${fmtTs(o.t)}</span></li>`;
  }).join('');
  return `<figure class="player">
  <video controls preload="metadata" src="${esc(copy.file)}"></video>
  <figcaption>
    <p>${esc(copy.about)}</p>
    <p><b>This is a modern copy</b>, made on ${esc(copy.made)} so that it plays in a browser.
       ${esc(copy.how)} Nothing else is changed.</p>
    <p>The originals, exactly as captured. No browser plays them now, but VLC does:</p>
    <ul>${links}</ul>
  </figcaption>
</figure>`;
}

/** Rewrite an archived document so it can be read in place.
 *  Anything we hold locally points at our copy; anything we do not points at
 *  the Wayback Machine, so a dead link still goes somewhere useful. */
export async function prepareDocument(rawText, originalUrl, selfPath) {
  const doc = new DOMParser().parseFromString(rawText, 'text/html');
  doc.querySelectorAll('script').forEach(s => s.remove());
  const attrs = [['a', 'href'], ['img', 'src'], ['link', 'href'], ['frame', 'src'],
                 ['iframe', 'src'], ['area', 'href'], ['input', 'src'], ['embed', 'src']];
  const found = [];
  for (const [tag, attr] of attrs) {
    for (const node of doc.querySelectorAll(`${tag}[${attr}]`)) {
      const v = node.getAttribute(attr);
      if (!v || /^(#|mailto:|javascript:|data:|tel:)/i.test(v)) continue;
      const abs = resolveOriginal(v, originalUrl);
      if (abs) { found.push(abs); node.dataset.beamAbs = abs; }
    }
  }
  const idx = await indexFor(found);
  const aka = await alsoKnownAs();
  await loadCopies();
  let local = 0, remote = 0;
  for (const [tag, attr] of attrs) {
    for (const node of doc.querySelectorAll(`${tag}[${attr}]`)) {
      const abs = node.dataset.beamAbs;
      if (!abs) continue;
      delete node.dataset.beamAbs;
      const n = normalise(abs);
      const hit = idx.get(n);
      const isPage = tag === 'a' || tag === 'area' || tag === 'frame' || tag === 'iframe';
      const isLink = tag === 'a' || tag === 'area';
      const recording = isLink && ((hit && hit.a) ? hit.u : aka.get(n.toLowerCase()));
      if (recording) {
        // one no browser plays: open the player for its modern copy
        local++;
        node.setAttribute(attr, `view.html?u=${encodeURIComponent(recording)}`);
        node.setAttribute('target', '_top');
      } else if (hit && served(hit)) {
        local++;
        node.setAttribute(attr, isPage && /html|^$/.test(hit.c)
          ? `view.html?u=${encodeURIComponent(hit.u)}`
          : fileUrl(hit));
        if (isPage) node.setAttribute('target', '_top');
      } else {
        remote++;
        node.setAttribute(attr, WAYBACK(null, abs));
        if (isPage) { node.setAttribute('target', '_blank'); node.setAttribute('rel', 'noopener'); }
      }
    }
  }
  const style = doc.createElement('style');
  style.textContent = `html{background:#fff;color:#111}
    a[target="_blank"]{text-decoration:underline dotted}
    body{margin:12px}`;
  (doc.head || doc.documentElement).appendChild(style);
  return { html: '<!doctype html>\n' + doc.documentElement.outerHTML, local, remote };
}

export async function lookup(url) {
  const n = normalise(url);
  let h;
  try { h = new URL(n).host; } catch { return null; }
  const data = await hostItems(h);
  if (!data) return null;
  const hit = data.items.find(it => normalise(it.u) === n);
  if (hit || !caseless(n)) return hit || null;
  return data.items.filter(it => normalise(it.u).toLowerCase() === n.toLowerCase()).reduce(better, null);
}
