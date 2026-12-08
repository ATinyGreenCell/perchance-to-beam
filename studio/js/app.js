/* ===========================================================================
   BEAM Studio.

   Four layers, stacked: a bench you solder on, a netlist derived from the
   solder joints, a transient circuit solver, and a world the resulting
   creature moves through. The run loop ties them together -- one frame of
   wall-clock time buys some amount of simulated time, bounded so the UI never
   stalls, and everything on screen is read back out of the solver's state.
   =========================================================================== */
import { PARTS, CATEGORIES, partList, defaultParams } from './parts.js';
import { compile, toNetlistText } from './netlist.js';
import { PRESETS, PRESET_ORDER, loadPreset } from './presets.js';
import * as DOC from './doc.js';
import * as R from './render.js';
import * as BS from './buildsheet.js';
import * as MODELS from './sim/models.js';

const $ = s => document.querySelector(s);
const el = (tag, attrs = {}, kids = []) => {
  const n = document.createElement(tag);
  for (const [k, v] of Object.entries(attrs)) {
    if (k === 'class') n.className = v;
    else if (k === 'text') n.textContent = v;
    else if (k === 'html') n.innerHTML = v;
    else if (k.startsWith('on')) n.addEventListener(k.slice(2), v);
    else if (v != null && v !== false) n.setAttribute(k, v === true ? '' : v);
  }
  for (const kid of [].concat(kids)) if (kid) n.appendChild(kid);
  return n;
};

/* ----------------------------------------------------------------- state -- */
const S = {
  doc: null, compiled: null, running: false,
  view: new R.View(),
  tool: 'select',                       // select | wire | gnd | del
  selected: null, hoverJoint: null, drag: null, dragLead: null,
  wireFrom: null,
  speed: 1, sun: 1, trail: true,
  vmax: 5,
  scope: { names: [], on: [], series: [], t: [], window: 2, maxPts: 1100, last: -1e9 },
  stats: { fps: 0, rate: 0, steps: 0 },
  models: new Map(),
  dirty: true,
};

/* ------------------------------------------------------------- recompile -- */
function recompile() {
  try {
    S.compiled = compile(S.doc, { sim: { dtMax: 1e-3 } });
    S.compiled.circuit.dt = 1e-6;
  } catch (e) {
    S.compiled = { circuit: null, warnings: [{ level: 'error', msg: `Could not build the circuit: ${e.message}` }], nets: { nodeOf: new Map(), netNames: [], members: new Map() } };
  }
  applySun();
  // choose scope traces
  const want = (S.doc.meta && S.doc.meta.watch) || [];
  const have = new Set(S.compiled.nets ? S.compiled.nets.netNames : []);
  let names = want.filter(n => have.has(n));
  if (!names.length) {
    names = (S.compiled.nets ? S.compiled.nets.netNames : [])
      .filter(n => n !== 'gnd').slice(0, 3);
  }
  setTraces(names);
  S.dirty = true;
  renderInspector();
  renderHud();
}

function setTraces(names) {
  S.scope.names = names;
  S.scope.on = names.map(() => true);
  S.scope.series = names.map(() => []);
  S.scope.t = [];
  S.scope.last = -1e9;
  renderTraceChips();
}

function toggleTrace(name) {
  const i = S.scope.names.indexOf(name);
  if (i >= 0) {
    if (S.scope.names.length <= 1) return;
    const names = S.scope.names.filter(n => n !== name);
    setTraces(names);
  } else {
    if (S.scope.names.length >= 8) return;
    setTraces([...S.scope.names, name]);
  }
}

function applySun() {
  if (!S.compiled || !S.compiled.circuit) return;
  for (const e of S.compiled.circuit.elements) if (e.constructor.name === 'SolarCell') e.sun = S.sun;
  if (S.compiled.world) for (const L of S.compiled.world.lamps) L.intensity = 1.25 * S.sun;
}

function resetSim() {
  recompile();
  if (S.compiled.world) for (const b of S.compiled.world.bodies) b.trail.length = 0;
  S.scope.t = []; S.scope.series = S.scope.names.map(() => []); S.scope.last = -1e9;
  S.vmax = 5;
}

/* --------------------------------------------------------------- run loop */
let lastFrame = performance.now(), fpsAcc = 0, fpsN = 0, simAcc = 0;

function frame(now) {
  const wall = Math.min((now - lastFrame) / 1000, 0.05);
  lastFrame = now;
  fpsAcc += wall; fpsN++;

  const ckt = S.compiled && S.compiled.circuit;
  if (S.running && ckt) {
    const target = ckt.t + wall * S.speed;
    const t0 = performance.now();
    let n = 0;
    while (ckt.t < target) {
      ckt.step(); n++;
      sampleScope(ckt);
      if ((n & 31) === 0 && performance.now() - t0 > 11) break;
    }
    simAcc += ckt.t;
    S.stats.steps = ckt.stats.steps;
    S.dirty = true;
  }

  if (fpsAcc > 0.4) {
    S.stats.fps = fpsN / fpsAcc;
    fpsAcc = 0; fpsN = 0;
    renderReadout();
  }
  if (S.dirty || S.running) { draw(); S.dirty = false; }
  requestAnimationFrame(frame);
}

