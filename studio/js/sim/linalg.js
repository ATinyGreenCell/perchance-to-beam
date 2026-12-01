/* Dense linear algebra for Modified Nodal Analysis.
   Small systems (tens of unknowns), so a straightforward LU with partial
   pivoting beats anything clever. Row-major Float64Array for cache locality. */

export class Matrix {
  constructor(n) { this.n = n; this.a = new Float64Array(n * n); }
  clear() { this.a.fill(0); }
  add(i, j, v) { if (i >= 0 && j >= 0) this.a[i * this.n + j] += v; }
  get(i, j) { return this.a[i * this.n + j]; }
  set(i, j, v) { this.a[i * this.n + j] = v; }
}

/** Solve A x = b in place. Returns false if the matrix is singular.
 *  b is overwritten with the solution. A is destroyed. */
export function luSolve(A, b) {
  const n = A.n, a = A.a;
  const piv = new Int32Array(n);
  for (let i = 0; i < n; i++) piv[i] = i;

  for (let k = 0; k < n; k++) {
    // partial pivot
    let max = 0, row = k;
    for (let i = k; i < n; i++) {
      const v = Math.abs(a[i * n + k]);
      if (v > max) { max = v; row = i; }
    }
    if (max < 1e-20) return false;            // singular
    if (row !== k) {
      for (let j = 0; j < n; j++) {
        const t = a[k * n + j]; a[k * n + j] = a[row * n + j]; a[row * n + j] = t;
      }
      const t = b[k]; b[k] = b[row]; b[row] = t;
    }
    const pk = a[k * n + k];
    for (let i = k + 1; i < n; i++) {
      const f = a[i * n + k] / pk;
      if (f === 0) continue;
      a[i * n + k] = 0;
      for (let j = k + 1; j < n; j++) a[i * n + j] -= f * a[k * n + j];
      b[i] -= f * b[k];
    }
  }
  for (let i = n - 1; i >= 0; i--) {
    let s = b[i];
    for (let j = i + 1; j < n; j++) s -= a[i * n + j] * b[j];
    b[i] = s / a[i * n + i];
  }
  for (let i = 0; i < n; i++) if (!Number.isFinite(b[i])) return false;
  return true;
}

/* ---- numerical helpers shared by the nonlinear device models ---- */

export const VT_300K = 0.025852;   // kT/q at 300.15 K

/** SPICE's pn-junction voltage limiter. Without this, exp() overflows on the
 *  first Newton iteration of any diode or BJT and nothing ever converges. */
export function pnjLim(vnew, vold, vt, vcrit) {
  if (vnew > vcrit && Math.abs(vnew - vold) > 2 * vt) {
    if (vold > 0) {
      const arg = 1 + (vnew - vold) / vt;
      vnew = arg > 0 ? vold + vt * Math.log(arg) : vcrit;
    } else {
      vnew = vt * Math.log(Math.max(vnew / vt, 1e-12));
    }
  }
  return vnew;
}

/** Exponential with a linear continuation above `lim` -- keeps Newton sane. */
export function limExp(x, lim = 80) {
  if (x < lim) return Math.exp(x);
  const e = Math.exp(lim);
  return e * (1 + (x - lim));
}

export function clamp(v, lo, hi) { return v < lo ? lo : v > hi ? hi : v; }
