/* ===========================================================================
   The world the creature lives in.

   Top-down 2D: a floor, lamps that cast light and shadow, obstacles to bump
   into, and a chassis carrying actuators and sensors. The circuit and the
   world are married in two places and only two:

     sensors  read the world  ->  write illum / switch state into devices
     motors   read the circuit ->  push the body around

   Everything else is ordinary rigid-body mechanics. Units are SI: metres,
   kilograms, seconds, newtons. A Herbie-class photovore is about 60 mm long
   and 40 grams, so the numbers are small and that is fine.
   =========================================================================== */

const TAU = Math.PI * 2;
const clamp = (v, a, b) => (v < a ? a : v > b ? b : v);

/* ------------------------------------------------------------------- lamps */
export class Lamp {
  constructor({ x = 0, y = 0, intensity = 1, radius = 0.5, color = '#ffd27f', on = true } = {}) {
    Object.assign(this, { x, y, intensity, radius, color, on });
  }
}

/* --------------------------------------------------------------- obstacles */
export class Obstacle {
  /** Axis-aligned box. `opaque` boxes cast light shadows. */
  constructor({ x = 0, y = 0, w = 0.1, h = 0.1, opaque = true, kind = 'box' } = {}) {
    Object.assign(this, { x, y, w, h, opaque, kind });
  }
  get minX() { return this.x - this.w / 2; }
  get maxX() { return this.x + this.w / 2; }
  get minY() { return this.y - this.h / 2; }
  get maxY() { return this.y + this.h / 2; }
  contains(px, py) { return px >= this.minX && px <= this.maxX && py >= this.minY && py <= this.maxY; }
  /** Does segment (x0,y0)-(x1,y1) cross this box? Slab method. */
  segmentHits(x0, y0, x1, y1) {
    const dx = x1 - x0, dy = y1 - y0;
    let t0 = 0, t1 = 1;
    for (const [p, d, lo, hi] of [[x0, dx, this.minX, this.maxX], [y0, dy, this.minY, this.maxY]]) {
      if (Math.abs(d) < 1e-12) { if (p < lo || p > hi) return false; continue; }
      let a = (lo - p) / d, b = (hi - p) / d;
      if (a > b) { const t = a; a = b; b = t; }
      t0 = Math.max(t0, a); t1 = Math.min(t1, b);
      if (t0 > t1) return false;
    }
    return true;
  }
}

/* ----------------------------------------------------------------- actuators
   Each actuator holds a reference to a Motor device and converts its shaft
   state into a force on the chassis.                                        */

export class Wheel {
  /** lx,ly: mount point in body frame (m). angle: rolling direction (rad).
   *  radius: wheel radius (m). motor: a sim Motor device. */
  constructor({ lx = 0, ly = 0, angle = 0, radius = 0.011, width = 0.006, motor = null,
                muLong = 1.1, muLat = 1.6, name = 'wheel' } = {}) {
    Object.assign(this, { lx, ly, angle, radius, width, motor, muLong, muLat, name });
    this.slip = 0; this.spin = 0;
  }
}

export class Caster {
  constructor({ lx = 0, ly = 0, mu = 0.06, name = 'caster' } = {}) {
    Object.assign(this, { lx, ly, mu, name });
  }
}

/** A motor with an off-centre mass: the whole basis of symets and vibrobots.
 *
 *  Why these things move at all is subtler than "it shakes". The centrifugal
 *  force m*r*omega^2 sweeps round with the rotor, and over a full turn its
 *  horizontal part averages to zero -- so a body sitting on plain kinetic
 *  friction would just jiggle in place. The drift comes from the VERTICAL
 *  component: when the mass swings upward it unloads the feet, friction
 *  falls, and the body slides easily; half a turn later it presses down,
 *  friction rises, and the body stays put. Slide one way, stick the other,
 *  and the thing walks. A vibrating parts feeder works the same way.
 *
 *  axis: 'horizontal' = shaft across the body, mass sweeps a vertical plane
 *        (a classic vibrobot: gives both horizontal shove and load modulation)
 *        'vertical'   = shaft upright, mass sweeps the horizontal plane
 *        (a symet: pure in-plane force, drift comes from stick-slip alone)
 */
export class Vibromotor {
  constructor({ lx = 0, ly = 0, motor = null, eccMass = 0.0008, eccRadius = 0.004,
                axis = 'horizontal', shaftAngle = 0, name = 'vibro' } = {}) {
    Object.assign(this, { lx, ly, motor, eccMass, eccRadius, axis, shaftAngle, name });
    this.fVert = 0;
  }
}

/** A leg. Rather than solve an articulated body we model the thing that
 *  matters: for part of the shaft rotation the foot is on the floor and
 *  shoves, for the rest it lifts and returns. That is how a BEAM walker
 *  actually moves, and it keeps the sim honest about gait phase. */
