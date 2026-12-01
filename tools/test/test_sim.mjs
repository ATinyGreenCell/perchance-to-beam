/* Numerical validation of the BEAM circuit engine.
   Every assertion compares the solver against an analytic result or a
   datasheet-level fact. Run: node tools/test/test_sim.mjs            */
import { Circuit } from '../../studio/js/sim/circuit.js';
import * as D from '../../studio/js/sim/devices.js';

let pass = 0, fail = 0;
const fmt = (v, u = '') => (Math.abs(v) < 1e-3 && v !== 0 ? v.toExponential(3) : v.toFixed(5)) + u;
function near(label, got, want, tolRel, abs = 0) {
  const err = Math.abs(got - want);
  const lim = Math.abs(want) * tolRel + abs;
  if (err <= lim) { pass++; console.log(`  ok   ${label}: ${fmt(got)} (want ${fmt(want)}, +-${fmt(lim)})`); }
  else { fail++; console.log(`  FAIL ${label}: ${fmt(got)} want ${fmt(want)} +-${fmt(lim)}  err=${fmt(err)}`); }
}
function ok(label, cond, extra = '') {
  if (cond) { pass++; console.log(`  ok   ${label} ${extra}`); }
  else { fail++; console.log(`  FAIL ${label} ${extra}`); }
}
const head = s => console.log(`\n--- ${s}`);

/* 1. resistive divider --------------------------------------------------- */
head('DC: resistive divider');
{
  const c = new Circuit();
  c.add(new D.VSource('V1', 'vcc', 'gnd', 5));
  c.add(new D.Resistor('R1', 'vcc', 'mid', 10000));
  c.add(new D.Resistor('R2', 'mid', 'gnd', 4700));
  c.build(); c.dt = 1e-6; c.run(1e-3);
  near('V(mid)', c.vn('mid'), 5 * 4700 / 14700, 1e-4, 1e-5);
  near('I(V1)', Math.abs(c.elements[0].current(c)), 5 / 14700, 1e-3, 1e-9);
}

/* 2. RC step response ---------------------------------------------------- */
head('Transient: RC charge against exp(-t/RC)');
{
  const R = 10000, C = 10e-6, tau = R * C;
  const c = new Circuit({ dtMax: tau / 200 });
  c.add(new D.VSource('V1', 'vcc', 'gnd', 5));
  c.add(new D.Resistor('R1', 'vcc', 'out', R));
  c.add(new D.Capacitor('C1', 'out', 'gnd', C, 0));
  c.build(); c.dt = 1e-7;
  c.run(tau);     near('V at 1 tau', c.vn('out'), 5 * (1 - Math.exp(-1)), 2e-3, 2e-3);
  c.run(3 * tau); near('V at 3 tau', c.vn('out'), 5 * (1 - Math.exp(-3)), 2e-3, 2e-3);
  c.run(5 * tau); near('V at 5 tau', c.vn('out'), 5 * (1 - Math.exp(-5)), 3e-3, 3e-3);
}

/* 3. RL time constant ---------------------------------------------------- */
head('Transient: RL current ramp');
{
  const R = 100, L = 10e-3, tau = L / R;
  const c = new Circuit({ dtMax: tau / 100 });
  c.add(new D.VSource('V1', 'vcc', 'gnd', 5));
  c.add(new D.Resistor('R1', 'vcc', 'a', R));
  const l = c.add(new D.Inductor('L1', 'a', 'gnd', L));
  c.build(); c.dt = 1e-8;
  c.run(tau);
  near('I at 1 tau', c.ib(l.k), (5 / R) * (1 - Math.exp(-1)), 5e-3, 1e-5);
}

/* 4. diode forward drop -------------------------------------------------- */
head('Nonlinear: diode operating point');
{
  const c = new Circuit();
  c.add(new D.ISource('I1', 'gnd', 'a', 1e-3));     // 1 mA into the anode
  c.add(new D.Diode('D1', 'a', 'gnd', '1N4148'));
  c.build(); c.dt = 1e-6; c.run(1e-3);
  const vf = c.vn('a');
  ok('1N4148 Vf at 1 mA in 0.55..0.75 V', vf > 0.55 && vf < 0.75, `= ${fmt(vf)} V`);
  const c2 = new Circuit();
  c2.add(new D.ISource('I1', 'gnd', 'a', 0.02));
  c2.add(new D.Diode('D1', 'a', 'gnd', 'LED_RED'));
  c2.build(); c2.dt = 1e-6; c2.run(1e-3);
  const vled = c2.vn('a');
  ok('red LED Vf at 20 mA in 1.7..2.3 V', vled > 1.7 && vled < 2.3, `= ${fmt(vled)} V`);
}