function sampleScope(ckt) {
  const sc = S.scope;
  const interval = sc.window / sc.maxPts;
  if (ckt.t - sc.last < interval) return;
  sc.last = ckt.t;
  sc.t.push(ckt.t);
  for (let i = 0; i < sc.names.length; i++) {
    const v = ckt.vn(sc.names[i]);
    sc.series[i].push(v);
    if (Math.abs(v) > S.vmax) S.vmax = Math.min(Math.abs(v), 60);
  }
  const keep = sc.maxPts * 1.4;
  if (sc.t.length > keep) {
    const drop = sc.t.length - sc.maxPts;
    sc.t.splice(0, drop);
    for (const s of sc.series) s.splice(0, drop);
  }
}

/* ----------------------------------------------------------------- canvas */
const canvases = {};
function setupCanvas(id) {
  const c = $('#' + id);
  const ctx = c.getContext('2d');
  const fit = () => {
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    const r = c.getBoundingClientRect();
    c.width = Math.max(1, Math.round(r.width * dpr));
    c.height = Math.max(1, Math.round(r.height * dpr));
    canvases[id].dpr = dpr; canvases[id].cssW = r.width; canvases[id].cssH = r.height;
    S.dirty = true;
  };
  canvases[id] = { c, ctx, dpr: 1, cssW: 1, cssH: 1, fit };
  new ResizeObserver(fit).observe(c.parentElement || c);
  fit();
  return canvases[id];
}

function netOf(uid, pin) {
  if (!S.compiled || !S.compiled.nets) return null;
  return S.compiled.nets.nodeOf.get(`${uid}\u0000${pin}`) || null;
}
function jointNet(j) {
  const m = (j.members || [])[0];
  return m ? netOf(m.uid, m.pin) : null;
}
function liveOf(inst) {
  const c = S.compiled;
  if (!c || !c.circuit) return null;
  const devs = c.devicesOf ? c.devicesOf.get(inst.uid) : null;
  const d = devs && devs[0];
  const info = { sun: S.sun };
  if (!d) {
    if (inst.attach && c.devicesOf) {
      const t = c.devicesOf.get(inst.attach);
      const td = t && t[0];
      if (td) { info.theta = td.theta; info.omega = td.omega; info.illum = td.illum; }
    }
    if (inst._mech && inst._mech.down != null) info.down = inst._mech.down;
    if (inst._mech && inst._mech.illum != null) info.illum = inst._mech.illum;
    return info;
  }
  if (d.theta != null) { info.theta = d.theta; info.omega = d.omega; }
  if (d.illum != null) info.illum = d.illum;
  if (d.closed != null) info.closed = d.closed;
  if (d.i != null && (inst.partId === 'led' || inst.partId === 'fled')) {
    info.ledGlow = Math.min(1, Math.max(0, Math.abs(d.i) / 0.012));
    if (inst.partId === 'fled') info.ledGlow = d.on ? 1 : 0.04;
  }
  return info;
}

function netVoltages() {
  const out = {};
  const c = S.compiled;
  if (!c || !c.circuit) return out;
  for (const n of c.nets.netNames) out[n] = c.circuit.vn(n);
  out.gnd = 0;
  return out;
}

function draw() {
  const b = canvases.bench, sc = canvases.scope, ar = canvases.arena;
  const state = {
    dpr: b.dpr, running: S.running, t: S.compiled && S.compiled.circuit ? S.compiled.circuit.t : 0,
    vmax: S.vmax, netV: netVoltages(), netOf, jointNet, liveOf,
    selected: S.selected, hoverJoint: S.hoverJoint, dragLead: S.dragLead,
  };
  R.drawBench(b.ctx, S.view, S.doc, state);
  R.drawScope(sc.ctx, S.scope, { dpr: sc.dpr });
  R.drawArena(ar.ctx, S.compiled && S.compiled.world, S.compiled && S.compiled.body,
    { dpr: ar.dpr, trail: S.trail });
  renderArenaTag();
}

/* ------------------------------------------------------------ interaction */
function mouse(ev, id = 'bench') {
  const cv = canvases[id];
  const r = cv.c.getBoundingClientRect();
  const sx = (ev.clientX - r.left), sy = (ev.clientY - r.top);
  return S.view.toWorld(sx, sy);
}

