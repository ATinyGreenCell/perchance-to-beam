/* ===========================================================================
   Modified Nodal Analysis transient engine.

   The loop is the classic one every SPICE uses:

     for each timestep:
       repeat (Newton-Raphson):
         assemble G and rhs from every element, linearised about the
         current guess x, with reactive elements replaced by their
         backward-Euler companion models
         solve  G x_new = rhs
       until x stops moving
       accept the step, let stateful devices latch, advance time

   Backward Euler (not trapezoidal) is deliberate: BEAM circuits mix
   30-second solar charge ramps with microsecond CMOS edges, and BE's
   numerical damping keeps that stiffness from ringing. Step size adapts
   to how fast node voltages are actually moving, so the dull charging
   phase runs in big strides and a solar-engine dump gets resolved finely.
   =========================================================================== */
import { Matrix, luSolve, pnjLim } from './linalg.js';

export const GMIN = 1e-12;          // leak every node to ground: cures floating nodes

export class Circuit {
  constructor(opts = {}) {
    this.elements = [];
    this.nodeNames = ['gnd'];
    this.nodeIndex = new Map([['gnd', 0]]);
    this.internals = new Map();     // device -> its private nodes, by tag
    this.branches = [];             // extra unknowns (source/inductor currents)
    this.size = 0;
    this.t = 0;
    this.dt = opts.dt ?? 1e-5;
    this.dtMin = opts.dtMin ?? 1e-12;
    this.dtMax = opts.dtMax ?? 5e-3;
    this.reltol = opts.reltol ?? 1e-3;
    this.vabstol = opts.vabstol ?? 1e-6;
    this.iabstol = opts.iabstol ?? 1e-12;
    this.maxIter = opts.maxIter ?? 120;
    this.maxDeltaV = opts.maxDeltaV ?? 0.35;   // step-size target
    this.world = opts.world ?? null;           // mechanical/optical world, optional
    this.gmin = opts.gmin ?? GMIN;
    // Optional board stray capacitance, OFF by default and deliberately so.
    // A few pF on every node sounds harmless, but with milliamps flowing it
    // introduces a ~100 ps charging timescale on every node in the circuit --
    // finer than dtMin -- and the solver then oscillates between "the stray
    // cap takes all the current" and "the diode takes all the current".
    // Device charge storage (BJT cje/cjc/tf, FET cgs/cgd) is the physical
    // place for this and is always on. Set strayC only if you specifically
    // want to study board capacitance, and lower dtMin to match.
    this.strayC = opts.strayC ?? 0;
    this.limited = false;
    this.stats = { steps: 0, rejected: 0, iters: 0, failures: 0, gminSteps: 0 };
    this._built = false;
  }

  /* ---------------- topology ---------------- */
  node(name) {
    if (name === 0 || name === '0' || name === 'gnd' || name == null) return 0;
    let i = this.nodeIndex.get(name);
    if (i === undefined) {
      i = this.nodeNames.length;
      this.nodeNames.push(name);
      this.nodeIndex.set(name, i);
    }
    return i;
  }
  /** A node private to one device, such as the point behind a series
      resistance. It is keyed by the device itself rather than by a name, so
      two parts that share a name, or a net whose label happens to match,
      can never be joined to it. Asking again, on a rebuild, returns the
      same node. */
  internalNode(owner, tag) {
    let tags = this.internals.get(owner);
    if (!tags) this.internals.set(owner, (tags = new Map()));
    let i = tags.get(tag);
    if (i === undefined) {
      i = this.nodeNames.length;
      this.nodeNames.push(`${owner.name ?? 'device'}#${tag}`);
      tags.set(tag, i);
    }
    return i;
  }
  /** Reserve an extra MNA unknown (a branch current). Returns its row index. */
  addBranch(label) { this.branches.push(label); return this.branches.length - 1; }

  add(el) { el.circuit = this; this.elements.push(el); this._built = false; return el; }

  build() {
    this.branches.length = 0;
    for (const el of this.elements) if (el.setup) el.setup(this);
    const nNodes = this.nodeNames.length - 1;        // ground is implicit
    this.nNodes = nNodes;
    this.size = nNodes + this.branches.length;
    this.A = new Matrix(this.size);
    this.rhs = new Float64Array(this.size);
    this.x = new Float64Array(this.size);
    this.xPrev = new Float64Array(this.size);
    this.xPrev2 = new Float64Array(this.size);
    this.xTrial = new Float64Array(this.size);
    for (const el of this.elements) if (el.init) el.init(this);
    this._built = true;
    return this;
  }

