/* ===========================================================================
   Device models.

   Every device exposes:
     setup(ckt)   - resolve node indices, reserve branch unknowns / internal nodes
     init(ckt)    - reset state
     stamp(ckt)   - contribute to G and rhs, linearised about the present guess
     commit(ckt,dt) - latch per-timestep state (comparator flips, rotor speed)

   Sign convention everywhere: a positive internal current flows from the
   first listed node, through the device, to the second.
   =========================================================================== */
import { VT_300K, pnjLim, limExp, clamp } from './linalg.js';

let UID = 0;
export class Device {
  constructor(name, props = {}) {
    this.name = name || `X${++UID}`;
    this.props = props;
    this.nodes = [];
  }
  setup() {}
  init() {}
  commit() {}
  /** Re-seed any Newton-local limiting memory from the present solution.
   *  Called before every Newton attempt. Without this, a rejected step
   *  leaves pn-junction limiters pointing at voltages the solver only
   *  visited while diverging, and every later attempt limits against
   *  garbage -- a non-convergence lock-up that never recovers. */
  syncLimits() {}
}

/* ------------------------------------------------------------------ passives */
export class Resistor extends Device {
  constructor(name, a, b, r) { super(name); this.a = a; this.b = b; this.r = Math.max(r, 1e-6); }
  setup(c) { this.na = c.node(this.a); this.nb = c.node(this.b); }
  stamp(c) { c.stampG(this.na, this.nb, 1 / this.r); }
  current(c) { return (c.v(this.na) - c.v(this.nb)) / this.r; }
}

/** Two resistors sharing a wiper: a trim pot or a photocell divider. */
export class Potentiometer extends Device {
  constructor(name, a, w, b, total, pos = 0.5) {
    super(name); this.a = a; this.w = w; this.b = b; this.total = total; this.pos = pos;
  }
  setup(c) { this.na = c.node(this.a); this.nw = c.node(this.w); this.nb = c.node(this.b); }
  stamp(c) {
    const p = clamp(this.pos, 1e-4, 1 - 1e-4);
    c.stampG(this.na, this.nw, 1 / (this.total * p));
    c.stampG(this.nw, this.nb, 1 / (this.total * (1 - p)));
  }
}

export class Capacitor extends Device {
  constructor(name, a, b, cap, v0 = 0) {
    super(name); this.a = a; this.b = b; this.c = Math.max(cap, 1e-18); this.v0 = v0;
  }
  setup(c) { this.na = c.node(this.a); this.nb = c.node(this.b); }
  init() { this.vp = this.v0; }
  stamp(c) {
    const geq = this.c / c.dt;
    c.stampG(this.na, this.nb, geq);
    c.stampI(this.na, this.nb, -geq * this.vp);     // companion source
  }
  commit(c) { this.vp = c.v(this.na) - c.v(this.nb); }
  current(c) { return (this.c / c.dt) * ((c.v(this.na) - c.v(this.nb)) - this.vp); }
  get voltage() { return this.vp; }
}

export class Inductor extends Device {
  constructor(name, a, b, l, i0 = 0) { super(name); this.a = a; this.b = b; this.l = Math.max(l, 1e-12); this.i0 = i0; }
  setup(c) { this.na = c.node(this.a); this.nb = c.node(this.b); this.k = c.addBranch(this.name); }
  init() { this.ip = this.i0; }
  stamp(c) {
    const row = c.br(this.k), ra = c.r(this.na), rb = c.r(this.nb), A = c.A;
    A.add(ra, row, 1); A.add(rb, row, -1);
    A.add(row, ra, 1); A.add(row, rb, -1);
    A.add(row, row, -this.l / c.dt);
    c.rhs[row] += -(this.l / c.dt) * this.ip;
  }
  commit(c) { this.ip = c.ib(this.k); }
}

/* ------------------------------------------------------------------- sources */
export class VSource extends Device {
  /** value may be a number or f(t) -> volts */
  constructor(name, p, n, value) { super(name); this.p = p; this.n = n; this.value = value; }
  setup(c) { this.np = c.node(this.p); this.nn = c.node(this.n); this.k = c.addBranch(this.name); }
  stamp(c) {
    const v = typeof this.value === 'function' ? this.value(c.t) : this.value;
    c.stampVsrc(this.np, this.nn, this.k, v);
  }
  current(c) { return c.ib(this.k); }
}

export class ISource extends Device {
  constructor(name, p, n, value) { super(name); this.p = p; this.n = n; this.value = value; }
  setup(c) { this.np = c.node(this.p); this.nn = c.node(this.n); }
  stamp(c) {
    const i = typeof this.value === 'function' ? this.value(c.t) : this.value;
    c.stampI(this.np, this.nn, i);
  }
}

/** Ideal-ish switch. `closed` is flipped by the UI or by a world collision. */
export class Switch extends Device {
  constructor(name, a, b, closed = false, ron = 0.05, roff = 1e9) {
    super(name); this.a = a; this.b = b; this.closed = closed; this.ron = ron; this.roff = roff;
  }
  setup(c) { this.na = c.node(this.a); this.nb = c.node(this.b); }
  stamp(c) { c.stampG(this.na, this.nb, 1 / (this.closed ? this.ron : this.roff)); }
}