/* 5. BJT current gain and saturation ------------------------------------- */
head('Nonlinear: 2N3904 gain + saturation');
{
  const c = new Circuit();
  c.add(new D.VSource('VCC', 'vcc', 'gnd', 5));
  c.add(new D.Resistor('RC', 'vcc', 'col', 1000));
  c.add(new D.ISource('IB', 'gnd', 'b', 10e-6));    // 10 uA base drive
  const q = c.add(new D.BJT('Q1', 'col', 'b', 'gnd', '2N3904'));
  c.build(); c.dt = 1e-7; c.run(1e-3);
  const beta = q.ic / q.ib;
  ok('hFE in 80..400 at Ib=10uA', beta > 80 && beta < 400, `= ${beta.toFixed(0)}`);
  ok('Vbe in 0.55..0.75 V', q.vbe > 0.55 && q.vbe < 0.75, `= ${fmt(q.vbe)} V`);
  // hard drive -> saturation
  const c2 = new Circuit();
  c2.add(new D.VSource('VCC', 'vcc', 'gnd', 5));
  c2.add(new D.Resistor('RC', 'vcc', 'col', 100));
  c2.add(new D.Resistor('RB', 'vcc', 'b', 4700));
  const q2 = c2.add(new D.BJT('Q1', 'col', 'b', 'gnd', '2N3904'));
  c2.build(); c2.dt = 1e-7; c2.run(1e-3);
  ok('Vce(sat) < 0.25 V when driven hard', c2.vn('col') < 0.25, `= ${fmt(c2.vn('col'))} V`);
}

/* 6. CMOS inverter transfer --------------------------------------------- */
head('Logic: CMOS inverter');
{
  function invOut(vin) {
    const c = new Circuit();
    c.add(new D.VSource('VDD', 'vdd', 'gnd', 5));
    c.add(new D.VSource('VIN', 'in', 'gnd', vin));
    c.add(new D.CmosInverter('U1', 'in', 'out', 'vdd', 'gnd'));
    c.add(new D.Resistor('RL', 'out', 'gnd', 1e6));
    c.build(); c.dt = 1e-7; c.run(1e-4);
    return c.vn('out');
  }
  ok('in=0 V  -> out high', invOut(0) > 4.8, `= ${fmt(invOut(0))} V`);
  ok('in=5 V  -> out low',  invOut(5) < 0.2, `= ${fmt(invOut(5))} V`);
  near('in=Vdd/2 -> out = Vdd/2', invOut(2.5), 2.5, 0.05, 0.05);
  // output drive: 74HC-class part should hold up under a 1 k load
  const c = new Circuit();
  c.add(new D.VSource('VDD', 'vdd', 'gnd', 5));
  c.add(new D.VSource('VIN', 'in', 'gnd', 0));
  c.add(new D.CmosInverter('U1', 'in', 'out', 'vdd', 'gnd'));
  c.add(new D.Resistor('RL', 'out', 'gnd', 1000));
  c.build(); c.dt = 1e-7; c.run(1e-4);
  ok('drives 1k to >4.5 V', c.vn('out') > 4.5, `= ${fmt(c.vn('out'))} V`);
}

