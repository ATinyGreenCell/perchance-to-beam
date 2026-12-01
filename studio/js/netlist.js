/* ===========================================================================
   From solder blobs to a netlist.

   The workbench document is deliberately physical: parts with bendable leads,
   and solder joints that fuse lead ends together. Nothing in it knows about
   "nets". This module is where that becomes electrical -- union-find over
   every terminal, then one simulator device per part.

   Document shape:
     doc.parts   [{ uid, partId, name, x, y, rot, pkg, params,
                    leads: { pin: [{x,y}, ...] }, attach }]
     doc.joints  [{ id, x, y, members: [{uid, pin}], rail }]
     doc.wires   [{ id, a, b, points }]      a/b = {uid,pin} or {joint:id}
     doc.chassis { mass, w, h, x, y, theta }
     doc.world   { preset, lamps, obstacles }
   =========================================================================== */
import { Circuit } from './sim/circuit.js';
import { PARTS, defaultParams } from './parts.js';
import * as MECH from './mech/world.js';

const termKey = (uid, pin) => `${uid}\u0000${pin}`;
const jointKey = (id) => `J\u0000${id}`;

class DisjointSet {
  constructor() { this.p = new Map(); }
  find(a) {
    if (!this.p.has(a)) { this.p.set(a, a); return a; }
    let r = a;
    while (this.p.get(r) !== r) r = this.p.get(r);
    while (this.p.get(a) !== r) { const n = this.p.get(a); this.p.set(a, r); a = n; }
    return r;
  }
  union(a, b) {
    const ra = this.find(a), rb = this.find(b);
    if (ra !== rb) this.p.set(ra, rb);
    return this.find(a);
  }
}

/** Group every terminal into electrical nets. */
export function buildNets(doc) {
  const ds = new DisjointSet();
  const terms = [];
  for (const inst of doc.parts || []) {
    const part = PARTS[inst.partId];
    if (!part || part.mechanical) continue;
    const geom = inst.pkg === 'smd' ? (part.smd || part.tht) : (part.tht || part.smd);
    for (const pin of geom.pins) {
      const k = termKey(inst.uid, pin.name);
      ds.find(k);
      terms.push({ key: k, uid: inst.uid, pin: pin.name });
    }
  }
  for (const j of doc.joints || []) {
    const jk = jointKey(j.id);
    ds.find(jk);
    for (const m of j.members || []) ds.union(jk, termKey(m.uid, m.pin));
  }
  for (const w of doc.wires || []) {
    const ka = w.a.joint != null ? jointKey(w.a.joint) : termKey(w.a.uid, w.a.pin);
    const kb = w.b.joint != null ? jointKey(w.b.joint) : termKey(w.b.uid, w.b.pin);
    ds.union(ka, kb);
  }

  /* --- name the nets. Ground first, then anything a rail label claims, then
         numbered nets. Readable names make the scope and the build sheet
         legible, which matters more than you would think. --- */
  const roots = new Map();          // root -> net name
  const groundRoots = new Set();
  for (const j of doc.joints || []) {
    if (j.rail === 'gnd') groundRoots.add(ds.find(jointKey(j.id)));
  }
  for (const inst of doc.parts || []) {
    if (inst.partId === 'gnd') {
      const part = PARTS.gnd;
      if (part) for (const pin of part.tht.pins) groundRoots.add(ds.find(termKey(inst.uid, pin.name)));
    }
  }
  for (const r of groundRoots) roots.set(r, 'gnd');
  for (const j of doc.joints || []) {
    if (j.rail && j.rail !== 'gnd') {
      const r = ds.find(jointKey(j.id));
      if (!roots.has(r)) roots.set(r, j.rail);
    }
  }
  let n = 1;
  const nodeOf = new Map();
  for (const t of terms) {
    const r = ds.find(t.key);
    if (!roots.has(r)) roots.set(r, `n${n++}`);
    nodeOf.set(t.key, roots.get(r));
  }
  // count members per net, for diagnostics
  const members = new Map();
  for (const t of terms) {
    const nm = nodeOf.get(t.key);
    if (!members.has(nm)) members.set(nm, []);
    members.get(nm).push(t);
  }
  return { ds, nodeOf, members, netNames: [...new Set(nodeOf.values())], hasGround: groundRoots.size > 0 };
}

