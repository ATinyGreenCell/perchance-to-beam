/* ===========================================================================
   Drawing the bench, the scope and the arena.

   The bench is drawn as a physical object, not a schematic: package
   silhouettes on perfboard, tinned legs bent to meet, and solder blobs where
   they join. When the simulation runs, every joint takes the colour of its
   voltage, LEDs light by their actual current, and motor shafts turn at their
   actual speed -- so the thing you watch is the thing the solver computed.
   =========================================================================== */
import { PARTS } from './parts.js';

export const PITCH = 2.54;                      // mm, perfboard

/* ----------------------------------------------------------------- colour */
/** Voltage -> colour. Below ground goes violet (which in a real Nv net means
 *  the timing cap has driven the input past the rail and the protection
 *  diodes are conducting -- worth being able to see at a glance). */
export function voltColor(v, vmax = 5, alpha = 1) {
  const a = alpha;
  if (!Number.isFinite(v)) return `rgba(120,120,120,${a})`;
  if (v < -0.05) {
    const t = Math.min(-v / Math.max(vmax, 1), 1);
    return `rgba(${Math.round(120 + 60 * t)},${Math.round(110 - 40 * t)},${Math.round(230)},${a})`;
  }
  const t = Math.min(Math.max(v, 0) / Math.max(vmax, 0.2), 1);
  if (t < 0.5) {
    const u = t / 0.5;
    return `rgba(${Math.round(42 + 163 * u)},${Math.round(54 + 73 * u)},${Math.round(52 + 15 * u)},${a})`;
  }
  const u = (t - 0.5) / 0.5;
  return `rgba(${Math.round(205 + 50 * u)},${Math.round(127 + 108 * u)},${Math.round(67 + 150 * u)},${a})`;
}

export const TRACE_COLORS = ['#74f7a0', '#ffb24a', '#5ab3e0', '#b58cf0', '#ef6b6b', '#f0ab6c', '#8de0c0', '#e6d27a'];

/* ------------------------------------------------------------- geometry -- */
export function geomOf(inst) {
  const part = PARTS[inst.partId];
  if (!part) return null;
  return inst.pkg === 'smd' ? (part.smd || part.tht) : (part.tht || part.smd);
}

export function pinPos(inst, pinName) {
  const g = geomOf(inst);
  if (!g) return null;
  const pin = g.pins.find(p => p.name === pinName);
  if (!pin) return null;
  const c = Math.cos(inst.rot || 0), s = Math.sin(inst.rot || 0);
  return { x: inst.x + pin.x * c - pin.y * s, y: inst.y + pin.x * s + pin.y * c };
}

export function partBounds(inst) {
  const g = geomOf(inst);
  if (!g) return { x: inst.x, y: inst.y, w: 4, h: 4 };
  const b = g.body || { w: 5, h: 5 };
  return { x: inst.x - b.w / 2, y: inst.y - b.h / 2, w: b.w, h: b.h };
}

/* -------------------------------------------------------------- the view -- */
export class View {
  constructor() { this.x = 0; this.y = 0; this.k = 3.2; }
  toScreen(mx, my) { return [mx * this.k + this.x, my * this.k + this.y]; }
  toWorld(sx, sy) { return [(sx - this.x) / this.k, (sy - this.y) / this.k]; }
  apply(ctx) { ctx.setTransform(this.k, 0, 0, this.k, this.x, this.y); }
  fit(doc, w, h, pad = 36) {
    let minX = 1e9, minY = 1e9, maxX = -1e9, maxY = -1e9, any = false;
    const bump = (x, y) => { any = true; if (x < minX) minX = x; if (y < minY) minY = y; if (x > maxX) maxX = x; if (y > maxY) maxY = y; };
    for (const inst of doc.parts || []) {
      const b = partBounds(inst);
      bump(b.x, b.y); bump(b.x + b.w, b.y + b.h);
      for (const pts of Object.values(inst.leads || {})) for (const p of pts) bump(p.x, p.y);
    }
    for (const j of doc.joints || []) bump(j.x, j.y);
    if (!any) { this.k = 3.2; this.x = w / 2; this.y = h / 2; return; }
    const bw = Math.max(maxX - minX, 20), bh = Math.max(maxY - minY, 20);
    this.k = Math.max(0.6, Math.min(9, Math.min((w - pad * 2) / bw, (h - pad * 2) / bh)));
    this.x = (w - bw * this.k) / 2 - minX * this.k;
    this.y = (h - bh * this.k) / 2 - minY * this.k;
  }
}

/* ------------------------------------------------------- part silhouettes */
function roundRect(ctx, x, y, w, h, r) {
  const rr = Math.min(r, w / 2, h / 2);
  ctx.beginPath();
  ctx.moveTo(x + rr, y);
  ctx.arcTo(x + w, y, x + w, y + h, rr);
  ctx.arcTo(x + w, y + h, x, y + h, rr);
  ctx.arcTo(x, y + h, x, y, rr);
  ctx.arcTo(x, y, x + w, y, rr);
  ctx.closePath();
}

