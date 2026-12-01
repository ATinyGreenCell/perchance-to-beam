/* ===========================================================================
   The workbench document, and the operations the UI performs on it.

   One rule keeps this honest: lead geometry is DERIVED, never stored as the
   truth. A pin that belongs to a solder joint draws a straight run to that
   joint; a pin that belongs to no joint draws to its own free end. So moving
   a part or a blob can never leave a wire hanging in the wrong place, because
   there is nothing to keep in sync.
   =========================================================================== */
import { PARTS, defaultParams } from './parts.js';
import { geomOf, pinPos } from './render.js';

let UID = 1000, JID = 1000;

export function newDoc() {
  return { parts: [], joints: [], wires: [], chassis: { mass: 0.045, w: 0.062, h: 0.046, x: 0.25, y: 0.48, theta: 0 }, world: { preset: 'tabletop' } };
}

/** Where a pin's lead should actually terminate on a joint.
 *
 *  A joint with two legs in it is a blob. A joint with five legs spread over
 *  half the board is not -- on a real freeform build that is a BUS: a length
 *  of bare wire with short drops onto it. Drawing it as a star of long
 *  diagonals to one point is both ugly and a lie about how the thing is made.
 *  So any joint whose members span more than ~12 mm becomes a wire through
 *  the joint position, oriented along the members' principal axis, and each
 *  pin drops onto its nearest point on that wire. */
const BUS_SPAN = 12;

export function computeBus(doc, j) {
  const pts = [];
  for (const m of j.members) {
    const inst = doc.parts.find(p => p.uid === m.uid);
    if (!inst) continue;
    const p = pinPos(inst, m.pin);
    if (p) pts.push(p);
  }
  if (pts.length < 3) return null;
  const n = pts.length;
  const cx = pts.reduce((a, p) => a + p.x, 0) / n;
  const cy = pts.reduce((a, p) => a + p.y, 0) / n;
  // Snap the bus to horizontal or vertical, whichever the members are more
  // spread along. Nobody solders a bus wire at 23 degrees; they run it
  // straight along the edge of the build and drop onto it.
  let minX = Infinity, maxX = -Infinity, minY = Infinity, maxY = -Infinity;
  for (const p of pts) {
    if (p.x < minX) minX = p.x; if (p.x > maxX) maxX = p.x;
    if (p.y < minY) minY = p.y; if (p.y > maxY) maxY = p.y;
  }
  const horiz = (maxX - minX) >= (maxY - minY);
  const ux = horiz ? 1 : 0, uy = horiz ? 0 : 1;
  let tmin = Infinity, tmax = -Infinity;
  for (const p of pts) {
    const t = (p.x - j.x) * ux + (p.y - j.y) * uy;
    if (t < tmin) tmin = t;
    if (t > tmax) tmax = t;
  }
  if (tmax - tmin < BUS_SPAN) return null;
  const pad = 1.6;
  return {
    ux, uy,
    x0: j.x + ux * (tmin - pad), y0: j.y + uy * (tmin - pad),
    x1: j.x + ux * (tmax + pad), y1: j.y + uy * (tmax + pad),
    project(px, py) {
      const t = (px - j.x) * ux + (py - j.y) * uy;
      return { x: j.x + ux * t, y: j.y + uy * t };
    },
  };
}

/** Derive every lead polyline from the current parts and joints. */
export function relayout(doc) {
  const jointFor = new Map();
  for (const j of doc.joints) for (const m of j.members) jointFor.set(`${m.uid}|${m.pin}`, j);
  for (const j of doc.joints) j._bus = computeBus(doc, j);
  for (const inst of doc.parts) {
    const g = geomOf(inst);
    inst.leads = {};
    if (!g) continue;
    inst.free = inst.free || {};
    for (const pin of g.pins) {
      const p = pinPos(inst, pin.name);
      if (!p) continue;
      const j = jointFor.get(`${inst.uid}|${pin.name}`);
      if (j) {
        const end = j._bus ? j._bus.project(p.x, p.y) : { x: j.x, y: j.y };
        inst.leads[pin.name] = [{ x: p.x, y: p.y }, end];
      }
      else {
        let f = inst.free[pin.name];
        if (!f) {
          const dx = pin.x, dy = pin.y;
          const n = Math.hypot(dx, dy) || 1;
          f = { x: p.x + (dx / n) * 3.4, y: p.y + (dy / n) * 3.4 };
          inst.free[pin.name] = f;
        }
        inst.leads[pin.name] = [{ x: p.x, y: p.y }, { x: f.x, y: f.y }];
      }
    }
  }
  return doc;
}

