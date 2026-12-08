/* ===========================================================================
   Part models: import, derive, and vary.

   Three ways to get a part's real behaviour into the simulator:

   1. importSpice()    -- paste a manufacturer / LTspice `.MODEL` card.
                          This is the gold standard: the numbers come from the
                          people who make the part.
   2. fromDatasheet()  -- type in the handful of figures every datasheet
                          prints (hFE, Vce(sat), Rds(on), Vf, Vgs(th), Ioh...)
                          and we invert the device equations to recover model
                          parameters.
   3. scrapeDatasheet()-- paste raw datasheet text and let it fish for those
                          same figures. Best effort, always shown for review.

   Every model may carry a `spread`: min/typ/max for the parameters that
   actually vary between parts out of the same bag. sample() and corners()
   turn that into runnable models, which is how you find out whether your
   solar engine still fires with a weak transistor AND a high 1381 trip.
   =========================================================================== */
import { VT_300K } from './linalg.js';

/* ------------------------------------------------------------ SPICE numbers */
const SUFFIX = { t: 1e12, g: 1e9, meg: 1e6, k: 1e3, mil: 25.4e-6, m: 1e-3, u: 1e-6, n: 1e-9, p: 1e-12, f: 1e-15 };

/** Parse a SPICE numeric literal. Note the classic trap: `m` is milli and
 *  `meg` is mega, so `1m` and `1meg` differ by a billion. Trailing junk after
 *  a valid suffix is ignored, as SPICE does (`10kohm` == 10000). */
export function spiceNum(tok) {
  if (tok == null) return NaN;
  const s = String(tok).trim().toLowerCase();
  const m = /^([+-]?(?:\d+\.?\d*|\.\d+)(?:e[+-]?\d+)?)\s*([a-z]*)$/.exec(s);
  if (!m) return NaN;
  let v = parseFloat(m[1]);
  const suf = m[2];
  if (!suf) return v;
  if (suf.startsWith('meg')) return v * 1e6;
  if (suf.startsWith('mil')) return v * SUFFIX.mil;
  const c = suf[0];
  return SUFFIX[c] !== undefined ? v * SUFFIX[c] : v;
}

/* --------------------------------------------------------- SPICE .MODEL card */
const SPICE_BJT = {
  is: 'is', bf: 'bf', br: 'br', nf: 'nf', nr: 'nr', vaf: 'vaf', var: 'var',
  rc: 'rc', rb: 'rb', re: 're', ise: 'ise', ikf: 'ikf', cje: 'cje', cjc: 'cjc', tf: 'tf', tr: 'tr',
};
const SPICE_DIODE = { is: 'is', n: 'n', rs: 'rs', bv: 'bv', cjo: 'cjo', ibv: 'ibv', eg: 'eg' };
const SPICE_FET = { vto: 'vto', kp: 'kp', lambda: 'lambda', rd: 'rd', rs: 'rsrc', w: 'w', l: 'l', gamma: 'gamma', phi: 'phi' };

/** Import one or more `.MODEL` cards. Returns an array of model objects
 *  shaped for our device classes. Handles `+` continuation lines, comments,
 *  and either `NPN(...)` or bare `NPN ...` parameter styles. */
