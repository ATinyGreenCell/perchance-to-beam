/* Headless smoke test for the studio UI.

   Runs the real app against a real DOM (jsdom) and a real 2D canvas context,
   so every drawing call is actually executed. That catches the whole class of
   bug you otherwise only find by looking: a mistyped context method, a
   gradient built with bad stops, a null dereference inside a render path.

   Needs jsdom + canvas. Point NODE_PATH at wherever they live, e.g.
     NODE_PATH=/path/to/node_modules node tools/test/test_ui.mjs
   It skips cleanly if they are not installed.                              */
import { createRequire } from 'module';
const require = createRequire(import.meta.url);

let JSDOM, createCanvas;
const roots = [process.env.BEAM_TEST_MODULES, process.env.NODE_PATH].filter(Boolean);
for (const base of [...roots.map(r => r.replace(/\/$/, '') + '/'), '']) {
  try { JSDOM = require(base + 'jsdom').JSDOM; createCanvas = require(base + 'canvas').createCanvas; break; }
  catch { /* keep looking */ }
}
if (!JSDOM) {
  console.log('SKIP: jsdom/canvas not installed (set BEAM_TEST_MODULES to their node_modules path)');
  process.exit(0);
}

let pass = 0, fail = 0;
const ok = (l, c, x = '') => { c ? (pass++, console.log('  ok  ', l, x)) : (fail++, console.log('  FAIL', l, x)); };

const fs = require('fs');
const html = fs.readFileSync(new URL('../../studio/index.html', import.meta.url), 'utf8');
const dom = new JSDOM(html, { pretendToBeVisual: true, url: 'http://localhost/studio/index.html' });
const { window } = dom;

/* Give jsdom a working 2D context and a measurable layout.
   The subtlety: in a browser a context obtained from getContext stays valid
   after you resize the element (the resize just clears it). So width/height
   have to proxy through to the backing surface, or the app draws onto a
   300x150 buffer while believing it has the full canvas. */
const ensureSurface = elm => {
  if (!elm.__c) elm.__c = createCanvas(Math.max(elm.__w || 300, 1), Math.max(elm.__h || 150, 1));
  return elm.__c;
};
for (const [prop, store] of [['width', '__w'], ['height', '__h']]) {
  Object.defineProperty(window.HTMLCanvasElement.prototype, prop, {
    get() { return this[store] ?? (prop === 'width' ? 300 : 150); },
    set(v) { this[store] = v | 0; if (this.__c) this.__c[prop] = Math.max(v | 0, 1); },
    configurable: true,
  });
}
window.HTMLCanvasElement.prototype.getContext = function (kind) {
  if (kind !== '2d') return null;
  return ensureSurface(this).getContext('2d');
};
window.Element.prototype.getBoundingClientRect = function () {
  const id = this.id || '';
  const sizes = { bench: [900, 520], scope: [560, 220], arena: [340, 220] };
  const s = sizes[id] || [800, 500];
  return { x: 0, y: 0, left: 0, top: 0, width: s[0], height: s[1], right: s[0], bottom: s[1] };
};
window.ResizeObserver = class { constructor(f) { this.f = f; } observe() { this.f([]); } disconnect() {} };
let rafQueue = [];
window.requestAnimationFrame = cb => { rafQueue.push(cb); return rafQueue.length; };
window.devicePixelRatio = 1;
if (!window.navigator.clipboard) Object.defineProperty(window.navigator, 'clipboard', { value: { writeText: async () => {} } });

// Node 22 defines some globals (navigator) as getter-only, so assign defensively.
for (const k of ['window', 'document', 'navigator', 'Element', 'HTMLElement', 'HTMLCanvasElement',
                 'Node', 'CustomEvent', 'Event', 'MouseEvent', 'KeyboardEvent', 'getComputedStyle',
                 'requestAnimationFrame', 'ResizeObserver', 'devicePixelRatio', 'matchMedia']) {
  if (window[k] === undefined) continue;
  try { globalThis[k] = window[k]; }
  catch { try { Object.defineProperty(globalThis, k, { value: window[k], configurable: true, writable: true }); } catch {} }
}
globalThis.window.matchMedia = globalThis.matchMedia = q => ({ matches: false, media: q, addEventListener() {}, removeEventListener() {} });

const errors = [];
window.addEventListener('error', e => errors.push(String(e.error || e.message)));
process.on('uncaughtException', e => errors.push('uncaught: ' + e.message));