  /* row index helpers: node i>0 -> row i-1 ; branch k -> nNodes + k */
  r(nodeIdx) { return nodeIdx <= 0 ? -1 : nodeIdx - 1; }
  br(k) { return this.nNodes + k; }

  /** Node voltage from the solution vector. */
  v(nodeIdx) { return nodeIdx <= 0 ? 0 : this.x[nodeIdx - 1]; }
  vPrev(nodeIdx) { return nodeIdx <= 0 ? 0 : this.xPrev[nodeIdx - 1]; }
  vn(name) { return this.v(this.nodeIndex.get(name) ?? 0); }
  ib(k) { return this.x[this.nNodes + k]; }

  /* ---------------- stamping primitives (used by devices) ---------------- */
  stampG(na, nb, g) {
    const a = this.r(na), b = this.r(nb), A = this.A;
    A.add(a, a, g); A.add(b, b, g); A.add(a, b, -g); A.add(b, a, -g);
  }
  /** Current source of `i` amps flowing from na through the source to nb
      (i.e. pushing current INTO nb and pulling it OUT of na). */
  stampI(na, nb, i) {
    const a = this.r(na), b = this.r(nb);
    if (a >= 0) this.rhs[a] -= i;
    if (b >= 0) this.rhs[b] += i;
  }
  /** Voltage-controlled current source: i = gm * (vcp - vcn), from na to nb. */
  stampVCCS(na, nb, ncp, ncn, gm) {
    const a = this.r(na), b = this.r(nb), cp = this.r(ncp), cn = this.r(ncn), A = this.A;
    A.add(a, cp, gm); A.add(a, cn, -gm);
    A.add(b, cp, -gm); A.add(b, cn, gm);
  }
  /** Ideal voltage source of value v between np and nn, using branch row k. */
  stampVsrc(np, nn, k, v) {
    const p = this.r(np), n = this.r(nn), row = this.br(k), A = this.A;
    A.add(p, row, 1); A.add(n, row, -1);
    A.add(row, p, 1); A.add(row, n, -1);
    this.rhs[row] += v;
  }

  /* ---------------- solve ---------------- */
  /** Apply pn-junction limiting AND record that we did.
   *
   *  This matters more than it looks. While a junction is being limited the
   *  solution vector barely moves between iterations -- the device is still
   *  ramping toward its true bias, but from the outside it looks settled. A
   *  convergence test that only watches x will happily stop there and report
   *  a diode that never turned on. (Ask me how I know: an open-circuit solar
   *  cell came out at 264 V, with its shunt resistance carrying every bit of
   *  the photocurrent.) So no iteration in which any device limited may be
   *  called converged. SPICE does exactly this.
   */
  limit(vnew, vold, vt, vcrit) {
    const v = pnjLim(vnew, vold, vt, vcrit);
    if (v !== vnew) this.limited = true;
    return v;
  }

  assemble() {
    this.limited = false;
    this.A.clear(); this.rhs.fill(0);
    const gs = this.strayC / this.dt;
    for (let i = 0; i < this.nNodes; i++) {
      this.A.add(i, i, this.gmin + gs);
      if (gs) this.rhs[i] += gs * this.xPrev[i];
    }
    for (const el of this.elements) el.stamp(this);
  }

  converged(xnew) {
    if (this.limited) return false;
    const n = this.size, nN = this.nNodes;
    for (let i = 0; i < n; i++) {
      const tol = (i < nN ? this.vabstol : this.iabstol) +
                  this.reltol * Math.max(Math.abs(xnew[i]), Math.abs(this.x[i]));
      if (Math.abs(xnew[i] - this.x[i]) > tol) return false;
    }
    return true;
  }

  /** Re-seed device limiting memory from the current solution vector. */
  syncLimits() { for (const el of this.elements) if (el.syncLimits) el.syncLimits(this); }

  /** Gmin stepping: SPICE's workhorse fallback. Flood every node with a fat
   *  conductance to ground so the system is trivially solvable, then walk that
   *  conductance back down to nothing, each solution seeding the next. Turns a
   *  hopeless cold start into a sequence of easy ones. */
  gminStep() {
    const ladder = [1e-2, 1e-3, 1e-4, 1e-5, 1e-6, 1e-7, 1e-8, 1e-9, 1e-10, this.gmin];
    const saved = this.gmin;
    for (const g of ladder) {
      this.gmin = Math.max(g, saved);
      this.syncLimits();
      const it = this.newton();
      if (it < 0) { this.gmin = saved; return -1; }
      this.stats.gminSteps++;
    }
    this.gmin = saved;
    this.syncLimits();
    return this.newton();
  }

