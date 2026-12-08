#!/usr/bin/env node
/* Measure the Studio's solar engines. The figures on the compendium's solar
   engines page come from this script, so anyone can re-run them.

   Each engine gets 20 s of full sun on the bench. A dump starts when the motor
   current rises past 5 mA and ends once it has stayed under 1 mA for 50 ms.
   For each dump it records the rail before and after, how long it lasted, and
   where the charge went: through the motor, into the 2N3904's base, or out of
   the 2N3906's base through R1. The panel keeps charging during a dump, so the
   motor can take more energy than the capacitor gives up.

     node tools/measure_se.mjs          every engine and variant below (or: all)
     node tools/measure_se.mjs flyback  the 1381 engine without its flyback diode
     node tools/measure_se.mjs dim      both engines in a quarter and a tenth of full sun
*/
import { loadPreset } from '../studio/js/presets.js';
import { compile } from '../studio/js/netlist.js';

const T = 20;

/** A preset with R1 changed and, for the 1381 engine, `rdet` added between
 *  the detector's output and the 2N3904's base, so the detector cannot pull
 *  the base down against the latch when its output drops. */
function variant(id, { r1, rdet, noFlyback, sun } = {}) {
  const d = loadPreset(id);
  if (sun != null) d.parts.find(p => p.name === 'SC1').params.sun = sun;
  if (r1) d.parts.find(p => p.name === 'R1').params.r = r1;
  if (rdet) {
    const trig = d.joints.find(j => j.rail === 'trig');
    const u1 = d.parts.find(p => p.name === 'U1');
    const r2 = { uid: 'rdet', partId: 'resistor', name: 'R2', x: 108, y: 60, rot: 0, pkg: 'tht', params: { r: rdet }, leads: {} };
    d.parts.push(r2);
    trig.members = trig.members.filter(m => !(m.uid === u1.uid && m.pin === 'out'));
    trig.members.push({ uid: r2.uid, pin: 'b' });
    d.joints.push({ id: 99, x: 100, y: 60, rail: 'det', members: [{ uid: u1.uid, pin: 'out' }, { uid: r2.uid, pin: 'a' }] });
  }
  if (noFlyback) {
    const d1 = d.parts.find(p => p.name === 'D1');
    d.parts = d.parts.filter(p => p !== d1);
    for (const j of d.joints) j.members = j.members.filter(m => m.uid !== d1.uid);
  }
  return d;
}

function measure(label, d) {
  const { circuit: c } = compile(d, { sim: { dtMax: 2e-4 } });
  c.dt = 1e-6;
  const el = n => c.elements.find(e => e.name === n);
  const q1 = el('Q1'), q2 = el('Q2'), m1 = el('M1');
  const cap = el('C1').c;
  const dumps = [];
  let cur = null, last = null, vmaxMotor = -1e9, overshoot = -1e9;
  while (c.t < T) {
    const t0 = c.t;
    c.step();
    const dt = c.t - t0;
    const vp = c.vn('V+'), vm = c.vn('motor'), im = m1.i;
    vmaxMotor = Math.max(vmaxMotor, vm);
    overshoot = Math.max(overshoot, vm - vp);
    if (!cur && im > 5e-3) {
      cur = { t: t0, v0: last ? last.vp : vp, qm: 0, qb1: 0, qb2: 0, em: 0, ipk: 0, ib1pk: 0 };
    }
    if (cur) {
      cur.qm += im * dt;
      cur.qb1 += Math.max(q1.ib, 0) * dt;
      cur.qb2 += Math.max(-q2.ib, 0) * dt;
      cur.em += (vp - vm) * im * dt;
      cur.ipk = Math.max(cur.ipk, im);
      cur.ib1pk = Math.max(cur.ib1pk, q1.ib);
      // A latch can flicker on and off for a few milliseconds as it lets go,
      // so the dump only ends once the motor has stayed off for 50 ms.
      if (im < 1e-3) {
        if (cur.offAt == null) { cur.offAt = c.t; cur.v1 = vp; }
        else if (c.t - cur.offAt > 0.05) {
          cur.dur = cur.offAt - cur.t;
          dumps.push(cur); cur = null;
        }
      } else cur.offAt = null;
    }
    last = { vp };
  }
  const full = dumps.slice(1);                  // the first dump starts from an empty cap's first charge
  const avg = f => full.reduce((s, x) => s + f(x), 0) / Math.max(full.length, 1);
  const gaps = full.map((x, i) => x.t - (i ? full[i - 1].t + full[i - 1].dur : dumps[0].t + dumps[0].dur));
  const r = {
    label, dumps: dumps.length,
    trip: avg(x => x.v0), letGo: avg(x => x.v1), dur: avg(x => x.dur),
    recharge: gaps.length ? gaps.reduce((a, b) => a + b, 0) / gaps.length : NaN,
    ipk: avg(x => x.ipk), ib1pk: avg(x => x.ib1pk),
    eCap: avg(x => 0.5 * cap * (x.v0 * x.v0 - x.v1 * x.v1)), eMotor: avg(x => x.em),
    shareMotor: avg(x => x.qm / (x.qm + x.qb1 + x.qb2)),
    shareB1: avg(x => x.qb1 / (x.qm + x.qb1 + x.qb2)),
    shareB2: avg(x => x.qb2 / (x.qm + x.qb1 + x.qb2)),
    revs: Math.abs(m1.theta) / (2 * Math.PI),
    vmaxMotor, overshoot, failures: c.stats.failures,
  };
  return r;
}