export class Leg {
  constructor({ lx = 0, ly = 0, motor = null, stroke = 0.016, thrustAngle = 0,
                downFrom = 0, downTo = Math.PI, grip = 2.2, name = 'leg' } = {}) {
    Object.assign(this, { lx, ly, motor, stroke, thrustAngle, downFrom, downTo, grip, name });
    this.down = false; this.phase = 0;
  }
}

/* ------------------------------------------------------------------- sensors */
export class PhotoSensor {
  /** facing: direction in body frame the eye looks. accept: half-angle of its
   *  cone. device: a Photoresistor / Photodiode / Phototransistor to drive. */
  constructor({ lx = 0, ly = 0, facing = 0, accept = Math.PI / 3, device = null,
                gain = 1, name = 'eye' } = {}) {
    Object.assign(this, { lx, ly, facing, accept, device, gain, name });
    this.illum = 0;
  }
}

export class Whisker {
  /** A wire feeler. When its tip is inside an obstacle the switch closes. */
  constructor({ lx = 0, ly = 0, angle = 0, length = 0.03, device = null, name = 'whisker' } = {}) {
    Object.assign(this, { lx, ly, angle, length, device, name });
    this.touched = false;
  }
}

/* ------------------------------------------------------------------- chassis */
export class Chassis {
  constructor({ x = 0, y = 0, theta = 0, mass = 0.045, w = 0.06, h = 0.045 } = {}) {
    Object.assign(this, { x, y, theta, mass, w, h });
    this.vx = 0; this.vy = 0; this.omega = 0;
    // thin plate about its centre
    this.inertia = mass * (w * w + h * h) / 12;
    this.actuators = [];
    this.sensors = [];
    this.trail = [];
    this.radius = Math.hypot(w, h) / 2;
  }
  add(a) { this.actuators.push(a); return a; }
  sense(s) { this.sensors.push(s); return s; }
  toWorld(lx, ly) {
    const c = Math.cos(this.theta), s = Math.sin(this.theta);
    return [this.x + lx * c - ly * s, this.y + lx * s + ly * c];
  }
  dirWorld(a) { return this.theta + a; }
  /** Velocity of a body-frame point, in world coordinates. */
  pointVel(lx, ly) {
    const c = Math.cos(this.theta), s = Math.sin(this.theta);
    const rx = lx * c - ly * s, ry = lx * s + ly * c;
    return [this.vx - this.omega * ry, this.vy + this.omega * rx];
  }
}

/* --------------------------------------------------------------------- world */
export class World {
  constructor({ width = 1.2, height = 0.9, ambient = 0.015, shadows = true,
                floorDrag = 0.9, gravity = 9.81 } = {}) {
    Object.assign(this, { width, height, ambient, shadows, floorDrag, gravity });
    this.lamps = [];
    this.obstacles = [];
    this.bodies = [];
    this.t = 0;
    this.trailEvery = 0.02; this._trailT = 0;
    this.collisions = 0;
  }
  addLamp(o) { const l = o instanceof Lamp ? o : new Lamp(o); this.lamps.push(l); return l; }
  addObstacle(o) { const b = o instanceof Obstacle ? o : new Obstacle(o); this.obstacles.push(b); return b; }
  addBody(b) { this.bodies.push(b); return b; }

  /** Irradiance at a point, 0..1-ish, optionally filtered by a facing cone. */
  illuminationAt(px, py, facing = null, accept = Math.PI) {
    let total = this.ambient;
    for (const L of this.lamps) {
      if (!L.on) continue;
      const dx = L.x - px, dy = L.y - py;
      const d2 = dx * dx + dy * dy, d = Math.sqrt(d2);
      let v = L.intensity / (1 + d2 / (L.radius * L.radius));
      if (v < 1e-4) continue;
      if (this.shadows && d > 1e-6) {
        let blocked = false;
        for (const o of this.obstacles) {
          if (!o.opaque) continue;
          if (o.segmentHits(px, py, L.x, L.y)) { blocked = true; break; }
        }
        if (blocked) v *= 0.06;          // a little bounce light still arrives
      }
      if (facing !== null) {
        const ang = Math.atan2(dy, dx);
        let rel = ang - facing;
        while (rel > Math.PI) rel -= TAU;
        while (rel < -Math.PI) rel += TAU;
        if (Math.abs(rel) > accept) continue;
        // cosine-ish response across the cone
        v *= Math.pow(Math.cos((rel / accept) * (Math.PI / 2)), 1.4);
      }
      total += v;
    }
    return clamp(total, 0, 4);
  }

