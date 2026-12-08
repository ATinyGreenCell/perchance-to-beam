/* Does a document built out of solder joints simulate the same as the
   hand-written circuit? If so, the workbench is trustworthy.            */
import { mkdoc, compile, toNetlistText, buildNets } from '../../studio/js/netlist.js';
import { PARTS } from '../../studio/js/parts.js';
let pass=0, fail=0;
const ok=(l,c,x='')=>{c?(pass++,console.log('  ok  ',l,x)):(fail++,console.log('  FAIL',l,x));};

console.log('--- union-find: solder joints really fuse nets');
{
  const d = mkdoc();
  const r1 = d.place('resistor','R1',{r:1000});
  const r2 = d.place('resistor','R2',{r:2000});
  const r3 = d.place('resistor','R3',{r:3000});
  const g  = d.place('gnd','GND');
  d.solder([r1,'b'],[r2,'a']);              // R1-R2 share a node
  d.solder([r2,'b'],[r3,'a']);
  d.ground([r3,'b'],[g,'g']);
  const nets = buildNets(d);
  ok('ground identified', nets.hasGround);
  const n = (i,p)=>nets.nodeOf.get(`${i.uid}\u0000${p}`);
  ok('R1.b and R2.a are one net', n(r1,'b')===n(r2,'a'), `${n(r1,'b')} / ${n(r2,'a')}`);
  ok('R2.b and R3.a are one net', n(r2,'b')===n(r3,'a'));
  ok('R3.b is ground', n(r3,'b')==='gnd');
  ok('R1.a is its own net', n(r1,'a')!==n(r1,'b'));
  ok('4 distinct nets', nets.netNames.length===4, nets.netNames.join(','));
}

console.log('\n--- a soldered 1381 solar engine runs, and matches hand-built');
{
  const d = mkdoc();
  const sc  = d.place('solarcell','SC1',{variant:'SCC3733 (37x33 mm)', sun:1});
  const c1  = d.place('cap_store','C1',{c:4700e-6});
  const tr  = d.place('trigger1381','U1',{variant:'1381J (2.7 V)'});
  const rb  = d.place('resistor','R1',{r:2200});
  const q1  = d.place('npn','Q1',{model:'2N3904'});
  const m1  = d.place('motor','M1',{variant:'Pager motor (vibe)'});
  const g   = d.place('gnd','GND');
  // the positive rail: solar +, cap +, trigger Vdd, transistor collector
  d.solder([sc,'p'],[c1,'p'],[tr,'vdd'],[q1,'c'],'V+');
  d.ground([sc,'n'],[c1,'n'],[tr,'gnd'],[m1,'n'],[g,'g']);
  d.solder([tr,'out'],[rb,'a']);
  d.solder([rb,'b'],[q1,'b']);
  d.solder([q1,'e'],[m1,'p']);
  const { circuit, warnings, nets } = compile(d, { sim: { dtMax: 2e-4 } });
  const errs = warnings.filter(w=>w.level==='error');
  ok('no errors', errs.length===0, errs.map(e=>e.msg).join('; '));
  ok('no unsoldered-pin warnings', warnings.length===0, warnings.map(w=>w.msg).join(' | '));
  ok('named the positive rail', nets.netNames.includes('V+'), nets.netNames.join(','));
  circuit.dt = 1e-5;
  const trig = circuit.elements.find(e=>e.constructor.name==='VoltageTrigger');
  const mot  = circuit.elements.find(e=>e.constructor.name==='Motor');
  let fires=0, prev=false, peak=0;
  while (circuit.t < 30) {
    circuit.step();
    peak = Math.max(peak, circuit.vn('V+'));
    if (trig.state && !prev) fires++;
    prev = trig.state;
  }
  console.log(`       ${fires} fires in 30 s, peak rail ${peak.toFixed(2)} V, shaft ${Math.abs(mot.theta).toFixed(1)} rad`);
  ok('it fires repeatedly', fires>=3, `fires=${fires}`);
  ok('cap reaches the trip point', peak>=2.65, `${peak.toFixed(2)} V`);
  ok('the motor turns', Math.abs(mot.theta)>0.5);
  console.log('\n       netlist export:');
  console.log(toNetlistText(d).split('\n').map(l=>'         '+l).join('\n'));
}

console.log('\n--- diagnostics actually fire');
{
  const d = mkdoc();
  const r = d.place('resistor','R1',{r:1000});
  const { warnings } = compile(d);
  ok('missing ground reported', warnings.some(w=>w.level==='error'&&/ground/i.test(w.msg)));
  ok('floating pins reported', warnings.filter(w=>/not soldered/.test(w.msg)).length===2,
     warnings.map(w=>w.msg).join(' | '));
}