export function importSpice(text) {
  const out = [];
  // join continuation lines, strip comments
  const lines = String(text).split(/\r?\n/)
    .map(l => l.replace(/\*.*$/, '').replace(/;.*$/, ''))
    .filter(l => l.trim().length);
  const joined = [];
  for (const l of lines) {
    if (/^\s*\+/.test(l) && joined.length) joined[joined.length - 1] += ' ' + l.replace(/^\s*\+/, '');
    else joined.push(l);
  }
  for (const line of joined) {
    const m = /^\s*\.model\s+(\S+)\s+([a-z]+)\s*(.*)$/i.exec(line);
    if (!m) continue;
    const [, name, kindRaw, rest] = m;
    const kind = kindRaw.toLowerCase();
    const body = rest.replace(/^\s*\(/, '').replace(/\)\s*$/, '');
    const params = {};
    const re = /([a-z_]+[a-z0-9_]*)\s*=\s*([^\s=]+)/gi;
    let mm;
    while ((mm = re.exec(body))) params[mm[1].toLowerCase()] = mm[2];
    const num = k => spiceNum(params[k]);
    const has = k => params[k] !== undefined && Number.isFinite(num(k));

    if (kind === 'npn' || kind === 'pnp') {
      const mo = { kind: 'bjt', name, type: kind, source: 'spice',
        is: has('is') ? num('is') : 1e-14, bf: has('bf') ? num('bf') : 100,
        br: has('br') ? num('br') : 1, nf: has('nf') ? num('nf') : 1,
        nr: has('nr') ? num('nr') : 1, vaf: has('vaf') ? num('vaf') : 0,
        // SPICE reads ikf = 0 as "no knee", and so does the BJT device
        ikf: has('ikf') ? num('ikf') : 0, ise: has('ise') ? num('ise') : 0,
        ne: has('ne') ? num('ne') : 1.5,
        rb: has('rb') ? num('rb') : 0, rc: has('rc') ? num('rc') : 0, raw: params };
      for (const k of ['cje', 'cjc', 'tf']) if (has(k)) mo[k] = num(k);
      out.push(mo);
    } else if (kind === 'd') {
      out.push({ kind: 'diode', name, source: 'spice',
        is: has('is') ? num('is') : 1e-14, n: has('n') ? num('n') : 1,
        rs: has('rs') ? num('rs') : 0, bv: has('bv') ? num('bv') : 0, raw: params });
    } else if (kind === 'nmos' || kind === 'pmos') {
      const W = has('w') ? num('w') : 1, L = has('l') ? num('l') : 1;
      const KP = has('kp') ? num('kp') : 2e-5;
      out.push({ kind: 'fet', name, type: kind === 'nmos' ? 'n' : 'p', source: 'spice',
        vto: has('vto') ? Math.abs(num('vto')) : 1.5,
        kp: KP * (W / L), lambda: has('lambda') ? num('lambda') : 0.02,
        rd: has('rd') ? num('rd') : 0.5, raw: params });
    }
  }
  return out;
}

/* ------------------------------------------- datasheet figures -> parameters */

/** BJT from the four numbers every BJT datasheet prints.
 *  hfe        DC current gain at (icTest, typically 10-150 mA)
 *  vbeOn      base-emitter voltage at icTest
 *  vceSat     collector-emitter saturation at (icSat, ibSat)
 *  vaf        Early voltage if you have it; otherwise a sane default
 */
export function bjtFromDatasheet(s = {}) {
  const type = s.type === 'pnp' ? 'pnp' : 'npn';
  const nf = s.nf ?? 1.0;
  const vt = nf * VT_300K;
  const icTest = s.icTest ?? 0.01;
  const hfe = s.hfe ?? 150;
  const vbeOn = s.vbeOn ?? 0.7;
  // Ic = Is * exp(Vbe/Vt)  ->  Is = Ic * exp(-Vbe/Vt)
  const is = icTest * Math.exp(-vbeOn / vt);
  // Vce(sat) is dominated by the collector bulk resistance at that current
  const icSat = s.icSat ?? icTest;
  const rc = s.vceSat ? Math.max(s.vceSat / icSat * 0.55, 0.05) : 1.0;
  return {
    kind: 'bjt', name: s.name || 'custom BJT', type, source: 'datasheet',
    is, bf: hfe, br: s.br ?? 4, nf, nr: s.nr ?? 1.0,
    vaf: s.vaf ?? (type === 'npn' ? 75 : 25), rc,
    spread: {
      bf: [s.hfeMin ?? hfe * 0.5, hfe, s.hfeMax ?? hfe * 2.2],
      is: [is / 3, is, is * 3],
    },
    datasheet: s,
  };
}

/** MOSFET from Vgs(th) and Rds(on).
 *  In the triode region Id ~ K (Vgs-Vto) Vds, so Rds(on) measured at
 *  vgsTest pins K directly: K = 1 / (Rdson * (vgsTest - Vto)). */
export function fetFromDatasheet(s = {}) {
  const vto = s.vgsTh ?? 1.5;
  const vgsTest = s.vgsTest ?? 4.5;
  const rdson = s.rdsOn ?? 1.0;
  const over = Math.max(vgsTest - vto, 0.3);
  const kp = 1 / (rdson * over);
  return {
    kind: 'fet', name: s.name || 'custom FET', type: s.type === 'p' ? 'p' : 'n',
    source: 'datasheet', vto, kp, lambda: s.lambda ?? 0.02, rd: s.rd ?? rdson * 0.1,
    spread: {
      vto: [s.vgsThMin ?? vto * 0.6, vto, s.vgsThMax ?? vto * 1.45],
      kp: [kp * 0.6, kp, kp * 1.6],
    },
    datasheet: s,
  };
}

