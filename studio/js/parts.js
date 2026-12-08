/* ===========================================================================
   The parts bin.

   Each entry is data, not code, so the bin is meant to be extended -- add an
   object, get a solderable part. Geometry is in millimetres with the origin at
   the part's centre; through-hole pins sit on the 2.54 mm grid because that is
   what perfboard is.

   `make()` turns a placed part plus its resolved net names into simulator
   devices. `tht`/`smd` give the two package options, because half the point
   of reviving BEAM now is that a 1990s circuit fits on a fingernail today.
   =========================================================================== */
import * as D from './sim/devices.js';
import * as MECH from './mech/world.js';

export const CATEGORIES = [
  { id: 'power',    name: 'Power',        hint: 'solar cells, storage, protection' },
  { id: 'trigger',  name: 'Triggers',     hint: 'the thing that decides when to fire' },
  { id: 'neuron',   name: 'Neurons & Logic', hint: 'Nv nets live here' },
  { id: 'active',   name: 'Transistors',  hint: 'switches and muscle drivers' },
  { id: 'passive',  name: 'Passives',     hint: 'resistors, caps, pots' },
  { id: 'sensor',   name: 'Senses',       hint: 'eyes, feelers, touch' },
  { id: 'output',   name: 'Output',       hint: 'motors, lamps, sound' },
  { id: 'mech',     name: 'Mechanics',    hint: 'wheels, legs, eccentrics' },
];

const P = (name, x, y, label) => ({ name, x, y, label: label || name });
/** Pins in a DIP/SOIC row: n per side, `pitch` apart, `span` across. */
function dualRow(n, pitch, span, names) {
  const pins = [];
  const half = n / 2;
  for (let i = 0; i < half; i++) {
    const y = (i - (half - 1) / 2) * pitch;
    pins.push(P(names ? names[i] : String(i + 1), -span / 2, y));
  }
  for (let i = 0; i < half; i++) {
    const y = ((half - 1) / 2 - i) * pitch;
    pins.push(P(names ? names[half + i] : String(half + i + 1), span / 2, y));
  }
  return pins;
}

