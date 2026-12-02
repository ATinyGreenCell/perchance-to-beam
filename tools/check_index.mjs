// Check a freshly built archive index before it is published: every file it
// names is there and parses, it hasn't shrunk since the last commit, the
// search page's own code finds things in it, no email address is left whole
// in it, every file the listings say the public site carries is in
// archive/pub, every modern copy they name is in archive/access, and the
// site still fits GitHub Pages. Exits non-zero, saying
// why, if not. Needs only node -- no browser, no packages.
//
//   node tools/check_index.mjs [query ...]
import fs from 'fs';
import path from 'path';
import { execFileSync } from 'child_process';
import { fileURLToPath } from 'url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const read = p => JSON.parse(fs.readFileSync(path.join(ROOT, 'data', p), 'utf8'));
const fail = msg => { console.error(`index check failed: ${msg}`); process.exit(1); };

let meta, copies, modern = { copies: [] };
const docs = [], listings = [];
try {
  meta = read('search/meta.json');
  for (const s of meta.shards) read(`search/idx/${s}.json`);
  for (let c = 0; c < meta.chunks; c++) docs.push(...read(`search/docs-${c}.json`));
  read('search/lens.json');
  for (const h of read('archive/hosts.json').hosts) listings.push(read(`archive/h/${h.file}.json`));
  copies = read('archive/copies.json');
  if (fs.existsSync(path.join(ROOT, 'data', 'archive', 'access.json'))) modern = read('archive/access.json');
} catch (e) { fail(e.message); }

// No address left whole in what the index publishes (tools/unmail.py
// shortens them; the lists' own addresses belong to no one).
const ADDR = /[A-Za-z0-9._%+-]+[ \u00a0]?@[ \u00a0]?((?:[A-Za-z0-9-]+\.)+[A-Za-z]{2,})/g;
const KEEP = /(^|\.)(yahoogroups|egroups|onelist)\.com$/i;
// A file name such as GeoCities' banner M@MotorCity-Track3356.jpg isn't an
// address: the same file extensions tools/unmail.py leaves alone.
const FILE = /\.(png|gif|jpe?g|jpe|bmp|tiff?|ico|pcx|s?html?|php|aspx?|jsp|cgi|css|js|txt|pdf|zip|t?gz|exe|doc|wav|mid|mp3|mov|avi|mpe?g|swf)$/i;
const whole = s => [...String(s || '').matchAll(ADDR)].filter(m => !KEEP.test(m[1]) && !FILE.test(m[1]));
for (const r of docs) {
  const m = whole(r[2]).concat(whole(r[6]), whole(r[1]));
  if (m.length) fail(`page ${r[0]} shows an email address in full (…@${m[0][1]})`);
}
for (const l of listings) for (const it of l.items) {
  if (whole(it.n).length || whole(it.u).length) fail(`${l.host} lists an email address in full`);
}

// Every file the listings say the public site carries is in archive/pub.
const PUB = path.join(ROOT, 'archive', 'pub');
let flagged = 0;
for (const l of listings) for (const it of l.items) {
  if (!it.s) continue;
  flagged++;
  if (!fs.existsSync(path.join(PUB, it.p))) fail(`${it.p} is marked as on the public site, but isn't in archive/pub`);
}

// Every modern copy a listing names (tools/build_access.py) is there, whole.
const ACCESS = path.join(ROOT, 'archive', 'access');
const named = new Map(modern.copies.map(c => [c.file, c]));
for (const c of modern.copies) {
  let size = -1;
  try { size = fs.statSync(path.join(ROOT, 'archive', c.file)).size; } catch {}
  if (size !== c.bytes) fail(`the modern copy archive/${c.file} is missing or not the size access.json says`);
}
let playable = 0;
for (const l of listings) for (const it of l.items) {
  if (!it.a) continue;
  playable++;
  if (!named.has(it.a)) fail(`${it.u} is marked as having a modern copy, ${it.a}, that access.json doesn't list`);
}

// archive/pub can only lose a file when one moves to the download, a few at
// a time: a copy that has lost most of its files would unpublish them.
const git = (...a) => execFileSync('git', ['-C', ROOT, ...a], { encoding: 'utf8', maxBuffer: 1 << 28 });
const pubFiles = fs.existsSync(PUB)
  ? fs.readdirSync(PUB, { recursive: true, withFileTypes: true }).filter(d => d.isFile()) : [];
const trackedPub = git('ls-files', '-z', '--', 'archive/pub').split('\0').filter(Boolean).length;
if (pubFiles.length < 0.9 * trackedPub) fail(`archive/pub has ${pubFiles.length} files, but ${trackedPub} are committed`);

// GitHub Pages serves a site of up to 1 GB: what it would serve after this
// commit is the tracked files, with archive/pub and the index as they are now.
let site = 0;
for (const p of git('ls-files', '-z').split('\0')) {
  if (!p || p.startsWith('archive/pub/') || p.startsWith('archive/access/') || p.startsWith('data/search/')) continue;
  try { site += fs.statSync(path.join(ROOT, p)).size; } catch {}
}
for (const d of pubFiles) site += fs.statSync(path.join(d.parentPath ?? d.path, d.name)).size;
if (fs.existsSync(ACCESS))
  for (const d of fs.readdirSync(ACCESS, { withFileTypes: true }))
    if (d.isFile()) site += fs.statSync(path.join(ACCESS, d.name)).size;
for (const d of fs.readdirSync(path.join(ROOT, 'data', 'search'), { recursive: true, withFileTypes: true }))
  if (d.isFile()) site += fs.statSync(path.join(d.parentPath ?? d.path, d.name)).size;
if (site > 950e6) fail(`the public site would be ${(site / 1e6).toFixed(0)} MB, and GitHub Pages takes at most 1 GB`);

// An empty or half-built mirror database would otherwise publish an index
// with most of the archive missing from it.
let before = 0;
try {
  before = JSON.parse(execFileSync('git', ['-C', ROOT, 'show', 'HEAD:data/search/meta.json'],
    { encoding: 'utf8', stdio: ['ignore', 'pipe', 'ignore'] })).ndocs;
} catch { /* nothing committed yet */ }
if (meta.ndocs < 0.9 * before) fail(`it shrank from ${before} pages to ${meta.ndocs}`);

// The search page's code, reading the files on disk as the site would serve them.
globalThis.location = new URL('https://example.invalid/archive/search.html');
globalThis.fetch = async u => {
  try {
    const text = fs.readFileSync(path.join(ROOT, String(u).replace(/^\.\.\//, '')), 'utf8');
    return { ok: true, json: async () => JSON.parse(text) };
  } catch { return { ok: false, json: async () => null }; }
};
const { search } = await import('../archive/js/archive.js');
const queries = process.argv.length > 2 ? process.argv.slice(2)
  : ['wilf rigter', 'solar engine', 'nervous network', 'bicore'];
for (const q of queries) {
  const { hits } = await search(q, 5);
  if (!hits.length) fail(`"${q}" finds nothing`);
  console.log(`  "${q}": ${hits[0].title.slice(0, 64)}`);
}
console.log(`index ok: ${meta.ndocs.toLocaleString('en')} pages, ${meta.nterms.toLocaleString('en')} terms`);
console.log(`copies ok: the public site carries ${flagged.toLocaleString('en')} listed files ` +
  `(${pubFiles.length.toLocaleString('en')} in archive/pub) and ${modern.copies.length} modern ` +
  `cop${modern.copies.length === 1 ? 'y' : 'ies'} for ${playable} recordings; ` +
  `it comes to ${(site / 1e6).toFixed(0)} MB of GitHub Pages' 1 GB`);