/* --------------------------------------------------------------------- diode */
export const DIODE_MODELS = {
  '1N4148':   { is: 2.5e-9,  n: 1.84, rs: 0.6,  bv: 100 },
  '1N5817':   { is: 2.0e-5,  n: 1.03, rs: 0.09, bv: 20  },  // Schottky
  '1N4001':   { is: 1.4e-8,  n: 1.98, rs: 0.04, bv: 50  },
  'LED_RED':  { is: 1.0e-20, n: 1.60, rs: 12,   bv: 5, vfNote: '~1.8 V' },
  'LED_GRN':  { is: 1.0e-22, n: 1.60, rs: 14,   bv: 5, vfNote: '~2.1 V' },
  'LED_IR':   { is: 2.0e-18, n: 1.55, rs: 8,    bv: 5, vfNote: '~1.3 V' },
  'LED_BLU':  { is: 1.0e-26, n: 1.65, rs: 16,   bv: 5, vfNote: '~3.0 V' },
};

export class Diode extends Device {
  constructor(name, a, k, model = '1N4148', props = {}) {
    super(name, props);
    this.a = a; this.k = k;
    const m = typeof model === 'string' ? (DIODE_MODELS[model] || DIODE_MODELS['1N4148']) : model;
    this.model = model;
    this.is = props.is ?? m.is; this.nd = props.n ?? m.n;
    this.rs = props.rs ?? m.rs; this.area = props.area ?? 1;
  }
  setup(c) {
    this.na = c.node(this.a); this.nk = c.node(this.k);
    // series resistance gets its own internal node so the exponential stays clean
    this.ni = this.rs > 1e-4 ? c.internalNode(this, 'i') : this.nk;
  }
  init() { this.vd = 0; this.i = 0; }
  syncLimits(c) { this.vd = c.v(this.na) - c.v(this.ni); }
  stamp(c) {
    const vt = this.nd * VT_300K;
    const vcrit = vt * Math.log(vt / (Math.SQRT2 * this.is * this.area));
    let vd = c.v(this.na) - c.v(this.ni);
    vd = c.limit(vd, this.vd, vt, vcrit);
    this.vd = vd;
    const ex = limExp(vd / vt);
    const i = this.is * this.area * (ex - 1);
    const g = (this.is * this.area / vt) * ex + 1e-12;
    this.i = i;
    c.stampG(this.na, this.ni, g);
    c.stampI(this.na, this.ni, i - g * vd);
    if (this.ni !== this.nk) c.stampG(this.ni, this.nk, 1 / this.rs);
  }
  current() { return this.i; }
}

/* ----------------------------------------------------------------------- BJT */
/* The 2N3904 and 2N3906 entries carry the DC parameters of the Fairchild model
   cards that ship with LTspice, and the equations below are SPICE's
   Gummel-Poon ones for those parameters. Left out: the temperature terms and
   the finer charge-storage terms (junction-capacitance grading, Tr, Itf/Vtf/
   Xtf), which matter at microseconds, not across a solar engine's dump.
   Three of the numbers carry most of a solar engine's story:
     ikf      the knee where gain starts to fall. Without it a 2N3906 keeps a
              gain of 180 at 100 mA, where the datasheet only promises 30.
     ise/ne   recombination in the base, which makes gain sag at microamps.
     rb, rc   base and collector resistance; rc is most of Vce(sat) at motor
              currents.
   The other entries are older and simpler: no ikf, so their gain never falls. */
const Q2N3904 = { type: 'npn', is: 6.734e-15, bf: 416.4, br: 0.7371, nf: 1.0, nr: 1.0, vaf: 74.03,
  ise: 6.734e-15, ne: 1.259, ikf: 66.78e-3, rb: 10, rc: 1.0,
  cje: 4.493e-12, cjc: 3.638e-12, tf: 301.2e-12 };
const Q2N3906 = { type: 'pnp', is: 1.41e-15, bf: 180.7, br: 4.977, nf: 1.0, nr: 1.0, vaf: 18.7,
  ikf: 80e-3, rb: 10, rc: 2.5,
  cje: 8.063e-12, cjc: 9.728e-12, tf: 179.3e-12 };
export const BJT_MODELS = {
  '2N3904': { ...Q2N3904, note: 'classic BEAM NPN, TO-92' },
  '2N3906': { ...Q2N3906, note: 'classic BEAM PNP, TO-92' },
  '2N2222': { type: 'npn', is: 3.0e-14,  bf: 220, br: 6,   nf: 1.0, nr: 1.0, vaf: 100, rc: 0.4, cje: 22e-12, cjc: 8e-12,  tf: 411e-12, note: 'tougher NPN, 800 mA' },
  '2N3055': { type: 'npn', is: 1.0e-12,  bf: 70,  br: 4,   nf: 1.0, nr: 1.0, vaf: 200, rc: 0.1, cje: 1.5e-9, cjc: 400e-12,tf: 20e-9,   note: 'power NPN' },
  'BC547':  { type: 'npn', is: 1.8e-14,  bf: 330, br: 5,   nf: 1.0, nr: 1.0, vaf: 63,  rc: 1.0, cje: 11e-12, cjc: 5e-12,  tf: 410e-12, note: 'European equivalent of 2N3904' },
  'BC557':  { type: 'pnp', is: 1.0e-14,  bf: 300, br: 5,   nf: 1.0, nr: 1.0, vaf: 50,  rc: 1.2, cje: 30e-12, cjc: 11e-12, tf: 500e-12, note: 'European equivalent of 2N3906' },
  'MMBT3904':{ ...Q2N3904, note: 'SOT-23 2N3904 -- the SMD BEAM workhorse' },
  'MMBT3906':{ ...Q2N3906, note: 'SOT-23 2N3906' },
};