console.log('\n--- a soldered photovore with wheels and eyes drives');
{
  const d = mkdoc();
  const bat = d.place('battery','BAT',{v:3});
  const eL = d.place('phototransistor','EYE_L',{iscale:1.5e-3});
  const eR = d.place('phototransistor','EYE_R',{iscale:1.5e-3});
  const rL = d.place('resistor','RL',{r:22000});
  const rR = d.place('resistor','RR',{r:22000});
  const qL = d.place('npn','Q_L',{model:'2N3904'});
  const qR = d.place('npn','Q_R',{model:'2N3904'});
  const mL = d.place('motor','M_L',{variant:'Pager motor (vibe)'});
  const mR = d.place('motor','M_R',{variant:'Pager motor (vibe)'});
  const g  = d.place('gnd','GND');
  d.solder([bat,'p'],[eL,'c'],[eR,'c'],[mL,'p'],[mR,'p'],'V+');
  d.ground([bat,'n'],[rL,'b'],[rR,'b'],[qL,'e'],[qR,'e'],[g,'g']);
  d.solder([eL,'e'],[rL,'a'],[qL,'b']);
  d.solder([eR,'e'],[rR,'a'],[qR,'b']);
  d.solder([qL,'c'],[mR,'n']);      // crossed
  d.solder([qR,'c'],[mL,'n']);
  // mechanics
  d.place('wheel','WL',{radius:0.012,lx:0.004,ly:0.024,angle:0},{attach:mL.uid});
  d.place('wheel','WR',{radius:0.012,lx:0.004,ly:-0.024,angle:0},{attach:mR.uid});
  d.place('caster','SKID',{mu:0.06,lx:-0.026,ly:0});
  d.place('eye_mount','EL',{lx:0.030,ly:0.014,facing:0.55,accept:1.0},{attach:eL.uid});
  d.place('eye_mount','ER',{lx:0.030,ly:-0.014,facing:-0.55,accept:1.0},{attach:eR.uid});
  d.chassis = { x:0.25, y:0.48, theta:-0.9, mass:0.042, w:0.062, h:0.046 };
  const { circuit, world, body, warnings } = compile(d, { sim:{ dtMax:1e-3 } });
  ok('compiles clean', warnings.filter(w=>w.level==='error').length===0,
     warnings.map(w=>w.msg).join(' | '));
  const lamp = world.lamps[0];
  const d0 = Math.hypot(lamp.x-body.x, lamp.y-body.y);
  circuit.dt = 1e-6;
  // 10 s: with the 2N3904's real gain the dark-side motor turns slowly, so
  // the robot spends about eight seconds swinging round to face the lamp
  // before it drives in. Stopping at 6 s caught it mid-turn, where the
  // bearing depends on numerical detail rather than on the circuit.
  circuit.run(10);
  const d1 = Math.hypot(lamp.x-body.x, lamp.y-body.y);
  let b1 = Math.atan2(lamp.y-body.y, lamp.x-body.x) - body.theta;
  while (b1>Math.PI) b1-=2*Math.PI; while (b1<-Math.PI) b1+=2*Math.PI;
  console.log(`       ${(d0*1000).toFixed(0)} mm -> ${(d1*1000).toFixed(0)} mm, final bearing ${b1.toFixed(3)} rad`);
  ok('the soldered photovore homes in', d1 < d0-0.005 && Math.abs(b1)<0.35);
}
console.log('\n--- detector names: old ones still load, unknown ones do not crash');
{
  const detector = variant => {
    const d = mkdoc();
    const b = d.place('battery','BAT',{v:3});
    const u = d.place('trigger1381','U1',{variant});
    const r = d.place('resistor','RL',{r:10000});
    const g = d.place('gnd','GND');
    d.solder([b,'p'],[u,'vdd'],'V+');
    d.solder([u,'out'],[r,'a']);
    d.ground([b,'n'],[u,'gnd'],[r,'b'],[g,'g']);
    const { circuit } = compile(d);
    return circuit.elements.find(e => e.constructor.name === 'VoltageTrigger');
  };
  ok('a bench saved as "1381C (2.5 V)" keeps its 2.5 V trip', detector('1381C (2.5 V)').vtrip === 2.5);
  ok('the corrected 1381C trips at 2.0 V', detector('1381C (2.0 V)').vtrip === 2.0);
  ok('a saved MCP100 keeps its 45 uA', detector('MCP100-270 (2.7 V)').iq === 45e-6);
  ok('the TPS3839 is push-pull', detector('TPS3839 (2.5 V)').openDrain === false);
  ok('an unknown name gets the default detector', detector('no such part').vtrip > 0);
  ok('names off the object prototype are unknown, not inherited',
     PARTS.trigger1381.spec('constructor') === null && PARTS.trigger1381.spec('toString') === null);
}

console.log(`\n${'='.repeat(58)}\n  ${pass} passed, ${fail} failed\n${'='.repeat(58)}`);
process.exit(fail?1:0);