function installBench() {
  const cv = canvases.bench.c;
  cv.addEventListener('pointerdown', ev => {
    cv.setPointerCapture(ev.pointerId);
    const [mx, my] = mouse(ev);
    const hits = DOC.hitTest(S.doc, mx, my, 2.2 / Math.max(S.view.k / 3.2, 0.5));
    const top = hits[0];

    if (S.tool === 'del') {
      if (top && top.kind === 'joint') DOC.removeJoint(S.doc, top.joint.id);
      else if (top && top.kind === 'part') { DOC.removePart(S.doc, top.inst.uid); if (S.selected === top.inst.uid) S.selected = null; }
      recompile(); return;
    }
    if (S.tool === 'gnd') {
      if (top && top.kind === 'joint') {
        top.joint.rail = top.joint.rail === 'gnd' ? null : 'gnd';
        recompile();
      }
      return;
    }
    if (S.tool === 'wire') {
      const t = top && (top.kind === 'lead' ? { uid: top.inst.uid, pin: top.pin } : top.kind === 'joint' ? { joint: top.joint.id } : null);
      if (!t) { S.wireFrom = null; setHint(); return; }
      if (!S.wireFrom) { S.wireFrom = t; setHint('Now click the other end.'); S.dirty = true; return; }
      DOC.solder(S.doc, S.wireFrom, t);
      S.wireFrom = null; setHint();
      recompile(); return;
    }

    if (top && top.kind === 'lead') {
      S.drag = { kind: 'lead', inst: top.inst, pin: top.pin };
      S.dragLead = { x: mx, y: my, snap: null };
    } else if (top && top.kind === 'joint') {
      S.drag = { kind: 'joint', joint: top.joint, ox: top.joint.x - mx, oy: top.joint.y - my };
    } else if (top && top.kind === 'part') {
      S.drag = { kind: 'part', inst: top.inst, ox: top.inst.x - mx, oy: top.inst.y - my };
      S.selected = top.inst.uid; renderInspector();
    } else {
      S.drag = { kind: 'pan', sx: ev.clientX, sy: ev.clientY, vx: S.view.x, vy: S.view.y };
      if (S.selected) { S.selected = null; renderInspector(); }
    }
    S.dirty = true;
  });

  cv.addEventListener('pointermove', ev => {
    const [mx, my] = mouse(ev);
    if (!S.drag) {
      const hits = DOC.hitTest(S.doc, mx, my, 2.2);
      const j = hits.find(h => h.kind === 'joint');
      const nh = j ? j.joint : null;
      if (nh !== S.hoverJoint) { S.hoverJoint = nh; S.dirty = true; }
      return;
    }
    const d = S.drag;
    if (d.kind === 'pan') {
      S.view.x = d.vx + (ev.clientX - d.sx);
      S.view.y = d.vy + (ev.clientY - d.sy);
    } else if (d.kind === 'part') {
      d.inst.x = snap(mx + d.ox); d.inst.y = snap(my + d.oy);
      DOC.relayout(S.doc);
    } else if (d.kind === 'joint') {
      d.joint.x = mx + d.ox; d.joint.y = my + d.oy;
      DOC.relayout(S.doc);
    } else if (d.kind === 'lead') {
      d.inst.free[d.pin] = { x: mx, y: my };
      const near = DOC.hitTest(S.doc, mx, my, 2.6)
        .find(h => (h.kind === 'joint') || (h.kind === 'lead' && !(h.inst === d.inst && h.pin === d.pin)));
      S.dragLead = { x: mx, y: my, snap: near ? (near.kind === 'joint' ? near.joint : near.inst.free[near.pin]) : null, target: near || null };
      DOC.relayout(S.doc);
    }
    S.dirty = true;
  });

  const end = () => {
    const d = S.drag;
    if (d && d.kind === 'lead' && S.dragLead && S.dragLead.target) {
      const t = S.dragLead.target;
      DOC.solder(S.doc, { uid: d.inst.uid, pin: d.pin },
        t.kind === 'joint' ? { joint: t.joint.id } : { uid: t.inst.uid, pin: t.pin });
      S.drag = null; S.dragLead = null;
      recompile(); return;
    }
    if (d && (d.kind === 'part' || d.kind === 'joint' || d.kind === 'lead')) { S.drag = null; S.dragLead = null; S.dirty = true; return; }
    S.drag = null; S.dragLead = null; S.dirty = true;
  };
  cv.addEventListener('pointerup', end);
  cv.addEventListener('pointercancel', end);

  cv.addEventListener('wheel', ev => {
    ev.preventDefault();
    const r = cv.getBoundingClientRect();
    const sx = ev.clientX - r.left, sy = ev.clientY - r.top;
    const [wx, wy] = S.view.toWorld(sx, sy);
    const f = Math.exp(-ev.deltaY * 0.0014);
    S.view.k = Math.max(0.5, Math.min(14, S.view.k * f));
    S.view.x = sx - wx * S.view.k;
    S.view.y = sy - wy * S.view.k;
    S.dirty = true;
  }, { passive: false });

  window.addEventListener('keydown', ev => {
    if (ev.target.matches('input,textarea,select')) return;
    if (ev.key === 'Delete' || ev.key === 'Backspace') {
      if (S.selected) { DOC.removePart(S.doc, S.selected); S.selected = null; recompile(); ev.preventDefault(); }
    } else if (ev.key === 'r' && S.selected) {
      const inst = S.doc.parts.find(p => p.uid === S.selected);
      if (inst) { inst.rot = ((inst.rot || 0) + Math.PI / 2) % (Math.PI * 2); DOC.relayout(S.doc); recompile(); }
    } else if (ev.key === ' ') { toggleRun(); ev.preventDefault(); }
    else if (ev.key === 'Escape') { S.wireFrom = null; setTool('select'); }
  });
}
const snap = v => Math.round(v / 2.54) * 2.54;