/* 7. THE Nv NEURON ------------------------------------------------------- */
head('BEAM: Nv neuron pulse width');
{
  // A single grounded Nv: input through R to the rail, C couples the previous
  // stage's edge in. Fire it with a step and measure how long the output
  // stays flipped. Classic result: t ~ R*C*ln(Vdd/(Vdd-Vth)) = 0.69*R*C
  // for a threshold at mid-rail.
  const R = 1e6, C = 0.22e-6;
  const c = new Circuit({ dtMax: 1e-4 });
  c.add(new D.VSource('VDD', 'vdd', 'gnd', 5));
  // drive node: steps 0 -> 5 V at t = 1 ms
  c.add(new D.VSource('DRV', 'drv', 'gnd', t => (t < 1e-3 ? 0 : 5)));
  c.add(new D.Capacitor('C1', 'drv', 'nin', C, 0));
  c.add(new D.Resistor('R1', 'nin', 'gnd', R));
  c.add(new D.CmosInverter('U1', 'nin', 'nout', 'vdd', 'gnd'));
  c.build(); c.dt = 1e-7;
  c.run(1e-3);
  ok('before edge: input low, output high', c.vn('nin') < 0.1 && c.vn('nout') > 4.8);
  // after the rising edge the input is yanked high, so the output goes low
  let tFall = null, tRise = null;
  while (c.t < 1e-3 + 2.5 * R * C) {
    const before = c.vn('nout');
    c.step();
    const after = c.vn('nout');
    if (tFall === null && before > 2.5 && after <= 2.5) tFall = c.t;
    if (tFall !== null && tRise === null && before < 2.5 && after >= 2.5) tRise = c.t;
  }
  ok('output pulsed low then recovered', tFall !== null && tRise !== null,
     `tFall=${tFall && fmt(tFall)} tRise=${tRise && fmt(tRise)}`);
  if (tFall !== null && tRise !== null) {
    const width = tRise - tFall;
    const theory = R * C * Math.log(2);
    near('pulse width ~ 0.69 RC', width, theory, 0.20, 2e-3);
    console.log(`       (R=1M C=0.22u -> RC=${fmt(R * C)} s, measured ${fmt(width)} s)`);
  }
}

/* 8. Nv pulse width scales with RC -------------------------------------- */
head('BEAM: Nv pulse width scales linearly in RC');
{
  function pulseWidth(R, C) {
    const c = new Circuit({ dtMax: R * C / 50 });
    c.add(new D.VSource('VDD', 'vdd', 'gnd', 5));
    c.add(new D.VSource('DRV', 'drv', 'gnd', t => (t < R * C ? 0 : 5)));
    c.add(new D.Capacitor('C1', 'drv', 'nin', C, 0));
    c.add(new D.Resistor('R1', 'nin', 'gnd', R));
    c.add(new D.CmosInverter('U1', 'nin', 'nout', 'vdd', 'gnd'));
    c.build(); c.dt = 1e-9;
    let tFall = null, tRise = null;
    while (c.t < R * C * 6) {
      const b = c.vn('nout'); c.step(); const a = c.vn('nout');
      if (tFall === null && b > 2.5 && a <= 2.5) tFall = c.t;
      else if (tFall !== null && tRise === null && b < 2.5 && a >= 2.5) tRise = c.t;
    }
    return tRise - tFall;
  }
  const w1 = pulseWidth(1e6, 0.1e-6);
  const w2 = pulseWidth(1e6, 0.47e-6);
  const w3 = pulseWidth(2.2e6, 0.1e-6);
  console.log(`       1M/0.1u=${fmt(w1)}s  1M/0.47u=${fmt(w2)}s  2.2M/0.1u=${fmt(w3)}s`);
  near('C x4.7 -> width x4.7', w2 / w1, 4.7, 0.10);
  near('R x2.2 -> width x2.2', w3 / w1, 2.2, 0.10);
}

/* 9. solar cell I-V ------------------------------------------------------ */
head('BEAM: solar cell I-V curve');
{
  function cell(load, sun) {
    const c = new Circuit();
    const s = c.add(new D.SolarCell('SC', 'p', 'gnd', { cells: 4, isc: 0.022, voc: 3.7, sun }));
    c.add(new D.Resistor('RL', 'p', 'gnd', load));
    c.build(); c.dt = 1e-6; c.run(1e-3);
    return { v: c.vn('p'), i: c.vn('p') / load };
  }
  const oc = cell(1e9, 1);
  near('Voc at full sun ~ 3.7 V', oc.v, 3.7, 0.08);
  const sc = cell(0.5, 1);
  near('Isc at full sun ~ 22 mA', sc.i, 0.022, 0.12, 1e-4);
  const dim = cell(1e9, 0.05);
  ok('Voc drops in shade', dim.v < oc.v - 0.2, `${fmt(dim.v)} V at 5% sun vs ${fmt(oc.v)} V`);
  const mp = cell(180, 1);
  console.log(`       at 180 ohm: ${fmt(mp.v)} V x ${fmt(mp.i * 1000)} mA = ${fmt(mp.v * mp.i * 1000)} mW`);
}

