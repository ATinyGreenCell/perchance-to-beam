/* ===========================================================================
   The classics, as buildable documents.

   These are not demos of the simulator; they are the circuits BEAM was made
   of. Positions are in millimetres on the workbench. Leads are generated
   automatically as straight runs from each pin to the solder joint it belongs
   to -- which is exactly how these things get built in real life: no board,
   no traces, just component legs bent to meet and a blob of solder.
   =========================================================================== */
import { PARTS } from './parts.js';

let seq = 0;
function doc(meta) {
  const d = {
    meta, parts: [], joints: [], wires: [],
    chassis: { mass: 0.045, w: 0.062, h: 0.046, x: 0.25, y: 0.48, theta: 0 },
    world: { preset: 'tabletop' },
  };
  let jid = 0;
  d._place = (partId, name, x, y, params = {}, extra = {}) => {
    const inst = Object.assign({
      uid: `p${++seq}`, partId, name, x, y, rot: 0, pkg: 'tht',
      params, leads: {},
    }, extra);
    d.parts.push(inst);
    return inst;
  };
  d._solder = (x, y, rail, members) => {
    const j = { id: ++jid, x, y, rail: rail || null,
      members: members.map(([i, p]) => ({ uid: i.uid, pin: p })) };
    d.joints.push(j);
    return j;
  };
  return d;
}