/* --------------------------------------------------------------------- UI */
function setTool(t) {
  S.tool = t;
  for (const [id, name] of [['tool-solder', 'wire'], ['tool-gnd', 'gnd'], ['tool-del', 'del']]) {
    $('#' + id).setAttribute('aria-pressed', String(S.tool === name));
  }
  canvases.bench.c.style.cursor = t === 'del' ? 'not-allowed' : t === 'select' ? 'crosshair' : 'cell';
  if (t !== 'wire') S.wireFrom = null;
  setHint(t === 'wire' ? 'Click one lead end or joint, then another, to solder them together.'
    : t === 'gnd' ? 'Click a solder joint to mark it as ground.'
    : t === 'del' ? 'Click a part or a joint to remove it.' : undefined);
  S.dirty = true;
}

let hintTimer = null;
function setHint(msg) {
  const h = $('#hint');
  if (!h) return;
  clearTimeout(hintTimer);
  if (msg) { h.innerHTML = msg; h.style.display = ''; }
  else {
    const m = S.doc && S.doc.meta;
    h.innerHTML = m && m.title
      ? `<b>${m.title}</b> — drag a lead end onto another to solder · <kbd>space</kbd> runs it · <kbd>r</kbd> rotates`
      : 'Pick a part from the bin, then drag its lead ends together to solder.';
    h.style.display = '';
  }
}

function buildBin() {
  const host = $('#bincats');
  host.textContent = '';
  for (const cat of CATEGORIES) {
    const items = partList(cat.id);
    if (!items.length) continue;
    const d = el('details', { class: 'bincat', open: cat.id === 'power' || cat.id === 'neuron' || cat.id === 'passive' });
    d.appendChild(el('summary', {}, [
      el('span', { text: cat.name }),
      el('small', { text: `${items.length}` }),
    ]));
    for (const p of items) {
      d.appendChild(el('button', {
        class: 'partbtn', title: p.blurb || p.name,
        onclick: () => {
          const [cx, cy] = S.view.toWorld(canvases.bench.cssW / 2, canvases.bench.cssH / 2);
          const inst = DOC.place(S.doc, p.id, cx + (Math.random() - 0.5) * 12, cy + (Math.random() - 0.5) * 12);
          S.selected = inst.uid;
          recompile();
        },
      }, [el('span', { text: p.name })]));
    }
    host.appendChild(d);
  }
}

function buildPresetMenu() {
  const sel = $('#preset');
  sel.textContent = '';
  const groups = {};
  for (const id of PRESET_ORDER) {
    const d = PRESETS[id]();
    const fam = d.meta.family || 'Other';
    (groups[fam] = groups[fam] || []).push({ id, title: d.meta.title });
  }
  for (const [fam, items] of Object.entries(groups)) {
    const g = el('optgroup', { label: fam });
    for (const it of items) g.appendChild(el('option', { value: it.id, text: it.title }));
    sel.appendChild(g);
  }
  sel.appendChild(el('optgroup', { label: 'Bench' }, [el('option', { value: '__blank', text: 'Empty bench' })]));
  sel.value = 'se_1381';
  sel.addEventListener('change', () => {
    const v = sel.value;
    S.doc = v === '__blank' ? DOC.relayout(DOC.newDoc()) : DOC.relayout(loadPreset(v));
    S.selected = null;
    resetSim();
    fitView();
    setHint();
  });
}

function fitView() {
  S.view.fit(S.doc, canvases.bench.cssW, canvases.bench.cssH);
  S.dirty = true;
}

function renderTraceChips() {
  const host = $('#traces');
  host.textContent = '';
  S.scope.names.forEach((n, i) => {
    host.appendChild(el('button', {
      class: 'tracechip', 'aria-pressed': String(!!S.scope.on[i]),
      onclick: () => { S.scope.on[i] = !S.scope.on[i]; renderTraceChips(); S.dirty = true; },
    }, [
      el('span', { class: 'sw', style: `background:${R.TRACE_COLORS[i % R.TRACE_COLORS.length]}` }),
      el('span', { text: n }),
    ]));
  });
  if (!S.scope.names.length) host.appendChild(el('span', { class: 'tag', text: 'click a net in the inspector to watch it' }));
}

function renderReadout() {
  const ckt = S.compiled && S.compiled.circuit;
  const r = $('#readout');
  if (!ckt) { r.textContent = ''; return; }
  const fails = ckt.stats.failures;
  r.innerHTML = `t <b>${R.fmtTime(ckt.t)}</b>`
    + ` &nbsp;steps <b>${ckt.stats.steps.toLocaleString()}</b>`
    + ` &nbsp;dt <b>${R.fmtTime(ckt.dt)}</b>`
    + ` &nbsp;fps <b>${S.stats.fps.toFixed(0)}</b>`
    + (fails ? ` &nbsp;<i>solver stalls ${fails}</i>` : '');
  $('#scopetag').textContent = `window ${R.fmtTime(S.scope.window)}`;
}