/** Fill in and repair a BJT's parameters, whatever their source -- built in,
 *  imported from a SPICE card, or a tolerance corner. A zero or negative gain,
 *  saturation current or emission coefficient divides by zero; a negative Ise,
 *  resistance or capacitance makes the matrix unstable. Each falls back to
 *  what a card that left it out would get, and 0 keeps its SPICE meaning for
 *  vaf and ikf: no effect. The junction capacitances keep at least 0.1 pF,
 *  because the solver needs some charge storage (see the stamp). */
export function cleanBjtModel(m) {
  const pos = (v, d) => (Number.isFinite(+v) && +v > 0 ? +v : d);
  const nonneg = (v, d) => (v != null && Number.isFinite(+v) && +v >= 0 ? +v : d);
  m.is = pos(m.is, 1e-14); m.bf = pos(m.bf, 100); m.br = pos(m.br, 1);
  m.nf = pos(m.nf, 1); m.nr = pos(m.nr, 1); m.ne = pos(m.ne, 1.5);
  m.vaf = pos(m.vaf, 0); m.ikf = pos(m.ikf, 0); m.ise = pos(m.ise, 0);
  m.rb = pos(m.rb, 0); m.rc = pos(m.rc, 0);
  m.cje = Math.max(nonneg(m.cje, 4e-12), 1e-13); m.cjc = Math.max(nonneg(m.cjc, 3e-12), 1e-13);
  m.tf = nonneg(m.tf, 0); m.tr = nonneg(m.tr, 0);
  return m;
}