/** Diode or LED from one or two points on the forward curve.
 *  Two points give both n and Rs; one point assumes n and solves Is. */
export function diodeFromDatasheet(s = {}) {
  const i1 = s.if1 ?? 0.02, v1 = s.vf1 ?? 2.0;
  let n = s.n ?? 1.8, rs = s.rs ?? 0;
  if (s.if2 && s.vf2 && s.if2 !== i1) {
    // slope of V vs ln(I) gives n*Vt; the residual is Rs
    const lo = i1 < s.if2 ? { i: i1, v: v1 } : { i: s.if2, v: s.vf2 };
    const hi = i1 < s.if2 ? { i: s.if2, v: s.vf2 } : { i: i1, v: v1 };
    const dv = hi.v - lo.v, dlnI = Math.log(hi.i / lo.i);
    const nvt = dv / dlnI;
    if (nvt > 0 && nvt < 0.5) { n = nvt / VT_300K; rs = 0; }
    else { rs = Math.max((dv - 1.8 * VT_300K * dlnI) / (hi.i - lo.i), 0); n = 1.8; }
  }
  const vt = n * VT_300K;
  const vj = v1 - i1 * rs;
  const is = i1 * Math.exp(-vj / vt);
  return {
    kind: 'diode', name: s.name || 'custom diode', source: 'datasheet',
    is, n, rs, bv: s.bv ?? 5,
    spread: { is: [is / 4, is, is * 4] }, datasheet: s,
  };
}

/** Logic gate / buffer (74HC04, 74HC14, 74AC240, CD4069 ...).
 *  Output impedance comes straight from the drive spec: a part rated
 *  Ioh = 4 mA at Voh = Vcc - 0.4 V has about 100 ohm of output resistance. */
export function gateFromDatasheet(s = {}) {
  const vcc = s.vccTest ?? 4.5;
  const ioh = s.ioh ?? 4e-3;
  const vohDrop = s.vohDrop ?? 0.4;
  const ron = Math.max(vohDrop / ioh, 2);
  const schmitt = !!s.schmitt;
  const o = {
    kind: 'gate', name: s.name || 'custom gate', source: 'datasheet',
    ron, schmitt, gain: s.gain ?? (schmitt ? 40 : 22),
    vthFrac: s.vth ? s.vth / vcc : 0.5,
    vtp: s.vtPlus ? s.vtPlus / vcc : 0.59,
    vtn: s.vtMinus ? s.vtMinus / vcc : 0.41,
    tpd: s.tpd ?? 9e-9, vccMin: s.vccMin ?? 2, vccMax: s.vccMax ?? 6,
    spread: {
      ron: [ron * 0.55, ron, ron * 1.9],
      vthFrac: schmitt ? undefined : [0.4, s.vth ? s.vth / vcc : 0.5, 0.6],
      vtp: schmitt ? [(s.vtPlusMin ?? s.vtPlus ?? 2.7) / vcc, s.vtPlus ? s.vtPlus / vcc : 0.59, (s.vtPlusMax ?? 3.2) / vcc] : undefined,
    },
    datasheet: s,
  };
  if (o.spread.vthFrac === undefined) delete o.spread.vthFrac;
  if (o.spread.vtp === undefined) delete o.spread.vtp;
  return o;
}

/** Voltage detector / reset IC: the 1381 and its modern replacements. */
export function detectorFromDatasheet(s = {}) {
  const vtrip = s.vdet ?? 2.4;
  const tolPct = s.tolPct ?? 2.4;
  return {
    kind: 'detector', name: s.name || 'custom detector', source: 'datasheet',
    vtrip, vhyst: s.vhyst ?? (s.hystPct ? vtrip * s.hystPct / 100 : vtrip * 0.05),
    vpor: s.vpor ?? 0.85, iq: s.iq ?? 1e-6,
    openDrain: !!s.openDrain, ron: s.ron ?? 220,
    spread: {
      vtrip: [vtrip * (1 - tolPct / 100), vtrip, vtrip * (1 + tolPct / 100)],
      vhyst: [(s.vhyst ?? vtrip * 0.05) * 0.5, s.vhyst ?? vtrip * 0.05, (s.vhyst ?? vtrip * 0.05) * 1.8],
    },
    datasheet: s,
  };
}