  /** Called by the circuit after every accepted timestep. */
  step(dt) {
    if (!(dt > 0)) return;
    this.t += dt;
    for (const b of this.bodies) this.stepBody(b, dt);
    this._trailT += dt;
    if (this._trailT >= this.trailEvery) {
      this._trailT = 0;
      for (const b of this.bodies) {
        b.trail.push(b.x, b.y);
        if (b.trail.length > 4000) b.trail.splice(0, 400);
      }
    }
  }

  stepBody(b, dt) {
    /* ---- sensors: world -> circuit ---- */
    for (const s of b.sensors) {
      if (s instanceof PhotoSensor) {
        const [wx, wy] = b.toWorld(s.lx, s.ly);
        const e = this.illuminationAt(wx, wy, b.dirWorld(s.facing), s.accept) * s.gain;
        s.illum = e;
        if (s.device) s.device.illum = clamp(e, 0, 1);
      } else if (s instanceof Whisker) {
        const [wx, wy] = b.toWorld(s.lx, s.ly);
        const a = b.dirWorld(s.angle);
        const tx = wx + Math.cos(a) * s.length, ty = wy + Math.sin(a) * s.length;
        let hit = false;
        for (const o of this.obstacles) if (o.contains(tx, ty)) { hit = true; break; }
        if (tx < 0 || tx > this.width || ty < 0 || ty > this.height) hit = true;
        s.touched = hit;
        if (s.device) s.device.closed = hit;
      }
    }

    /* ---- pass 1: driving forces from actuators (no floor friction yet) ---- */
    let fx = 0, fy = 0, torque = 0;
    let vertLoad = 0;                       // dynamic change in normal load
    const cos = Math.cos(b.theta), sin = Math.sin(b.theta);
    const arm = (lx, ly) => [lx * cos - ly * sin, lx * sin + ly * cos];
    const grounded = b.actuators.filter(a =>
      a instanceof Wheel || a instanceof Caster || a instanceof Leg).length;
    const Nstatic = b.mass * this.gravity;
    const Nper = Nstatic / Math.max(grounded, 1);

    for (const a of b.actuators) {
      if (a instanceof Wheel) {
        const m = a.motor;
        const wSurf = m ? (m.omega / Math.max(m.gear, 1e-6)) * a.radius : 0;
        a.spin = m ? m.omega / Math.max(m.gear, 1e-6) : 0;
        const dir = b.dirWorld(a.angle);
        const ux = Math.cos(dir), uy = Math.sin(dir);
        const nx = -uy, ny = ux;
        const [vx, vy] = b.pointVel(a.lx, a.ly);
        const vLong = vx * ux + vy * uy, vLat = vx * nx + vy * ny;
        const slip = wSurf - vLong;
        a.slip = slip;
        const fLongMax = a.muLong * Nper, fLatMax = a.muLat * Nper;
        const fL = clamp(slip * 40 * Nper, -fLongMax, fLongMax);
        const fT = clamp(-vLat * 120 * Nper, -fLatMax, fLatMax);
        const Fx = fL * ux + fT * nx, Fy = fL * uy + fT * ny;
        fx += Fx; fy += Fy;
        const [rx, ry] = arm(a.lx, a.ly);
        torque += rx * Fy - ry * Fx;
        // The ground opposes rotation: J dw/dt = tau_em - loadTorque.
        if (m) m.loadTorque = fL * a.radius;
      } else if (a instanceof Vibromotor) {
        const m = a.motor;
        if (!m) continue;
        const w = m.omega / Math.max(m.gear, 1e-6);
        const amp = a.eccMass * a.eccRadius * w * w;
        const ph = m.theta;
        if (a.axis === 'vertical') {
          const ang = b.theta + ph;
          const Fx = amp * Math.cos(ang), Fy = amp * Math.sin(ang);
          fx += Fx; fy += Fy;
          const [rx, ry] = arm(a.lx, a.ly);
          torque += rx * Fy - ry * Fx;
        } else {
          // shaft lies in the floor plane: one component shoves along the
          // shaft normal, the other lifts and presses the body
          const dir = b.dirWorld(a.shaftAngle + Math.PI / 2);
          const Fh = amp * Math.cos(ph);
          const Fx = Fh * Math.cos(dir), Fy = Fh * Math.sin(dir);
          fx += Fx; fy += Fy;
          a.fVert = amp * Math.sin(ph);
          vertLoad += a.fVert;
          const [rx, ry] = arm(a.lx, a.ly);
          torque += rx * Fy - ry * Fx;
        }
        m.loadTorque = 0;
      } else if (a instanceof Leg) {
        const m = a.motor;
        if (!m) continue;
        const ph = ((m.theta % TAU) + TAU) % TAU;
        a.phase = ph;
        const down = ph >= a.downFrom && ph <= a.downTo;
        a.down = down;
        if (!down) { m.loadTorque = 0; continue; }
        const dir = b.dirWorld(a.thrustAngle);
        const ux = Math.cos(dir), uy = Math.sin(dir);
        const vFoot = (m.omega / Math.max(m.gear, 1e-6)) * (a.stroke / 2);
        const [vx, vy] = b.pointVel(a.lx, a.ly);
        const vAlong = vx * ux + vy * uy;
        const f = clamp((vFoot - vAlong) * a.grip * Nper, -a.grip * Nper, a.grip * Nper);
        const Fx = f * ux, Fy = f * uy;
        fx += Fx; fy += Fy;
        const [rx, ry] = arm(a.lx, a.ly);
        torque += rx * Fy - ry * Fx;
        m.loadTorque = f * (a.stroke / 2);
      }
    }

    /* ---- pass 2: floor friction under the passive contacts, with
           stick-slip and a normal load that the vibration modulates ---- */
    let muSum = 0, nCasters = 0;
    for (const a of b.actuators) if (a instanceof Caster) { muSum += a.mu; nCasters++; }
    if (nCasters) {
      const muAvg = muSum / nCasters;
      const N = Math.max(Nstatic + vertLoad, 0);     // unloaded feet slide free
      const fMax = muAvg * N * (nCasters / Math.max(grounded, 1));
      const v = Math.hypot(b.vx, b.vy);
      const fApp = Math.hypot(fx, fy);
      if (v < 2e-4 && fApp <= fMax) {
        // static: the floor holds it. Cancel the drive entirely.
        fx = 0; fy = 0; b.vx = 0; b.vy = 0;
      } else if (v > 1e-9) {
        fx += -fMax * b.vx / v;
        fy += -fMax * b.vy / v;
      } else if (fApp > 1e-12) {
        fx -= fMax * fx / fApp;
        fy -= fMax * fy / fApp;
      }
      // rotational stick-slip about the contact patch
      const tMax = fMax * Math.max(b.radius * 0.5, 1e-4);
      if (Math.abs(b.omega) < 1e-3 && Math.abs(torque) <= tMax) { torque = 0; b.omega = 0; }
      else if (Math.abs(b.omega) > 1e-9) torque += -tMax * Math.sign(b.omega);
    }

    /* ---- integrate ---- */
    const drag = this.floorDrag;
    b.vx += (fx / b.mass) * dt - b.vx * drag * dt;
    b.vy += (fy / b.mass) * dt - b.vy * drag * dt;
    b.omega += (torque / b.inertia) * dt - b.omega * drag * 1.4 * dt;
    b.x += b.vx * dt; b.y += b.vy * dt; b.theta += b.omega * dt;

    /* ---- collisions: walls then boxes ---- */
    const r = b.radius, rest = 0.25;
    if (b.x < r) { b.x = r; b.vx = Math.abs(b.vx) * rest; this.collisions++; }
    if (b.x > this.width - r) { b.x = this.width - r; b.vx = -Math.abs(b.vx) * rest; this.collisions++; }
    if (b.y < r) { b.y = r; b.vy = Math.abs(b.vy) * rest; this.collisions++; }
    if (b.y > this.height - r) { b.y = this.height - r; b.vy = -Math.abs(b.vy) * rest; this.collisions++; }
    for (const o of this.obstacles) {
      const cx = clamp(b.x, o.minX, o.maxX), cy = clamp(b.y, o.minY, o.maxY);
      const dx = b.x - cx, dy = b.y - cy;
      const d = Math.hypot(dx, dy);
      if (d < r) {
        this.collisions++;
        if (d < 1e-9) { b.x = o.maxX + r; continue; }
        const nx = dx / d, ny = dy / d, pen = r - d;
        b.x += nx * pen; b.y += ny * pen;
        const vn = b.vx * nx + b.vy * ny;
        if (vn < 0) { b.vx -= (1 + rest) * vn * nx; b.vy -= (1 + rest) * vn * ny; }
        b.omega *= 0.86;
      }
    }
  }
}

/* --------------------------------------------------------------- scenarios */
export function tabletop(opts = {}) {
  const w = new World(Object.assign({ width: 1.3, height: 0.95 }, opts));
  w.addLamp({ x: 1.08, y: 0.78, intensity: 1.25, radius: 0.34 });
  w.addObstacle({ x: 0.62, y: 0.40, w: 0.11, h: 0.11 });
  w.addObstacle({ x: 0.30, y: 0.70, w: 0.18, h: 0.07 });
  return w;
}

export function darkRoomWithWindow(opts = {}) {
  const w = new World(Object.assign({ width: 1.6, height: 1.0, ambient: 0.004 }, opts));
  w.addLamp({ x: 1.5, y: 0.5, intensity: 1.9, radius: 0.5, color: '#ffe6b0' });
  w.addObstacle({ x: 0.80, y: 0.50, w: 0.05, h: 0.42 });
  w.addObstacle({ x: 0.45, y: 0.18, w: 0.22, h: 0.05 });
  return w;
}