const BODY_FILL = '#1b2321', BODY_EDGE = '#2f3c39', MARK = '#7d8a86';

/** Draw the package. Local coordinates, origin at the part centre. */
function drawBody(ctx, inst, part, live) {
  const g = geomOf(inst);
  const b = (g && g.body) || { w: 5, h: 5 };
  const icon = part.icon || 'res';
  ctx.lineWidth = 0.28;
  ctx.strokeStyle = BODY_EDGE;
  ctx.fillStyle = BODY_FILL;

  switch (icon) {
    case 'solar': {
      const grad = ctx.createLinearGradient(-b.w / 2, -b.h / 2, b.w / 2, b.h / 2);
      grad.addColorStop(0, '#16233a'); grad.addColorStop(0.5, '#24405f'); grad.addColorStop(1, '#122033');
      roundRect(ctx, -b.w / 2, -b.h / 2, b.w, b.h, 0.8);
      ctx.fillStyle = grad; ctx.fill();
      ctx.strokeStyle = '#3d6a93'; ctx.stroke();
      const n = Math.max(2, Math.round((inst.params?.cells) || 4));
      ctx.strokeStyle = 'rgba(160,200,235,.45)'; ctx.lineWidth = 0.22;
      for (let i = 1; i < n; i++) {
        const x = -b.w / 2 + (b.w * i) / n;
        ctx.beginPath(); ctx.moveTo(x, -b.h / 2 + 0.6); ctx.lineTo(x, b.h / 2 - 0.6); ctx.stroke();
      }
      if (live && live.sun > 0.02) {
        ctx.fillStyle = `rgba(255,214,130,${0.05 + 0.13 * Math.min(live.sun, 1.3)})`;
        roundRect(ctx, -b.w / 2, -b.h / 2, b.w, b.h, 0.8); ctx.fill();
      }
      break;
    }
    case 'cap': {            // electrolytic can, seen from the side
      roundRect(ctx, -b.w / 2, -b.h / 2, b.w, b.h, 1.2);
      ctx.fillStyle = '#1d2a33'; ctx.fill(); ctx.strokeStyle = '#375062'; ctx.stroke();
      ctx.fillStyle = 'rgba(190,215,235,.16)';
      roundRect(ctx, -b.w / 2 + 0.5, -b.h / 2 + 0.5, b.w * 0.26, b.h - 1, 0.6); ctx.fill();
      ctx.fillStyle = MARK; ctx.font = '2px ui-sans-serif';
      break;
    }
    case 'cap2':
      roundRect(ctx, -b.w / 2, -b.h / 2, b.w, b.h, b.h / 2);
      ctx.fillStyle = '#2a2318'; ctx.fill(); ctx.strokeStyle = '#4a3c25'; ctx.stroke();
      break;
    case 'batt':
      roundRect(ctx, -b.w / 2, -b.h / 2, b.w, b.h, 0.6);
      ctx.fillStyle = '#23201a'; ctx.fill(); ctx.strokeStyle = '#4d4639'; ctx.stroke();
      ctx.fillStyle = MARK; ctx.fillRect(-b.w / 2 + 1, -0.25, b.w * 0.3, 0.5);
      ctx.fillRect(-b.w / 2 + 1 + b.w * 0.42, -0.9, 0.5, 1.8);
      break;
    case 'res': {
      ctx.strokeStyle = '#6b7a76'; ctx.lineWidth = 0.3;
      roundRect(ctx, -b.w / 2, -b.h / 2, b.w, b.h, b.h / 2.2);
      ctx.fillStyle = '#2e2a20'; ctx.fill(); ctx.stroke();
      const bands = ['#8b5a2b', '#111', '#c0392b', '#d4af37'];
      bands.forEach((c, i) => { ctx.fillStyle = c; ctx.fillRect(-b.w / 2 + 1.1 + i * 0.85, -b.h / 2 + 0.25, 0.42, b.h - 0.5); });
      break;
    }
    case 'npn': case 'pnp': case 'nfet': case 'pfet': case 'trig': {
      // TO-92: flat front, domed back
      ctx.beginPath();
      ctx.moveTo(-b.w / 2, b.h / 2);
      ctx.lineTo(b.w / 2, b.h / 2);
      ctx.lineTo(b.w / 2, -b.h / 2 + 0.6);
      ctx.quadraticCurveTo(0, -b.h / 2 - 0.9, -b.w / 2, -b.h / 2 + 0.6);
      ctx.closePath();
      ctx.fillStyle = '#191d1c'; ctx.fill(); ctx.strokeStyle = '#333c3a'; ctx.stroke();
      ctx.fillStyle = MARK; ctx.font = '1.5px var(--f-mono),monospace'; ctx.textAlign = 'center';
      ctx.fillText(icon === 'trig' ? '1381' : (icon.startsWith('p') ? 'PNP' : 'NPN'), 0, 0.3);
      break;
    }
    case 'dip': case 'inv': {
      roundRect(ctx, -b.w / 2, -b.h / 2, b.w, b.h, 0.5);
      ctx.fillStyle = '#15191a'; ctx.fill(); ctx.strokeStyle = '#2c3536'; ctx.stroke();
      ctx.beginPath(); ctx.arc(0, -b.h / 2, Math.min(1, b.w / 5), 0, Math.PI); ctx.fillStyle = '#0b0f10'; ctx.fill();
      ctx.fillStyle = MARK; ctx.textAlign = 'center';
      if (icon === 'inv') {
        ctx.font = '2.1px ui-sans-serif';
        ctx.beginPath();
        ctx.moveTo(-1.5, -1.4); ctx.lineTo(1.1, 0); ctx.lineTo(-1.5, 1.4); ctx.closePath();
        ctx.strokeStyle = MARK; ctx.lineWidth = 0.22; ctx.stroke();
        ctx.beginPath(); ctx.arc(1.6, 0, 0.42, 0, 6.3); ctx.stroke();
      }
      break;
    }
    case 'led': case 'fled': {
      const lit = live && live.ledGlow ? live.ledGlow : 0;
      ctx.beginPath(); ctx.arc(0, 0, b.w / 2, 0, Math.PI * 2);
      const col = icon === 'fled' ? [255, 80, 70] : [255, 90, 70];
      ctx.fillStyle = `rgba(${col[0]},${col[1]},${col[2]},${0.22 + 0.75 * lit})`;
      ctx.fill();
      ctx.strokeStyle = `rgba(255,150,120,${0.45 + 0.5 * lit})`; ctx.lineWidth = 0.26; ctx.stroke();
      if (lit > 0.03) {
        const gr = ctx.createRadialGradient(0, 0, 0, 0, 0, b.w * 2.4);
        gr.addColorStop(0, `rgba(255,140,90,${0.5 * lit})`);
        gr.addColorStop(1, 'rgba(255,140,90,0)');
        ctx.fillStyle = gr; ctx.beginPath(); ctx.arc(0, 0, b.w * 2.4, 0, 6.3); ctx.fill();
      }
      if (icon === 'fled') { ctx.fillStyle = 'rgba(30,30,30,.65)'; ctx.fillRect(-0.7, -0.5, 1.4, 1); }
      break;
    }
    case 'eye': case 'eye2': case 'pd': {
      ctx.beginPath(); ctx.arc(0, 0, b.w / 2, 0, Math.PI * 2);
      ctx.fillStyle = icon === 'eye' ? '#3b3524' : '#1b2430'; ctx.fill();
      ctx.strokeStyle = '#555f5c'; ctx.lineWidth = 0.26; ctx.stroke();
      if (icon === 'eye') {      // CdS serpentine
        ctx.strokeStyle = '#c9a227'; ctx.lineWidth = 0.3; ctx.beginPath();
        for (let i = -1; i <= 1; i++) { ctx.moveTo(-b.w / 3, i * 0.7); ctx.lineTo(b.w / 3, i * 0.7); }
        ctx.stroke();
      } else {
        ctx.fillStyle = 'rgba(160,210,255,.3)';
        ctx.beginPath(); ctx.arc(-0.4, -0.4, b.w / 5, 0, 6.3); ctx.fill();
      }
      const e = live && live.illum != null ? live.illum : null;
      if (e > 0.02) {
        const gr = ctx.createRadialGradient(0, 0, 0, 0, 0, b.w * 2);
        gr.addColorStop(0, `rgba(255,230,160,${0.33 * Math.min(e, 1)})`);
        gr.addColorStop(1, 'rgba(255,230,160,0)');
        ctx.fillStyle = gr; ctx.beginPath(); ctx.arc(0, 0, b.w * 2, 0, 6.3); ctx.fill();
      }
      break;
    }
    case 'motor': {
      roundRect(ctx, -b.w / 2, -b.h / 2, b.w, b.h, b.h / 2.6);
      ctx.fillStyle = '#20262a'; ctx.fill(); ctx.strokeStyle = '#48555c'; ctx.stroke();
      const th = (live && live.theta) || 0;
      ctx.save(); ctx.translate(b.w / 2 - 1.2, 0); ctx.rotate(th);
      ctx.strokeStyle = (live && Math.abs(live.omega || 0) > 1) ? '#74f7a0' : '#6d7873';
      ctx.lineWidth = 0.34; ctx.beginPath(); ctx.moveTo(-1.1, 0); ctx.lineTo(1.1, 0); ctx.stroke();
      ctx.restore();
      break;
    }
    case 'wheel': {
      ctx.beginPath(); ctx.arc(0, 0, b.w / 2, 0, 6.3);
      ctx.fillStyle = '#17191a'; ctx.fill(); ctx.strokeStyle = '#3b4446'; ctx.lineWidth = 0.4; ctx.stroke();
      const th = (live && live.theta) || 0;
      ctx.save(); ctx.rotate(th); ctx.strokeStyle = '#5a6467'; ctx.lineWidth = 0.26;
      for (let i = 0; i < 4; i++) { ctx.beginPath(); ctx.moveTo(0, 0); ctx.lineTo(Math.cos(i * 1.571) * b.w / 2.4, Math.sin(i * 1.571) * b.w / 2.4); ctx.stroke(); }
      ctx.restore();
      break;
    }
    case 'ecc': {
      ctx.beginPath(); ctx.arc(0, 0, b.w / 2, 0, 6.3);
      ctx.fillStyle = 'rgba(205,127,67,.12)'; ctx.fill();
      ctx.strokeStyle = '#8a5730'; ctx.lineWidth = 0.22; ctx.stroke();
      const th = (live && live.theta) || 0;
      ctx.beginPath(); ctx.arc(Math.cos(th) * b.w / 3.2, Math.sin(th) * b.w / 3.2, b.w / 4.6, 0, 6.3);
      ctx.fillStyle = '#cd7f43'; ctx.fill();
      break;
    }
    case 'leg': {
      ctx.strokeStyle = '#6b7a76'; ctx.lineWidth = 0.5; ctx.beginPath();
      ctx.moveTo(0, -b.h / 2); ctx.lineTo(0, b.h / 4); ctx.lineTo(b.w / 2, b.h / 2); ctx.stroke();
      ctx.fillStyle = (live && live.down) ? '#74f7a0' : '#39423f';
      ctx.beginPath(); ctx.arc(b.w / 2, b.h / 2, 0.8, 0, 6.3); ctx.fill();
      break;
    }
    case 'caster':
      ctx.beginPath(); ctx.arc(0, 0, b.w / 2.4, 0, 6.3);
      ctx.fillStyle = '#20262a'; ctx.fill(); ctx.strokeStyle = '#3b4446'; ctx.lineWidth = 0.26; ctx.stroke();
      break;
    case 'gnd':
      ctx.strokeStyle = '#8d969e'; ctx.lineWidth = 0.4;
      for (let i = 0; i < 3; i++) {
        const w = b.w * (1 - i * 0.3);
        ctx.beginPath(); ctx.moveTo(-w / 2, -0.6 + i * 0.9); ctx.lineTo(w / 2, -0.6 + i * 0.9); ctx.stroke();
      }
      break;
    case 'eyem': case 'wm': case 'whisk': case 'sw': case 'pot': case 'piezo':
    default: {
      roundRect(ctx, -b.w / 2, -b.h / 2, b.w, b.h, 0.7);
      ctx.fillStyle = BODY_FILL; ctx.fill(); ctx.strokeStyle = BODY_EDGE; ctx.stroke();
      if (icon === 'pot') {
        ctx.strokeStyle = MARK; ctx.lineWidth = 0.3;
        ctx.beginPath(); ctx.arc(0, -0.4, b.w / 4, 0, 6.3); ctx.stroke();
        ctx.beginPath(); ctx.moveTo(0, -0.4); ctx.lineTo(b.w / 4, -0.4); ctx.stroke();
      } else if (icon === 'sw' || icon === 'whisk') {
        ctx.fillStyle = (live && live.closed) ? '#74f7a0' : '#39423f';
        ctx.beginPath(); ctx.arc(0, 0, Math.min(1.3, b.w / 4), 0, 6.3); ctx.fill();
      }
      break;
    }
  }
}