export const PARTS = {

/* ----------------------------------------------------------------- POWER -- */
  solarcell: {
    name: 'Solar cell', category: 'power', icon: 'solar',
    blurb: 'Amorphous silicon, the BEAM power plant. Voc sets how high your '
         + 'storage cap can charge; Isc sets how long you wait for it.',
    variants: {
      'SCC3733 (37x33 mm)': { cells: 5, voc: 4.5, isc: 0.022, rs: 18 },
      'SCC2433 (24x33 mm)': { cells: 4, voc: 3.6, isc: 0.015, rs: 26 },
      'SCC1533 (15x33 mm)': { cells: 3, voc: 2.7, isc: 0.009, rs: 40 },
      'Monocrystalline 2V/60 mA': { cells: 4, voc: 2.2, isc: 0.060, rs: 4, nd: 1.1 },
    },
    params: { variant: 'SCC3733 (37x33 mm)', sun: 1 },
    tht: { pkg: 'wire leads', body: { w: 37, h: 33 }, pins: [P('p', -8, 18, '+'), P('n', 8, 18, '-')] },
    mpn: { tht: 'Solarbotics SCC3733' },
    subs: ['Any 3-6 V amorphous panel; match Voc to your trigger, not the motor'],
    make(ctx, n, p) {
      const v = PARTS.solarcell.variants[p.variant] || {};
      return [new D.SolarCell(ctx.name, n.p, n.n, Object.assign({ sun: p.sun }, v))];
    },
  },

  cap_store: {
    name: 'Storage capacitor', category: 'power', icon: 'cap',
    blurb: 'The tank. Bigger means a longer, stronger twitch and a longer wait '
         + 'between twitches. 3300-4700 uF is classic solar-engine territory.',
    params: { c: 4700e-6, v0: 0 },
    units: { c: 'F' },
    tht: { pkg: 'radial electrolytic', body: { w: 10, h: 10 }, pins: [P('p', -2.5, 5, '+'), P('n', 2.5, 5, '-')] },
    smd: { pkg: 'tantalum 2917', body: { w: 7.3, h: 4.3 }, pins: [P('p', -3.6, 0, '+'), P('n', 3.6, 0, '-')] },
    subs: ['Aluminium electrolytic (cheap, leaky)', 'Tantalum (small, fussy about reverse)',
           'Supercapacitor 0.1-1 F for minute-scale storage'],
    make(ctx, n, p) { return [new D.Capacitor(ctx.name, n.p, n.n, p.c, p.v0)]; },
  },

  battery: {
    name: 'Battery', category: 'power', icon: 'batt',
    blurb: 'For bench testing, or for a BEAM robot that cheats.',
    params: { v: 3.0 },
    units: { v: 'V' },
    tht: { pkg: 'holder', body: { w: 14, h: 8 }, pins: [P('p', -6, 4, '+'), P('n', 6, 4, '-')] },
    make(ctx, n, p) { return [new D.VSource(ctx.name, n.p, n.n, p.v)]; },
  },

  diode_schottky: {
    name: 'Schottky diode', category: 'power', icon: 'diode',
    blurb: 'Low forward drop. Blocks reverse current back into the cell at night, '
         + 'and catches motor flyback so it does not punch your transistor.',
    params: { model: '1N5817' },
    choices: { model: ['1N5817', '1N4148', '1N4001'] },
    tht: { pkg: 'DO-41', body: { w: 5, h: 2.6 }, pins: [P('a', -4, 0, 'A'), P('k', 4, 0, 'K')] },
    smd: { pkg: 'SOD-123', body: { w: 2.7, h: 1.6 }, pins: [P('a', -1.9, 0, 'A'), P('k', 1.9, 0, 'K')] },
    mpn: { tht: '1N5817', smd: 'B340A / SS14' },
    make(ctx, n, p) { return [new D.Diode(ctx.name, n.a, n.k, p.model)]; },
  },

/* --------------------------------------------------------------- TRIGGERS -- */
  trigger1381: {
    name: 'Voltage trigger (1381)', category: 'trigger', icon: 'trig',
    blurb: 'Watches the storage cap and says "now". The original Panasonic '
         + 'MN1381 is long gone from catalogues, but the function is everywhere: '
         + 'any 3-pin voltage detector / reset IC does the same job. In a solar '
         + 'engine it only has to start the dump: the transistor latch around it '
         + 'holds the motor on until the cap is nearly empty, long after the '
         + 'detector itself would have let go. Pick a push-pull output (MCP112, '
         + 'TC54VC, TPS3839): an open-drain part needs a pull-up resistor, and '
         + 'that resistor bleeds the cap the whole time it charges.',
    // Trip voltages for the 1381 suffixes are the listed values from the BEAM
    // Reference Library's rank table (C 2.0, E 2.2, G 2.4, J 2.7, L 3.0 V). A
    // real part trips anywhere from its listed value to 0.2 V above it (0.3 V
    // from J up); the Studio uses the listed value.
    variants: {
      '1381C (2.0 V)':      { vtrip: 2.0, vhyst: 0.08, vpor: 0.85 },
      '1381E (2.2 V)':      { vtrip: 2.2, vhyst: 0.09, vpor: 0.85 },
      '1381G (2.4 V)':      { vtrip: 2.4, vhyst: 0.09, vpor: 0.85 },
      '1381J (2.7 V)':      { vtrip: 2.7, vhyst: 0.10, vpor: 0.85 },
      '1381L (3.0 V)':      { vtrip: 3.0, vhyst: 0.11, vpor: 0.90 },
      'MCP112-270 (2.63 V)':{ vtrip: 2.63, vhyst: 0.08, vpor: 1.00, iq: 1e-6 },
      'TC54VN2102 (2.1 V)': { vtrip: 2.1, vhyst: 0.10, vpor: 0.70, openDrain: true },
      'STM1061N31 (3.1 V)': { vtrip: 3.1, vhyst: 0.04, vpor: 0.80, openDrain: true },
      'TPS3839 (2.5 V)':    { vtrip: 2.5, vhyst: 0.06, vpor: 0.65, iq: 1.5e-7 },
    },
    // Names earlier versions of the Studio used, so an exported bench still
    // loads with the trip voltage it was saved with.
    legacy: {
      '1381C (2.5 V)':      { vtrip: 2.5, vhyst: 0.09, vpor: 0.85 },
      '1381E (2.8 V)':      { vtrip: 2.8, vhyst: 0.10, vpor: 0.85 },
      '1381J (3.3 V)':      { vtrip: 3.3, vhyst: 0.12, vpor: 0.90 },
      'MCP100-270 (2.7 V)': { vtrip: 2.7, vhyst: 0.05, vpor: 1.00, iq: 45e-6 },
    },
    // vhyst is exposed so you can see how little it matters once a latch is
    // wrapped around the detector -- and how much it matters without one.
    params: { variant: '1381J (2.7 V)', vhyst: null },
    units: { vhyst: 'V' },
    tht: { pkg: 'TO-92', body: { w: 4.6, h: 3.6 }, pins: [P('out', -2.54, 2, 'OUT'), P('gnd', 0, 2, 'GND'), P('vdd', 2.54, 2, 'VDD')] },
    smd: { pkg: 'SOT-23-3', body: { w: 2.9, h: 1.3 }, pins: [P('out', -0.95, -1.1, 'OUT'), P('gnd', 0.95, -1.1, 'GND'), P('vdd', 0, 1.1, 'VDD')] },
    mpn: { tht: 'MCP112-270E/TO or TC54VC2702EZB', smd: 'MCP112T-270 / TC54VC2702ECB / TPS3839' },
    subs: ['MCP112 (push-pull, about 1 uA) / MCP111 (open drain)', 'TC54VC (push-pull) / TC54VN (open drain), about 1 uA',
           'TPS3839 (push-pull, 150 nA, SMD only)', 'STM1061', 'NCP302/303', 'MAX803/MAX809',
           'Not the MCP100/MCP101: about 45 uA, more than many panels make in dim light',
           'No chip at all: Ken Huntington\'s MicroPower SE uses an LED and two diodes'],
    /** The figures behind a variant name, old names included; null if the
     *  name is unknown. */
    spec(name) {
      const T = PARTS.trigger1381, own = (o, k) => Object.prototype.hasOwnProperty.call(o, k);
      return own(T.variants, name) ? T.variants[name] : own(T.legacy, name) ? T.legacy[name] : null;
    },
    make(ctx, n, p) {
      const v = Object.assign({}, PARTS.trigger1381.spec(p.variant) || {});
      if (p.vhyst != null && p.vhyst !== '' && Number.isFinite(+p.vhyst)) v.vhyst = +p.vhyst;
      return [new D.VoltageTrigger(ctx.name, n.vdd, n.out, n.gnd, v)];
    },
  },

  fled: {
    name: 'Flashing LED', category: 'trigger', icon: 'fled',
    blurb: 'An LED with an oscillator chip hidden in the package. Below its '
         + 'start-up voltage it is nearly an open circuit; above it, it blinks -- '
         + 'and that blink is the trigger in a Type 1 solar engine. The cheapest '
         + 'voltage threshold in electronics, and it tells you it fired.',
    params: { vstart: 2.0, freq: 1.9, duty: 0.45 },
    units: { vstart: 'V', freq: 'Hz' },
    tht: { pkg: '5 mm', body: { w: 5, h: 5 }, pins: [P('a', -1.27, 3, 'A'), P('k', 1.27, 3, 'K')] },
    mpn: { tht: 'Any 5 mm self-flashing LED, red' },
    make(ctx, n, p) { return [new D.FLED(ctx.name, n.a, n.k, p)]; },
  },

/* --------------------------------------------------- NEURONS & LOGIC -- */
  inv_single: {
    name: 'Inverter (1 gate)', category: 'neuron', icon: 'inv',
    blurb: 'One inverter: the body of one Nv neuron. Add a resistor and a '
         + 'capacitor and you have a nervous neuron -- the unit Tilden built '
         + 'everything from.',
    variants: {
      '74HC04 (buffered)':      { ron: 55, gain: 22, schmitt: false },
      '4069UB (unbuffered)':    { ron: 320, gain: 9, schmitt: false },
      '74HC14 (Schmitt)':       { ron: 55, gain: 40, schmitt: true, vtp: 0.59, vtn: 0.41 },
      '74AC240 (inverting buf)':{ ron: 18, gain: 26, schmitt: false },
      '74LVC1G14 (SC-70)':      { ron: 30, gain: 44, schmitt: true, vtp: 0.57, vtn: 0.40 },
    },
    params: { variant: '74HC04 (buffered)' },
    tht: { pkg: '1/6 of DIP-14', body: { w: 7, h: 5 }, pins: [P('in', -4.5, 0, 'IN'), P('out', 4.5, 0, 'OUT'), P('vdd', 0, -3, 'V+'), P('gnd', 0, 3, 'V-')] },
    smd: { pkg: 'SC-70-5', body: { w: 2.0, h: 1.25 }, pins: [P('in', -1.3, 0.65, 'IN'), P('out', 1.3, -0.65, 'OUT'), P('vdd', 1.3, 0.65, 'V+'), P('gnd', -1.3, -0.65, 'V-')] },
    mpn: { tht: 'CD4069UBE or 74HC04N', smd: '74LVC1G14 (SC-70-5)' },
    subs: ['74HC04 / 74HCT04', 'CD4069UB (unbuffered -- gentler transfer curve)',
           '74HC14 (Schmitt, very stable Nv timing)',
           '74LVC1G04 / 74LVC1G14 single-gate SMD -- one neuron per 2 mm package'],
    make(ctx, n, p) {
      const v = PARTS.inv_single.variants[p.variant] || {};
      return [new D.CmosInverter(ctx.name, n.in, n.out, n.vdd, n.gnd, v)];
    },
  },

  inv_hex: {
    name: 'Hex inverter', category: 'neuron', icon: 'dip',
    blurb: 'Six inverters in one package: six Nv neurons, or a complete '
         + 'microcore with change left over. The 74AC240 was the BEAM favourite '
         + 'because its outputs are strong enough to drive small motors directly.',
    variants: {
      '74HC04':  { ron: 55, gain: 22, schmitt: false },
      '4069UB':  { ron: 320, gain: 9, schmitt: false },
      '74HC14':  { ron: 55, gain: 40, schmitt: true },
      '74AC240': { ron: 18, gain: 26, schmitt: false },
    },
    params: { variant: '74HC04' },
    tht: {
      pkg: 'DIP-14', body: { w: 7.6, h: 19 },
      pins: dualRow(14, 2.54, 7.62,
        ['in1','out1','in2','out2','in3','out3','gnd','out4','in4','out5','in5','out6','in6','vdd']),
    },
    smd: {
      pkg: 'SOIC-14', body: { w: 3.9, h: 8.65 },
      pins: dualRow(14, 1.27, 5.4,
        ['in1','out1','in2','out2','in3','out3','gnd','out4','in4','out5','in5','out6','in6','vdd']),
    },
    mpn: { tht: '74HC04N / CD4069UBE / 74AC240N', smd: '74HC04D / 74AC240SC' },
    make(ctx, n, p) {
      const v = PARTS.inv_hex.variants[p.variant] || {};
      const out = [];
      for (let i = 1; i <= 6; i++) {
        out.push(new D.CmosInverter(`${ctx.name}.${i}`, n['in' + i], n['out' + i], n.vdd, n.gnd, v));
      }
      return out;
    },
  },

/* ----------------------------------------------------------- TRANSISTORS -- */
  npn: {
    name: 'NPN transistor', category: 'active', icon: 'npn',
    blurb: 'The 2N3904 is the transistor BEAM was built on. Switches a motor, '
         + 'amplifies an eye, latches a trigger.',
    params: { model: '2N3904' },
    choices: { model: ['2N3904', '2N2222', 'BC547', 'MMBT3904', '2N3055'] },
    tht: { pkg: 'TO-92', body: { w: 4.6, h: 3.6 }, pins: [P('e', -2.54, 2, 'E'), P('b', 0, 2, 'B'), P('c', 2.54, 2, 'C')] },
    smd: { pkg: 'SOT-23', body: { w: 2.9, h: 1.3 }, pins: [P('b', -0.95, -1.1, 'B'), P('e', 0.95, -1.1, 'E'), P('c', 0, 1.1, 'C')] },
    mpn: { tht: '2N3904', smd: 'MMBT3904' },
    make(ctx, n, p) { return [new D.BJT(ctx.name, n.c, n.b, n.e, p.model)]; },
  },

  pnp: {
    name: 'PNP transistor', category: 'active', icon: 'pnp',
    blurb: 'The 2N3906, the 3904\'s mirror. Pairs with it to make the '
         + 'complementary output stage every solar engine ends in.',
    params: { model: '2N3906' },
    choices: { model: ['2N3906', 'BC557', 'MMBT3906'] },
    tht: { pkg: 'TO-92', body: { w: 4.6, h: 3.6 }, pins: [P('e', -2.54, 2, 'E'), P('b', 0, 2, 'B'), P('c', 2.54, 2, 'C')] },
    smd: { pkg: 'SOT-23', body: { w: 2.9, h: 1.3 }, pins: [P('b', -0.95, -1.1, 'B'), P('e', 0.95, -1.1, 'E'), P('c', 0, 1.1, 'C')] },
    mpn: { tht: '2N3906', smd: 'MMBT3906' },
    make(ctx, n, p) { return [new D.BJT(ctx.name, n.c, n.b, n.e, p.model)]; },
  },

  nfet: {
    name: 'N-channel MOSFET', category: 'active', icon: 'nfet',
    blurb: 'No base current at all, which matters when your whole energy budget '
         + 'is a capacitor. An AO3400 in SOT-23 has 30 milliohms on -- it will '
         + 'dump a cap into a motor harder than any TO-92 bipolar.',
    params: { model: 'AO3400' },
    choices: { model: ['AO3400', 'BSS138', '2N7000', 'BS170'] },
    tht: { pkg: 'TO-92', body: { w: 4.6, h: 3.6 }, pins: [P('s', -2.54, 2, 'S'), P('g', 0, 2, 'G'), P('d', 2.54, 2, 'D')] },
    smd: { pkg: 'SOT-23', body: { w: 2.9, h: 1.3 }, pins: [P('g', -0.95, -1.1, 'G'), P('s', 0.95, -1.1, 'S'), P('d', 0, 1.1, 'D')] },
    mpn: { tht: '2N7000', smd: 'AO3400A' },
    make(ctx, n, p) { return [new D.MOSFET(ctx.name, n.d, n.g, n.s, p.model)]; },
  },

  pfet: {
    name: 'P-channel MOSFET', category: 'active', icon: 'pfet',
    blurb: 'High-side switch. Hangs the load off the positive rail so you can '
         + 'drive a motor from a logic output referenced to ground.',
    params: { model: 'AO3401' },
    choices: { model: ['AO3401', 'BSS84'] },
    smd: { pkg: 'SOT-23', body: { w: 2.9, h: 1.3 }, pins: [P('g', -0.95, -1.1, 'G'), P('s', 0.95, -1.1, 'S'), P('d', 0, 1.1, 'D')] },
    tht: { pkg: 'TO-92', body: { w: 4.6, h: 3.6 }, pins: [P('s', -2.54, 2, 'S'), P('g', 0, 2, 'G'), P('d', 2.54, 2, 'D')] },
    mpn: { smd: 'AO3401A' },
    make(ctx, n, p) { return [new D.MOSFET(ctx.name, n.d, n.g, n.s, p.model)]; },
  },

/* -------------------------------------------------------------- PASSIVES -- */
  resistor: {
    name: 'Resistor', category: 'passive', icon: 'res',
    blurb: 'In an Nv neuron the resistor is half the clock. Pulse width is '
         + 'about 0.69 x R x C, so this is a timing part, not just a limiter.',
    params: { r: 100000 },
    units: { r: 'ohm' },
    tht: { pkg: '1/4 W axial', body: { w: 6.5, h: 2.4 }, pins: [P('a', -5, 0), P('b', 5, 0)] },
    smd: { pkg: '0805', body: { w: 2.0, h: 1.25 }, pins: [P('a', -1.1, 0), P('b', 1.1, 0)] },
    make(ctx, n, p) { return [new D.Resistor(ctx.name, n.a, n.b, p.r)]; },
  },

  cap: {
    name: 'Capacitor', category: 'passive', icon: 'cap2',
    blurb: 'The other half of the Nv clock, and the thing that couples one '
         + 'neuron\'s edge into the next one\'s input.',
    params: { c: 0.22e-6, v0: 0 },
    units: { c: 'F' },
    tht: { pkg: 'ceramic disc', body: { w: 5, h: 3 }, pins: [P('a', -2.54, 2), P('b', 2.54, 2)] },
    smd: { pkg: '0805', body: { w: 2.0, h: 1.25 }, pins: [P('a', -1.1, 0), P('b', 1.1, 0)] },
    make(ctx, n, p) { return [new D.Capacitor(ctx.name, n.a, n.b, p.c, p.v0)]; },
  },

  trimpot: {
    name: 'Trimpot', category: 'passive', icon: 'pot',
    blurb: 'How you actually tune a BEAM robot: turn it until the behaviour '
         + 'looks alive. Sets eye sensitivity, neuron speed, gait symmetry.',
    params: { total: 100000, pos: 0.5 },
    units: { total: 'ohm' },
    tht: { pkg: '3362P', body: { w: 6.6, h: 6.6 }, pins: [P('a', -2.54, 3.3), P('w', 0, 3.3, 'W'), P('b', 2.54, 3.3)] },
    smd: { pkg: '3214W', body: { w: 4.5, h: 3.9 }, pins: [P('a', -2.2, 1.2), P('w', 2.2, 0, 'W'), P('b', -2.2, -1.2)] },
    make(ctx, n, p) { return [new D.Potentiometer(ctx.name, n.a, n.w, n.b, p.total, p.pos)]; },
  },

  led: {
    name: 'LED', category: 'passive', icon: 'led',
    blurb: 'A window into the circuit. Put one on a neuron output and you can '
         + 'watch the nervous net think.',
    params: { model: 'LED_RED' },
    choices: { model: ['LED_RED', 'LED_GRN', 'LED_BLU', 'LED_IR'] },
    tht: { pkg: '3 mm', body: { w: 3, h: 3 }, pins: [P('a', -1.27, 2, 'A'), P('k', 1.27, 2, 'K')] },
    smd: { pkg: '0805', body: { w: 2.0, h: 1.25 }, pins: [P('a', -1.1, 0, 'A'), P('k', 1.1, 0, 'K')] },
    make(ctx, n, p) { return [new D.Diode(ctx.name, n.a, n.k, p.model)]; },
  },

/* ---------------------------------------------------------------- SENSES -- */
  photocell: {
    name: 'CdS photocell', category: 'sensor', icon: 'eye',
    blurb: 'The classic BEAM eye. Resistance falls as light rises -- no bias, '
         + 'no polarity, works at any supply voltage. Banned in some places on '
         + 'cadmium grounds, so photodiodes are the modern answer.',
    params: { rLight: 1200, rDark: 900000, gamma: 0.75 },
    units: { rLight: 'ohm', rDark: 'ohm' },
    tht: { pkg: 'GL5528', body: { w: 5.1, h: 5.1 }, pins: [P('a', -2.54, 3, 'A'), P('b', 2.54, 3, 'B')] },
    sensor: 'photo',
    subs: ['Photodiode + transistor (RoHS-friendly)', 'Phototransistor', 'Photo-Darlington for dim rooms'],
    make(ctx, n, p) { return [new D.Photoresistor(ctx.name, n.a, n.b, p)]; },
  },

  phototransistor: {
    name: 'Phototransistor', category: 'sensor', icon: 'eye2',
    blurb: 'A photodiode with gain built in. Milliamps in ordinary room light, '
         + 'which is enough to drive a motor transistor straight from the eye.',
    params: { iscale: 1.2e-3, idark: 1e-8 },
    units: { iscale: 'A/sun' },
    tht: { pkg: '3 mm clear', body: { w: 3, h: 3 }, pins: [P('c', -1.27, 2, 'C'), P('e', 1.27, 2, 'E')] },
    smd: { pkg: '0805 side-view', body: { w: 2.0, h: 1.25 }, pins: [P('c', -1.1, 0, 'C'), P('e', 1.1, 0, 'E')] },
    mpn: { tht: 'LTR-4206E / PT331C', smd: 'TEMT6000' },
    sensor: 'photo',
    make(ctx, n, p) { return [new D.Phototransistor(ctx.name, n.c, n.e, p)]; },
  },

  photodiode: {
    name: 'Photodiode', category: 'sensor', icon: 'pd',
    blurb: 'Fast and linear, but microamps -- it wants an amplifier behind it. '
         + 'Use it when you care about the shape of the light, not just how much.',
    params: { iscale: 3e-6, idark: 2e-9 },
    tht: { pkg: 'BPW34', body: { w: 5.4, h: 4.3 }, pins: [P('a', -2.54, 2.5, 'A'), P('k', 2.54, 2.5, 'K')] },
    mpn: { tht: 'BPW34 / SFH 203' },
    sensor: 'photo',
    make(ctx, n, p) { return [new D.Photodiode(ctx.name, n.a, n.k, p)]; },
  },

  whisker: {
    name: 'Whisker', category: 'sensor', icon: 'whisk',
    blurb: 'A length of guitar string through a loop of wire. Touch closes the '
         + 'contact. Tilden used these because they weigh nothing and never '
         + 'need calibrating.',
    params: { length: 0.03 },
    units: { length: 'm' },
    tht: { pkg: 'wire + loop', body: { w: 3, h: 3 }, pins: [P('a', -1.5, 2, 'A'), P('b', 1.5, 2, 'B')] },
    sensor: 'touch',
    make(ctx, n, p) { return [new D.Switch(ctx.name, n.a, n.b, false, 0.05, 1e9)]; },
  },

  tactile: {
    name: 'Tactile switch', category: 'sensor', icon: 'sw',
    blurb: 'A bumper you can push. Also handy as a manual reset while you are '
         + 'debugging a nervous net.',
    params: {},
    tht: { pkg: '6 mm', body: { w: 6, h: 6 }, pins: [P('a', -3, 2.5, 'A'), P('b', 3, 2.5, 'B')] },
    smd: { pkg: 'SKQG', body: { w: 3.9, h: 2.9 }, pins: [P('a', -2, 0, 'A'), P('b', 2, 0, 'B')] },
    sensor: 'touch',
    make(ctx, n) { return [new D.Switch(ctx.name, n.a, n.b, false, 0.05, 1e9)]; },
  },

/* ---------------------------------------------------------------- OUTPUT -- */
  motor: {
    name: 'DC motor', category: 'output', icon: 'motor',
    blurb: 'Where the energy finally goes. The numbers below are what decide '
         + 'whether your solar engine twitches or lurches: winding resistance '
         + 'sets the peak current, Ke sets the speed, inertia sets how much of '
         + 'the capacitor actually becomes movement.',
    variants: {
      'Pager motor (vibe)':    { rm: 9,   ke: 0.0019, kt: 0.0019, j: 1.1e-8, gear: 1,  tc: 1.2e-6, bv: 1.2e-7 },
      'Solarbotics GM2 (224:1)':{ rm: 7.5, ke: 0.0021, kt: 0.0021, j: 2.2e-8, gear: 224, tc: 4e-6, bv: 1.9e-7 },
      'Solarbotics GM10 (1900:1)':{ rm: 7.5, ke: 0.0021, kt: 0.0021, j: 2.2e-8, gear: 1900, tc: 6e-6, bv: 2.2e-7 },
      'N20 gearmotor (100:1)': { rm: 12,  ke: 0.0030, kt: 0.0030, j: 1.8e-8, gear: 100, tc: 3e-6, bv: 1.6e-7 },
      'Mabuchi FF-030':        { rm: 5.6, ke: 0.0016, kt: 0.0016, j: 3.0e-8, gear: 1,  tc: 2e-6, bv: 1.0e-7 },
    },
    params: { variant: 'Pager motor (vibe)' },
    tht: { pkg: 'flying leads', body: { w: 10, h: 6 }, pins: [P('p', -4, 3, '+'), P('n', 4, 3, '-')] },
    make(ctx, n, p) {
      const v = PARTS.motor.variants[p.variant] || {};
      return [new D.Motor(ctx.name, n.p, n.n, v)];
    },
  },

  piezo: {
    name: 'Piezo element', category: 'output', icon: 'piezo',
    blurb: 'Electrically just a capacitor; acoustically, your robot\'s voice. '
         + 'Tilden called the class audiophiles.',
    params: { c: 15e-9 },
    tht: { pkg: '20 mm disc', body: { w: 20, h: 20 }, pins: [P('a', -4, 9, 'A'), P('b', 4, 9, 'B')] },
    make(ctx, n, p) { return [new D.Capacitor(ctx.name, n.a, n.b, p.c, 0)]; },
  },

/* ------------------------------------------------------------ MECHANICS -- */
  wheel: {
    name: 'Wheel', category: 'mech', icon: 'wheel',
    blurb: 'Bolt it to a motor and the torque becomes travel. Two wheels and '
         + 'no steering is all a photovore needs.',
    params: { radius: 0.012, lx: 0.004, ly: 0.024, angle: 0 },
    units: { radius: 'm', lx: 'm', ly: 'm', angle: 'rad' },
    mechanical: true,
    tht: { pkg: 'n/a', body: { w: 24, h: 24 }, pins: [P('shaft', 0, 0, 'shaft')] },
    makeMech(ctx, p, motorDev) { return new MECH.Wheel(Object.assign({}, p, { motor: motorDev })); },
  },

  caster: {
    name: 'Caster / skid', category: 'mech', icon: 'caster',
    blurb: 'The third point of contact. A bead, a paperclip, a ball bearing -- '
         + 'anything that slides and does not steer.',
    params: { mu: 0.06, lx: -0.026, ly: 0 },
    mechanical: true,
    tht: { pkg: 'n/a', body: { w: 6, h: 6 }, pins: [] },
    makeMech(ctx, p) { return new MECH.Caster(Object.assign({}, p)); },
  },

  eccentric: {
    name: 'Eccentric weight', category: 'mech', icon: 'ecc',
    blurb: 'An off-centre lump on the shaft. Spin it and the whole body walks: '
         + 'this is the entire drivetrain of a vibrobot or a symet.',
    params: { eccMass: 0.0008, eccRadius: 0.0015, axis: 'horizontal', lx: 0, ly: 0 },
    units: { eccMass: 'kg', eccRadius: 'm' },
    choices: { axis: ['horizontal', 'vertical'] },
    mechanical: true,
    tht: { pkg: 'n/a', body: { w: 8, h: 8 }, pins: [P('shaft', 0, 0, 'shaft')] },
    makeMech(ctx, p, motorDev) { return new MECH.Vibromotor(Object.assign({}, p, { motor: motorDev })); },
  },

  leg: {
    name: 'Leg', category: 'mech', icon: 'leg',
    blurb: 'A crank and a foot. Down for half the turn, pushing; up for the '
         + 'other half, returning. Gait comes from the nervous net, not from here.',
    params: { stroke: 0.016, thrustAngle: 0, downFrom: 0, downTo: Math.PI, grip: 2.2, lx: 0, ly: 0.02 },
    mechanical: true,
    tht: { pkg: 'n/a', body: { w: 6, h: 18 }, pins: [P('shaft', 0, -8, 'shaft')] },
    makeMech(ctx, p, motorDev) { return new MECH.Leg(Object.assign({}, p, { motor: motorDev })); },
  },

  eye_mount: {
    name: 'Eye mount', category: 'mech', icon: 'eyem',
    blurb: 'Where an eye points, and how wide it looks. Toe them outward and '
         + 'the robot sweeps for light; toe them in and it locks onto a target.',
    params: { lx: 0.030, ly: 0.014, facing: 0.55, accept: 1.0, gain: 1 },
    units: { facing: 'rad', accept: 'rad' },
    mechanical: true,
    tht: { pkg: 'n/a', body: { w: 5, h: 5 }, pins: [P('eye', 0, 0, 'eye')] },
    makeMech(ctx, p, dev) { return new MECH.PhotoSensor(Object.assign({}, p, { device: dev })); },
  },

  whisker_mount: {
    name: 'Whisker mount', category: 'mech', icon: 'wm',
    blurb: 'Where a feeler sticks out, and how far.',
    params: { lx: 0.03, ly: 0, angle: 0, length: 0.035 },
    mechanical: true,
    tht: { pkg: 'n/a', body: { w: 4, h: 4 }, pins: [P('w', 0, 0, 'w')] },
    makeMech(ctx, p, dev) { return new MECH.Whisker(Object.assign({}, p, { device: dev })); },
  },
};

/** Resolve a part's package geometry, falling back when a part only exists in
 *  one form (a 37 mm solar panel has no SOT-23 version). */
export function geometry(partId, pkgPref = 'tht') {
  const part = PARTS[partId];
  if (!part) return null;
  const g = part[pkgPref] || part.tht || part.smd;
  return Object.assign({ which: part[pkgPref] ? pkgPref : (part.tht ? 'tht' : 'smd') }, g);
}

export function partList(category = null) {
  return Object.entries(PARTS)
    .filter(([, p]) => !category || p.category === category)
    .map(([id, p]) => ({ id, ...p }));
}

export function defaultParams(partId) {
  const p = PARTS[partId];
  return p ? JSON.parse(JSON.stringify(p.params || {})) : {};
}

/* A zero-component marker: wherever this is soldered, that net is ground. */
PARTS.gnd = {
  name: 'Ground', category: 'power', icon: 'gnd',
  blurb: 'Not a component -- a declaration. Every voltage in the circuit is '
       + 'measured from here, and the simulator needs to know which net it is.',
  params: {},
  tht: { pkg: 'n/a', body: { w: 5, h: 4 }, pins: [P('g', 0, -2, 'GND')] },
  marker: 'gnd',
};
