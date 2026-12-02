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

/* fetch -> local files, resolved as the pages in archive/ resolve them */
globalThis.fetch = async (u) => {
  const p = path.join(ROOT, decodeURIComponent(new URL(String(u), 'http://localhost/archive/view.html').pathname));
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
    const fileLinks = (res.html.match(/"(pub|local)\//g)||[]).length;
    const wbLinks = (res.html.match(/web\.archive\.org/g)||[]).length;
    console.log(`        rewritten: ${localLinks} -> viewer, ${fileLinks} -> copies here, ${wbLinks} -> Wayback`);
    ok('something was rewritten', localLinks+fileLinks+wbLinks > 0);
    ok('nothing points at the raw mirror', !/"raw\//.test(res.html));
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

console.log('\n--- the public site serves only the copies it carries');
{
  // GitHub Pages has room for part of the mirror: a host's listing marks the
  // files in archive/pub with s, and archive/local/full.json is absent.
  const realFetch = globalThis.fetch;
  let fullCopy = false;
  globalThis.fetch = async u => /local\/full\.json$/.test(String(u))
    ? (fullCopy ? { ok: true, status: 200, json: async () => ({}) } : { ok: false, status: 404, json: async () => null })
    : realFetch(u);
  globalThis.location = new JSDOM('', { url: 'https://example.github.io/perchance-to-beam/archive/view.html' }).window.location;

  const hostsData = await A.hostsIndex();
  let page = null, off = null;
  for (const h of hostsData.hosts) {
    const d = await A.hostItems(h.host);
    page = page || d.items.find(i => /html/.test(i.c) && i.n && i.s);
    off = off || d.items.find(i => !i.s);
    if (page && off) break;
  }
  // Until the mirror reaches the long tail's pictures, every file is marked.
  off = off || { u: 'http://example.invalid/robot.gif', p: 'example.invalid/robot.gif', t: '2001', c: 'image/gif' };
  ok('the listings mark files the public site carries', !!page, page ? page.p : 'none marked');
  const copy = path.join(ROOT, 'archive', 'pub', page.p);
  ok('…and each is in archive/pub', fs.existsSync(copy));
  const buf = fs.readFileSync(copy);
  let text; try { text = new TextDecoder('utf-8', { fatal: true }).decode(buf); }
  catch { text = new TextDecoder('windows-1252').decode(buf); }

  const pages = await import('../../archive/js/archive.js?copies=pages');
  ok('a public copy is not a full copy', (await pages.loadCopies()) === false);
  ok('it serves a marked file, from archive/pub', pages.served(page) && pages.fileUrl(page) === `pub/${page.p}`);
  ok('…and not an unmarked one', !pages.served(off), off.p);
  const res = await pages.prepareDocument(text, page.u, '/archive/view.html');
  ok('links inside a page go to archive/pub or the Wayback Machine, never local/ or raw/',
     !/"(local|raw)\//.test(res.html), `${res.local} local, ${res.remote} outbound`);
  ok("the viewer frames the capture in Wayback's if_ mode",
     pages.waybackFramed(page.t, page.u) === `https://web.archive.org/web/${page.t}if_/${page.u}`);
  ok('listings fetch files through id_ (original bytes)',
     pages.waybackFile(page.t, page.u) === `https://web.archive.org/web/${page.t}id_/${page.u}`);

  fullCopy = true;
  const whole = await import('../../archive/js/archive.js?copies=full');
  ok('a full copy says so', (await whole.loadCopies()) === true);
  ok('…and serves every listed file, the rest from archive/local',
     whole.served(off) && whole.fileUrl(off) === `local/${off.p}`, off.p);

  globalThis.fetch = realFetch;
  globalThis.location = dom.window.location;
}

console.log('\n--- the copies shorten email addresses');
{
  const hostsData = await A.hostsIndex();
  let checked = 0, whole = 0, shortened = 0;
  const ADDR = /[A-Za-z0-9._%+-]+@((?:[A-Za-z0-9-]+\.)+[A-Za-z]{2,})/g;
  // not GeoCities' banner names, such as M@MotorCity-Track3356.jpg
  const FILE = /\.(png|gif|jpe?g|jpe|bmp|tiff?|ico|pcx|s?html?|php|aspx?|jsp|cgi|css|js|txt|pdf|zip|t?gz|exe|doc|wav|mid|mp3|mov|avi|mpe?g|swf)$/i;
  const personal = m => !/(yahoogroups|egroups|onelist)\.com$/i.test(m[1]) && !FILE.test(m[1]);
  for (const h of hostsData.hosts.slice(0, 40)) {
    const d = await A.hostItems(h.host);
    for (const it of d.items.filter(i => i.s && /html/.test(i.c)).slice(0, 60)) {
      const raw = path.join(ROOT, 'archive', 'raw', it.p);
      if (!fs.existsSync(raw)) continue;
      const a = fs.readFileSync(raw, 'latin1'), b = fs.readFileSync(path.join(ROOT, 'archive', 'pub', it.p), 'latin1');
      const had = [...a.matchAll(ADDR)].filter(personal).length;
      if (!had) continue;
      checked++;
      whole += [...b.matchAll(ADDR)].filter(personal).length;
      shortened += (b.match(/@&#8230;/g) || []).length;
    }
  }
  ok('pages with addresses were found to check', checked > 0, `${checked} pages`);
  ok('no address is whole in their copies', whole === 0, `${shortened} shortened`);
}

console.log("\n--- addresses ignore case where Solarbotics' server did");
{
  // Solarbotics' server ran Windows, so /BIOBugs/ and /biobugs/ were one
  // folder. Elsewhere (the BEAM wiki, GeoCities) case mattered.
  const hostsData = await A.hostsIndex();
  const flip = u => u.replace(/^(https?:\/\/[^/]+)(.*)$/, (m, h, p) =>
    h + [...p].map(ch => ch === ch.toLowerCase() ? ch.toUpperCase() : ch.toLowerCase()).join(''));
  const pick = async re => {
    for (const h of hostsData.hosts.filter(h => re.test(h.host))) {
      const d = await A.hostItems(h.host);
      const all = new Set(d.items.map(i => i.u.toLowerCase()));
      const it = d.items.find(i => /[a-z]/.test(i.u.replace(/^https?:\/\/[^/]+/, '')) && i.s && !i.a
        && d.items.filter(j => j.u.toLowerCase() === i.u.toLowerCase()).length === 1);
      if (it && all.has(it.u.toLowerCase())) return it;
    }
    return null;
  };
  const sb = await pick(/(^|\.)solarbotics\.net$/);
  const other = await pick(/^(www\.)?(beam-wiki\.org|geocities\.com)$/);
  ok('a Solarbotics file and one from elsewhere to try', !!sb && !!other, `${sb && sb.u} / ${other && other.u}`);
  const linkTo = async u => {
    const res = await A.prepareDocument(`<html><body><a href="${u}">x</a><img src="${u}"></body></html>`,
                                        'http://www.solarbotics.net/index.html', '/archive/view.html');
    return res;
  };
  const r1 = await linkTo(flip(sb.u));
  ok('on Solarbotics, a link in other case finds the file', r1.local === 2 && r1.remote === 0,
     `${flip(sb.u)}: ${r1.local} local, ${r1.remote} out`);
  ok('…and its page link names the address as captured',
     !/html/.test(sb.c) || r1.html.includes(`view.html?u=${encodeURIComponent(sb.u)}`));
  const r2 = await linkTo(flip(other.u));
  ok('elsewhere, it still goes to the Wayback Machine', r2.local === 0 && r2.remote === 2,
     `${flip(other.u)}: ${r2.local} local, ${r2.remote} out`);
  ok('lookup finds a Solarbotics address in other case', (await A.lookup(flip(sb.u)))?.u === sb.u);
  ok('…but not one from elsewhere', (await A.lookup(flip(other.u))) === null);
}

console.log('\n--- a recording no browser plays opens its modern copy');
{
  const access = await A.accessCopies();
  const copy = access && access.copies[0];
  ok('access.json lists a modern copy', !!copy, copy ? `${copy.file}, ${copy.bytes} bytes` : 'none');
  if (copy) {
    const file = path.join(ROOT, 'archive', copy.file);
    ok('…and archive/' + copy.file + ' is there, whole', fs.existsSync(file) && fs.statSync(file).size === copy.bytes);
    const orig = await A.lookup(copy.stands_for[0]);
    ok('its originals are marked in their listing', !!orig && orig.a === copy.file, copy.stands_for[0]);
    const page = copy.stands_for.map(u => `<a href="${u}">a</a>`).join('') +
      (copy.also || []).map(u => `<a href="${u}">b</a>`).join('') +
      `<a href="${copy.stands_for[2].replace('/videos/', '/Videos/')}">c</a>` +
      `<embed src="${copy.stands_for[0]}">`;
    const res = await A.prepareDocument(`<html><body>${page}</body></html>`,
      'http://chat.solarbotics.net/library/videos/default.htm', '/archive/view.html');
    const doc = new dom.window.DOMParser().parseFromString(res.html, 'text/html');
    const hrefs = [...doc.querySelectorAll('a')].map(a => a.getAttribute('href'));
    const player = u => `view.html?u=${encodeURIComponent(u)}`;
    ok('links to each original open the player', copy.stands_for.every((u, i) => hrefs[i] === player(u)),
       hrefs.slice(0, 3).join(' '));
    ok('…as do links to the addresses Solarbotics also gave it', (copy.also || []).every((u, i) =>
       hrefs[copy.stands_for.length + i] === player(copy.source)));
    ok('…and a link spelling its folder otherwise', hrefs.at(-1) === player(copy.stands_for[2]));
    ok('an embedded original is left as a file', /^(pub|local)\//.test(doc.querySelector('embed').getAttribute('src')));
    const m = await A.modernCopy(orig);
    ok('the viewer finds the copy and every original', !!m && m.originals.length === copy.stands_for.length);
    const box = new dom.window.DOMParser().parseFromString(A.playerHtml(m), 'text/html');
    const video = box.querySelector('video');
    ok('the player plays the copy', !!video && video.getAttribute('src') === copy.file && video.hasAttribute('controls'));
    ok('…says it is a modern copy, and how it was made',
       /modern copy/.test(box.body.textContent) && box.body.textContent.includes(copy.how));
    const links = [...box.querySelectorAll('li a')];
    ok('…and links each original, as captured', links.length === copy.stands_for.length &&
       links.every((a, i) => a.getAttribute('href') === (m.originals[i].s ? 'pub/' : 'local/') + m.originals[i].p
                           || a.getAttribute('href').startsWith('https://web.archive.org/')),
       links.map(a => a.textContent).join(' · '));
  }
}

console.log(`\n${'='.repeat(58)}\n  ${pass} passed, ${fail} failed\n${'='.repeat(58)}`);
process.exit(fail?1:0);