/* ----------------------------------------------------------- the bench -- */
export function drawBench(ctx, view, doc, state) {
  const { width: W, height: H } = ctx.canvas;
  const dpr = state.dpr || 1;
  ctx.setTransform(1, 0, 0, 1, 0, 0);
  ctx.clearRect(0, 0, W, H);
  ctx.fillStyle = '#0a0e0d';
  ctx.fillRect(0, 0, W, H);

  /* perfboard holes */
  const k = view.k * dpr, ox = view.x * dpr, oy = view.y * dpr;
  if (k * PITCH > 5) {
    const step = PITCH * k;
    const x0 = ((ox % step) + step) % step, y0 = ((oy % step) + step) % step;
    ctx.fillStyle = 'rgba(150,190,170,.075)';
    const r = Math.min(1.5 * dpr, step / 7);
    for (let x = x0; x < W; x += step) {
      for (let y = y0; y < H; y += step) { ctx.beginPath(); ctx.arc(x, y, r, 0, 6.3); ctx.fill(); }
    }
  }

  ctx.setTransform(k, 0, 0, k, ox, oy);
  ctx.lineJoin = 'round'; ctx.lineCap = 'round';

  const vmax = state.vmax || 5;
  const live = state.running || state.t > 0;
  const netV = state.netV || {};

  /* --- leads: tinned legs, coloured by the net they belong to --- */
  for (const inst of doc.parts || []) {
    const part = PARTS[inst.partId];
    if (!part) continue;
    const g = geomOf(inst);
    if (!g) continue;
    for (const pin of g.pins) {
      const pts = (inst.leads && inst.leads[pin.name]) || null;
      const start = pinPos(inst, pin.name);
      if (!start) continue;
      const path = pts && pts.length >= 2 ? pts : [start, { x: start.x + 2.2, y: start.y + 2.2 }];
      const net = state.netOf ? state.netOf(inst.uid, pin.name) : null;
      const v = net != null && netV[net] != null ? netV[net] : null;
      ctx.beginPath();
      ctx.moveTo(path[0].x, path[0].y);
      for (let i = 1; i < path.length; i++) ctx.lineTo(path[i].x, path[i].y);
      ctx.lineWidth = 0.85; ctx.strokeStyle = 'rgba(0,0,0,.6)'; ctx.stroke();
      ctx.lineWidth = 0.5;
      ctx.strokeStyle = (live && v != null) ? voltColor(v, vmax, 0.95) : '#9aa5a8';
      ctx.stroke();
      if (!pts) {   // unsoldered stub: flag it
        ctx.beginPath(); ctx.arc(path[path.length - 1].x, path[path.length - 1].y, 0.55, 0, 6.3);
        ctx.fillStyle = '#ef6b6b'; ctx.fill();
      }
    }
  }

  /* --- bus wires, drawn under the blobs --- */
  for (const j of doc.joints || []) {
    if (!j._bus) continue;
    const net = state.jointNet ? state.jointNet(j) : null;
    const v = net != null && netV[net] != null ? netV[net] : null;
    const b = j._bus;
    ctx.beginPath(); ctx.moveTo(b.x0, b.y0); ctx.lineTo(b.x1, b.y1);
    ctx.lineWidth = 1.5; ctx.strokeStyle = 'rgba(0,0,0,.65)'; ctx.stroke();
    ctx.lineWidth = 0.95;
    ctx.strokeStyle = (live && v != null) ? voltColor(v, vmax, 1) : '#b9c3c9';
    ctx.stroke();
    // a little solder at every drop onto the bus
    for (const m of j.members || []) {
      const inst = (doc.parts || []).find(p => p.uid === m.uid);
      if (!inst) continue;
      const lead = inst.leads && inst.leads[m.pin];
      if (!lead || lead.length < 2) continue;
      const e = lead[lead.length - 1];
      ctx.beginPath(); ctx.arc(e.x, e.y, 0.62, 0, 6.3);
      ctx.fillStyle = (live && v != null) ? voltColor(v, vmax, 1) : '#d9e1e6';
      ctx.fill();
    }
  }

  /* --- solder joints --- */
  for (const j of doc.joints || []) {
    const net = state.jointNet ? state.jointNet(j) : null;
    const v = net != null && netV[net] != null ? netV[net] : null;
    const n = (j.members || []).length;
    const r = j._bus ? 0.95 : Math.min(1.5, 0.66 + n * 0.13);
    const gr = ctx.createRadialGradient(j.x - r * 0.3, j.y - r * 0.35, 0, j.x, j.y, r * 1.25);
    if (live && v != null) {
      gr.addColorStop(0, voltColor(v, vmax, 1));
      gr.addColorStop(0.55, voltColor(v * 0.6, vmax, 0.95));
      gr.addColorStop(1, 'rgba(10,14,13,.9)');
    } else {
      gr.addColorStop(0, '#eef3f7'); gr.addColorStop(0.5, '#aab4bb'); gr.addColorStop(1, '#4e5a60');
    }
    ctx.beginPath(); ctx.arc(j.x, j.y, r, 0, 6.3); ctx.fillStyle = gr; ctx.fill();
    ctx.lineWidth = 0.14; ctx.strokeStyle = 'rgba(0,0,0,.45)'; ctx.stroke();
    if (j.rail === 'gnd') {
      ctx.strokeStyle = '#8d969e'; ctx.lineWidth = 0.28;
      for (let i = 0; i < 3; i++) {
        const w = 2.6 * (1 - i * 0.33);
        ctx.beginPath(); ctx.moveTo(j.x - w / 2, j.y + r + 0.7 + i * 0.75); ctx.lineTo(j.x + w / 2, j.y + r + 0.7 + i * 0.75); ctx.stroke();
      }
    } else if (j.rail) {
      ctx.font = '1.9px "IBM Plex Mono",monospace'; ctx.textAlign = 'center';
      ctx.fillStyle = live && v != null ? voltColor(v, vmax, 1) : '#cd7f43';
      ctx.fillText(j.rail, j.x, j.y - r - 0.9);
    }
    if (state.hoverJoint === j) {
      ctx.beginPath(); ctx.arc(j.x, j.y, r + 1.1, 0, 6.3);
      ctx.strokeStyle = '#74f7a0'; ctx.lineWidth = 0.28; ctx.stroke();
    }
  }

  /* --- part bodies + pads --- */
  for (const inst of doc.parts || []) {
    const part = PARTS[inst.partId];
    if (!part) continue;
    const g = geomOf(inst);
    const liveInfo = state.liveOf ? state.liveOf(inst) : null;
    ctx.save();
    ctx.translate(inst.x, inst.y);
    ctx.rotate(inst.rot || 0);
    drawBody(ctx, inst, part, liveInfo);
    if (g) {
      for (const pin of g.pins) {
        ctx.beginPath(); ctx.arc(pin.x, pin.y, 0.38, 0, 6.3);
        ctx.fillStyle = '#c6cfd6'; ctx.fill();
      }
    }
    ctx.restore();
    if (state.selected === inst.uid) {
      const b = partBounds(inst);
      ctx.strokeStyle = '#74f7a0'; ctx.lineWidth = 0.26; ctx.setLineDash([1.2, 0.9]);
      roundRect(ctx, b.x - 1, b.y - 1, b.w + 2, b.h + 2, 1); ctx.stroke(); ctx.setLineDash([]);
    }
    if (view.k > 2.1 && inst.name) {
      const b = partBounds(inst);
      ctx.font = '1.95px "IBM Plex Mono",monospace'; ctx.textAlign = 'center';
      ctx.fillStyle = state.selected === inst.uid ? '#74f7a0' : '#7f8a86';
      ctx.fillText(inst.name, inst.x, b.y - 1.5);
    }
  }

  /* --- the lead end being dragged --- */
  if (state.dragLead) {
    const d = state.dragLead;
    ctx.beginPath(); ctx.arc(d.x, d.y, 0.9, 0, 6.3);
    ctx.fillStyle = 'rgba(116,247,160,.9)'; ctx.fill();
    if (d.snap) {
      ctx.beginPath(); ctx.arc(d.snap.x, d.snap.y, 2.1, 0, 6.3);
      ctx.strokeStyle = '#74f7a0'; ctx.lineWidth = 0.3; ctx.stroke();
    }
  }
  ctx.setTransform(1, 0, 0, 1, 0, 0);
}