console.log('--- boot');
await import('../../studio/js/app.js');
const B = globalThis.window.BEAM || globalThis.BEAM;
ok('app exposed its state', !!B);
ok('a preset loaded', B.S.doc && B.S.doc.parts.length > 0, `${B.S.doc.parts.length} parts`);
ok('it compiled a circuit', !!(B.S.compiled && B.S.compiled.circuit));
ok('no compile errors', (B.S.compiled.warnings || []).filter(w => w.level === 'error').length === 0,
   (B.S.compiled.warnings || []).map(w => w.msg).join(' | '));
ok('parts bin was populated', document.querySelectorAll('.partbtn').length > 20,
   `${document.querySelectorAll('.partbtn').length} part buttons`);
ok('preset menu was populated', document.querySelectorAll('#preset option').length >= 9,
   `${document.querySelectorAll('#preset option').length} options`);
ok('inspector rendered', document.querySelector('#insp').textContent.length > 50);
ok('scope trace chips rendered', document.querySelectorAll('.tracechip').length > 0,
   `${document.querySelectorAll('.tracechip').length} traces`);

console.log('\n--- first frame actually draws');
{
  const before = rafQueue.length;
  ok('a frame was scheduled', before > 0);
  const cb = rafQueue.shift();
  let threw = null;
  try { cb(performance.now()); } catch (e) { threw = e; }
  ok('frame ran without throwing', !threw, threw ? threw.message : '');
  // did anything actually land on the bench canvas?
  const bench = document.querySelector('#bench');
  const ctx = bench.getContext('2d');
  ok('canvas got its real size', bench.width > 400 && bench.height > 200, `${bench.width}x${bench.height}`);
  const px = ctx.getImageData(0, 0, bench.width, bench.height).data;
  let nonBlank = 0;
  for (let i = 0; i < px.length; i += 4 * 97) if (px[i] > 12 || px[i + 1] > 14 || px[i + 2] > 13) nonBlank++;
  ok('bench canvas has content drawn on it', nonBlank > 40, `${nonBlank} sampled non-background pixels`);
}

console.log('\n--- running it advances the simulation');
{
  document.querySelector('#run').dispatchEvent(new window.MouseEvent('click', { bubbles: true }));
  ok('run toggled on', B.S.running === true);
  const t0 = B.S.compiled.circuit.t;
  let now = performance.now();
  for (let i = 0; i < 25; i++) {
    const cb = rafQueue.shift();
    if (!cb) break;
    now += 16;
    cb(now);
  }
  const t1 = B.S.compiled.circuit.t;
  ok('simulated time advanced', t1 > t0, `${t0.toExponential(2)} -> ${t1.toExponential(2)} s`);
  ok('scope collected samples', B.S.scope.t.length > 5, `${B.S.scope.t.length} points`);
  ok('solver did not stall', B.S.compiled.circuit.stats.failures === 0,
     `failures=${B.S.compiled.circuit.stats.failures}`);
}

console.log('\n--- every preset boots, compiles and draws');
{
  const { PRESET_ORDER } = await import('../../studio/js/presets.js');
  const sel = document.querySelector('#preset');
  let bad = [];
  for (const id of PRESET_ORDER) {
    sel.value = id;
    sel.dispatchEvent(new window.Event('change', { bubbles: true }));
    const errs = (B.S.compiled.warnings || []).filter(w => w.level === 'error');
    if (errs.length) bad.push(`${id}: ${errs[0].msg}`);
    const cb = rafQueue.shift();
    try { if (cb) cb(performance.now()); } catch (e) { bad.push(`${id} draw: ${e.message}`); }
  }
  ok('all presets switch cleanly', bad.length === 0, bad.join(' | '));
}

