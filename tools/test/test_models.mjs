import * as M from '../../studio/js/sim/models.js';
import { Circuit } from '../../studio/js/sim/circuit.js';
import * as D from '../../studio/js/sim/devices.js';
let pass=0, fail=0;
const ok=(l,c,x='')=>{c?(pass++,console.log('  ok  ',l,x)):(fail++,console.log('  FAIL',l,x));};
const near=(l,g,w,tol)=>ok(l, Math.abs(g-w)<=Math.abs(w)*tol+1e-12, `= ${g} (want ${w})`);

console.log('--- SPICE numeric suffixes (the m vs meg trap)');
near('1k', M.spiceNum('1k'), 1e3, 0);
near('6.734f', M.spiceNum('6.734f'), 6.734e-15, 0);
near('1m = milli', M.spiceNum('1m'), 1e-3, 0);
near('1meg = mega', M.spiceNum('1meg'), 1e6, 0);
near('10kohm -> 10000', M.spiceNum('10kohm'), 1e4, 0);
near('2.5e-3', M.spiceNum('2.5e-3'), 2.5e-3, 0);

console.log('\n--- import a real .MODEL card');
const card = `
* Fairchild 2N3904, from the manufacturer library
.model 2N3904 NPN(Is=6.734f Xti=3 Eg=1.11 Vaf=74.03 Bf=416.4 Ne=1.259
+ Ise=6.734f Ikf=66.78m Xtb=1.5 Br=.7371 Nc=2 Isc=0 Ikr=0 Rc=1
+ Cjc=3.638p Mjc=.3085 Vjc=.75 Fc=.5 Cje=4.493p Mje=.2593 Vje=.75
+ Tr=239.5n Tf=301.2p Itf=.4 Vtf=4 Xtf=2 Rb=10)
.MODEL BSS138 NMOS(VTO=1.3 KP=0.22 LAMBDA=0.03 RD=1.5 W=1 L=1)
.model MYLED D(IS=1e-22 N=1.6 RS=14)
`;
const got = M.importSpice(card);
ok('parsed 3 models', got.length===3, `got ${got.length}: ${got.map(g=>g.name).join(', ')}`);
const q = got.find(g=>g.name==='2N3904');
near('2N3904 Is', q.is, 6.734e-15, 1e-6);
near('2N3904 Bf', q.bf, 416.4, 1e-6);
near('2N3904 Vaf', q.vaf, 74.03, 1e-6);
near('2N3904 Br', q.br, 0.7371, 1e-6);
near('2N3904 Ikf', q.ikf, 66.78e-3, 1e-6);
near('2N3904 Ise', q.ise, 6.734e-15, 1e-6);
near('2N3904 Rb', q.rb, 10, 1e-9);
ok('2N3904 typed npn', q.type==='npn');
const f = got.find(g=>g.name==='BSS138');
near('BSS138 vto', f.vto, 1.3, 1e-9); near('BSS138 kp', f.kp, 0.22, 1e-9);

console.log('\n--- the imported card actually simulates');
{
  const c=new Circuit();
  c.add(new D.VSource('VCC','vcc','gnd',5));
  c.add(new D.Resistor('RC','vcc','col',1000));
  c.add(new D.ISource('IB','gnd','b',10e-6));
  const t=c.add(new D.BJT('Q1','col','b','gnd',q));
  c.build(); c.dt=1e-7; c.run(1e-3);
  const beta=t.ic/t.ib;
  // About 1.4 mA flows here, where the card's Ise/Ne recombination term holds
  // gain near 145 -- the datasheet promises at least 70 at 1 mA.
  ok('imported 2N3904 gain 100..450', beta>100&&beta<450, `= ${beta.toFixed(0)}`);
}

console.log('\n--- the imported card loses gain at motor currents, as the datasheet says');
{
  // hFE is only guaranteed 30 at 100 mA; Ikf is what reproduces that fall.
  const c=new Circuit();
  c.add(new D.VSource('VCC','vcc','gnd',5));
  c.add(new D.Resistor('RC','vcc','col',10));
  c.add(new D.ISource('IB','gnd','b',1e-3));
  const t=c.add(new D.BJT('Q1','col','b','gnd',q));
  c.build(); c.dt=1e-7; c.run(1e-3);
  const beta=t.ic/t.ib;
  ok('imported 2N3904 gain at ~100 mA in 30..150', beta>30&&beta<150, `= ${beta.toFixed(0)} at ${(t.ic*1e3).toFixed(0)} mA`);
}