export function nextName(doc, partId) {
  const part = PARTS[partId];
  const prefix = ({
    resistor: 'R', cap: 'C', cap_store: 'C', led: 'D', diode_schottky: 'D',
    npn: 'Q', pnp: 'Q', nfet: 'Q', pfet: 'Q', motor: 'M', solarcell: 'SC',
    battery: 'BAT', trigger1381: 'U', inv_single: 'U', inv_hex: 'U', fled: 'FLED',
    photocell: 'LDR', phototransistor: 'EYE', photodiode: 'PD', whisker: 'WK',
    tactile: 'SW', trimpot: 'VR', piezo: 'PZ', wheel: 'W', caster: 'SKID',
    eccentric: 'ECC', leg: 'LEG', eye_mount: 'EM', whisker_mount: 'WM', gnd: 'GND',
  })[partId] || (part && part.name ? part.name.slice(0, 2).toUpperCase() : 'X');
  let n = 1;
  const taken = new Set(doc.parts.map(p => p.name));
  while (taken.has(prefix + n)) n++;
  return prefix + n;
}

export function place(doc, partId, x, y) {
  const inst = {
    uid: `u${++UID}`, partId, name: nextName(doc, partId),
    x: Math.round(x / 2.54) * 2.54, y: Math.round(y / 2.54) * 2.54,
    rot: 0, pkg: 'tht', params: defaultParams(partId), leads: {}, free: {},
  };
  doc.parts.push(inst);
  relayout(doc);
  return inst;
}

export function removePart(doc, uid) {
  doc.parts = doc.parts.filter(p => p.uid !== uid);
  for (const j of doc.joints) j.members = j.members.filter(m => m.uid !== uid);
  doc.joints = doc.joints.filter(j => j.members.length > 0);
  for (const p of doc.parts) if (p.attach === uid) delete p.attach;
  relayout(doc);
}

export function removeJoint(doc, id) {
  const j = doc.joints.find(x => x.id === id);
  if (!j) return;
  // leave each freed pin where its lead used to end, so nothing jumps
  for (const m of j.members) {
    const inst = doc.parts.find(p => p.uid === m.uid);
    if (inst) { inst.free = inst.free || {}; inst.free[m.pin] = { x: j.x, y: j.y }; }
  }
  doc.joints = doc.joints.filter(x => x.id !== id);
  relayout(doc);
}

export function jointOfPin(doc, uid, pin) {
  return doc.joints.find(j => j.members.some(m => m.uid === uid && m.pin === pin));
}