function renderArenaTag() {
  const c = S.compiled;
  const t = $('#arenatag');
  if (!c || !c.body) { t.textContent = 'no mechanics'; return; }
  const b = c.body;
  const v = Math.hypot(b.vx, b.vy);
  t.textContent = `${(b.x * 1000).toFixed(0)},${(b.y * 1000).toFixed(0)} mm · ${(v * 1000).toFixed(0)} mm/s`;
}

function renderHud() {
  const hud = $('#hud');
  hud.textContent = '';
  const c = S.compiled;
  if (!c) return;
  const nets = c.nets ? c.nets.netNames.length : 0;
  hud.appendChild(el('span', { class: 'chip', html: `<b>${S.doc.parts.length}</b> parts` }));
  hud.appendChild(el('span', { class: 'chip', html: `<b>${S.doc.joints.length}</b> joints` }));
  hud.appendChild(el('span', { class: 'chip', html: `<b>${nets}</b> nets` }));
  const errs = (c.warnings || []).filter(w => w.level === 'error').length;
  const warns = (c.warnings || []).length - errs;
  if (errs) hud.appendChild(el('span', { class: 'chip', html: `<b style="color:#ef6b6b">${errs}</b> errors` }));
  if (warns) hud.appendChild(el('span', { class: 'chip', html: `<b>${warns}</b> loose ends` }));
}

/* ------------------------------------------------------------- inspector */
function renderInspector() {
  const host = $('#insp');
  host.textContent = '';
  const c = S.compiled;
  const inst = S.selected ? S.doc.parts.find(p => p.uid === S.selected) : null;

  if (inst) {
    const part = PARTS[inst.partId];
    host.appendChild(el('h4', { text: 'Part' }));
    const sec = el('section');
    sec.appendChild(el('div', { class: 'ttl', text: `${inst.name} · ${part.name}` }));
    const g = R.geomOf(inst);
    sec.appendChild(el('div', { class: 'sub', text: g ? g.pkg : '' }));
    if (part.blurb) sec.appendChild(el('p', { class: 'blurb', text: part.blurb }));

    sec.appendChild(row('name', el('input', {
      type: 'text', value: inst.name,
      onchange: e => { inst.name = e.target.value || inst.name; recompile(); },
    })));

    if (part.tht && part.smd) {
      sec.appendChild(row('package', select(['tht', 'smd'], inst.pkg, v => {
        inst.pkg = v; inst.free = {}; DOC.relayout(S.doc); recompile();
      }, { tht: `through-hole (${part.tht.pkg})`, smd: `SMD (${part.smd.pkg})` })));
    }

    if (part.variants) {
      // Say which detectors are open drain: in a solar engine they do nothing
      // until a pull-up resistor is added. A name an older Studio saved stays
      // in the list, so the bench shows what it is really simulating.
      const opts = Object.keys(part.variants);
      const labels = {};
      for (const k of opts) if (part.variants[k].openDrain) labels[k] = `${k} · open drain, needs a pull-up`;
      const cur = inst.params.variant;
      if (cur != null && !opts.includes(cur) && part.legacy && Object.prototype.hasOwnProperty.call(part.legacy, cur)) {
        opts.push(cur); labels[cur] = `${cur} · from an older Studio`;
      }
      sec.appendChild(row('variant', select(opts, cur, v => {
        inst.params.variant = v; recompile();
      }, labels)));
    }
    if (part.choices) {
      for (const [k, opts] of Object.entries(part.choices)) {
        const cur = typeof inst.params[k] === 'object' ? '__custom' : inst.params[k];
        const list = [...opts, ...[...S.models.keys()].map(n => '@' + n)];
        sec.appendChild(row(k, select(list, cur, v => {
          inst.params[k] = v.startsWith('@') ? S.models.get(v.slice(1)) : v;
          recompile();
        }, Object.fromEntries(list.map(o => [o, o.startsWith('@') ? `imported: ${o.slice(1)}` : o])))));
      }
    }
    const units = part.units || {};
    for (const [k, v] of Object.entries(inst.params)) {
      if (k === 'variant' || (part.choices && part.choices[k])) continue;
      if (typeof v === 'object') continue;
      const u = units[k];
      sec.appendChild(row(u ? `${k} (${u})` : k, el('input', {
        type: 'text', value: v == null ? '' : String(v), inputmode: 'decimal',
        onchange: e => {
          const t = e.target.value.trim();
          if (t === '') inst.params[k] = null;
          else {
            const n = MODELS.spiceNum(t);
            inst.params[k] = Number.isFinite(n) ? n : t;
          }
          recompile();
        },
      })));
    }
    if (part.mechanical) {
      const cands = S.doc.parts.filter(p => {
        const pp = PARTS[p.partId];
        return pp && !pp.mechanical && pp.make;
      });
      sec.appendChild(row('fitted to', select(['', ...cands.map(p => p.uid)], inst.attach || '', v => {
        if (v) inst.attach = v; else delete inst.attach;
        recompile();
      }, Object.fromEntries([['', '—'], ...cands.map(p => [p.uid, p.name])]))));
    }
    if (part.subs && part.subs.length) {
      sec.appendChild(el('h4', { text: 'Also works' }));
      sec.appendChild(el('p', { class: 'blurb', text: part.subs.join(' · ') }));
    }
    host.appendChild(sec);
  } else if (S.doc.meta) {
    const m = S.doc.meta;
    host.appendChild(el('h4', { text: m.family || 'Circuit' }));
    const sec = el('section');
    sec.appendChild(el('div', { class: 'ttl', text: m.title }));
    if (m.blurb) sec.appendChild(el('p', { text: m.blurb }));
    if (m.tryThis) {
      sec.appendChild(el('h4', { text: 'Try this' }));
      sec.appendChild(el('p', { class: 'blurb', text: m.tryThis }));
    }
    host.appendChild(sec);
  } else {
    host.appendChild(el('h4', { text: 'Bench' }));
    host.appendChild(el('p', { class: 'blurb', text: 'Empty. Pick parts from the bin on the left, drag their lead ends together to solder, mark one joint as ground, then press Life.' }));
  }

  /* warnings */
  if (c && c.warnings && c.warnings.length) {
    host.appendChild(el('h4', { text: 'Attention' }));
    const sec = el('section');
    for (const w of c.warnings.slice(0, 12)) {
      sec.appendChild(el('div', {
        class: 'warn' + (w.level === 'error' ? ' err' : ''), text: w.msg,
        onclick: () => { if (w.uid) { S.selected = w.uid; renderInspector(); S.dirty = true; } },
      }));
    }
    host.appendChild(sec);
  }

  /* nets */
  if (c && c.nets && c.nets.netNames.length) {
    host.appendChild(el('h4', { text: 'Nets · click to scope' }));
    const sec = el('section');
    const list = el('div', { class: 'netlist' });
    const order = [...c.nets.netNames].sort((a, b) => (a === 'gnd' ? -1 : b === 'gnd' ? 1 : a.localeCompare(b, undefined, { numeric: true })));
    for (const n of order) {
      const watching = S.scope.names.includes(n);
      const d = el('div', {
        onclick: () => { toggleTrace(n); renderInspector(); },
        title: watching ? 'stop watching' : 'watch on the scope',
      });
      d.id = 'net-' + n;
      d.innerHTML = `${watching ? '● ' : '○ '}${n} <b>—</b>`;
      list.appendChild(d);
    }
    sec.appendChild(list);
    host.appendChild(sec);
  }
  updateNetReadouts();
}