console.log('\n--- datasheet figures -> model -> measured behaviour');
{
  // Invent a part: hFE 200 at 10 mA, Vbe 0.68 V, Vce(sat) 0.2 V at 100 mA
  const m = M.bjtFromDatasheet({name:'TESTNPN', hfe:200, icTest:0.01, vbeOn:0.68, vceSat:0.2, icSat:0.1});
  const c=new Circuit();
  c.add(new D.VSource('VCC','vcc','gnd',5));
  c.add(new D.Resistor('RC','vcc','col',1000));
  c.add(new D.ISource('IB','gnd','b',10e-6));
  const t=c.add(new D.BJT('Q1','col','b','gnd',m));
  c.build(); c.dt=1e-7; c.run(1e-3);
  near('recovered hFE ~ 200', t.ic/t.ib, 200, 0.25);
  // Vbe must match the datasheet AT THE CURRENT THE DATASHEET QUOTES.
  // The spec said hFE=200 and Vbe=0.68 V at Ic = 10 mA, so drive Ib = 50 uA
  // into a stage with enough headroom to actually pass 10 mA.
  const c2=new Circuit();
  c2.add(new D.VSource('VCC','vcc','gnd',12));
  c2.add(new D.Resistor('RC','vcc','col',470));
  c2.add(new D.ISource('IB','gnd','b',0.01/200));
  const t2=c2.add(new D.BJT('Q2','col','b','gnd',m));
  c2.build(); c2.dt=1e-7; c2.run(1e-3);
  ok('Ic really is ~10 mA there', Math.abs(t2.ic-0.01)<0.003, `Ic = ${(t2.ic*1000).toFixed(2)} mA`);
  ok('Vbe near the quoted 0.68 V', Math.abs(t2.vbe-0.68)<0.03, `= ${t2.vbe.toFixed(3)} V at Ic=${(t2.ic*1000).toFixed(1)} mA`);
}
{
  const m = M.fetFromDatasheet({name:'TESTFET', vgsTh:1.3, vgsTest:4.5, rdsOn:0.9});
  const c=new Circuit();
  c.add(new D.VSource('VG','g','gnd',4.5));
  c.add(new D.VSource('VD','d','gnd',0.05));
  const t=c.add(new D.MOSFET('M1','d','g','gnd',m));
  c.build(); c.dt=1e-7; c.run(1e-4);
  const r = 0.05/Math.abs(t.id);
  near('recovered Rds(on) ~ 0.9 ohm', r, 0.9, 0.2);
}
{
  const m = M.diodeFromDatasheet({name:'RED', vf1:2.0, if1:0.02, n:1.7});
  const c=new Circuit();
  c.add(new D.ISource('I','gnd','a',0.02));
  c.add(new D.Diode('D1','a','gnd',m));
  c.build(); c.dt=1e-6; c.run(1e-3);
  near('LED Vf reproduced at 20 mA', c.vn('a'), 2.0, 0.03);
}
{
  // 74HC04-class: Ioh 4 mA at Vcc-0.4 -> ~100 ohm out
  const m = M.gateFromDatasheet({name:'74HC04', vccTest:4.5, ioh:4e-3, vohDrop:0.4});
  near('derived output resistance', m.ron, 100, 1e-9);
  const c=new Circuit();
  c.add(new D.VSource('VDD','vdd','gnd',5));
  c.add(new D.VSource('VIN','in','gnd',0));
  c.add(new D.CmosInverter('U1','in','out','vdd','gnd',m));
  c.add(new D.Resistor('RL','out','gnd',1125));   // ~4 mA load
  c.build(); c.dt=1e-7; c.run(1e-4);
  ok('sags ~0.4 V into a 4 mA load', Math.abs(5-c.vn('out')-0.4)<0.12, `Voh = ${c.vn('out').toFixed(3)} V`);
}

console.log('\n--- scraping raw datasheet text');
{
  const txt = `
  2N3904 NPN General Purpose Amplifier
  DC Current Gain  hFE   IC = 10 mA, VCE = 1.0 V   100 to 300
  Collector-Emitter Saturation Voltage  VCE(sat)  IC = 10 mA  0.2 V
  Base-Emitter On Voltage  VBE(on)  0.65 V
  `;
  const r = M.scrapeDatasheet(txt);
  ok('identified a BJT', r.kind==='bjt', `kind=${r.kind}`);
  ok('found an hFE range', r.found.hfeMin===100 && r.found.hfeMax===300, JSON.stringify([r.found.hfeMin,r.found.hfe,r.found.hfeMax]));
  near('found Vce(sat)', r.found.vceSat, 0.2, 1e-9);
  near('found Vbe(on)', r.found.vbeOn, 0.65, 1e-9);
}