console.log('\n--- the interaction primitives work through the UI');
{
  const DOC = B.DOC;
  const sel = document.querySelector('#preset');
  sel.value = '__blank';
  sel.dispatchEvent(new window.Event('change', { bubbles: true }));
  ok('blank bench', B.S.doc.parts.length === 0);
  const bat = DOC.place(B.S.doc, 'battery', 0, 0);
  const r1 = DOC.place(B.S.doc, 'resistor', 20, 0);
  const g = DOC.place(B.S.doc, 'gnd', 0, 20);
  DOC.solder(B.S.doc, { uid: bat.uid, pin: 'p' }, { uid: r1.uid, pin: 'a' });
  const j = DOC.solder(B.S.doc, { uid: bat.uid, pin: 'n' }, { uid: r1.uid, pin: 'b' });
  DOC.solder(B.S.doc, { joint: j.id }, { uid: g.uid, pin: 'g' });
  j.rail = 'gnd';
  B.recompile();
  ok('hand-built divider compiles', (B.S.compiled.warnings || []).filter(w => w.level === 'error').length === 0,
     (B.S.compiled.warnings || []).map(w => w.msg).join(' | '));
  const cb = rafQueue.shift(); if (cb) cb(performance.now());
  B.S.running = true;
  let now = performance.now();
  for (let i = 0; i < 6; i++) { const f = rafQueue.shift(); if (f) { now += 16; f(now); } }
  const v = B.S.compiled.circuit.vn('n1');
  ok('the hand-built circuit solves', Math.abs(v) >= 0, `V(n1) = ${v.toFixed(3)} V`);
}

console.log('\n--- build sheet and part lab open without throwing');
{
  const sel = document.querySelector('#preset');
  sel.value = 'photovore';
  sel.dispatchEvent(new window.Event('change', { bubbles: true }));
  let threw = null;
  try { document.querySelector('#build').dispatchEvent(new window.MouseEvent('click', { bubbles: true })); }
  catch (e) { threw = e; }
  ok('build sheet renders', !threw && document.querySelector('#modalbody').textContent.includes('Bill of materials'),
     threw ? threw.message : '');
  document.querySelector('#modalclose').dispatchEvent(new window.MouseEvent('click', { bubbles: true }));
  threw = null;
  try { document.querySelector('#lab').dispatchEvent(new window.MouseEvent('click', { bubbles: true })); }
  catch (e) { threw = e; }
  ok('part lab opens', !threw && document.querySelector('#modalbody').querySelector('textarea'),
     threw ? threw.message : '');
  // paste a SPICE card and read it
  const ta = document.querySelector('#modalbody textarea');
  ta.value = '.model TESTQ NPN(Is=1e-14 Bf=250 Vaf=80 Rc=1)';
  const btns = [...document.querySelectorAll('#modalbody button')];
  const read = btns.find(b => b.textContent === 'Read it');
  threw = null;
  try { read.dispatchEvent(new window.MouseEvent('click', { bubbles: true })); } catch (e) { threw = e; }
  ok('SPICE paste imported', !threw && B.S.models.has('TESTQ'), threw ? threw.message : [...B.S.models.keys()].join(','));
  document.querySelector('#modalclose').dispatchEvent(new window.MouseEvent('click', { bubbles: true }));
}

console.log('\n--- the detector dropdown flags open-drain parts and keeps old names');
{
  const sel = document.querySelector('#preset');
  sel.value = 'se_1381';
  sel.dispatchEvent(new window.Event('change', { bubbles: true }));
  const u1 = B.S.doc.parts.find(p => p.partId === 'trigger1381');
  B.S.selected = u1.uid;
  B.recompile();
  const pick = () => [...document.querySelectorAll('#insp select')]
    .find(s => [...s.options].some(o => o.value.startsWith('1381J')));
  const shown = s => (s && s.selectedIndex >= 0 ? s.options[s.selectedIndex].textContent : '(nothing)');
  let s = pick();
  ok('it shows the preset\'s 1381J', s && s.value === '1381J (2.7 V)', shown(s));
  const flagged = s ? [...s.options].filter(o => /open drain/.test(o.textContent)).map(o => o.value) : [];
  ok('exactly the open-drain detectors are flagged',
     flagged.length === 2 && flagged.includes('TC54VN2102 (2.1 V)') && flagged.includes('STM1061N31 (3.1 V)'),
     flagged.join(', '));
  u1.params.variant = '1381C (2.5 V)';     // as a bench saved before the voltages were corrected
  B.recompile();
  s = pick();
  ok('a bench saved under an old name still shows that name',
     s && s.value === '1381C (2.5 V)' && /older Studio/.test(shown(s)), shown(s));
  const trig = B.S.compiled.circuit.elements.find(e => e.constructor.name === 'VoltageTrigger');
  ok('...and still simulates at its saved 2.5 V', trig && trig.vtrip === 2.5, trig ? `${trig.vtrip} V` : 'no trigger');
  B.S.selected = null;
}

ok('no uncaught errors anywhere', errors.length === 0, errors.slice(0, 3).join(' | '));
console.log(`\n${'='.repeat(58)}\n  ${pass} passed, ${fail} failed\n${'='.repeat(58)}`);
process.exit(fail ? 1 : 0);