function show(r) {
  const f = (v, n = 2) => Number.isFinite(v) ? v.toFixed(n) : '-';
  console.log(`\n${r.label}`);
  console.log(`  dumps in ${T} s: ${r.dumps}   (solver failures: ${r.failures})`);
  console.log(`  rail: fires at ${f(r.trip)} V, lets go at ${f(r.letGo)} V`);
  console.log(`  dump lasts ${f(r.dur * 1e3, 0)} ms, recharge ${f(r.recharge, 2)} s`);
  console.log(`  peak motor current ${f(r.ipk * 1e3, 0)} mA, peak 2N3904 base current ${f(r.ib1pk * 1e3, 1)} mA`);
  console.log(`  energy per dump: ${f(r.eCap * 1e3, 1)} mJ out of the cap, ${f(r.eMotor * 1e3, 1)} mJ into the motor`);
  console.log(`  charge: ${f(r.shareMotor * 100, 0)}% motor, ${f(r.shareB1 * 100, 0)}% 2N3904 base, ${f(r.shareB2 * 100, 1)}% 2N3906 base`);
  console.log(`  output shaft: ${f(r.revs, 2)} turns in ${T} s`);
  console.log(`  motor node peak ${f(r.vmaxMotor)} V, at most ${f(r.overshoot)} V above the rail`);
}

const mode = process.argv[2] ?? 'all';
if (!['all', 'dim', 'flyback'].includes(mode)) {
  console.error('usage: node tools/measure_se.mjs [all | flyback | dim]');
  process.exit(2);
}
if (mode === 'dim') {
  for (const sun of [0.25, 0.1]) {
    show(measure(`1381 engine, sun ${sun}`, variant('se_1381', { sun })));
    show(measure(`FLED engine, sun ${sun}`, variant('se_type1', { sun })));
  }
} else if (mode === 'flyback') {
  show(measure('1381 engine, with D1', variant('se_1381')));
  show(measure('1381 engine, D1 removed', variant('se_1381', { noFlyback: true })));
} else {
  show(measure('1381 engine as archived (R1 = 2.2k)', variant('se_1381')));
  show(measure('1381 engine, R1 = 10k, 2.2k from the detector', variant('se_1381', { r1: 10e3, rdet: 2.2e3 })));
  show(measure('1381 engine, R1 = 22k, 2.2k from the detector', variant('se_1381', { r1: 22e3, rdet: 2.2e3 })));
  show(measure('1381 engine, R1 = 10k, detector straight to the base', variant('se_1381', { r1: 10e3 })));
  show(measure('FLED engine as archived (R1 = 2.2k)', variant('se_type1')));
  show(measure('FLED engine, R1 = 10k', variant('se_type1', { r1: 10e3 })));
}