function updateNetReadouts() {
  const c = S.compiled;
  if (!c || !c.circuit) return;
  for (const n of c.nets.netNames) {
    const d = document.getElementById('net-' + n);
    if (!d) continue;
    const b = d.querySelector('b');
    if (b) b.textContent = `${c.circuit.vn(n).toFixed(3)} V`;
  }
}
setInterval(() => { if (S.running) updateNetReadouts(); }, 180);

function row(labelText, control) {
  return el('div', { class: 'row' }, [el('label', { text: labelText }), control]);
}
function select(opts, value, onchange, labels = {}) {
  const s = el('select', { onchange: e => onchange(e.target.value) });
  for (const o of opts) s.appendChild(el('option', { value: o, text: labels[o] != null ? labels[o] : String(o) }));
  s.value = value == null ? '' : String(value);
  return s;
}

/* ------------------------------------------------------------- modal bits */
function openModal(title, html, opts = {}) {
  $('#modaltitle').textContent = title;
  const body = $('#modalbody');
  body.textContent = '';
  if (typeof html === 'string') body.innerHTML = html; else body.appendChild(html);
  const copy = $('#modalcopy');
  if (opts.copyText) {
    copy.hidden = false;
    copy.onclick = async () => {
      try { await navigator.clipboard.writeText(opts.copyText()); copy.textContent = 'Copied'; }
      catch { copy.textContent = 'Select and copy'; }
      setTimeout(() => { copy.textContent = 'Copy'; }, 1600);
    };
  } else copy.hidden = true;
  $('#modal').hidden = false;
}
function closeModal() { $('#modal').hidden = true; }

function openBuildSheet() {
  openModal(`Build sheet · ${(S.doc.meta && S.doc.meta.title) || 'bench'}`,
    BS.render(S.doc, S.compiled), { copyText: () => BS.plainText(S.doc) });
}