/** Compile a document into a runnable circuit + world. */
export function compile(doc, opts = {}) {
  const warnings = [];
  const nets = buildNets(doc);
  if (!nets.hasGround) warnings.push({ level: 'error', msg: 'No ground. Mark one solder joint as ground -- every voltage has to be measured against something.' });

  for (const [name, mem] of nets.members) {
    if (mem.length === 1 && name !== 'gnd') {
      const inst = (doc.parts || []).find(p => p.uid === mem[0].uid);
      warnings.push({ level: 'warn', uid: mem[0].uid,
        msg: `${inst?.name || mem[0].uid} pin ${mem[0].pin} is not soldered to anything.` });
    }
  }

  /* --- world --- */
  let world = null, body = null;
  const needsWorld = (doc.parts || []).some(p => PARTS[p.partId]?.mechanical);
  if (needsWorld || doc.world) {
    const wd = doc.world || {};
    world = wd.preset === 'darkroom' ? MECH.darkRoomWithWindow() : MECH.tabletop();
    if (wd.lamps) { world.lamps.length = 0; wd.lamps.forEach(l => world.addLamp(l)); }
    if (wd.obstacles) { world.obstacles.length = 0; wd.obstacles.forEach(o => world.addObstacle(o)); }
    if (wd.ambient != null) world.ambient = wd.ambient;
    const ch = doc.chassis || {};
    body = world.addBody(new MECH.Chassis({
      x: ch.x ?? world.width * 0.25, y: ch.y ?? world.height * 0.5,
      theta: ch.theta ?? 0, mass: ch.mass ?? 0.045,
      w: ch.w ?? 0.062, h: ch.h ?? 0.046,
    }));
  }

  const circuit = new Circuit(Object.assign({ world }, opts.sim || {}));
  const devicesOf = new Map();       // uid -> [devices]
  const instOf = new Map();
  for (const inst of doc.parts || []) instOf.set(inst.uid, inst);

  /* --- electrical parts --- */
  for (const inst of doc.parts || []) {
    const part = PARTS[inst.partId];
    if (!part) { warnings.push({ level: 'error', uid: inst.uid, msg: `Unknown part "${inst.partId}".` }); continue; }
    if (part.mechanical || !part.make) continue;
    const geom = inst.pkg === 'smd' ? (part.smd || part.tht) : (part.tht || part.smd);
    const nodeMap = {};
    for (const pin of geom.pins) nodeMap[pin.name] = nets.nodeOf.get(termKey(inst.uid, pin.name)) || 'gnd';
    const params = Object.assign(defaultParams(inst.partId), inst.params || {});
    let devs;
    try { devs = part.make({ name: inst.name || inst.uid }, nodeMap, params) || []; }
    catch (e) { warnings.push({ level: 'error', uid: inst.uid, msg: `${inst.name || inst.uid}: ${e.message}` }); continue; }
    for (const d of devs) circuit.add(d);
    devicesOf.set(inst.uid, devs);
  }

  /* --- mechanical parts, attached to the device they act through --- */
  if (body) {
    for (const inst of doc.parts || []) {
      const part = PARTS[inst.partId];
      if (!part || !part.mechanical || !part.makeMech) continue;
      const params = Object.assign(defaultParams(inst.partId), inst.params || {});
      let target = null;
      if (inst.attach) {
        const devs = devicesOf.get(inst.attach);
        target = devs && devs.length ? devs[0] : null;
        if (!target) warnings.push({ level: 'warn', uid: inst.uid,
          msg: `${inst.name || inst.partId} is attached to something that is not a part that can drive it.` });
      } else if (inst.partId !== 'caster') {
        warnings.push({ level: 'warn', uid: inst.uid,
          msg: `${inst.name || inst.partId} is not attached to anything -- drop it onto a motor or a sensor.` });
      }
      const m = part.makeMech({ name: inst.name || inst.uid }, params, target);
      if (m instanceof MECH.PhotoSensor || m instanceof MECH.Whisker) body.sense(m);
      else body.add(m);
      inst._mech = m;
    }
  }

  circuit.build();
  return { circuit, world, body, devicesOf, instOf, nets, warnings };
}

/** A SPICE-ish netlist dump. Useful for export, and for eyeballing what the
 *  solder joints actually did. */
export function toNetlistText(doc) {
  const nets = buildNets(doc);
  const lines = ['* BEAM Studio netlist', `* ${new Date().toISOString().slice(0, 10)}`, ''];
  for (const inst of doc.parts || []) {
    const part = PARTS[inst.partId];
    if (!part || part.mechanical) continue;
    const geom = inst.pkg === 'smd' ? (part.smd || part.tht) : (part.tht || part.smd);
    const ns = geom.pins.map(p => nets.nodeOf.get(termKey(inst.uid, p.name)) || '?');
    const params = Object.assign(defaultParams(inst.partId), inst.params || {});
    const pstr = Object.entries(params).map(([k, v]) => `${k}=${v}`).join(' ');
    lines.push(`${inst.name || inst.uid} ${ns.join(' ')} ${inst.partId} ${pstr}`.trim());
  }
  lines.push('', `* ${nets.netNames.length} nets`);
  return lines.join('\n');
}

/* A tiny helper for building documents in code (presets, tests). */
let UID = 0;
export function mkdoc() {
  const doc = { parts: [], joints: [], wires: [], chassis: {}, world: null };
  let jid = 0;
  doc.place = (partId, name, params = {}, extra = {}) => {
    const inst = Object.assign({
      uid: `u${++UID}`, partId, name, x: 0, y: 0, rot: 0,
      pkg: 'tht', params, leads: {},
    }, extra);
    doc.parts.push(inst);
    return inst;
  };
  /** Solder a set of [inst, pin] pairs into one joint. */
  doc.solder = (...members) => {
    const rail = typeof members[members.length - 1] === 'string' ? members.pop() : null;
    const j = {
      id: ++jid, x: 0, y: 0, rail,
      members: members.map(([inst, pin]) => ({ uid: inst.uid, pin })),
    };
    doc.joints.push(j);
    return j;
  };
  doc.ground = (...members) => doc.solder(...members, 'gnd');
  return doc;
}
