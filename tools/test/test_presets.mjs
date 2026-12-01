/* Every preset must compile clean and actually do the thing it claims. */
import { PRESETS, PRESET_ORDER, loadPreset } from '../../studio/js/presets.js';
import { compile } from '../../studio/js/netlist.js';
import { PARTS } from '../../studio/js/parts.js';
let pass=0, fail=0;
const ok=(l,c,x='')=>{c?(pass++,console.log('  ok  ',l,x)):(fail++,console.log('  FAIL',l,x));};

for (const id of PRESET_ORDER) {
  const d = loadPreset(id);
  const { circuit, warnings, world, body, nets } = compile(d, { sim: { dtMax: 1e-3 } });
  const errs = warnings.filter(w=>w.level==='error');
  const warns = warnings.filter(w=>w.level!=='error');
  console.log(`\n[${id}] "${d.meta.title}" -- ${d.parts.length} parts, ${d.joints.length} joints, ${nets.netNames.length} nets`);
  ok('compiles without errors', errs.length===0, errs.map(e=>e.msg).join('; '));
  if (warns.length) console.log('       warnings:', warns.map(w=>w.msg).join(' | '));
  ok('no dangling pins', warns.length===0);
  ok('every pin has a lead drawn', d.parts.every(p=>{
    const needed = d.joints.flatMap(j=>j.members.filter(m=>m.uid===p.uid).map(m=>m.pin));
    return needed.every(pin=>Array.isArray(p.leads[pin]) && p.leads[pin].length===2);
  }));
  // run it
  circuit.dt = 1e-6;
  const watch = d.meta.watch || [];
  const seen = watch.map(()=>({min:1e9,max:-1e9}));
  const tEnd = /se_|solaroller|symet/.test(id) ? 25 : 3;
  const t0=Date.now();
  while (circuit.t < tEnd) {
    circuit.step();
    watch.forEach((nm,i)=>{ const v=circuit.vn(nm); if(v<seen[i].min)seen[i].min=v; if(v>seen[i].max)seen[i].max=v; });
  }
  const wall=(Date.now()-t0)/1000;
  console.log(`       ran ${tEnd}s in ${wall.toFixed(2)}s wall (${(tEnd/Math.max(wall,1e-3)).toFixed(0)}x realtime), ${circuit.stats.steps} steps, ${circuit.stats.failures} solver failures`);
  watch.forEach((nm,i)=>console.log(`       ${nm}: ${seen[i].min.toFixed(3)} .. ${seen[i].max.toFixed(3)} V`));
  ok('solver had no failures', circuit.stats.failures===0, `failures=${circuit.stats.failures}`);
  ok('something actually swings', seen.some(s=>s.max-s.min>0.5), seen.map(s=>(s.max-s.min).toFixed(2)).join('/'));
  // Only a preset that actually has actuators is expected to go anywhere.
  // A bare Nv neuron on the bench is supposed to sit still.
  const hasDrive = d.parts.some(p => {
    const part = PARTS[p.partId];
    return part && part.mechanical && p.partId !== 'caster' &&
           p.partId !== 'eye_mount' && p.partId !== 'whisker_mount';
  });
  if (body && hasDrive) {
    const moved = Math.hypot(body.x-(d.chassis.x??0), body.y-(d.chassis.y??0));
    console.log(`       body moved ${(moved*1000).toFixed(1)} mm`);
    ok('the creature moved', moved>0.002, `${(moved*1000).toFixed(1)} mm`);
  }
  // A solar engine has to actually CYCLE, not just charge up once.
  if (/^se_|solaroller|symet/.test(id)) {
    const trig = circuit.elements.find(e => e.constructor.name === 'VoltageTrigger');
    const fled = circuit.elements.find(e => e.constructor.name === 'FLED');
    const watcher = trig || fled;
    let fires = 0, prev = false;
    const c2 = compile(loadPreset(id), { sim: { dtMax: 1e-3 } });
    const w2 = c2.circuit.elements.find(e => e.constructor.name === (trig ? 'VoltageTrigger' : 'FLED'));
    c2.circuit.dt = 1e-6;
    let vmin = 1e9, vmax = -1e9;
    while (c2.circuit.t < 40) {
      c2.circuit.step();
      const on = trig ? w2.state : w2.on;
      if (on && !prev) fires++;
      prev = on;
      const v = c2.circuit.vn('V+');
      if (v < vmin) vmin = v; if (v > vmax) vmax = v;
    }
    console.log(`       engine fired ${fires}x in 40 s; rail swung ${vmin.toFixed(2)}..${vmax.toFixed(2)} V`);
    ok('the engine cycles repeatedly', fires >= 3, `fires=${fires}`);
    ok('the rail actually discharges each time', vmax - vmin > 0.3, `swing ${(vmax-vmin).toFixed(2)} V`);
  }
}
console.log(`\n${'='.repeat(58)}\n  ${pass} passed, ${fail} failed\n${'='.repeat(58)}`);
process.exit(fail?1:0);