export class BJT extends Device {
  constructor(name, c_, b_, e_, model = '2N3904', props = {}) {
    super(name, props);
    this.c_ = c_; this.b_ = b_; this.e_ = e_;
    const m = (model && typeof model === 'object') ? model : (BJT_MODELS[model] || BJT_MODELS['2N3904']);
    this.modelName = typeof model === 'string' ? model : (m.name || 'custom');
    this.m = cleanBjtModel(Object.assign({}, m, props));
    this.p = this.m.type === 'pnp' ? -1 : 1;
  }
  setup(ck) {
    this.nc = ck.node(this.c_); this.nb = ck.node(this.b_); this.ne = ck.node(this.e_);
    // Base and collector resistance get internal nodes, as the diode's Rs
    // does, so the junction equations see the transistor inside them.
    this.nbi = this.m.rb > 1e-4 ? ck.internalNode(this, 'b') : this.nb;
    this.nci = this.m.rc > 1e-4 ? ck.internalNode(this, 'c') : this.nc;
  }
  init() {
    this.vbe = 0; this.vbc = 0; this.ic = 0; this.ib = 0;
    this.qbePrev = 0; this.qbcPrev = 0;
  }
  syncLimits(ck) {
    const p = this.p;
    this.vbe = p * (ck.v(this.nbi) - ck.v(this.ne));
    this.vbc = p * (ck.v(this.nbi) - ck.v(this.nci));
  }
  stamp(ck) {
    const m = this.m, p = this.p, nb = this.nbi, nc = this.nci, ne = this.ne;
    const vtf = m.nf * VT_300K, vtr = m.nr * VT_300K;
    const vcritF = vtf * Math.log(vtf / (Math.SQRT2 * m.is));
    const vcritR = vtr * Math.log(vtr / (Math.SQRT2 * m.is));
    let vbe = p * (ck.v(nb) - ck.v(ne));
    let vbc = p * (ck.v(nb) - ck.v(nc));
    vbe = ck.limit(vbe, this.vbe, vtf, vcritF);
    vbc = ck.limit(vbc, this.vbc, vtr, vcritR);
    this.vbe = vbe; this.vbc = vbc;

    const exf = limExp(vbe / vtf), exr = limExp(vbc / vtr);
    const If = m.is * (exf - 1), Ir = m.is * (exr - 1);
    const dIf = (m.is / vtf) * exf, dIr = (m.is / vtr) * exr;
    let Ibe = If / m.bf, gbe = dIf / m.bf + 1e-12;
    if (m.ise > 0) {                   // recombination in the base: gain sags at microamps
      const vte = m.ne * VT_300K, ex2 = limExp(vbe / vte);
      Ibe += m.ise * (ex2 - 1); gbe += (m.ise / vte) * ex2;
    }
    const Ibc = Ir / m.br,  gbc = dIr / m.br + 1e-12;
    // Early effect, as SPICE writes it (1/q1 = 1 - vbc/vaf): transport
    // current rises in step with the collector-base reverse bias. The floor
    // only matters if a card's vaf is smaller than a forward-biased vbc.
    let fe = 1, dfe = 0;                                   // dfe = d fe / d vbc
    if (m.vaf > 0) {
      fe = 1 - vbc / m.vaf; dfe = -1 / m.vaf;
      if (fe < 0.1) { fe = 0.1; dfe = 0; }
    }
    // High injection (Gummel-Poon's q2, with Ikr infinite): past ikf the
    // transport current grows only as the square root, so gain falls.
    let qh = 1, dqh = 0;                                   // dqh = d qh / d If
    if (m.ikf > 0) {
      const s = Math.sqrt(Math.max(1 + 4 * If / m.ikf, 1e-12));
      qh = (1 + s) / 2; dqh = 1 / (m.ikf * s);
    }
    const Ict = (If - Ir) * fe / qh;
    // Exact partial derivatives, so Newton converges quadratically: gif is
    // dIct/dvbe and gir is -dIct/dvbc, matching the stamps below.
    const gif = fe * dIf * (1 / qh - (If - Ir) * dqh / (qh * qh)) + 1e-12;
    const gir = (fe * dIr - (If - Ir) * dfe) / qh + 1e-12;

    this.ic = p * (Ict - Ibc); this.ib = p * (Ibe + Ibc); this.ie = -(this.ic + this.ib);
    this.vceOut = ck.v(this.nc) - ck.v(this.ne);

    if (nb !== this.nb) ck.stampG(this.nb, nb, 1 / m.rb);
    if (nc !== this.nc) ck.stampG(this.nc, nc, 1 / m.rc);
    ck.stampG(nb, ne, gbe);
    ck.stampI(nb, ne, p * (Ibe - gbe * vbe));
    ck.stampG(nb, nc, gbc);
    ck.stampI(nb, nc, p * (Ibc - gbc * vbc));
    ck.stampVCCS(nc, ne, nb, ne, gif);
    ck.stampVCCS(nc, ne, nc, nb, gir);
    ck.stampI(nc, ne, p * (Ict - gif * vbe + gir * vbc));

    /* ---- charge storage ----
       Without these the collector node has no capacitance at all, which makes
       coming out of saturation an infinitely stiff event: Vce has to jump
       instantly and Newton cannot follow it. Real transistors store charge --
       depletion capacitance across each junction plus forward diffusion
       charge tau_F * gm, which is what sets fT. Including it is both more
       truthful and far better behaved. */
    // Diffusion charge is tau_F * gm, which is right -- but gm is an
    // exponential, and a Newton iteration that overshoots vbe by a few
    // hundred mV would compute hundreds of nF of base capacitance and wreck
    // the Jacobian. Bound it at a value no real small-signal part exceeds.
    const cje = m.cje;
    const cbe = cje + Math.min(m.tf * gif, cje * 2000);
    const cbc = m.cjc + m.tr * gir;
    const vbeT = ck.v(nb) - ck.v(ne);
    const vbcT = ck.v(nb) - ck.v(nc);
    const gbeC = cbe / ck.dt, gbcC = cbc / ck.dt;
    ck.stampG(nb, ne, gbeC);
    ck.stampI(nb, ne, -gbeC * this.qbePrev);
    ck.stampG(nb, nc, gbcC);
    ck.stampI(nb, nc, -gbcC * this.qbcPrev);
    this._vbeT = vbeT; this._vbcT = vbcT;
  }
  commit(ck) {
    this.qbePrev = ck.v(this.nbi) - ck.v(this.ne);
    this.qbcPrev = ck.v(this.nbi) - ck.v(this.nci);
  }
}

/* --------------------------------------------------------------------- MOSFET */
export const FET_MODELS = {
  '2N7000':  { type: 'n', vto: 2.1,  kp: 0.12,  lambda: 0.02, rd: 1.8,  note: 'TO-92 N-ch, 200 mA' },
  'BS170':   { type: 'n', vto: 2.0,  kp: 0.11,  lambda: 0.02, rd: 2.0,  note: 'TO-92 N-ch' },
  'BSS138':  { type: 'n', vto: 1.3,  kp: 0.22,  lambda: 0.03, rd: 1.5,  note: 'SOT-23 N-ch, logic level' },
  'AO3400':  { type: 'n', vto: 0.9,  kp: 2.8,   lambda: 0.02, rd: 0.05, note: 'SOT-23 N-ch, 30 mOhm -- modern SMD muscle' },
  'AO3401':  { type: 'p', vto: 0.9,  kp: 1.6,   lambda: 0.02, rd: 0.08, note: 'SOT-23 P-ch complement to AO3400' },
  'BSS84':   { type: 'p', vto: 1.2,  kp: 0.13,  lambda: 0.03, rd: 3.5,  note: 'SOT-23 P-ch' },
};

