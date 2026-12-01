---
title: The Nv neuron
slug: nv-neuron
kicker: Circuits
order: 2
tags: [nervous networks, theory, measured]
blurb: One resistor, one capacitor, one inverter. It does not compute — it waits. Everything BEAM does is built from the waiting.
---

The **Nv neuron** — "Nervous" neuron — is the unit cell of BEAM. It is three
components, and if you have ever built an RC-coupled inverter you have built one
without knowing what it was for.

<figure>
<svg viewBox="0 0 520 190" role="img" aria-label="Schematic of an Nv neuron: a capacitor from the previous stage's output to the inverter input, a resistor from that input to ground, and an inverter driving the next stage." style="width:100%;height:auto">
  <style>
    .w{stroke:var(--copper-br);stroke-width:2;fill:none;stroke-linecap:round}
    .c{stroke:var(--solder);stroke-width:2;fill:none}
    .t{fill:var(--text-dim);font:12px var(--f-mono);}
    .tl{fill:var(--copper-br);font:11px var(--f-ui);letter-spacing:.08em}
  </style>
  <!-- input from previous stage -->
  <line class="w" x1="12" y1="70" x2="90" y2="70"/>
  <text class="tl" x="12" y="58">FROM PREVIOUS</text>
  <!-- capacitor -->
  <line class="c" x1="90" y1="48" x2="90" y2="92"/>
  <line class="c" x1="104" y1="48" x2="104" y2="92"/>
  <text class="t" x="82" y="112">C</text>
  <line class="w" x1="104" y1="70" x2="210" y2="70"/>
  <!-- node dot -->
  <circle cx="170" cy="70" r="4" fill="var(--phosphor)"/>
  <text class="t" x="152" y="56">in</text>
  <!-- resistor to ground -->
  <line class="w" x1="170" y1="70" x2="170" y2="104"/>
  <rect x="158" y="104" width="24" height="40" class="c"/>
  <text class="t" x="190" y="128">R</text>
  <line class="w" x1="170" y1="144" x2="170" y2="162"/>
  <line class="c" x1="152" y1="162" x2="188" y2="162"/>
  <line class="c" x1="158" y1="168" x2="182" y2="168"/>
  <line class="c" x1="164" y1="174" x2="176" y2="174"/>
  <!-- inverter -->
  <polygon points="210,44 210,96 266,70" class="c"/>
  <circle cx="272" cy="70" r="6" class="c"/>
  <text class="t" x="224" y="116">inverter</text>
  <!-- output -->
  <line class="w" x1="278" y1="70" x2="400" y2="70"/>
  <circle cx="340" cy="70" r="4" fill="var(--amber)"/>
  <text class="t" x="322" y="56">out</text>
  <text class="tl" x="330" y="104">TO NEXT</text>
</svg>
<figcaption>One Nv neuron. The capacitor couples the previous stage's edge in; the resistor bleeds it away; the inverter decides when enough has bled.</figcaption>
</figure>

## How it works

The inverter's input is high impedance, so the only things that move it are the
capacitor and the resistor. At rest the resistor has pulled the input to ground,
so the output sits high.

Now the previous stage's output swings up. The capacitor cannot change its
voltage instantly, so that entire step appears at the inverter's input, which is
yanked *above* the supply rail. The inverter sees a hard logic high and its
output slams low.

Nothing is holding the input there. The charge leaks away through the resistor,
exponentially, and when the input falls back through the inverter's switching
threshold the output flips high again. The neuron has emitted one pulse, of a
width set by the resistor and the capacitor, and gone back to sleep.

That is the whole thing. **An Nv neuron is a one-shot.** Its only state is the
charge on a capacitor, and its only parameter is how long that charge takes to
drain.

## The pulse width

Treat the inverter's threshold as a fraction *k* of the supply. The input starts
at the full supply and decays as `V(t) = Vdd · exp(−t/RC)`, so the output stays
flipped until

> **t = R · C · ln(1/k)**

For a textbook CMOS inverter switching at mid-rail, `k = 0.5`, and the pulse
width is `RC · ln 2` ≈ **0.69 RC**.

This site's simulator is a full transient circuit solver, not a formula, so the
figure can be checked rather than asserted. With R = 1 MΩ and C = 0.22 µF the
analytic answer is 0.1525 s; the solver measures **0.1526 s**. Scaling holds
too: multiply C by 4.7 and the measured width multiplies by 4.70; multiply R by
2.2 and it multiplies by 2.20.

| R | C | measured pulse |
|---|---|---|
| 1 MΩ | 0.1 µF | 70.6 ms |
| 1 MΩ | 0.47 µF | 331.6 ms |
| 2.2 MΩ | 0.1 µF | 155.2 ms |

So the "programming" of a BEAM robot is a resistor value. That is not a joke —
it is the entire parameter space of a nervous network, and tuning one is done
with a trimpot and your eyes.

## The detail everyone skips

Go back to the moment the capacitor drives the input above the rail. Real CMOS
inputs have protection diodes to both supply rails, and they conduct. The input
does not actually reach `Vdd + Vdd`; it is clamped roughly a diode drop above
the rail, and the excess charge is dumped into the supply.

This matters. It means the starting point of the exponential is set by the clamp,
not by the previous stage's swing, which is why Nv timing is far more repeatable
than the naive analysis suggests — and also why the same neuron behaves slightly
differently on a 3 V rail than on 5 V. The simulator models those clamp diodes
explicitly, which is why running the
[Nv neuron preset](../../studio/index.html) and watching the input node shows it
going **violet**: the colour this site uses for a node driven below ground, with
its protection diode conducting.

## Buffered, unbuffered, Schmitt

Which inverter you use changes the character of the neuron.

- **74HC04** (buffered) has very high gain, so the transition is abrupt and the
  threshold is close to mid-rail. Crisp, predictable, slightly characterless.
- **CD4069UB** (unbuffered) has a single stage and a much softer transfer curve.
  The neuron's edges are slower, and it behaves more like the analogue device
  Tilden's papers describe.
- **74HC14** (Schmitt) has explicit hysteresis — typically switching up at about
  0.59 Vdd and back down at about 0.41 Vdd. Pulse timing becomes very stable and
  the neuron will tolerate slow, noisy inputs that make a plain inverter chatter.
- **74AC240**, an octal inverting buffer, was the BEAM community's favourite,
  because its outputs can source and sink enough current to drive small motors
  directly — the neuron and the muscle in one package.

All four are selectable in the Studio, and the difference is visible on the
scope.

## One neuron is not interesting

A single Nv emits one pulse and stops. The interesting behaviour appears when you
feed the output of one into the input of the next and close the loop, which is
the subject of [nervous networks](../nervous-networks/index.html).
