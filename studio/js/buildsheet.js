/* ===========================================================================
   Build sheet: from a working simulation to a thing on your bench.

   A bill of materials, a solder order that will not paint you into a corner,
   the modern through-hole and SMD equivalents for every part, and the tuning
   notes -- because a BEAM robot is never finished when the soldering is, only
   when the trimpot is where it wants to be.
   =========================================================================== */
import { PARTS } from './parts.js';
import { buildNets, toNetlistText } from './netlist.js';
import { geomOf } from './render.js';

const esc = s => String(s).replace(/[&<>"]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));

function fmtVal(v, unit) {
  if (v == null || v === '') return '';
  const n = +v;
  if (!Number.isFinite(n)) return String(v);
  if (unit === 'ohm') {
    if (n >= 1e6) return `${trim(n / 1e6)}MΩ`;
    if (n >= 1e3) return `${trim(n / 1e3)}kΩ`;
    return `${trim(n)}Ω`;
  }
  if (unit === 'F') {
    if (n >= 1e-3) return `${trim(n * 1e3)} mF`;
    if (n >= 1e-6) return `${trim(n * 1e6)} µF`;
    if (n >= 1e-9) return `${trim(n * 1e9)} nF`;
    return `${trim(n * 1e12)} pF`;
  }
  if (unit === 'V') return `${trim(n)} V`;
  if (unit === 'm') return `${trim(n * 1000)} mm`;
  if (unit === 'kg') return `${trim(n * 1000)} g`;
  if (unit === 'Hz') return `${trim(n)} Hz`;
  if (unit === 'rad') return `${trim(n * 180 / Math.PI)}°`;
  if (unit === 'A/sun') return `${trim(n * 1000)} mA`;
  return trim(n);
}
function trim(n) {
  const s = n.toPrecision(3);
  return String(parseFloat(s));
}

/** Group identical parts into BOM lines. */
export function bom(doc) {
  const lines = new Map();
  for (const inst of doc.parts) {
    const part = PARTS[inst.partId];
    if (!part || part.marker) continue;
    const p = inst.params || {};
    const units = part.units || {};
    const valueBits = [];
    if (p.variant) valueBits.push(p.variant);
    if (p.model && typeof p.model === 'string') valueBits.push(p.model);
    if (p.model && typeof p.model === 'object') valueBits.push(`custom: ${p.model.name || 'imported'}`);
    for (const [k, v] of Object.entries(p)) {
      if (k === 'variant' || k === 'model' || k === 'sun' || v == null || v === '') continue;
      if (units[k]) valueBits.push(`${k} = ${fmtVal(v, units[k])}`);
    }
    const value = valueBits.join(', ') || '—';
    const key = `${inst.partId}|${inst.pkg}|${value}`;
    if (!lines.has(key)) {
      lines.set(key, {
        partId: inst.partId, name: part.name, pkg: inst.pkg, value,
        refs: [], mech: !!part.mechanical,
        pkgName: (geomOf(inst) || {}).pkg || '',
        mpn: (part.mpn && (part.mpn[inst.pkg] || part.mpn.tht || part.mpn.smd)) || '',
        subs: part.subs || [],
        alt: inst.pkg === 'tht' && part.smd ? (part.mpn && part.mpn.smd) || part.smd.pkg
           : inst.pkg === 'smd' && part.tht ? (part.mpn && part.mpn.tht) || part.tht.pkg : '',
      });
    }
    lines.get(key).refs.push(inst.name);
  }
  return [...lines.values()].sort((a, b) =>
    (a.mech - b.mech) || a.partId.localeCompare(b.partId) || a.value.localeCompare(b.value));
}

/** A solder order that works on a real bench: structure, then ground, then
 *  power, then signal, leaving the fiddly semiconductors until the iron is
 *  nowhere near them for long. */
export function steps(doc) {
  const nets = buildNets(doc);
  const byUid = new Map(doc.parts.map(p => [p.uid, p]));
  const label = m => {
    const inst = byUid.get(m.uid);
    if (!inst) return m.uid;
    const part = PARTS[inst.partId];
    const g = part ? geomOf(inst) : null;
    const pin = g && g.pins.find(x => x.name === m.pin);
    return `${inst.name} ${pin ? pin.label : m.pin}`;
  };
  const netOfJoint = j => {
    const first = (j.members || [])[0];
    return first ? nets.nodeOf.get(`${first.uid}\u0000${first.pin}`) : null;
  };
  const order = [];
  const seen = new Set();
  const take = (title, pred, note) => {
    const js = doc.joints.filter(j => !seen.has(j.id) && pred(j));
    if (!js.length) return;
    js.forEach(j => seen.add(j.id));
    order.push({ title, note, joints: js.map(j => ({ j, net: netOfJoint(j), members: (j.members || []).map(label) })) });
  };
  take('Ground bus', j => j.rail === 'gnd',
    'Start here. Everything else is measured against this, and it is the easiest joint to get a good thermal mass on. Run a bare wire if more than three legs meet.');
  // A joint's `rail` field doubles as a net label, so only treat the actual
  // supply nets as the power bus -- 'bl' and 'br' on a photovore are signals.
  const isSupply = r => r && /^(v\+|v-|vcc|vdd|vss|\+|-|rail|bat|sol)/i.test(r);
  take('Power rail', j => isSupply(j.rail),
    'The rail carries the dump current, so make it the heaviest wire on the robot. Keep it short: a solar engine throws hundreds of milliamps through this for a few milliseconds at a time.');
  take('Signal and timing joints', () => true,
    'Leave the timing resistors and capacitors until last if you intend to experiment -- they are the parts you will be swapping.');
  const mech = doc.parts.filter(p => PARTS[p.partId] && PARTS[p.partId].mechanical);
  return { order, mech, nets };
}

export function tuning(doc) {
  const out = [];
  for (const inst of doc.parts) {
    const part = PARTS[inst.partId];
    if (!part) continue;
    if (inst.partId === 'trimpot') out.push({ ref: inst.name, what: 'Trimpot', how: 'Turn it until the behaviour looks alive. On an eye circuit, aim for the transistor just starting to conduct in the ambient light of the room you want it to live in.' });
    if (inst.partId === 'resistor' && +(inst.params || {}).r >= 100000) out.push({ ref: inst.name, what: `Timing resistor (${fmtVal(inst.params.r, 'ohm')})`, how: 'Half of an Nv neuron’s clock. Pulse width is roughly 0.69 x R x C, so doubling this doubles how long that neuron holds its state.' });
    if (inst.partId === 'cap' ) out.push({ ref: inst.name, what: `Timing capacitor (${fmtVal(inst.params.c, 'F')})`, how: 'The other half of the clock. Ceramics drift with temperature; if the gait wanders as the robot warms up, this is why.' });
    if (inst.partId === 'cap_store') out.push({ ref: inst.name, what: `Storage capacitor (${fmtVal(inst.params.c, 'F')})`, how: 'Bigger means a longer wait and a stronger kick. Energy is 0.5 x C x V^2, so the trip voltage matters more than the capacitance.' });
    if (inst.partId === 'trigger1381') out.push({ ref: inst.name, what: `Voltage detector (${(inst.params || {}).variant || ''})`, how: 'The trip voltage sets how full the tank gets. Its hysteresis sets how empty it gets. If your engine hums instead of lurching, hysteresis is the number to change.' });
    if (inst.partId === 'eye_mount') out.push({ ref: inst.name, what: 'Eye aim', how: `Currently toed ${fmtVal(inst.params.facing, 'rad')} off centre with a ${fmtVal(inst.params.accept, 'rad')} half-angle. Toe them out to sweep for light, in to lock onto it.` });
  }
  return out;
}

export function render(doc, compiled) {
  const B = bom(doc);
  const { order, mech } = steps(doc);
  const T = tuning(doc);
  const meta = doc.meta || {};
  const anySmd = doc.parts.some(p => p.pkg === 'smd');
  const h = [];

  h.push(`<p class="muted">${esc(meta.title || 'Untitled bench')}${meta.family ? ' · ' + esc(meta.family) : ''} — ${doc.parts.length} parts, ${doc.joints.length} solder joints.</p>`);

  h.push('<h4>Bill of materials</h4><table><thead><tr><th>Qty</th><th>Ref</th><th>Part</th><th>Value / variant</th><th>Package</th><th>Order as</th></tr></thead><tbody>');
  for (const l of B) {
    if (l.mech) continue;
    h.push(`<tr><td>${l.refs.length}</td><td>${esc(l.refs.join(', '))}</td><td>${esc(l.name)}</td>`
      + `<td>${esc(l.value)}</td><td>${esc(l.pkgName)}</td><td>${esc(l.mpn || '—')}`
      + (l.alt ? `<br><span class="muted">other package: ${esc(l.alt)}</span>` : '') + '</td></tr>');
  }
  h.push('</tbody></table>');

  if (mech.length) {
    h.push('<h4>Mechanical</h4><table><thead><tr><th>Ref</th><th>Item</th><th>Fitted to</th><th>Notes</th></tr></thead><tbody>');
    for (const m of mech) {
      const part = PARTS[m.partId];
      const to = m.attach ? (doc.parts.find(p => p.uid === m.attach) || {}).name : '—';
      const bits = Object.entries(m.params || {})
        .filter(([k, v]) => (part.units || {})[k] && v != null)
        .map(([k, v]) => `${k} ${fmtVal(v, part.units[k])}`).join(', ');
      h.push(`<tr><td>${esc(m.name)}</td><td>${esc(part.name)}</td><td>${esc(to)}</td><td class="muted">${esc(bits)}</td></tr>`);
    }
    h.push('</tbody></table>');
  }

  h.push('<h4>Before you start</h4><p class="muted">'
    + 'This is a freeform build: no board, component legs bent to meet each other, '
    + 'solder where they touch. It is how BEAM robots have always been made, and it '
    + 'is why they look like insects rather than products. Tin the iron, keep the '
    + 'joints small and shiny, and bend the legs to shape <em>before</em> you solder '
    + 'so nothing is under tension. '
    + (anySmd
      ? 'Some parts here are surface mount. Tack one pad, check the part is flat and square, then do the rest — and remember an SOT-23 will sit happily on the ends of two bent resistor legs.'
      : 'All parts here are through-hole, so the legs are your wire. A 1/4 W resistor leg will span about 15 mm unsupported before it wants help.')
    + '</p>');

  let n = 0;
  h.push('<h4>Solder order</h4><ol>');
  for (const grp of order) {
    h.push(`<li><strong>${esc(grp.title)}</strong><br><span class="muted">${esc(grp.note)}</span><ul style="margin:.3rem 0">`);
    for (const g of grp.joints) {
      h.push(`<li><span class="muted">joint ${++n}${g.net ? ' · net ' + esc(g.net) : ''}:</span> ${esc(g.members.join(' + '))}</li>`);
    }
    h.push('</ul></li>');
  }
  h.push('</ol>');

  if (T.length) {
    h.push('<h4>Tuning</h4><table><thead><tr><th>Ref</th><th>What</th><th>How</th></tr></thead><tbody>');
    for (const t of T) h.push(`<tr><td>${esc(t.ref)}</td><td>${esc(t.what)}</td><td class="muted">${esc(t.how)}</td></tr>`);
    h.push('</tbody></table>');
  }

  const subs = B.filter(l => l.subs && l.subs.length);
  if (subs.length) {
    h.push('<h4>If you cannot get the exact part</h4><table><thead><tr><th>Part</th><th>Works instead</th></tr></thead><tbody>');
    for (const l of subs) h.push(`<tr><td>${esc(l.name)}</td><td class="muted">${esc(l.subs.join(' · '))}</td></tr>`);
    h.push('</tbody></table>');
  }

  if (meta.tryThis) h.push(`<h4>Once it works</h4><p class="muted">${esc(meta.tryThis)}</p>`);

  if (compiled && compiled.warnings && compiled.warnings.length) {
    h.push('<h4>The simulator is unhappy about</h4>');
    for (const w of compiled.warnings) h.push(`<p class="muted">• ${esc(w.msg)}</p>`);
  }

  h.push('<h4>Netlist</h4><pre>' + esc(toNetlistText(doc)) + '</pre>');
  return h.join('');
}

export function plainText(doc) {
  const B = bom(doc), { order } = steps(doc), T = tuning(doc);
  const meta = doc.meta || {};
  const L = [];
  L.push(`${meta.title || 'BEAM bench'}${meta.family ? ' (' + meta.family + ')' : ''}`);
  L.push('='.repeat(60), '', 'BILL OF MATERIALS', '');
  for (const l of B) if (!l.mech) L.push(`  ${String(l.refs.length).padStart(2)}x  ${l.refs.join(',').padEnd(14)} ${l.name.padEnd(24)} ${l.value.padEnd(28)} ${l.pkgName}${l.mpn ? '  [' + l.mpn + ']' : ''}`);
  L.push('', 'SOLDER ORDER', '');
  let n = 0;
  for (const g of order) {
    L.push(`  ${g.title}`);
    for (const j of g.joints) L.push(`    ${++n}. ${j.members.join(' + ')}${j.net ? '   (net ' + j.net + ')' : ''}`);
    L.push('');
  }
  if (T.length) { L.push('TUNING', ''); for (const t of T) L.push(`  ${t.ref}: ${t.what}\n     ${t.how}`); L.push(''); }
  L.push('NETLIST', '', toNetlistText(doc));
  return L.join('\n');
}