export class MOSFET extends Device {
  /* Cgs/Cgd matter for the same reason they do in the BJT: a gate node with
     no capacitance makes switching a discontinuity. */
  constructor(name, d, g, s, model = 'BSS138', props = {}) {
    super(name, props);
    this.d = d; this.g = g; this.s = s;
    const m = typeof model === 'string' ? (FET_MODELS[model] || FET_MODELS['BSS138']) : model;
    this.modelName = typeof model === 'string' ? model : 'custom';
    this.m = Object.assign({}, m, props);
    this.p = this.m.type === 'p' ? -1 : 1;
  }
  setup(c) { this.nd = c.node(this.d); this.ng = c.node(this.g); this.ns = c.node(this.s); }
  init() { this.id = 0; this.vgsPrev = 0; this.vgdPrev = 0; }
  syncLimits(c) { this.vb = this.p * (c.v(this.ns) - c.v(this.nd)); }
  commit(c) {
    this.vgsPrev = c.v(this.ng) - c.v(this.ns);
    this.vgdPrev = c.v(this.ng) - c.v(this.nd);
  }
  stamp(c) {
    const m = this.m, p = this.p;
    let vgs = p * (c.v(this.ng) - c.v(this.ns));
    let vds = p * (c.v(this.nd) - c.v(this.ns));
    // A MOSFET is symmetric: if vds went negative, relabel so the model
    // always sees the channel the right way round.
    let nd = this.nd, ns = this.ns, rev = false;
    if (vds < 0) {
      rev = true; nd = this.ns; ns = this.nd;
      vds = -vds;
      vgs = p * (c.v(this.ng) - c.v(this.nd));
    }
    const vgst = vgs - m.vto;
    let id = 0, gm = 0, gds = 0;
    const K = m.kp;
    if (vgst <= 0) {
      // subthreshold: a decade per ~100 mV, keeps the Jacobian non-singular
      const i0 = 1e-9 * Math.exp(vgst / 0.1);
      id = i0 * (1 - Math.exp(-vds / 0.05));
      gm = id / 0.1; gds = (i0 / 0.05) * Math.exp(-vds / 0.05) + 1e-11;
    } else if (vds < vgst) {
      const lam = 1 + m.lambda * vds;
      id = K * (vgst * vds - 0.5 * vds * vds) * lam;
      gm = K * vds * lam;
      gds = K * (vgst - vds) * lam + K * (vgst * vds - 0.5 * vds * vds) * m.lambda;
    } else {
      const lam = 1 + m.lambda * vds;
      id = 0.5 * K * vgst * vgst * lam;
      gm = K * vgst * lam;
      gds = 0.5 * K * vgst * vgst * m.lambda + 1e-11;
    }
    this.id = p * id * (rev ? -1 : 1);
    // channel, referenced to the (possibly swapped) drain/source
    c.stampVCCS(nd, ns, this.ng, ns, gm);
    c.stampG(nd, ns, gds);
    c.stampI(nd, ns, p * (id - gm * vgs - gds * vds));
    // intrinsic body diode: source/body to drain
    const vt = 1.9 * VT_300K, isb = 1e-12;
    let vb = p * (c.v(this.ns) - c.v(this.nd));
    const vcrit = vt * Math.log(vt / (Math.SQRT2 * isb));
    vb = c.limit(vb, this.vb ?? 0, vt, vcrit); this.vb = vb;
    const exb = limExp(vb / vt);
    const ibd = isb * (exb - 1), gbd = (isb / vt) * exb + 1e-12;
    c.stampG(this.ns, this.nd, gbd);
    c.stampI(this.ns, this.nd, p * (ibd - gbd * vb));
    const cgs = m.cgs ?? 20e-12, cgd = m.cgd ?? 8e-12;
    const ggs = cgs / c.dt, ggd = cgd / c.dt;
    c.stampG(this.ng, this.ns, ggs);
    c.stampI(this.ng, this.ns, -ggs * this.vgsPrev);
    c.stampG(this.ng, this.nd, ggd);
    c.stampI(this.ng, this.nd, -ggd * this.vgdPrev);
  }
}

/* ====================================================================== BEAM
   The parts that make a BEAM robot a BEAM robot.
   ====================================================================== */

/** Photovoltaic cell / panel: single-diode model with series and shunt
 *  resistance. `sun` is illumination relative to the reference irradiance the
 *  isc rating was measured at, so sun = 1 means "the datasheet condition".
 *  The mechanical world writes `sun` every step for a roaming robot. */
export class SolarCell extends Device {
  constructor(name, p, n, props = {}) {
    super(name, props);
    this.p = p; this.n = n;
    this.cells = props.cells ?? 4;       // series junctions
    this.isc = props.isc ?? 0.022;       // A at full reference sun
    this.voc = props.voc ?? 3.7;         // V, open circuit at full sun
    this.nd = props.n ?? 1.35;
    this.rs = props.rs ?? 18;            // amorphous cells are resistive
    this.rsh = props.rsh ?? 12000;
    this.sun = props.sun ?? 1.0;
  }
  setup(c) {
    this.np = c.node(this.p); this.nn = c.node(this.n);
    this.nj = c.node(`${this.name}#j`);
  }
  init() {
    const vte = this.cells * this.nd * VT_300K;
    this.vte = vte;
    this.isat = this.isc / (Math.exp(this.voc / vte) - 1);
    this.vd = 0;
  }
  syncLimits(c) { this.vd = c.v(this.nj) - c.v(this.nn); }
  stamp(c) {
    const vte = this.vte;
    const iph = this.isc * Math.max(this.sun, 0);
    let vd = c.v(this.nj) - c.v(this.nn);
    const vcrit = vte * Math.log(vte / (Math.SQRT2 * this.isat));
    vd = c.limit(vd, this.vd, vte, vcrit); this.vd = vd;
    const ex = limExp(vd / vte);
    const id = this.isat * (ex - 1);
    const gd = (this.isat / vte) * ex + 1e-12;
    c.stampI(this.nn, this.nj, iph);              // photocurrent: minus -> plus
    c.stampG(this.nj, this.nn, gd);               // junction
    c.stampI(this.nj, this.nn, id - gd * vd);
    c.stampG(this.nj, this.nn, 1 / this.rsh);     // shunt leakage
    c.stampG(this.nj, this.np, 1 / Math.max(this.rs, 1e-3));
  }
  get power() { return 0; }
}