/** Solder a pin into a joint, creating or merging as needed. */
export function solder(doc, a, b) {
  // a, b: {uid,pin} or {joint:id}
  const ja = a.joint != null ? doc.joints.find(j => j.id === a.joint) : jointOfPin(doc, a.uid, a.pin);
  const jb = b.joint != null ? doc.joints.find(j => j.id === b.joint) : jointOfPin(doc, b.uid, b.pin);
  if (ja && jb) {
    if (ja === jb) return ja;
    for (const m of jb.members) if (!ja.members.some(x => x.uid === m.uid && x.pin === m.pin)) ja.members.push(m);
    ja.rail = ja.rail || jb.rail;
    doc.joints = doc.joints.filter(j => j !== jb);
    relayout(doc); return ja;
  }
  if (ja) {
    if (b.joint == null) ja.members.push({ uid: b.uid, pin: b.pin });
    relayout(doc); return ja;
  }
  if (jb) {
    if (a.joint == null) jb.members.push({ uid: a.uid, pin: a.pin });
    relayout(doc); return jb;
  }
  const pa = a.joint == null ? endOf(doc, a) : null;
  const pb = b.joint == null ? endOf(doc, b) : null;
  const j = {
    id: ++JID,
    x: ((pa ? pa.x : 0) + (pb ? pb.x : 0)) / ((pa ? 1 : 0) + (pb ? 1 : 0) || 1),
    y: ((pa ? pa.y : 0) + (pb ? pb.y : 0)) / ((pa ? 1 : 0) + (pb ? 1 : 0) || 1),
    rail: null, members: [],
  };
  if (a.joint == null) j.members.push({ uid: a.uid, pin: a.pin });
  if (b.joint == null) j.members.push({ uid: b.uid, pin: b.pin });
  doc.joints.push(j);
  relayout(doc);
  return j;
}

function endOf(doc, t) {
  const inst = doc.parts.find(p => p.uid === t.uid);
  if (!inst) return null;
  const f = inst.free && inst.free[t.pin];
  return f || pinPos(inst, t.pin);
}

/** Everything the pointer could be grabbing, nearest first. */
export function hitTest(doc, mx, my, tol = 2.0) {
  const out = [];
  for (const j of doc.joints) {
    const d = Math.hypot(j.x - mx, j.y - my);
    if (d < tol + 0.9) out.push({ kind: 'joint', joint: j, d });
  }
  for (const inst of doc.parts) {
    const g = geomOf(inst);
    if (!g) continue;
    for (const pin of g.pins) {
      const f = inst.free && inst.free[pin.name];
      if (!f) continue;
      if (jointOfPin(doc, inst.uid, pin.name)) continue;
      const d = Math.hypot(f.x - mx, f.y - my);
      if (d < tol) out.push({ kind: 'lead', inst, pin: pin.name, d });
    }
    const p = pinPos(inst, '');
    const b = g.body || { w: 5, h: 5 };
    const c = Math.cos(-(inst.rot || 0)), s = Math.sin(-(inst.rot || 0));
    const lx = (mx - inst.x) * c - (my - inst.y) * s;
    const ly = (mx - inst.x) * s + (my - inst.y) * c;
    if (Math.abs(lx) <= b.w / 2 + 0.6 && Math.abs(ly) <= b.h / 2 + 0.6) {
      out.push({ kind: 'part', inst, d: Math.hypot(lx, ly) * 0.2 });
    }
  }
  out.sort((a, b2) => a.d - b2.d);
  return out;
}

export function serialize(doc) {
  return JSON.stringify({
    v: 1, presetId: doc.presetId || null, meta: doc.meta || null,
    parts: doc.parts.map(p => ({
      uid: p.uid, partId: p.partId, name: p.name, x: p.x, y: p.y, rot: p.rot,
      pkg: p.pkg, params: p.params, free: p.free, attach: p.attach || null,
    })),
    joints: doc.joints.map(j => ({ id: j.id, x: j.x, y: j.y, rail: j.rail, members: j.members })),
    chassis: doc.chassis, world: doc.world,
  }, null, 1);
}

export function deserialize(text) {
  const o = typeof text === 'string' ? JSON.parse(text) : text;
  const doc = newDoc();
  doc.presetId = o.presetId || null;
  doc.meta = o.meta || null;
  doc.parts = (o.parts || []).map(p => Object.assign({ leads: {}, free: {} }, p));
  doc.joints = (o.joints || []).map(j => Object.assign({}, j));
  doc.chassis = o.chassis || doc.chassis;
  doc.world = o.world || doc.world;
  for (const p of doc.parts) UID = Math.max(UID, parseInt(String(p.uid).replace(/\D/g, ''), 10) || 0);
  for (const j of doc.joints) JID = Math.max(JID, j.id || 0);
  return relayout(doc);
}