  /** One Newton solve at the current dt. Returns iteration count, or -1. */
  newton() {
    const xnew = this.xTrial;
    for (let it = 1; it <= this.maxIter; it++) {
      this.assemble();
      xnew.set(this.rhs);
      if (!luSolve(this.A, xnew)) return -1;
      for (let i = 0; i < this.size; i++) if (!Number.isFinite(xnew[i])) return -1;
      // damped update once things get wild. Bipolar circuits routinely need
      // 10-20 iterations, so damping must not kick in before that.
      if (it > 50) for (let i = 0; i < this.size; i++) xnew[i] = this.x[i] + 0.7 * (xnew[i] - this.x[i]);
      const ok = this.converged(xnew);
      this.x.set(xnew);
      if (ok && it > 1) { this.stats.iters += it; return it; }
    }
    return -1;
  }

  /** Advance one adaptive timestep. Returns the dt actually taken.
   *
   *  Step acceptance is deliberately forgiving: if Newton converged, the
   *  solution satisfies the device equations, so the only question is whether
   *  we resolved the dynamics finely enough. We answer that empirically --
   *  shrink dt and see whether the voltage excursion actually shrinks. For a
   *  genuine fast transient it does, and we keep refining. For something that
   *  simply IS a step (an ideal source at t=0, a comparator flipping) it does
   *  not, and refining further would spin forever, so we accept and move on.
   */
  step() {
    if (!this._built) this.build();
    const xSave = Float64Array.from(this.x);
    let tries = 0, prevMaxdv = Infinity;
    for (;;) {
      for (const el of this.elements) if (el.preStep) el.preStep(this);
      this.syncLimits();
      let it = this.newton();
      if (it < 0) {
        // Direct Newton gave up. Restore the last good point and try the
        // gmin ladder before touching the timestep.
        this.x.set(xSave);
        it = this.gminStep();
      }
      if (it < 0) {
        this.stats.rejected++;
        if (this.dt <= this.dtMin * 1.001 || ++tries > 20) {
          this.stats.failures++;
          this.x.set(xSave);
          this.syncLimits();
          this.commit(this.dt);
          return this.dt;
        }
        this.dt = Math.max(this.dtMin, this.dt * 0.25);
        this.x.set(xSave);
        continue;
      }
      let maxdv = 0;
      for (let i = 0; i < this.nNodes; i++) {
        const d = Math.abs(this.x[i] - this.xPrev[i]);
        if (d > maxdv) maxdv = d;
      }
      const tooFast = maxdv > this.maxDeltaV * 2.5;
      const refining = maxdv < prevMaxdv * 0.8;   // is shrinking dt helping?
      if (tooFast && refining && this.dt > this.dtMin * 1.001 && tries < 8) {
        this.stats.rejected++; tries++;
        prevMaxdv = maxdv;
        this.dt = Math.max(this.dtMin, this.dt * 0.35);
        this.x.set(xSave);
        continue;
      }
      const taken = this.dt;
      this.commit(taken);
      let scale = 1.6;
      if (maxdv > this.maxDeltaV) scale = Math.max(0.3, this.maxDeltaV / maxdv);
      else if (maxdv > this.maxDeltaV * 0.4) scale = 1.0;
      // Only a genuinely struggling solve should hold the step size back.
      if (it > 45) scale = Math.min(scale, 0.75);
      this.dt = Math.min(this.dtMax, Math.max(this.dtMin, this.dt * scale));
      return taken;
    }
  }

  commit(dt) {
    this.xPrev2.set(this.xPrev);
    this.xPrev.set(this.x);
    this.t += dt;
    this.stats.steps++;
    for (const el of this.elements) if (el.commit) el.commit(this, dt);
    if (this.world) this.world.step(dt);
  }

  /** Run until t >= tEnd (wall-clock safe: bounded step count). */
  run(tEnd, maxSteps = 2_000_000) {
    let n = 0;
    while (this.t < tEnd && n++ < maxSteps) {
      if (this.t + this.dt > tEnd) this.dt = Math.max(this.dtMin, tEnd - this.t);
      this.step();
    }
    return n;
  }

  /** Run for a bounded amount of simulated time OR real milliseconds. */
  runBudget(simSeconds, msBudget = 8) {
    const t0 = performance.now(), tEnd = this.t + simSeconds;
    let n = 0;
    while (this.t < tEnd) {
      this.step(); n++;
      if ((n & 15) === 0 && performance.now() - t0 > msBudget) break;
    }
    return n;
  }
}