/** Voltage detector: the 1381 and its modern descendants.
 *
 *  OUT goes HIGH once the sensed rail climbs past `vtrip`, and drops again
 *  when it falls below vtrip - vhyst. It also needs `vpor` volts to function
 *  at all -- below that the output collapses low. On its own a detector would
 *  let a solar engine go again after its ~0.1 V of hysteresis; what makes a
 *  1381 engine dump its capacitor almost empty is the transistor latch wired
 *  around it, which holds the motor on after the detector resets. */
export class VoltageTrigger extends Device {
  constructor(name, vdd, out, gnd, props = {}) {
    super(name, props);
    this.vdd = vdd; this.out = out; this.gnd = gnd;
    this.sense = props.sense ?? vdd;
    this.vtrip = props.vtrip ?? 2.4;
    this.vhyst = props.vhyst ?? 0.06;
    this.vpor = props.vpor ?? 0.85;
    this.ron = props.ron ?? 220;
    this.openDrain = props.openDrain ?? false;
    this.state = false;
    this.iq = props.iq ?? 1e-6;
  }
  setup(c) {
    this.nv = c.node(this.vdd); this.no = c.node(this.out);
    this.ng = c.node(this.gnd); this.nsen = c.node(this.sense);
  }
  init() { this.state = false; }
  stamp(c) {
    const gon = 1 / this.ron;
    if (this.state) {
      if (!this.openDrain) c.stampG(this.nv, this.no, gon);
      else c.stampG(this.no, this.ng, 1e-11);      // released: high-Z
    } else {
      c.stampG(this.no, this.ng, gon);
    }
    c.stampG(this.nv, this.ng, this.iq / Math.max(c.v(this.nv), 0.1)); // quiescent draw
  }
  commit(c) {
    const vs = c.v(this.nsen), vdd = c.v(this.nv);
    if (vdd < this.vpor) { this.state = false; return; }
    if (!this.state && vs >= this.vtrip) this.state = true;
    else if (this.state && vs <= this.vtrip - this.vhyst) this.state = false;
  }
}

/** CMOS inverter -- the body of an Nv neuron.
 *
 *  Modelled the way the silicon actually works: two complementary channels
 *  whose conductances trade off smoothly as the input crosses threshold. That
 *  gives a real transfer curve, a real output impedance, and real rail
 *  currents, so a chain of these behaves like a 74HC240 rather than like
 *  idealised logic. Input protection diodes are included because an Nv
 *  neuron genuinely relies on them: the timing capacitor drives the input
 *  past both rails on every transition. */