/* ------------------------------------------------------------------------- */
export const PRESETS = {

  nv_neuron: () => {
    const d = doc({
      title: 'Nv neuron',
      family: 'Nervous network',
      blurb: 'One resistor, one capacitor, one inverter. Tilden\'s nervous '
           + 'neuron: it does not compute, it waits. Feed its input an edge and '
           + 'the output flips for about 0.69 x R x C, then relaxes back. Chain '
           + 'them and the waiting becomes a gait. U0 here is not part of the '
           + 'neuron -- it is a Schmitt inverter wired as a free-running clock, '
           + 'just to supply the edges so you can watch U1 answer them.',
      watch: ['pace', 'nv_in', 'nv_out'],
      tryThis: 'Change R1 from 1M to 220k and watch the pulse get about five '
             + 'times shorter while the pacemaker keeps its own time. That one '
             + 'number is very nearly the whole of BEAM "programming".',
    });
    const bat = d._place('battery', 'BAT', 20, 116, { v: 5 });
    // pacemaker: a Schmitt inverter with R from output back to input
    const u0  = d._place('inv_single', 'U0', 76, 36, { variant: '74HC14 (Schmitt)' });
    const r0  = d._place('resistor', 'R0', 76, 8, { r: 1e6 });
    const c0  = d._place('cap', 'C0', 40, 64, { c: 1e-6 });
    // the neuron under test
    const c1  = d._place('cap', 'C1', 132, 36, { c: 0.22e-6 });
    const r1  = d._place('resistor', 'R1', 176, 76, { r: 1e6 });
    const u1  = d._place('inv_single', 'U1', 212, 36, { variant: '74HC04 (buffered)' });
    const led = d._place('led', 'D1', 272, 36, { model: 'LED_RED' });
    const rl  = d._place('resistor', 'R2', 272, 76, { r: 1000 });
    const g   = d._place('gnd', 'GND', 20, 118);
    d._solder(20, 96, 'V+', [[bat, 'p'], [u0, 'vdd'], [u1, 'vdd']]);
    d._solder(20, 118, 'gnd', [[bat, 'n'], [u0, 'gnd'], [u1, 'gnd'],
                               [c0, 'b'], [r1, 'b'], [rl, 'b'], [g, 'g']]);
    d._solder(50, 36, 'pace_in', [[r0, 'a'], [u0, 'in'], [c0, 'a']]);
    d._solder(106, 36, 'pace', [[u0, 'out'], [r0, 'b'], [c1, 'a']]);
    d._solder(176, 36, 'nv_in', [[c1, 'b'], [r1, 'a'], [u1, 'in']]);
    d._solder(246, 36, 'nv_out', [[u1, 'out'], [led, 'a']]);
    d._solder(272, 56, null, [[led, 'k'], [rl, 'a']]);
    return d;
  },

  bicore: () => {
    const d = doc({
      title: 'Bicore',
      family: 'Nervous network',
      blurb: 'Two Nv neurons, each one\'s output coupled into the other\'s '
           + 'input. Neither can rest while the other is active, so the pair '
           + 'oscillates forever -- the smallest nervous network that has a '
           + 'behaviour of its own. Every two-motor BEAM walker starts here.',
      watch: ['a_out', 'b_out'],
      tryThis: 'Make the two capacitors different and the two halves of the '
             + 'cycle stop matching. That asymmetry is how a walker turns.',
    });
    const bat = d._place('battery', 'BAT', 20, 100, { v: 5 });
    const ua = d._place('inv_single', 'UA', 110, 40, { variant: '74HC04 (buffered)' });
    const ub = d._place('inv_single', 'UB', 110, 100, { variant: '74HC04 (buffered)' });
    const ra = d._place('resistor', 'RA', 68, 24, { r: 1e6 });
    const rb = d._place('resistor', 'RB', 68, 120, { r: 1e6 });
    const ca = d._place('cap', 'CA', 160, 20, { c: 0.47e-6 });
    const cb = d._place('cap', 'CB', 160, 124, { c: 0.47e-6, v0: 2.5 });
    const la = d._place('led', 'DA', 215, 40);
    const lb = d._place('led', 'DB', 215, 100);
    const rla = d._place('resistor', 'RLA', 250, 40, { r: 1000 });
    const rlb = d._place('resistor', 'RLB', 250, 100, { r: 1000 });
    const g  = d._place('gnd', 'GND', 20, 132);
    d._solder(20, 82, 'V+', [[bat, 'p'], [ua, 'vdd'], [ub, 'vdd']]);
    d._solder(20, 134, 'gnd', [[bat, 'n'], [ua, 'gnd'], [ub, 'gnd'],
                               [ra, 'a'], [rb, 'a'], [rla, 'b'], [rlb, 'b'], [g, 'g']]);
    d._solder(86, 40, 'a_in', [[ra, 'b'], [ua, 'in'], [cb, 'b']]);
    d._solder(86, 100, 'b_in', [[rb, 'b'], [ub, 'in'], [ca, 'b']]);
    d._solder(138, 40, 'a_out', [[ua, 'out'], [ca, 'a'], [la, 'a']]);
    d._solder(138, 100, 'b_out', [[ub, 'out'], [cb, 'a'], [lb, 'a']]);
    d._solder(233, 40, null, [[la, 'k'], [rla, 'a']]);
    d._solder(233, 100, null, [[lb, 'k'], [rlb, 'a']]);
    return d;
  },

  microcore: () => {
    const d = doc({
      title: 'Microcore (3 neurons)',
      family: 'Nervous network',
      blurb: 'A ring of Nv neurons. One pulse chases itself around the loop '
           + 'forever, and every neuron in turn gets its moment. Tap any node '
           + 'to drive a motor and the ring becomes a gait generator -- this is '
           + 'the brain inside Tilden\'s walkers.',
      watch: ['o0', 'o1', 'o2'],
      tryThis: 'Watch the three outputs on the scope: the pulse marches 0, 1, '
             + '2, 0. Add a fourth neuron and the march gets longer, not faster.',
    });
    const bat = d._place('battery', 'BAT', 20, 110, { v: 5 });
    const g = d._place('gnd', 'GND', 20, 118);
    d._solder(20, 92, 'V+', []);
    const vplus = d.joints[0];
    const gndJ = d._solder(20, 118, 'gnd', [[bat, 'n'], [g, 'g']]);
    vplus.members.push({ uid: bat.uid, pin: 'p' });
    const N = 3, us = [], rs = [], cs = [], leds = [], rls = [];
    for (let i = 0; i < N; i++) {
      const y = 30 + i * 46;
      us.push(d._place('inv_single', `U${i}`, 130, y, { variant: '74HC04 (buffered)' }));
      rs.push(d._place('resistor', `R${i}`, 86, y - 16, { r: 1e6 }));
      cs.push(d._place('cap', `C${i}`, 196, y - 16, { c: 0.22e-6, v0: i === 0 ? 2.5 : 0 }));
      leds.push(d._place('led', `D${i}`, 240, y));
      rls.push(d._place('resistor', `RL${i}`, 272, y, { r: 1000 }));
    }
    for (let i = 0; i < N; i++) {
      vplus.members.push({ uid: us[i].uid, pin: 'vdd' });
      gndJ.members.push({ uid: us[i].uid, pin: 'gnd' });
      gndJ.members.push({ uid: rs[i].uid, pin: 'a' });
      gndJ.members.push({ uid: rls[i].uid, pin: 'b' });
      const prev = (i + N - 1) % N;
      d._solder(106, 30 + i * 46, `i${i}`, [[rs[i], 'b'], [us[i], 'in'], [cs[prev], 'b']]);
      d._solder(166, 30 + i * 46, `o${i}`, [[us[i], 'out'], [cs[i], 'a'], [leds[i], 'a']]);
      d._solder(258, 30 + i * 46, null, [[leds[i], 'k'], [rls[i], 'a']]);
    }
    return d;
  },

  se_type1: () => {
    const d = doc({
      title: 'Type 1 solar engine (FLED)',
      family: 'Solar engine',
      blurb: 'The cheapest solar engine that works. A flashing LED is an LED '
           + 'with an oscillator chip inside: below about 2 V it is nearly an '
           + 'open circuit, and above it the chip starts up and winks. Here the '
           + 'FLED hangs from the 2N3906\'s base, so a wink that pulls enough '
           + 'current turns the 2N3906 on. That turns on the 2N3904, which pulls '
           + 'the motor\'s low side to ground and puts the rail across R1 -- more '
           + 'base current for the 2N3906. The pair has latched, and as Wilf '
           + 'Rigter put it, both stay on until the capacitor is nearly empty, '
           + 'whatever the FLED does next. On this bench it fires at about 2.3 V '
           + 'and lets go at about 0.85 V.',
      watch: ['V+', 'fled', 'motor'],
      tryThis: 'Drag the sun slider down. The engine does not stop -- it just '
           + 'breathes more slowly. That is the whole idea of a solar engine: it '
           + 'trades time for power. Then make R1 10k: the 2N3904 gets a third '
           + 'of the base current, and more of every dump reaches the motor.',
    });
    const sc = d._place('solarcell', 'SC1', 30, 30, { variant: 'SCC3733 (37x33 mm)', sun: 1 });
    const c1 = d._place('cap_store', 'C1', 30, 96, { c: 3300e-6 });
    const q2 = d._place('pnp', 'Q2', 150, 40, { model: '2N3906' });
    const q1 = d._place('npn', 'Q1', 150, 100, { model: '2N3904' });
    const r1 = d._place('resistor', 'R1', 200, 56, { r: 2200 });
    const fl = d._place('fled', 'FLED1', 184, 104, { vstart: 2.0 });
    const m1 = d._place('motor', 'M1', 240, 30, { variant: 'Solarbotics GM2 (224:1)' });
    const d1 = d._place('diode_schottky', 'D1', 240, 62, { model: '1N5817' });
    const g  = d._place('gnd', 'GND', 30, 140);
    d._solder(30, 62, 'V+', [[sc, 'p'], [c1, 'p'], [q2, 'e'], [m1, 'p'], [d1, 'k']]);
    d._solder(30, 140, 'gnd', [[sc, 'n'], [c1, 'n'], [q1, 'e'], [fl, 'k'], [g, 'g']]);
    // the latch: Q1 pulls the motor low, which pulls Q2's base low through R1,
    // and Q2's collector feeds Q1's base
    d._solder(120, 74, 'q1b', [[q2, 'c'], [q1, 'b']]);
    d._solder(176, 56, 'fled', [[q2, 'b'], [r1, 'a'], [fl, 'a']]);
    d._solder(222, 90, 'motor', [[q1, 'c'], [r1, 'b'], [m1, 'n'], [d1, 'a']]);
    return d;
  },

  se_1381: () => {
    const d = doc({
      title: '1381 solar engine',
      family: 'Solar engine',
      blurb: 'The solar engine that defined the hobby, wired as the BEAM '
           + 'Reference Library drew it. A three-pin voltage detector watches '
           + 'the storage capacitor. At its trip voltage it turns on the 2N3904, '
           + 'which pulls the motor\'s low side to ground. That puts the rail '
           + 'across R1, which turns on the 2N3906, and the 2N3906 feeds the '
           + '2N3904\'s base in turn: the pair latches, and the detector is out '
           + 'of the circuit until the cap is nearly empty. On this bench it '
           + 'fires at 2.7 V and lets go at about 0.9 V: one 160 ms lurch, then '
           + 'about 0.4 s to refill.\n\nThe latch has a price. R1 gives the 2N3906 '
           + 'close to a milliamp of base current, and the 2N3906 multiplies that '
           + 'into nearly 80 mA for the 2N3904\'s base -- enough, as Wilf Rigter '
           + 'wrote, for motors drawing up to 500 mA. This gearmotor needs far '
           + 'less, so almost a quarter of every dump goes through the 2N3904\'s '
           + 'base instead of the motor.',
      watch: ['V+', 'trig', 'motor'],
      tryThis: 'Select R1 and type 10k. The engine still latches, but the 2N3904 '
           + 'gets less than half the base current and the shaft turns about a '
           + 'quarter further in the same light. The dump now ends a little '
           + 'early, at about 1.1 V, because the detector\'s output pulls the '
           + 'base down once it resets; a 2.2k between the detector\'s output and '
           + 'the 2N3904\'s base stops that. Then swap U1 for the MCP112: '
           + 'push-pull and about a microamp, it drops straight in.',
    });
    const sc = d._place('solarcell', 'SC1', 30, 30, { variant: 'SCC3733 (37x33 mm)', sun: 1 });
    const c1 = d._place('cap_store', 'C1', 30, 96, { c: 4700e-6 });
    const u1 = d._place('trigger1381', 'U1', 96, 40, { variant: '1381J (2.7 V)' });
    const q2 = d._place('pnp', 'Q2', 150, 40, { model: '2N3906' });
    const q1 = d._place('npn', 'Q1', 150, 100, { model: '2N3904' });
    const r1 = d._place('resistor', 'R1', 200, 56, { r: 2200 });
    const m1 = d._place('motor', 'M1', 240, 30, { variant: 'Solarbotics GM2 (224:1)' });
    const d1 = d._place('diode_schottky', 'D1', 240, 62, { model: '1N5817' });
    const g  = d._place('gnd', 'GND', 30, 140);
    d._solder(30, 62, 'V+', [[sc, 'p'], [c1, 'p'], [u1, 'vdd'], [q2, 'e'], [m1, 'p'], [d1, 'k']]);
    d._solder(30, 140, 'gnd', [[sc, 'n'], [c1, 'n'], [u1, 'gnd'], [q1, 'e'], [g, 'g']]);
    // the detector starts Q1; Q2 then holds Q1 on (the latch), so the
    // detector is out of the circuit until the cap is nearly empty
    d._solder(120, 74, 'trig', [[u1, 'out'], [q2, 'c'], [q1, 'b']]);
    d._solder(176, 56, 'q2b', [[q2, 'b'], [r1, 'a']]);
    d._solder(222, 90, 'motor', [[q1, 'c'], [r1, 'b'], [m1, 'n'], [d1, 'a']]);
    return d;
  },

  solaroller: () => {
    const d = PRESETS.se_1381();
    d.meta = {
      title: 'Solaroller',
      family: 'Creature',
      blurb: 'A solar engine with wheels. Tilden\'s Solaroller race had one '
           + 'rule -- one square inch of solar cell, one metre of track -- and it '
           + 'turned the whole hobby into an optimisation problem: how much of '
           + 'the sun can you turn into forward motion?',
      watch: ['V+', 'trig'],
      tryThis: 'Open the world panel and lower the sun. The robot does not '
             + 'crawl -- it waits, then lunges. Stop-and-go is not a bug in solar '
             + 'power, it is the only way to get useful torque out of it.',
    };
    const m1 = d.parts.find(p => p.name === 'M1');
    m1.params = { variant: 'Solarbotics GM2 (224:1)' };
    d._place('wheel', 'WL', 300, 40, { radius: 0.013, lx: 0.004, ly: 0.026, angle: 0 }, { attach: m1.uid });
    d._place('wheel', 'WR', 300, 80, { radius: 0.013, lx: 0.004, ly: -0.026, angle: 0 }, { attach: m1.uid });
    d._place('caster', 'SKID', 300, 118, { mu: 0.05, lx: -0.028, ly: 0 });
    d.chassis = { mass: 0.040, w: 0.058, h: 0.055, x: 0.12, y: 0.47, theta: 0.1 };
    return d;
  },

  photovore: () => {
    const d = doc({
      title: 'Photovore',
      family: 'Creature',
      blurb: 'Two eyes, two transistors, two motors, wired across. More light '
           + 'in the left eye means more current into the right motor, so the '
           + 'creature swings toward the brighter side. There is no controller '
           + 'and no code -- the behaviour is a property of the wiring.',
      watch: ['bl', 'br'],
      tryThis: 'Uncross the two motor connections and the same robot becomes a '
             + 'photophobe that hides in corners. One solder joint is the whole '
             + 'difference between seeking and fleeing.',
    });
    const bat = d._place('battery', 'BAT', 24, 80, { v: 3 });
    const eL = d._place('phototransistor', 'EYE_L', 90, 24, { iscale: 1.5e-3 });
    const eR = d._place('phototransistor', 'EYE_R', 90, 124, { iscale: 1.5e-3 });
    const rL = d._place('resistor', 'RL', 90, 62, { r: 22000 });
    const rR = d._place('resistor', 'RR', 90, 92, { r: 22000 });
    const qL = d._place('npn', 'Q_L', 160, 40, { model: '2N3904' });
    const qR = d._place('npn', 'Q_R', 160, 108, { model: '2N3904' });
    const mL = d._place('motor', 'M_L', 232, 30, { variant: 'Solarbotics GM2 (224:1)' });
    const mR = d._place('motor', 'M_R', 232, 118, { variant: 'Solarbotics GM2 (224:1)' });
    const g  = d._place('gnd', 'GND', 24, 152);
    d._solder(24, 56, 'V+', [[bat, 'p'], [eL, 'c'], [eR, 'c'], [mL, 'p'], [mR, 'p']]);
    d._solder(24, 152, 'gnd', [[bat, 'n'], [rL, 'b'], [rR, 'b'], [qL, 'e'], [qR, 'e'], [g, 'g']]);
    d._solder(126, 40, 'bl', [[eL, 'e'], [rL, 'a'], [qL, 'b']]);
    d._solder(126, 108, 'br', [[eR, 'e'], [rR, 'a'], [qR, 'b']]);
    d._solder(200, 118, null, [[qL, 'c'], [mR, 'n']]);
    d._solder(200, 30, null, [[qR, 'c'], [mL, 'n']]);
    d._place('wheel', 'WL', 300, 30, { radius: 0.012, lx: 0.004, ly: 0.024, angle: 0 }, { attach: mL.uid });
    d._place('wheel', 'WR', 300, 70, { radius: 0.012, lx: 0.004, ly: -0.024, angle: 0 }, { attach: mR.uid });
    d._place('caster', 'SKID', 300, 108, { mu: 0.06, lx: -0.026, ly: 0 });
    d._place('eye_mount', 'EL', 356, 30, { lx: 0.030, ly: 0.014, facing: 0.55, accept: 1.0 }, { attach: eL.uid });
    d._place('eye_mount', 'ER', 356, 70, { lx: 0.030, ly: -0.014, facing: -0.55, accept: 1.0 }, { attach: eR.uid });
    d.chassis = { mass: 0.042, w: 0.062, h: 0.046, x: 0.22, y: 0.46, theta: -0.9 };
    return d;
  },

  symet: () => {
    const d = PRESETS.se_1381();
    d.meta = {
      title: 'Symet',
      family: 'Creature',
      blurb: 'A solar engine standing on a symmetrical frame with an off-centre '
           + 'weight on the shaft. It cannot steer and it has no sensors, yet it '
           + 'wanders, pauses, and nudges itself out of corners. Tilden\'s point '
           + 'exactly: competence does not require representation.',
      watch: ['V+', 'trig'],
      tryThis: 'The drift comes from the weight unloading the feet on one half '
             + 'of each turn, so friction drops just as the shove arrives. '
             + 'Change the eccentric mass and the whole personality changes.',
    };
    const m1 = d.parts.find(p => p.name === 'M1');
    m1.params = { variant: 'Pager motor (vibe)' };
    d._place('eccentric', 'ECC', 300, 60, { eccMass: 0.0009, eccRadius: 0.0016, axis: 'horizontal' }, { attach: m1.uid });
    d._place('caster', 'FOOT', 300, 104, { mu: 0.45, lx: 0, ly: 0 });
    d.chassis = { mass: 0.028, w: 0.034, h: 0.034, x: 0.5, y: 0.45, theta: 0 };
    return d;
  },

  bicore_walker: () => {
    const d = PRESETS.bicore();
    d.meta = {
      title: 'Bicore walker',
      family: 'Creature',
      blurb: 'A bicore with legs. The two neurons take turns, each driving one '
           + 'motor, and the alternation that was just an oscillation on the '
           + 'scope becomes a stride. Nothing anywhere in this machine knows '
           + 'what walking is.',
      watch: ['a_out', 'b_out'],
      tryThis: 'Make one timing capacitor larger than the other. The gait goes '
             + 'lame and the robot walks in a circle -- which is how you steer a '
             + 'nervous-net walker: you give it a limp on purpose.',
    };
    const ua = d.parts.find(p => p.name === 'UA');
    const ub = d.parts.find(p => p.name === 'UB');
    const vplus = d.joints.find(j => j.rail === 'V+');
    const gndJ = d.joints.find(j => j.rail === 'gnd');
    const aOut = d.joints.find(j => j.rail === 'a_out');
    const bOut = d.joints.find(j => j.rail === 'b_out');
    const qa = d._place('nfet', 'QA', 300, 40, { model: 'AO3400' });
    const qb = d._place('nfet', 'QB', 300, 100, { model: 'AO3400' });
    const ma = d._place('motor', 'MA', 356, 40, { variant: 'Solarbotics GM2 (224:1)' });
    const mb = d._place('motor', 'MB', 356, 100, { variant: 'Solarbotics GM2 (224:1)' });
    aOut.members.push({ uid: qa.uid, pin: 'g' });
    bOut.members.push({ uid: qb.uid, pin: 'g' });
    vplus.members.push({ uid: ma.uid, pin: 'p' }, { uid: mb.uid, pin: 'p' });
    gndJ.members.push({ uid: qa.uid, pin: 's' }, { uid: qb.uid, pin: 's' });
    d._solder(330, 40, null, [[qa, 'd'], [ma, 'n']]);
    d._solder(330, 100, null, [[qb, 'd'], [mb, 'n']]);
    d._place('leg', 'LEGA', 400, 30, { stroke: 0.018, thrustAngle: 0, downFrom: 0, downTo: Math.PI, grip: 2.4, lx: 0.004, ly: 0.022 }, { attach: ma.uid });
    d._place('leg', 'LEGB', 400, 110, { stroke: 0.018, thrustAngle: 0, downFrom: Math.PI, downTo: 2 * Math.PI, grip: 2.4, lx: 0.004, ly: -0.022 }, { attach: mb.uid });
    d._place('caster', 'TAIL', 400, 70, { mu: 0.08, lx: -0.030, ly: 0 });
    d.chassis = { mass: 0.055, w: 0.070, h: 0.050, x: 0.2, y: 0.5, theta: 0.2 };
    return d;
  },
};

