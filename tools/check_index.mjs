// Check a freshly built archive index before it is published: every file it
// names is there and parses, it hasn't shrunk since the last commit, and the
// search page's own code finds things in it. Exits non-zero, saying why, if
// not. Needs only node -- no browser, no packages.
//
//   node tools/check_index.mjs [query ...]
import fs from 'fs';
import path from 'path';
import { execFileSync } from 'child_process';
import { fileURLToPath } from 'url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const read = p => JSON.parse(fs.readFileSync(path.join(ROOT, 'data', p), 'utf8'));
const fail = msg => { console.error(`index check failed: ${msg}`); process.exit(1); };

let meta;
try {
  meta = read('search/meta.json');
  for (const s of meta.shards) read(`search/idx/${s}.json`);
  for (let c = 0; c < meta.chunks; c++) read(`search/docs-${c}.json`);
  read('search/lens.json');
  for (const h of read('archive/hosts.json').hosts) read(`archive/h/${h.file}.json`);
  read('archive/published.json');
} catch (e) { fail(e.message); }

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