export class CmosInverter extends Device {
  constructor(name, inp, out, vdd, gnd, props = {}) {
    super(name, props);
    this.inp = inp; this.out = out; this.vdd = vdd; this.gnd = gnd;
    this.ron = props.ron ?? 55;          // 74HC @5 V is ~ 40-80 ohm
    this.gain = props.gain ?? 22;        // steepness of the transfer curve
    this.vthFrac = props.vthFrac ?? 0.5;
    this.clamp = props.clamp ?? true;    // input protection diodes
    this.schmitt = props.schmitt ?? false;
    this.vtp = props.vtp ?? 0.59;        // 74HC14 rising threshold / Vdd
    this.vtn = props.vtn ?? 0.41;        // falling threshold / Vdd
    this.state = false;                  // schmitt latch (true = output low)
  }
  setup(c) {
    this.ni = c.node(this.inp); this.no = c.node(this.out);
    this.nv = c.node(this.vdd); this.ng = c.node(this.gnd);
  }
  init() { this.state = false; this.vcp = 0; this.vcn = 0; }
  syncLimits(c) {
    const vin = c.v(this.ni), vdd = c.v(this.nv), gnd = c.v(this.ng);
    this.vcp = vin - vdd;
    this.vcn = gnd - vin;
  }
  _thresh(vdd) {
    if (!this.schmitt) return this.vthFrac * vdd;
    return (this.state ? this.vtn : this.vtp) * vdd;
  }
  stamp(c) {
    const vdd = c.v(this.nv), gnd = c.v(this.ng), vin = c.v(this.ni), vout = c.v(this.no);
    const span = Math.max(vdd - gnd, 0.05);
    const vth = gnd + this._thresh(span);
    const G0 = 1 / this.ron;
    const k = this.gain / span;
    const arg = clamp(k * (vin - vth), -40, 40);
    const th = Math.tanh(arg);
    const h = 0.5 * (1 - th);                  // 1 = output pulled high
    const sech2 = 1 - th * th;
    const dh = -0.5 * k * sech2;               // dh/dvin
    const gp = h * G0 + 1e-11, gn = (1 - h) * G0 + 1e-11;
    // p-channel: vdd -> out
    const gmp = G0 * dh * (vdd - vout);
    c.stampG(this.nv, this.no, gp);
    c.stampVCCS(this.nv, this.no, this.ni, this.ng, gmp);
    c.stampI(this.nv, this.no, -gmp * (vin - gnd));
    // n-channel: out -> gnd
    const gmn = -G0 * dh * (vout - gnd);
    c.stampG(this.no, this.ng, gn);
    c.stampVCCS(this.no, this.ng, this.ni, this.ng, gmn);
    c.stampI(this.no, this.ng, -gmn * (vin - gnd));
    // input: leakage + the two protection diodes
    c.stampG(this.ni, this.ng, 1e-10);
    if (this.clamp) {
      const vt = 1.6 * VT_300K, is = 1e-13;
      const vcrit = vt * Math.log(vt / (Math.SQRT2 * is));
      let vp = vin - vdd;                       // input above Vdd
      vp = c.limit(vp, this.vcp, vt, vcrit); this.vcp = vp;
      const exp1 = limExp(vp / vt), ip = is * (exp1 - 1), gip = (is / vt) * exp1 + 1e-12;
      c.stampG(this.ni, this.nv, gip);
      c.stampI(this.ni, this.nv, ip - gip * vp);
      let vn = gnd - vin;                       // input below ground
      vn = c.limit(vn, this.vcn, vt, vcrit); this.vcn = vn;
      const exp2 = limExp(vn / vt), inn = is * (exp2 - 1), gin = (is / vt) * exp2 + 1e-12;
      c.stampG(this.ng, this.ni, gin);
      c.stampI(this.ng, this.ni, inn - gin * vn);
    }
  }
  commit(c) {
    if (!this.schmitt) return;
    const vdd = c.v(this.nv), gnd = c.v(this.ng), vin = c.v(this.ni);
    const span = Math.max(vdd - gnd, 0.05);
    if (!this.state && vin > gnd + this.vtp * span) this.state = true;
    else if (this.state && vin < gnd + this.vtn * span) this.state = false;
  }
  get outHigh() { return false; }
}

/** Flashing LED. The little IC inside is what makes a Type 1 solar engine
 *  tick: below its start-up voltage it is nearly an open circuit, above it
 *  the oscillator runs and the LED conducts in bursts. */
export class FLED extends Device {
  constructor(name, a, k, props = {}) {
    super(name, props);
    this.a = a; this.k = k;
    this.vstart = props.vstart ?? 2.0;
    this.freq = props.freq ?? 1.9;
    this.duty = props.duty ?? 0.45;
    this.vf = props.vf ?? 1.85;
    this.rs = props.rs ?? 28;
    this.ileak = props.ileak ?? 2e-7;
    this.phase = 0; this.on = false;
  }
  setup(c) { this.na = c.node(this.a); this.nk = c.node(this.k); this.ni = c.internalNode(this, 'i'); }
  init() { this.phase = 0; this.on = false; this.vd = 0; }
  syncLimits(c) { this.vd = c.v(this.na) - c.v(this.ni); }
  stamp(c) {
    const v = c.v(this.na) - c.v(this.nk);
    if (this.on) {
      const vt = 1.7 * VT_300K;
      const is = 1e-14 * Math.exp(-this.vf / vt) * 1e14 || 1e-20;
      const isat = Math.exp(-this.vf / vt) * 0.02;
      let vd = c.v(this.na) - c.v(this.ni);
      const vcrit = vt * Math.log(vt / (Math.SQRT2 * isat));
      vd = c.limit(vd, this.vd, vt, vcrit); this.vd = vd;
      const ex = limExp(vd / vt), i = isat * (ex - 1), g = (isat / vt) * ex + 1e-12;
      c.stampG(this.na, this.ni, g);
      c.stampI(this.na, this.ni, i - g * vd);
      c.stampG(this.ni, this.nk, 1 / this.rs);
      this.i = i;
    } else {
      c.stampG(this.na, this.nk, this.ileak / Math.max(Math.abs(v), 0.2));
      this.i = 0;
    }
  }
  commit(c, dt) {
    const v = c.v(this.na) - c.v(this.nk);
    if (v > this.vstart || (this.on && v > this.vstart * 0.72)) {
      this.phase = (this.phase + dt * this.freq) % 1;
      this.on = this.phase < this.duty;
    } else { this.on = false; this.phase = 0; }
  }
}

/** Brushed DC motor: R-L armature, back-EMF, and a rotor with inertia,
 *  viscous drag and stiction. `loadTorque` is written by the mechanical
 *  world; `omega` and `theta` are read back by it. This is the hinge the
 *  whole creature swings on. */