/* ------------------------------------------------------------- the scope */
export function drawScope(ctx, scope, state) {
  const { width: W, height: H } = ctx.canvas;
  const dpr = state.dpr || 1;
  ctx.setTransform(1, 0, 0, 1, 0, 0);
  ctx.fillStyle = '#0a0e0d'; ctx.fillRect(0, 0, W, H);
  const padL = 34 * dpr, padR = 6 * dpr, padT = 8 * dpr, padB = 16 * dpr;
  const gw = W - padL - padR, gh = H - padT - padB;
  if (gw < 10 || gh < 10) return;

  const names = scope.names.filter((n, i) => scope.on[i]);
  let lo = 0, hi = 1;
  for (let i = 0; i < scope.names.length; i++) {
    if (!scope.on[i]) continue;
    const s = scope.series[i];
    for (let j = 0; j < s.length; j++) { const v = s[j]; if (v < lo) lo = v; if (v > hi) hi = v; }
  }
  const span = Math.max(hi - lo, 0.5);
  lo -= span * 0.08; hi += span * 0.08;
  const t1 = scope.t.length ? scope.t[scope.t.length - 1] : 0;
  const t0 = Math.max(0, t1 - scope.window);

  /* grid */
  ctx.strokeStyle = 'rgba(150,190,170,.085)'; ctx.lineWidth = 1;
  ctx.font = `${9.5 * dpr}px "IBM Plex Mono",monospace`;
  ctx.fillStyle = 'rgba(154,165,160,.72)'; ctx.textAlign = 'right'; ctx.textBaseline = 'middle';
  const vStep = niceStep(hi - lo, 4);
  for (let v = Math.ceil(lo / vStep) * vStep; v <= hi; v += vStep) {
    const y = padT + gh - ((v - lo) / (hi - lo)) * gh;
    ctx.beginPath(); ctx.moveTo(padL, y); ctx.lineTo(W - padR, y);
    ctx.strokeStyle = Math.abs(v) < 1e-9 ? 'rgba(150,190,170,.22)' : 'rgba(150,190,170,.085)';
    ctx.stroke();
    ctx.fillText(v.toFixed(Math.abs(vStep) < 0.5 ? 2 : 1), padL - 4 * dpr, y);
  }
  ctx.textAlign = 'center'; ctx.textBaseline = 'top';
  const tStep = niceStep(scope.window, 4);
  for (let t = Math.ceil(t0 / tStep) * tStep; t <= t1; t += tStep) {
    const x = padL + ((t - t0) / Math.max(t1 - t0, 1e-9)) * gw;
    ctx.beginPath(); ctx.moveTo(x, padT); ctx.lineTo(x, padT + gh);
    ctx.strokeStyle = 'rgba(150,190,170,.085)'; ctx.stroke();
    ctx.fillText(fmtTime(t), x, padT + gh + 3 * dpr);
  }

  /* traces */
  for (let i = 0; i < scope.names.length; i++) {
    if (!scope.on[i]) continue;
    const s = scope.series[i];
    if (!s.length) continue;
    ctx.beginPath();
    let started = false;
    for (let j = 0; j < s.length; j++) {
      const t = scope.t[j];
      if (t < t0) continue;
      const x = padL + ((t - t0) / Math.max(t1 - t0, 1e-9)) * gw;
      const y = padT + gh - ((s[j] - lo) / (hi - lo)) * gh;
      if (!started) { ctx.moveTo(x, y); started = true; } else ctx.lineTo(x, y);
    }
    ctx.strokeStyle = TRACE_COLORS[i % TRACE_COLORS.length];
    ctx.lineWidth = 1.5 * dpr; ctx.lineJoin = 'round';
    ctx.shadowColor = ctx.strokeStyle; ctx.shadowBlur = 5 * dpr;
    ctx.stroke();
    ctx.shadowBlur = 0;
  }
  if (!scope.t.length) {
    ctx.fillStyle = 'rgba(105,115,110,.9)'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
    ctx.font = `${11 * dpr}px "Space Grotesk",sans-serif`;
    ctx.fillText('press Life to bring it to life', padL + gw / 2, padT + gh / 2);
  }
}