/* 10. 1381 solar engine -------------------------------------------------- */
head('BEAM: 1381 solar engine fires and recharges');
{
  const c = new Circuit({ dtMax: 2e-4 });
  const sc = c.add(new D.SolarCell('SC', 'vdd', 'gnd', { cells: 5, isc: 0.020, voc: 4.5, sun: 1 }));
  c.add(new D.Capacitor('C1', 'vdd', 'gnd', 4700e-6, 0));
  const tr = c.add(new D.VoltageTrigger('U1', 'vdd', 'trig', 'gnd', { vtrip: 2.4, vhyst: 0.06, vpor: 0.85 }));
  c.add(new D.Resistor('RB', 'trig', 'qb', 2200));
  const q = c.add(new D.BJT('Q1', 'vdd', 'qb', 'mot', '2N3904'));
  const m = c.add(new D.Motor('M1', 'mot', 'gnd', { rm: 8, ke: 0.0021, kt: 0.0021 }));
  c.build(); c.dt = 1e-5;
  let fires = 0, prev = false, firstFire = null, peak = 0;
  const tEnd = 40;
  while (c.t < tEnd) {
    c.step();
    peak = Math.max(peak, c.vn('vdd'));
    const now = tr.state;
    if (now && !prev) { fires++; if (firstFire === null) firstFire = c.t; }
    prev = now;
  }
  ok('trigger fired at least twice in 40 s', fires >= 2, `fires=${fires} first at ${fmt(firstFire)} s`);
  ok('cap reached the 2.4 V trip point', peak >= 2.38, `peak=${fmt(peak)} V`);
  ok('motor actually turned', Math.abs(m.theta) > 0.05, `theta=${fmt(m.theta)} rad`);
  if (fires >= 2) console.log(`       mean period ~ ${fmt((c.t - firstFire) / Math.max(fires - 1, 1))} s`);
}

/* 11. motor no-load speed ------------------------------------------------ */
head('Mechanical: motor no-load speed = V/Ke');
{
  const c = new Circuit({ dtMax: 1e-4 });
  c.add(new D.VSource('V1', 'p', 'gnd', 3));
  const m = c.add(new D.Motor('M1', 'p', 'gnd', { rm: 8, lm: 1e-3, ke: 0.0021, kt: 0.0021, j: 2e-8, bv: 1e-9, tc: 0 }));
  c.build(); c.dt = 1e-7; c.run(0.5);
  near('omega -> V/Ke', m.omega, 3 / 0.0021, 0.06);
  console.log(`       ${fmt(m.omega)} rad/s = ${m.rpm.toFixed(0)} rpm`);
}

/* 12. microcore ring ----------------------------------------------------- */
head('BEAM: 3-neuron Nv ring oscillates (microcore)');
{
  const R = 1e6, C = 0.22e-6, N = 3;
  const c = new Circuit({ dtMax: 1e-4 });
  c.add(new D.VSource('VDD', 'vdd', 'gnd', 5));
  for (let i = 0; i < N; i++) {
    const nin = `n${i}in`, nout = `n${i}out`, prevOut = `n${(i + N - 1) % N}out`;
    c.add(new D.Capacitor(`C${i}`, prevOut, nin, C, i === 0 ? 2.5 : 0));
    c.add(new D.Resistor(`R${i}`, nin, 'gnd', R));
    c.add(new D.CmosInverter(`U${i}`, nin, nout, 'vdd', 'gnd'));
  }
  c.build(); c.dt = 1e-7;
  let edges = 0, prev = c.vn('n0out') > 2.5;
  while (c.t < 3) {
    c.step();
    const now = c.vn('n0out') > 2.5;
    if (now !== prev) edges++;
    prev = now;
  }
  ok('ring is self-oscillating', edges >= 4, `edges on n0 = ${edges} in 3 s`);
  if (edges >= 4) console.log(`       ~${(edges / 2 / 3).toFixed(2)} Hz  (a travelling wave of N pulses: 1/(N*0.69*RC) = ${(1 / (N * 0.69 * R * C)).toFixed(2)} Hz)`);
}

console.log(`\n${'='.repeat(60)}\n  ${pass} passed, ${fail} failed\n${'='.repeat(60)}`);
process.exit(fail ? 1 : 0);