export class Motor extends Device {
  constructor(name, p, n, props = {}) {
    super(name, props);
    this.p = p; this.n = n;
    this.rm = props.rm ?? 7.5;            // ohm   (pager / GM-series class)
    this.lm = props.lm ?? 1.2e-3;         // H
    this.ke = props.ke ?? 0.0021;         // V/(rad/s)
    this.kt = props.kt ?? 0.0021;         // N.m/A  (= ke in SI)
    this.j  = props.j  ?? 2.2e-8;         // kg.m^2
    this.bv = props.bv ?? 1.2e-7;         // N.m/(rad/s) -- windage + brush drag
    this.tc = props.tc ?? 2.6e-6;         // N.m Coulomb friction
    this.gear = props.gear ?? 1;          // reduction; output omega = omega/gear
    this.omega = 0; this.theta = 0; this.loadTorque = 0; this.i = 0;
  }
  setup(c) { this.np = c.node(this.p); this.nn = c.node(this.n); this.k = c.addBranch(this.name); }
  init() { this.ip = 0; this.omega = 0; this.theta = 0; }
  stamp(c) {
    const row = c.br(this.k), rp = c.r(this.np), rn = c.r(this.nn), A = c.A;
    const rr = this.rm + this.lm / c.dt;
    A.add(rp, row, 1); A.add(rn, row, -1);
    A.add(row, rp, 1); A.add(row, rn, -1);
    A.add(row, row, -rr);
    c.rhs[row] += this.ke * this.omega - (this.lm / c.dt) * this.ip;
  }
  commit(c, dt) {
    const i = c.ib(this.k);
    this.i = i; this.ip = i;
    const tauEm = this.kt * i;
    const tauLoad = this.loadTorque / Math.max(this.gear, 1e-6);
    // implicit viscous step, then Coulomb friction / stiction
    let w = (this.j / dt * this.omega + tauEm - tauLoad) / (this.j / dt + this.bv);
    const drive = Math.abs(tauEm - tauLoad);
    if (Math.abs(w) < 1e-3 && drive < this.tc) w = 0;
    else w -= Math.sign(w) * Math.min(Math.abs(w), this.tc * dt / this.j);
    this.omega = w;
    this.theta += (w / Math.max(this.gear, 1e-6)) * dt;
  }
  get rpm() { return this.omega * 60 / (2 * Math.PI * Math.max(this.gear, 1e-6)); }
}

/* ------------------------------------------------------- light-sensitive parts
   `illum` runs 0..1 and is written by the world (or by the UI slider).      */

/** CdS photocell. Resistance falls as a power law in illumination -- the
 *  cheapest and most BEAM-authentic eye there is. */
export class Photoresistor extends Device {
  constructor(name, a, b, props = {}) {
    super(name, props);
    this.a = a; this.b = b;
    this.rLight = props.rLight ?? 1200;     // ohm at illum = 1
    this.rDark  = props.rDark  ?? 900000;   // ohm in the dark
    this.gamma  = props.gamma  ?? 0.75;
    this.illum  = props.illum  ?? 0.4;
  }
  setup(c) { this.na = c.node(this.a); this.nb = c.node(this.b); }
  get r() {
    const e = clamp(this.illum, 0, 1);
    const lr = Math.log(this.rDark) + (Math.log(this.rLight) - Math.log(this.rDark)) * Math.pow(e, this.gamma);
    return Math.exp(lr);
  }
  stamp(c) { c.stampG(this.na, this.nb, 1 / this.r); }
}

/** Photodiode in photoconductive mode: a reverse-biased junction whose
 *  leakage is the signal. */
export class Photodiode extends Device {
  constructor(name, a, k, props = {}) {
    super(name, props);
    this.a = a; this.k = k;
    this.iscale = props.iscale ?? 3e-6;   // A at illum = 1
    this.idark  = props.idark  ?? 2e-9;
    this.illum  = props.illum  ?? 0.4;
  }
  setup(c) { this.na = c.node(this.a); this.nk = c.node(this.k); }
  stamp(c) {
    const ip = this.idark + this.iscale * clamp(this.illum, 0, 1);
    c.stampI(this.nk, this.na, ip);        // photocurrent flows cathode -> anode
    c.stampG(this.na, this.nk, 1e-9);
  }
}

/** Phototransistor: like a photodiode with beta behind it, with a soft knee so
 *  it cannot drive its own collector negative. */
export class Phototransistor extends Device {
  constructor(name, c_, e_, props = {}) {
    super(name, props);
    this.c_ = c_; this.e_ = e_;
    this.iscale = props.iscale ?? 1.2e-3;  // A at illum = 1
    this.idark  = props.idark  ?? 1e-8;
    this.vknee  = props.vknee  ?? 0.22;
    this.illum  = props.illum  ?? 0.4;
  }
  setup(c) { this.nc = c.node(this.c_); this.ne = c.node(this.e_); }
  stamp(c) {
    const vce = c.v(this.nc) - c.v(this.ne);
    const ifull = this.idark + this.iscale * clamp(this.illum, 0, 1);
    const k = this.vknee;
    const sat = 1 - Math.exp(-Math.max(vce, 0) / k);
    const i = ifull * sat;
    const g = vce > 0 ? (ifull / k) * Math.exp(-vce / k) + 1e-12 : ifull / k;
    c.stampG(this.nc, this.ne, g);
    c.stampI(this.nc, this.ne, i - g * vce);
  }
}