console.log('\n--- tolerance corners change the answer (this is the point)');
{
  const m = M.bjtFromDatasheet({name:'Q', hfe:200, hfeMin:100, hfeMax:400, icTest:0.01, vbeOn:0.68});
  const cs = M.corners(m);
  ok('corner list generated', cs.length>=3, `${cs.length} runs: ${cs.map(c=>c.label).join(' | ')}`);
  function gain(mod){
    const c=new Circuit();
    c.add(new D.VSource('VCC','vcc','gnd',5));
    c.add(new D.Resistor('RC','vcc','col',1000));
    c.add(new D.ISource('IB','gnd','b',5e-6));
    const t=c.add(new D.BJT('Q1','col','b','gnd',mod));
    c.build(); c.dt=1e-7; c.run(1e-3);
    return t.ic/t.ib;
  }
  const lo = gain(M.sample(m,'min')), ty = gain(M.sample(m,'typ')), hi = gain(M.sample(m,'max'));
  ok('weak < typical < strong', lo<ty && ty<hi, `${lo.toFixed(0)} < ${ty.toFixed(0)} < ${hi.toFixed(0)}`);
}

console.log('\n--- a transistor\'s private nodes stay private');
{
  // Two stages with different base drive. Each transistor's base and
  // collector resistance hide a node of its own, which must not be shared
  // with a part that happens to have the same name, or with a net whose label
  // happens to match.
  const stages = (names, label) => {
    const c = new Circuit();
    c.add(new D.VSource('VCC','vcc','gnd',5));
    const qs = [];
    for (let k = 0; k < 2; k++) {
      c.add(new D.Resistor(`RB${k}`,'vcc',`b${k}`,100e3*(k+1)));
      c.add(new D.Resistor(`RC${k}`,'vcc',`c${k}`,1000));
      qs.push(c.add(new D.BJT(names[k],`c${k}`,`b${k}`,'gnd','2N3904')));
    }
    if (label) c.add(new D.Resistor('RX',label,'gnd',1));
    c.build(); c.dt=1e-7; c.run(1e-3);
    return qs.map(q => q.ic);
  };
  const a = stages(['Q1','Q2']), b = stages(['Q1','Q1']), l = stages(['Q1','Q2'],'Q1#b');
  near('two parts both named Q1: first stage unchanged', b[0], a[0], 1e-6);
  near('two parts both named Q1: second stage unchanged', b[1], a[1], 1e-6);
  near('a net labelled "Q1#b" leaves Q1 alone', l[0], a[0], 1e-6);
}

console.log('\n--- a card with nonsense in it cannot poison the solver');
{
  const bad = M.importSpice('.model JUNK NPN(IS=0 BF=0 BR=-1 NE=0 ISE=-1f IKF=-5 VAF=-10 RB=-3 CJE=-1p)')[0];
  const c=new Circuit();
  c.add(new D.VSource('VCC','vcc','gnd',5));
  c.add(new D.Resistor('RB','vcc','b',100e3));
  c.add(new D.Resistor('RC','vcc','col',1000));
  const t=c.add(new D.BJT('Q1','col','b','gnd',bad));
  c.build(); c.dt=1e-7; c.run(1e-3);
  ok('it still simulates, with no NaN', Number.isFinite(t.ic) && Number.isFinite(c.vn('col')), `ic = ${t.ic}`);
  ok('zeros and negatives fall back to defaults',
     t.m.is>0 && t.m.bf===100 && t.m.br===1 && t.m.ne===1.5 && t.m.ise===0 && t.m.ikf===0 &&
     t.m.vaf===0 && t.m.rb===0 && t.m.cje>0, JSON.stringify({is:t.m.is,bf:t.m.bf,ne:t.m.ne,cje:t.m.cje}));
  ok('a bare card gains no knee or resistance', (()=>{ const m=new D.BJT('Q','c','b','e',{type:'npn',is:1e-14,bf:200}).m;
     return m.ikf===0 && m.rb===0 && m.rc===0 && m.vaf===0; })());
}

console.log('\n--- the Early effect is SPICE\'s');
{
  // At a fixed Vbe, SPICE's transport current scales with 1 - Vbc/Vaf. With
  // Vaf = 20 V, going from Vce = 1 V to 10 V should raise Ic by
  // (1 + 9.4/20) / (1 + 0.4/20) = 1.441. The Studio's old formula gave 1.85.
  const ic = vce => {
    const c=new Circuit();
    c.add(new D.VSource('VB','b','gnd',0.6));
    c.add(new D.VSource('VC','col','gnd',vce));
    const t=c.add(new D.BJT('Q1','col','b','gnd',{type:'npn',is:1e-14,bf:100,vaf:20}));
    c.build(); c.dt=1e-7; c.run(1e-4);
    return t.ic;
  };
  near('Ic(10 V) / Ic(1 V)', ic(10)/ic(1), 1.47/1.02, 1e-3);
}

console.log(`\n${'='.repeat(56)}\n  ${pass} passed, ${fail} failed\n${'='.repeat(56)}`);
process.exit(fail?1:0);