function openPartLab() {
  const box = el('div');
  box.appendChild(el('p', { class: 'muted', html:
    'Paste a manufacturer <code>.MODEL</code> card (the kind that ships with LTspice) '
    + 'and it becomes a simulatable part. Or paste raw datasheet text and it will fish '
    + 'out hFE, V<sub>CE(sat)</sub>, R<sub>DS(on)</sub>, V<sub>F</sub>, output drive and '
    + 'detection voltage, then invert the device equations to recover model parameters. '
    + 'Imported models appear in the model dropdown of any matching part.' }));
  const ta = el('textarea', { placeholder:
    '.model 2N3904 NPN(Is=6.734f Bf=416.4 Vaf=74.03 Br=.7371 Rc=1 Cje=4.493p Cjc=3.638p Tf=301.2p)\n\n'
    + '...or...\n\nDC Current Gain  hFE  IC = 10 mA   100 to 300\nVCE(sat)  0.2 V\nVBE(on)  0.65 V' });
  box.appendChild(ta);
  const out = el('div');
  box.appendChild(el('div', { style: 'display:flex;gap:.4rem;margin:.6rem 0' }, [
    el('button', { class: 'btn', text: 'Read it', onclick: () => {
      out.textContent = '';
      const txt = ta.value;
      const cards = MODELS.importSpice(txt);
      if (cards.length) {
        for (const m of cards) S.models.set(m.name, m);
        out.appendChild(el('p', { html: `Imported <b>${cards.length}</b> SPICE model${cards.length > 1 ? 's' : ''}: `
          + cards.map(c => `<code>${c.name}</code> (${c.kind}${c.type ? ' ' + c.type : ''})`).join(', ') }));
        out.appendChild(el('pre', { text: cards.map(c => Object.entries(c)
          .filter(([k]) => !['raw', 'spread', 'datasheet'].includes(k))
          .map(([k, v]) => `${k} = ${v}`).join('\n')).join('\n\n') }));
      } else {
        const sc = MODELS.scrapeDatasheet(txt);
        if (!sc.kind) { out.appendChild(el('p', { class: 'muted', text: 'Could not tell what kind of part that is. A .MODEL card is the surest route.' })); }
        else {
          const model = MODELS.buildModel(sc.kind, sc.found);
          model.name = (/^\s*([A-Z0-9][A-Z0-9\-]{2,})/im.exec(txt) || [, 'imported'])[1];
          S.models.set(model.name, model);
          out.appendChild(el('p', { html: `Read it as a <b>${sc.kind}</b> and built <code>${model.name}</code>.` }));
          out.appendChild(el('pre', { text: sc.notes.join('\n') }));
          out.appendChild(el('pre', { text: Object.entries(model)
            .filter(([k]) => !['raw', 'spread', 'datasheet'].includes(k))
            .map(([k, v]) => `${k} = ${typeof v === 'object' ? JSON.stringify(v) : v}`).join('\n') }));
          if (model.spread) {
            out.appendChild(el('p', { class: 'muted', html:
              'This part carries a tolerance spread, so the <b>corner check</b> below can tell you '
              + 'whether your circuit still works with a weak sample and a strong one.' }));
          }
        }
      }
      renderInspector();
    } }),
    el('button', { class: 'btn', text: 'Corner check the bench', onclick: () => {
      out.textContent = '';
      out.appendChild(el('p', { class: 'muted', text: 'Running the bench at min / typical / max for every part that has a tolerance spread…' }));
      setTimeout(() => { out.textContent = ''; out.appendChild(cornerReport()); }, 30);
    } }),
  ]));
  box.appendChild(out);
  openModal('Part lab', box);
}

/** Re-run the current bench with weak / typical / strong samples of every
 *  part that carries a spread. This is the question a datasheet actually
 *  answers: does it still work with the parts you will really be sent? */
function cornerReport() {
  const wrap = el('div');
  const base = DOC.deserialize(DOC.serialize(S.doc));
  const spreadParts = base.parts.filter(p => typeof p.params?.model === 'object' && p.params.model.spread);
  const rows = [];
  for (const mode of ['min', 'typ', 'max']) {
    const d = DOC.deserialize(DOC.serialize(S.doc));
    for (const p of d.parts) {
      if (typeof p.params?.model === 'object' && p.params.model.spread) {
        p.params.model = MODELS.sample(p.params.model, mode);
      }
      if (p.partId === 'trigger1381' && p.params) {
        const v = PARTS.trigger1381.spec(p.params.variant);
        if (!v) continue;                // unknown name: simulate it as saved
        const t = MODELS.detectorFromDatasheet({ vdet: v.vtrip, vhyst: v.vhyst, tolPct: 2.4 });
        const s = MODELS.sample(t, mode);
        p.params.vhyst = s.vhyst;
      }
    }
    let r;
    try { r = compile(d, { sim: { dtMax: 1e-3 } }); } catch (e) { rows.push([mode, 'failed to build', '', '']); continue; }
    const ckt = r.circuit; ckt.dt = 1e-6;
    const watch = (d.meta && d.meta.watch) || [];
    let lo = 1e9, hi = -1e9, edges = 0, prev = null;
    const tEnd = 6;
    while (ckt.t < tEnd) {
      ckt.step();
      if (watch.length) {
        const v = ckt.vn(watch[watch.length - 1]);
        if (v < lo) lo = v; if (v > hi) hi = v;
        const on = v > (hi + lo) / 2;
        if (prev !== null && on !== prev) edges++;
        prev = on;
      }
    }
    const moved = r.body ? Math.hypot(r.body.x - (d.chassis.x ?? 0), r.body.y - (d.chassis.y ?? 0)) : null;
    rows.push([mode, `${lo === 1e9 ? '—' : lo.toFixed(2)} … ${hi === -1e9 ? '—' : hi.toFixed(2)} V`,
      `${Math.floor(edges / 2)}`, moved == null ? '—' : `${(moved * 1000).toFixed(0)} mm`]);
  }
  wrap.appendChild(el('p', { class: 'muted', html:
    `${spreadParts.length ? spreadParts.length + ' part(s) with an imported tolerance spread, plus ' : ''}`
    + 'voltage-detector trip tolerance. Six seconds of simulated life per corner.' }));
  const t = el('table');
  t.innerHTML = '<thead><tr><th>Corner</th><th>Watched net swing</th><th>Cycles in 6 s</th><th>Distance travelled</th></tr></thead><tbody>'
    + rows.map(r => `<tr><td>${r[0]}</td><td>${r[1]}</td><td>${r[2]}</td><td>${r[3]}</td></tr>`).join('') + '</tbody>';
  wrap.appendChild(t);
  wrap.appendChild(el('p', { class: 'muted', text:
    'If the three rows look much alike, the design tolerates real components. If one of them stops cycling or stops moving, that is the corner that will bite you on the bench.' }));
  return wrap;
}