/* ------------------------------------------------- raw datasheet text scrape */
const SCRAPE = [
  { key: 'hfe',     re: /(?:h\s*FE|DC\s*current\s*gain|current\s*gain)[^\n]*?(\d{2,4})\s*(?:to|-|–)\s*(\d{2,4})/i, pick: m => [+m[1], +m[2]] },
  { key: 'hfe',     re: /(?:h\s*FE|hfe)[^\n]*?\b(\d{2,4})\b/i,                       pick: m => +m[1] },
  { key: 'vceSat',  re: /V\s*CE\s*\(?\s*sat\s*\)?[^\n]*?(\d*\.?\d+)\s*(m?V)/i,       pick: m => +m[1] * (/m/i.test(m[2]) ? 1e-3 : 1) },
  { key: 'vbeOn',   re: /V\s*BE\s*\(?\s*(?:on|sat)\s*\)?[^\n]*?(\d*\.?\d+)\s*(m?V)/i,pick: m => +m[1] * (/m/i.test(m[2]) ? 1e-3 : 1) },
  { key: 'vgsTh',   re: /V\s*GS\s*\(?\s*th\s*\)?[^\n]*?(\d*\.?\d+)\s*(m?V)/i,        pick: m => +m[1] * (/m/i.test(m[2]) ? 1e-3 : 1) },
  { key: 'rdsOn',   re: /R\s*DS\s*\(?\s*on\s*\)?[^\n]*?(\d*\.?\d+)\s*(m?)(?:Ω|ohm)/i,pick: m => +m[1] * (m[2] ? 1e-3 : 1) },
  { key: 'vf1',     re: /(?:forward\s*voltage|V\s*F)\b[^\n]*?(\d*\.?\d+)\s*V/i,      pick: m => +m[1] },
  { key: 'if1',     re: /(?:I\s*F|test\s*current)\b[^\n]*?(\d*\.?\d+)\s*(m|µ|u)?A/i, pick: m => +m[1] * (m[2] === 'm' ? 1e-3 : m[2] ? 1e-6 : 1) },
  { key: 'ioh',     re: /I\s*OH?\b[^\n]*?(\d*\.?\d+)\s*(m|µ|u)?A/i,                  pick: m => +m[1] * (m[2] === 'm' ? 1e-3 : m[2] ? 1e-6 : 1) },
  { key: 'vdet',    re: /(?:detect(?:ion)?\s*voltage|V\s*DET)\b[^\n]*?(\d*\.?\d+)\s*V/i, pick: m => +m[1] },
  { key: 'iq',      re: /(?:quiescent|supply)\s*current[^\n]*?(\d*\.?\d+)\s*(m|µ|u|n)?A/i,
    pick: m => +m[1] * ({ m: 1e-3, 'µ': 1e-6, u: 1e-6, n: 1e-9 }[m[2]] ?? 1) },
  { key: 'tpd',     re: /propagation\s*delay[^\n]*?(\d*\.?\d+)\s*(n|p|µ|u)?s/i,
    pick: m => +m[1] * ({ n: 1e-9, p: 1e-12, 'µ': 1e-6, u: 1e-6 }[m[2]] ?? 1) },
];

/** Best-effort extraction of model-relevant figures from pasted datasheet
 *  text. Returns {found, notes} -- always meant to be reviewed by a human
 *  before it becomes a model. */