export const PRESET_ORDER = [
  'nv_neuron', 'bicore', 'microcore',
  'se_type1', 'se_1381',
  'photovore', 'solaroller', 'symet', 'bicore_walker',
];

/** Generate lead polylines: each pin runs straight to the joint it belongs to,
 *  which is how point-to-point freeform soldering actually looks. */
export function autoLeads(d) {
  const pinPos = (inst, pinName) => {
    const part = PARTS[inst.partId];
    if (!part) return null;
    const geom = inst.pkg === 'smd' ? (part.smd || part.tht) : (part.tht || part.smd);
    const pin = geom.pins.find(p => p.name === pinName);
    if (!pin) return null;
    const c = Math.cos(inst.rot || 0), s = Math.sin(inst.rot || 0);
    return { x: inst.x + pin.x * c - pin.y * s, y: inst.y + pin.x * s + pin.y * c };
  };
  const byUid = new Map(d.parts.map(p => [p.uid, p]));
  for (const inst of d.parts) inst.leads = {};
  for (const j of d.joints) {
    for (const m of j.members) {
      const inst = byUid.get(m.uid);
      if (!inst) continue;
      const pp = pinPos(inst, m.pin);
      if (!pp) continue;
      inst.leads[m.pin] = [{ x: pp.x, y: pp.y }, { x: j.x, y: j.y }];
    }
  }
  return d;
}

export function loadPreset(id) {
  const f = PRESETS[id];
  if (!f) return null;
  const d = f();
  d.presetId = id;
  return autoLeads(d);
}