function niceStep(span, target) {
  const raw = span / Math.max(target, 1);
  const mag = Math.pow(10, Math.floor(Math.log10(Math.max(raw, 1e-12))));
  const n = raw / mag;
  return (n < 1.5 ? 1 : n < 3.5 ? 2 : n < 7.5 ? 5 : 10) * mag;
}
export function fmtTime(t) {
  const a = Math.abs(t);
  if (a >= 1) return `${t.toFixed(a < 10 ? 2 : 1)}s`;
  if (a >= 1e-3) return `${(t * 1e3).toFixed(a < 1e-2 ? 1 : 0)}ms`;
  if (a >= 1e-6) return `${(t * 1e6).toFixed(0)}µs`;
  return `${(t * 1e9).toFixed(0)}ns`;
}

/* ------------------------------------------------------------- the arena */
export function drawArena(ctx, world, body, opts = {}) {
  const { width: W, height: H } = ctx.canvas;
  const dpr = opts.dpr || 1;
  ctx.setTransform(1, 0, 0, 1, 0, 0);
  ctx.fillStyle = '#080b0a'; ctx.fillRect(0, 0, W, H);
  if (!world) {
    ctx.fillStyle = 'rgba(105,115,110,.9)'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
    ctx.font = `${11 * dpr}px "Space Grotesk",sans-serif`;
    ctx.fillText('no mechanics on this bench', W / 2, H / 2);
    return;
  }
  const pad = 8 * dpr;
  const k = Math.min((W - pad * 2) / world.width, (H - pad * 2) / world.height);
  const ox = (W - world.width * k) / 2, oy = (H - world.height * k) / 2;
  const X = x => ox + x * k, Y = y => oy + (world.height - y) * k;

  /* light field, sampled coarsely */
  const cell = Math.max(7 * dpr, k * 0.022);
  for (let sy = 0; sy < world.height * k; sy += cell) {
    for (let sx = 0; sx < world.width * k; sx += cell) {
      const wx = sx / k, wy = world.height - sy / k;
      const e = world.illuminationAt(wx, wy);
      if (e > 0.02) {
        ctx.fillStyle = `rgba(255,205,125,${Math.min(0.30, e * 0.24)})`;
        ctx.fillRect(ox + sx, oy + sy, cell + 1, cell + 1);
      }
    }
  }
  /* floor border */
  ctx.strokeStyle = 'rgba(190,215,205,.17)'; ctx.lineWidth = 1 * dpr;
  ctx.strokeRect(ox, oy, world.width * k, world.height * k);

  /* obstacles */
  for (const o of world.obstacles) {
    ctx.fillStyle = 'rgba(40,50,48,.95)';
    ctx.fillRect(X(o.minX), Y(o.maxY), o.w * k, o.h * k);
    ctx.strokeStyle = 'rgba(190,215,205,.2)'; ctx.lineWidth = 1 * dpr;
    ctx.strokeRect(X(o.minX), Y(o.maxY), o.w * k, o.h * k);
  }
  /* lamps */
  for (const L of world.lamps) {
    if (!L.on) continue;
    const gr = ctx.createRadialGradient(X(L.x), Y(L.y), 0, X(L.x), Y(L.y), L.radius * k * 2.4);
    gr.addColorStop(0, 'rgba(255,214,140,.5)'); gr.addColorStop(1, 'rgba(255,214,140,0)');
    ctx.fillStyle = gr; ctx.beginPath(); ctx.arc(X(L.x), Y(L.y), L.radius * k * 2.4, 0, 6.3); ctx.fill();
    ctx.fillStyle = '#ffe6b0'; ctx.beginPath(); ctx.arc(X(L.x), Y(L.y), 4 * dpr, 0, 6.3); ctx.fill();
  }
  if (!body) return;

  /* trail */
  if (opts.trail && body.trail.length > 3) {
    ctx.beginPath();
    ctx.moveTo(X(body.trail[0]), Y(body.trail[1]));
    for (let i = 2; i < body.trail.length; i += 2) ctx.lineTo(X(body.trail[i]), Y(body.trail[i + 1]));
    ctx.strokeStyle = 'rgba(116,247,160,.42)'; ctx.lineWidth = 1.4 * dpr; ctx.stroke();
  }

  /* the creature */
  ctx.save();
  ctx.translate(X(body.x), Y(body.y));
  ctx.rotate(-body.theta);
  const bw = body.w * k, bh = body.h * k;
  ctx.fillStyle = 'rgba(28,36,34,.97)';
  ctx.strokeStyle = 'rgba(205,127,67,.85)'; ctx.lineWidth = 1.4 * dpr;
  roundRect(ctx, -bw / 2, -bh / 2, bw, bh, Math.min(4 * dpr, bh / 3));
  ctx.fill(); ctx.stroke();
  /* nose marker so heading is readable */
  ctx.beginPath(); ctx.moveTo(bw / 2, 0); ctx.lineTo(bw / 2 - 5 * dpr, -3 * dpr); ctx.lineTo(bw / 2 - 5 * dpr, 3 * dpr);
  ctx.closePath(); ctx.fillStyle = 'rgba(240,171,108,.95)'; ctx.fill();

  for (const a of body.actuators) {
    const ax = (a.lx || 0) * k, ay = -(a.ly || 0) * k;
    if (a.constructor.name === 'Wheel') {
      const r = a.radius * k;
      ctx.save(); ctx.translate(ax, ay);
      ctx.fillStyle = '#14171a'; ctx.fillRect(-r, -2.4 * dpr, r * 2, 4.8 * dpr);
      const spin = Math.abs(a.spin || 0);
      ctx.strokeStyle = spin > 1 ? '#74f7a0' : 'rgba(110,120,118,.8)';
      ctx.lineWidth = 1.2 * dpr; ctx.strokeRect(-r, -2.4 * dpr, r * 2, 4.8 * dpr);
      ctx.restore();
    } else if (a.constructor.name === 'Leg') {
      ctx.strokeStyle = a.down ? '#74f7a0' : 'rgba(110,120,118,.75)';
      ctx.lineWidth = 2 * dpr;
      ctx.beginPath(); ctx.moveTo(ax, ay); ctx.lineTo(ax + 6 * dpr, ay + Math.sign(ay || 1) * 9 * dpr); ctx.stroke();
    } else if (a.constructor.name === 'Vibromotor') {
      const th = (a.motor && a.motor.theta) || 0;
      ctx.fillStyle = '#cd7f43';
      ctx.beginPath(); ctx.arc(ax + Math.cos(th) * 4 * dpr, ay + Math.sin(th) * 4 * dpr, 2.4 * dpr, 0, 6.3); ctx.fill();
    } else if (a.constructor.name === 'Caster') {
      ctx.fillStyle = 'rgba(120,130,128,.75)';
      ctx.beginPath(); ctx.arc(ax, ay, 2.2 * dpr, 0, 6.3); ctx.fill();
    }
  }
  for (const s of body.sensors) {
    const sx = (s.lx || 0) * k, sy = -(s.ly || 0) * k;
    if (s.constructor.name === 'PhotoSensor') {
      const f = -(s.facing || 0), acc = s.accept || 1;
      const gr = ctx.createRadialGradient(sx, sy, 0, sx, sy, 34 * dpr);
      const e = Math.min(s.illum || 0, 1);
      gr.addColorStop(0, `rgba(255,220,150,${0.10 + 0.35 * e})`);
      gr.addColorStop(1, 'rgba(255,220,150,0)');
      ctx.fillStyle = gr;
      ctx.beginPath(); ctx.moveTo(sx, sy); ctx.arc(sx, sy, 34 * dpr, f - acc, f + acc); ctx.closePath(); ctx.fill();
      ctx.fillStyle = e > 0.1 ? '#ffe6b0' : 'rgba(150,160,158,.9)';
      ctx.beginPath(); ctx.arc(sx, sy, 2.2 * dpr, 0, 6.3); ctx.fill();
    } else if (s.constructor.name === 'Whisker') {
      const a2 = -(s.angle || 0);
      ctx.strokeStyle = s.touched ? '#ef6b6b' : 'rgba(190,200,198,.7)';
      ctx.lineWidth = 1.2 * dpr;
      ctx.beginPath(); ctx.moveTo(sx, sy);
      ctx.lineTo(sx + Math.cos(a2) * s.length * k, sy + Math.sin(a2) * s.length * k); ctx.stroke();
    }
  }
  ctx.restore();
}
