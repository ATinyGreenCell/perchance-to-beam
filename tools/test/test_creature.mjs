/* End-to-end: circuit -> motors -> body -> world -> sensors -> circuit.
   If this passes, the whole premise of the studio works.                  */
import { Circuit } from '../../studio/js/sim/circuit.js';
import * as D from '../../studio/js/sim/devices.js';
import * as W from '../../studio/js/mech/world.js';

let pass = 0, fail = 0;
const ok = (l, c, x = '') => { c ? (pass++, console.log('  ok  ', l, x)) : (fail++, console.log('  FAIL', l, x)); };

/** A crossed-eye photovore: each eye drives the motor on the OPPOSITE side,
 *  so the creature turns toward whichever eye sees more light. This is the
 *  Herbie / Braitenberg "love" wiring, built from a 3 V supply, two
 *  phototransistors and two 2N3904s. */
function buildPhotovore({ vcc = 3.0, crossed = true, startX = 0.25, startY = 0.48, theta = 0 } = {}) {
  const world = W.tabletop();
  const c = new Circuit({ world, dtMax: 1e-3 });
  c.add(new D.VSource('BAT', 'vcc', 'gnd', vcc));

  // Sizing the eye load is THE tuning job on a real photovore, and it is why
  // every BEAM photovore schematic has a trimpot here. The load must put the
  // base at the transistor's knee (~0.65 V) at the ambient light level: too
  // small and the robot is blind, too large and both sides saturate and it
  // drives straight. 1.5 mA/sun eyes into 22k lands it right with the
  // 2N3904's real gain (about 150 at a few milliamps, not a flat 300).
  const eyeL = c.add(new D.Phototransistor('EYE_L', 'vcc', 'bl', { iscale: 1.5e-3 }));
  const eyeR = c.add(new D.Phototransistor('EYE_R', 'vcc', 'br', { iscale: 1.5e-3 }));
  c.add(new D.Resistor('RL', 'bl', 'gnd', 22000));
  c.add(new D.Resistor('RR', 'br', 'gnd', 22000));

  // low-side switches: motor from vcc to collector, emitter to ground
  const mLeft  = c.add(new D.Motor('M_L', 'vcc', 'cl', { rm: 9, ke: 0.0019, kt: 0.0019, gear: 1 }));
  const mRight = c.add(new D.Motor('M_R', 'vcc', 'cr', { rm: 9, ke: 0.0019, kt: 0.0019, gear: 1 }));
  // crossed: left eye drives the RIGHT motor
  c.add(new D.BJT('Q_L', 'cr', crossed ? 'bl' : 'br', 'gnd', '2N3904'));
  c.add(new D.BJT('Q_R', 'cl', crossed ? 'br' : 'bl', 'gnd', '2N3904'));

  const body = world.addBody(new W.Chassis({ x: startX, y: startY, theta, mass: 0.042, w: 0.062, h: 0.046 }));
  body.add(new W.Wheel({ lx: 0.004, ly:  0.024, angle: 0, radius: 0.012, motor: mLeft }));
  body.add(new W.Wheel({ lx: 0.004, ly: -0.024, angle: 0, radius: 0.012, motor: mRight }));
  body.add(new W.Caster({ lx: -0.026, ly: 0 }));
  body.sense(new W.PhotoSensor({ lx: 0.030, ly:  0.014, facing:  0.55, accept: 1.0, device: eyeL }));
  body.sense(new W.PhotoSensor({ lx: 0.030, ly: -0.014, facing: -0.55, accept: 1.0, device: eyeR }));

  c.build();
  c.dt = 1e-6;
  return { c, world, body, eyeL, eyeR, mLeft, mRight };
}

console.log('--- photovore: does it steer toward the lamp?');
{
  const { c, world, body } = buildPhotovore({ theta: -0.9 });  // aimed away from the light
  const lamp = world.lamps[0];
  const bearing = () => {
    let a = Math.atan2(lamp.y - body.y, lamp.x - body.x) - body.theta;
    while (a > Math.PI) a -= Math.PI * 2;
    while (a < -Math.PI) a += Math.PI * 2;
    return a;
  };
  const dist = () => Math.hypot(lamp.x - body.x, lamp.y - body.y);
  const b0 = bearing(), d0 = dist();
  const t0 = Date.now();
  c.run(6.0);
  const wall = (Date.now() - t0) / 1000;
  const b1 = bearing(), d1 = dist();
  console.log(`       start: bearing ${b0.toFixed(3)} rad, distance ${(d0*1000).toFixed(0)} mm`);
  console.log(`       after 6 s: bearing ${b1.toFixed(3)} rad, distance ${(d1*1000).toFixed(0)} mm`);
  console.log(`       pos (${(body.x*1000).toFixed(0)}, ${(body.y*1000).toFixed(0)}) mm, heading ${body.theta.toFixed(2)} rad`);
  console.log(`       sim: ${c.stats.steps} steps, ${wall.toFixed(1)} s wall = ${(6/wall).toFixed(1)}x realtime`);
  ok('it moved at all', d0 !== d1 || body.x !== 0.25, `moved ${(Math.hypot(body.x-0.25, body.y-0.48)*1000).toFixed(0)} mm`);
  ok('it turned toward the light', Math.abs(b1) < Math.abs(b0) - 0.05,
     `|bearing| ${Math.abs(b0).toFixed(3)} -> ${Math.abs(b1).toFixed(3)}`);
  ok('it got closer to the light', d1 < d0 - 0.005, `${(d0*1000).toFixed(0)} -> ${(d1*1000).toFixed(0)} mm`);
}