export function scrapeDatasheet(text) {
  const t = String(text);
  const found = {}, notes = [];
  for (const rule of SCRAPE) {
    if (found[rule.key] !== undefined) continue;
    const m = rule.re.exec(t);
    if (!m) continue;
    const v = rule.pick(m);
    if (Array.isArray(v)) {
      found[rule.key] = (v[0] + v[1]) / 2;
      found[rule.key + 'Min'] = v[0];
      found[rule.key + 'Max'] = v[1];
      notes.push(`${rule.key}: read a ${v[0]}..${v[1]} range, using ${found[rule.key]} as typical`);
    } else if (Number.isFinite(v)) {
      found[rule.key] = v;
      notes.push(`${rule.key}: ${v}`);
    }
  }
  // guess which kind of part this is
  let kind = null;
  if (/h\s*FE|NPN|PNP|collector/i.test(t)) kind = 'bjt';
  if (/R\s*DS\s*\(?on|V\s*GS/i.test(t)) kind = 'fet';
  if (/detect(ion)?\s*voltage|V\s*DET|reset\s*(IC|threshold)/i.test(t)) kind = 'detector';
  if (/schmitt|propagation\s*delay|inverter|hex\s*buffer|74[AH]C/i.test(t)) kind = 'gate';
  if (/luminous|wavelength|forward\s*voltage/i.test(t) && !/h\s*FE/i.test(t)) kind = 'diode';
  if (/PNP/i.test(t) && !/NPN/i.test(t)) found.type = 'pnp';
  return { kind, found, notes };
}

/** Turn scraped/typed figures into a model, picking the right inverter. */
export function buildModel(kind, specs) {
  switch (kind) {
    case 'bjt': return bjtFromDatasheet(specs);
    case 'fet': return fetFromDatasheet(specs);
    case 'diode': return diodeFromDatasheet(specs);
    case 'gate': return gateFromDatasheet(specs);
    case 'detector': return detectorFromDatasheet(specs);
    default: throw new Error(`unknown part kind: ${kind}`);
  }
}

/* --------------------------------------------------------------- variability */

/** Produce a concrete model from a model-with-spread.
 *  mode: 'typ' | 'min' | 'max' | 'random'
 *  'min'/'max' mean "the slow/weak corner" and "the fast/strong corner" --
 *  for each parameter we take the end of its range, not blindly the numeric
 *  minimum, so a corner run is physically meaningful.                        */
export function sample(model, mode = 'typ', rng = Math.random) {
  if (!model.spread || mode === 'typ') return stripSpread(model);
  const out = stripSpread(model);
  for (const [k, range] of Object.entries(model.spread)) {
    if (!Array.isArray(range) || range.length !== 3) continue;
    const [lo, typ, hi] = range;
    if (mode === 'min') out[k] = lo;
    else if (mode === 'max') out[k] = hi;
    else {
      // log-uniform for saturation currents (they span decades), else uniform
      if (k === 'is' && lo > 0 && hi > 0) {
        const l = Math.log(lo), h = Math.log(hi);
        out[k] = Math.exp(l + rng() * (h - l));
      } else out[k] = lo + rng() * (hi - lo);
    }
  }
  return out;
}

function stripSpread(m) {
  const o = {};
  for (const [k, v] of Object.entries(m)) if (k !== 'spread' && k !== 'raw' && k !== 'datasheet') o[k] = v;
  return o;
}

/** All 2^k corner combinations over the spread parameters (capped so a part
 *  with many varying parameters does not explode into thousands of runs). */
export function corners(model, maxParams = 3) {
  if (!model.spread) return [{ label: 'typ', model: stripSpread(model) }];
  const keys = Object.keys(model.spread)
    .filter(k => Array.isArray(model.spread[k]) && model.spread[k].length === 3)
    .slice(0, maxParams);
  const out = [];
  const n = 1 << keys.length;
  for (let mask = 0; mask < n; mask++) {
    const m = stripSpread(model);
    const bits = [];
    keys.forEach((k, i) => {
      const hi = (mask >> i) & 1;
      m[k] = model.spread[k][hi ? 2 : 0];
      bits.push(`${k}=${hi ? 'max' : 'min'}`);
    });
    out.push({ label: bits.join(' '), model: m });
  }
  out.unshift({ label: 'typ', model: stripSpread(model) });
  return out;
}

/* ------------------------------------------------------------------- library */
export class ModelLibrary {
  constructor(builtins = {}) { this.models = new Map(); this.addAll(builtins); }
  addAll(obj) { for (const [name, m] of Object.entries(obj)) this.add(name, m); }
  add(name, m) { this.models.set(name, Object.assign({ name }, m)); return this; }
  get(name) { return this.models.get(name); }
  byKind(kind) { return [...this.models.values()].filter(m => m.kind === kind); }
  importSpiceText(text) {
    const got = importSpice(text);
    for (const m of got) this.add(m.name, m);
    return got;
  }
  toJSON() { return Object.fromEntries(this.models); }
  static fromJSON(o) { return new ModelLibrary(o); }
}