/* -------------------------------------------------------------- controls */
function toggleRun() {
  S.running = !S.running;
  $('#run').textContent = S.running ? '❚❚ Pause' : '▶ Life';
  $('#run').setAttribute('aria-pressed', String(S.running));
  lastFrame = performance.now();
}

function installControls() {
  $('#run').addEventListener('click', toggleRun);
  $('#reset').addEventListener('click', () => { resetSim(); S.dirty = true; });
  $('#fit').addEventListener('click', fitView);
  $('#tool-solder').addEventListener('click', () => setTool(S.tool === 'wire' ? 'select' : 'wire'));
  $('#tool-gnd').addEventListener('click', () => setTool(S.tool === 'gnd' ? 'select' : 'gnd'));
  $('#tool-del').addEventListener('click', () => setTool(S.tool === 'del' ? 'select' : 'del'));
  $('#build').addEventListener('click', openBuildSheet);
  $('#lab').addEventListener('click', openPartLab);
  $('#modalclose').addEventListener('click', closeModal);
  $('#modal').addEventListener('click', e => { if (e.target.id === 'modal') closeModal(); });
  window.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

  const sp = $('#speed');
  sp.addEventListener('input', () => {
    S.speed = Math.pow(10, +sp.value);
    $('#speedv').textContent = S.speed >= 1 ? `${S.speed.toFixed(S.speed < 10 ? 1 : 0)}×` : `${S.speed.toFixed(2)}×`;
  });
  const sun = $('#sun');
  sun.addEventListener('input', () => {
    S.sun = +sun.value;
    $('#sunv').textContent = `${Math.round(S.sun * 100)}%`;
    applySun(); S.dirty = true;
  });
  $('#trail').addEventListener('click', e => {
    S.trail = !S.trail;
    e.currentTarget.setAttribute('aria-pressed', String(S.trail));
    S.dirty = true;
  });
  $('#recentre').addEventListener('click', () => {
    const c = S.compiled;
    if (c && c.body) {
      c.body.x = S.doc.chassis.x ?? 0.25; c.body.y = S.doc.chassis.y ?? 0.48;
      c.body.theta = S.doc.chassis.theta ?? 0;
      c.body.vx = c.body.vy = c.body.omega = 0; c.body.trail.length = 0;
      S.dirty = true;
    }
  });
  $('#scope-zoom-in').addEventListener('click', () => { S.scope.window = Math.max(1e-4, S.scope.window / 2.5); S.dirty = true; renderReadout(); });
  $('#scope-zoom-out').addEventListener('click', () => { S.scope.window = Math.min(600, S.scope.window * 2.5); S.dirty = true; renderReadout(); });

  /* mobile tabs */
  const panes = [['bin', 'Parts'], ['benchwrap', 'Bench'], ['scopewrap', 'Scope + Arena'], ['insp', 'Inspector']];
  const tabs = $('#tabs');
  const show = id => {
    for (const [p] of panes) $('#' + p).hidden = (p !== id);
    [...tabs.children].forEach(b => b.setAttribute('aria-pressed', String(b.dataset.p === id)));
    Object.values(canvases).forEach(c => c.fit());
    S.dirty = true;
  };
  for (const [id, name] of panes) {
    const b = el('button', { class: 'btn btn--sm', text: name, onclick: () => show(id) });
    b.dataset.p = id;
    tabs.appendChild(b);
  }
  const mq = window.matchMedia('(max-width:1040px)');
  const sync = () => {
    if (mq.matches) show('benchwrap');
    else { for (const [p] of panes) $('#' + p).hidden = false; Object.values(canvases).forEach(c => c.fit()); }
  };
  mq.addEventListener('change', sync);
  sync();
}

/* ------------------------------------------------------------------- boot */
function boot() {
  setupCanvas('bench'); setupCanvas('scope'); setupCanvas('arena');
  // The document has to exist before anything that reads it. setTool ->
  // setHint wants S.doc.meta, so load the bench first.
  S.doc = DOC.relayout(loadPreset('se_1381'));
  buildBin(); buildPresetMenu(); installControls(); installBench();
  setTool('select');
  resetSim();
  fitView();
  setHint();
  renderReadout();
  requestAnimationFrame(frame);
  window.BEAM = { S, DOC, recompile, compile, PARTS, MODELS, BS, toNetlistText };
}
if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
else boot();