console.log('\n--- control: uncrossed eyes should NOT home in (photophobe)');
{
  const a = buildPhotovore({ theta: -0.9, crossed: true });
  const b = buildPhotovore({ theta: -0.9, crossed: false });
  const lamp = a.world.lamps[0];
  const d = (bd) => Math.hypot(lamp.x - bd.x, lamp.y - bd.y);
  const d0 = d(a.body);
  // 10 s: with a 2N3904's real gain at motor currents the creature turns
  // toward the lamp quickly but drives forward slowly, as Bolt measured.
  a.c.run(10); b.c.run(10);
  const da = d(a.body), db = d(b.body);
  console.log(`       crossed:   ${(d0*1000).toFixed(0)} -> ${(da*1000).toFixed(0)} mm`);
  console.log(`       uncrossed: ${(d0*1000).toFixed(0)} -> ${(db*1000).toFixed(0)} mm`);
  ok('crossed wiring approaches more than uncrossed', da < db - 0.01, `${(da*1000).toFixed(0)} vs ${(db*1000).toFixed(0)} mm`);
}

console.log('\n--- shadow: an obstacle between eye and lamp dims the eye');
{
  const world = W.darkRoomWithWindow();
  const lit = world.illuminationAt(1.2, 0.5);        // same side as the lamp
  const shaded = world.illuminationAt(0.4, 0.5);     // behind the 0.80 wall
  console.log(`       lit side ${lit.toFixed(4)}, shaded side ${shaded.toFixed(4)}`);
  ok('shadow actually attenuates', shaded < lit * 0.25, `ratio ${(shaded/lit).toFixed(3)}`);
}

console.log('\n--- vibrobot: an eccentric mass walks the body across the table');
{
  // Realistic pager motor: ~9000 rpm loaded, 0.8 g of brass at 1.5 mm.
  // dtMax has to resolve the rotation (150 Hz) or the centrifugal sweep
  // aliases into a net shove that does not exist.
  const world = new W.World({ width: 1, height: 1, ambient: 0.4 });
  const c = new Circuit({ world, dtMax: 1.5e-4 });
  c.add(new D.VSource('BAT', 'vcc', 'gnd', 3));
  const m = c.add(new D.Motor('M', 'vcc', 'gnd',
    { rm: 9, ke: 0.0030, kt: 0.0030, j: 1.2e-8, bv: 1.1e-9, tc: 1.5e-6 }));
  const body = world.addBody(new W.Chassis({ x: 0.5, y: 0.5, mass: 0.030, w: 0.03, h: 0.03 }));
  body.add(new W.Vibromotor({ lx: 0.004, ly: 0.002, motor: m, eccMass: 0.0008, eccRadius: 0.0015 }));
  body.add(new W.Caster({ lx: 0, ly: 0, mu: 0.42 }));
  c.build(); c.dt = 1e-7;
  c.run(3);
  const moved = Math.hypot(body.x - 0.5, body.y - 0.5);
  console.log(`       rotor ${m.rpm.toFixed(0)} rpm, body wandered ${(moved*1000).toFixed(1)} mm`);
  ok('vibrobot wanders, at a plausible speed', moved > 0.002 && moved < 0.25,
     `${(moved*1000).toFixed(1)} mm in 3 s = ${(moved/3*1000).toFixed(0)} mm/s`);
}

console.log('\n--- whisker closes a switch on contact');
{
  const world = new W.World({ width: 0.6, height: 0.6 });
  world.addObstacle({ x: 0.35, y: 0.30, w: 0.08, h: 0.30 });
  const c = new Circuit({ world });
  const sw = c.add(new D.Switch('SW', 'a', 'gnd', false));
  c.add(new D.VSource('V', 'vcc', 'gnd', 3));
  c.add(new D.Resistor('R', 'vcc', 'a', 10000));
  const body = world.addBody(new W.Chassis({ x: 0.20, y: 0.30, theta: 0, mass: 0.04 }));
  body.sense(new W.Whisker({ lx: 0.03, ly: 0, angle: 0, length: 0.04, device: sw }));
  c.build(); c.dt = 1e-5; c.run(0.01);
  const vFar = c.vn('a');
  body.x = 0.28;                       // nudge it up against the wall
  c.run(0.02);
  const vNear = c.vn('a');
  console.log(`       whisker clear: V(a) = ${vFar.toFixed(3)} V; touching: ${vNear.toFixed(3)} V`);
  ok('whisker pulls the node down when it touches', vFar > 2.5 && vNear < 0.5);
}

console.log(`\n${'='.repeat(58)}\n  ${pass} passed, ${fail} failed\n${'='.repeat(58)}`);
process.exit(fail ? 1 : 0);
