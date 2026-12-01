/* The archive client: search quality and the viewer's link rewriting.
   fetch is pointed at the filesystem so this runs with no server.      */
import { createRequire } from 'module';
import fs from 'fs';
import path from 'path';
const require = createRequire(import.meta.url);
let JSDOM;
for (const base of [(process.env.BEAM_TEST_MODULES||'').replace(/\/$/,'')+'/', '']) {
  try { JSDOM = require(base + 'jsdom').JSDOM; break; } catch {}
}
if (!JSDOM) { console.log('SKIP: jsdom not installed'); process.exit(0); }

const ROOT = path.resolve(path.dirname(new URL(import.meta.url).pathname), '../..');
let pass=0, fail=0;
const ok=(l,c,x='')=>{c?(pass++,console.log('  ok  ',l,x)):(fail++,console.log('  FAIL',l,x));};

/* fetch -> local files, relative to archive/ */
globalThis.fetch = async (u) => {
  const rel = String(u).replace(/^\.\.\//, '');
  const p = path.join(ROOT, rel);
  if (!fs.existsSync(p)) return { ok:false, status:404, json:async()=>null, text:async()=>'', arrayBuffer:async()=>new ArrayBuffer(0) };
  const buf = fs.readFileSync(p);
  return { ok:true, status:200,
    json: async () => JSON.parse(buf.toString('utf8')),
    text: async () => buf.toString('utf8'),
    arrayBuffer: async () => buf.buffer.slice(buf.byteOffset, buf.byteOffset+buf.byteLength) };
};
const dom = new JSDOM('<!doctype html><html><body></body></html>', { url:'http://localhost/archive/view.html' });
globalThis.DOMParser = dom.window.DOMParser;
globalThis.location = dom.window.location;
globalThis.performance = performance;

const A = await import('../../archive/js/archive.js');

console.log('--- the host index loaded');
{
  const h = await A.hostsIndex();
  ok('hosts.json present', !!h && h.hosts.length > 0, h ? `${h.hosts.length} hosts, ${h.catalogued.toLocaleString()} URLs catalogued` : '');
  const items = await A.hostItems(h.hosts[0].host);
  ok('a host shard loads', !!items && items.items.length>0, `${h.hosts[0].host}: ${items.items.length} files`);
}

console.log('\n--- full text search actually finds BEAM things');
const queries = [
  ['nv neuron', /nervous|neuron|nv/i],
  ['solar engine', /solar/i],
  ['microcore', /microcore|core/i],
  ['1381', /1381|trigger|solar/i],
  ['bicore walker', /bicore|walk/i],
  ['tilden patent', /tilden|patent|nervous/i],
];
for (const [q, expect] of queries) {
  const { hits, meta } = await A.search(q, 10);
  const top = hits[0];
  ok(`"${q}" returns results`, hits.length>0,
     top ? `${hits.length} hits, top: "${top.title.slice(0,54)}" (${top.host})` : `0 of ${meta?meta.ndocs:0} docs`);
  if (top) ok(`  …and the top hit looks relevant`, expect.test(top.title+' '+top.snippet),
              top.title.slice(0,60));
}

console.log('\n--- ranking: a page about the thing beats a page mentioning it');
{
  const { hits } = await A.search('nervous network', 12);
  const titles = hits.slice(0,4).map(h=>h.title);
  console.log('       ', titles.map(t=>`"${t.slice(0,44)}"`).join('\n        '));
  ok('top hits mention the subject in the title', hits.slice(0,4).some(h=>/nervous|nv/i.test(h.title)));
}

console.log('\n--- the viewer rewrites links into the mirror');
{
  // find a real mirrored page with links
  const hostsData = await A.hostsIndex();
  let found = null;
  for (const h of hostsData.hosts) {
    const d = await A.hostItems(h.host);
    const cand = d.items.find(i => /html/.test(i.c) && i.n);
    if (cand) { found = cand; break; }
  }
  ok('found a mirrored page to test', !!found, found ? found.u : '');
  if (found) {
    const raw = fs.readFileSync(path.join(ROOT,'archive','raw',found.p));
    let text; try { text = new TextDecoder('utf-8',{fatal:true}).decode(raw); }
    catch { text = new TextDecoder('windows-1252').decode(raw); }
    const res = await A.prepareDocument(text, found.u, '/archive/view.html');
    ok('document prepared', res.html.length > 100, `${res.html.length} bytes, ${res.local} local links, ${res.remote} outbound`);
    ok('scripts were stripped', !/<script/i.test(res.html));
    const localLinks = (res.html.match(/view\.html\?u=/g)||[]).length;
    const rawLinks = (res.html.match(/"raw\//g)||[]).length;
    const wbLinks = (res.html.match(/web\.archive\.org/g)||[]).length;
    console.log(`        rewritten: ${localLinks} -> viewer, ${rawLinks} -> local files, ${wbLinks} -> Wayback`);
    ok('something was rewritten', localLinks+rawLinks+wbLinks > 0);
    ok('no original absolute solarbotics links left un-rewritten',
       !/(href|src)="https?:\/\/[^"]*solarbotics\.net/i.test(res.html.replace(/web\.archive\.org[^"]*/g,'')));
  }
}

console.log('\n--- lookup resolves a URL to its mirrored file');
{
  const hostsData = await A.hostsIndex();
  const d = await A.hostItems(hostsData.hosts[0].host);
  const probe = d.items[0];
  const hit = await A.lookup(probe.u);
  ok('exact lookup works', !!hit && hit.p === probe.p, probe.u);
  const withPort = probe.u.replace(/^http:\/\/([^/]+)/, 'http://$1:80');
  ok('lookup normalises :80', !!(await A.lookup(withPort)));
}

console.log(`\n${'='.repeat(58)}\n  ${pass} passed, ${fail} failed\n${'='.repeat(58)}`);
process.exit(fail?1:0);
