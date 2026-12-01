---
title: Solar engines
slug: solar-engines
kicker: Circuits
order: 4
tags: [power, measured, solar]
blurb: A solar cell that cannot turn a motor, a capacitor that can, and a circuit whose only job is to decide when. The measured numbers say something the folklore does not.
---

A small amorphous solar cell in room light produces a few hundred microamps. A
motor wants tens or hundreds of milliamps. The gap is three orders of magnitude,
and no amount of gearing closes it — a motor below its stall threshold does not
turn slowly, it does not turn at all.

The **solar engine** is the answer BEAM settled on. Collect charge into a
capacitor for as long as it takes, then dump the lot into the motor in one go.
The robot's characteristic rhythm — wait, lunge, wait — is not styling. It is
the energy budget made visible.

> Energy stored on a capacitor is `E = ½CV²`. Note the square: the voltage you
> charge to matters far more than the capacitance. Doubling C doubles the stored
> energy; doubling the trip voltage quadruples it.

## Type 1: the flashing LED engine

The cheapest working solar engine uses a **flashing LED** as the decision-maker.
A FLED is an ordinary LED with a tiny oscillator chip in the package. Below its
start-up voltage — around 2 V — it is close to an open circuit. Above it, the
oscillator runs and the LED winks.

That wink is the trigger. The capacitor charges; when it passes the FLED's
start-up voltage the chip fires; the resulting current pulse turns on a
transistor pair which dumps the capacitor into the motor. It costs one LED, it
tells you visually when it fired, and it is the circuit most people's first
BEAM robot used.

Its weakness is that the threshold is the FLED's, not yours. You get roughly 2 V
whether you wanted it or not, and the firing rate is partly set by the FLED's own
oscillator rather than by the state of charge.

## The voltage-trigger engine

The grown-up version replaces the FLED with a **voltage detector**: a three-pin
IC that watches its own supply and flips its output when the supply crosses a
set threshold. The community standard was the Panasonic **MN1381**, and the part
number became the name of the circuit — people still say "a 1381 solar engine"
the way they say "a 555 timer".

<figure>
<svg viewBox="0 0 560 200" role="img" aria-label="Solar cell charging a capacitor, a three pin voltage detector sensing the rail, driving an NPN which drives a PNP which dumps the capacitor into a motor, with a flyback diode." style="width:100%;height:auto">
  <style>
    .w{stroke:var(--copper-br);stroke-width:2;fill:none;stroke-linecap:round}
    .c{stroke:var(--solder);stroke-width:2;fill:none}
    .t{fill:var(--text-dim);font:11px var(--f-mono)}
    .r{fill:var(--copper-br);font:11px var(--f-ui);letter-spacing:.08em}
  </style>
  <rect x="16" y="30" width="54" height="46" class="c" fill="rgba(90,179,224,.10)"/>
  <text class="t" x="16" y="94">solar</text>
  <line class="w" x1="43" y1="30" x2="43" y2="16"/><line class="w" x1="43" y1="16" x2="520" y2="16"/>
  <text class="r" x="300" y="12">V+ rail</text>
  <line class="w" x1="43" y1="76" x2="43" y2="170"/>
  <line class="w" x1="43" y1="170" x2="470" y2="170"/>
  <text class="r" x="300" y="186">ground</text>
  <!-- cap -->
  <line class="w" x1="110" y1="16" x2="110" y2="76"/>
  <line class="c" x1="92" y1="76" x2="128" y2="76"/><line class="c" x1="92" y1="88" x2="128" y2="88"/>
  <line class="w" x1="110" y1="88" x2="110" y2="170"/>
  <text class="t" x="132" y="86">C</text>
  <!-- detector -->
  <rect x="170" y="46" width="56" height="42" class="c"/>
  <text class="t" x="176" y="72">1381</text>
  <line class="w" x1="198" y1="46" x2="198" y2="16"/>
  <line class="w" x1="198" y1="88" x2="198" y2="170"/>
  <line class="w" x1="226" y1="67" x2="270" y2="67"/>
  <rect x="270" y="59" width="26" height="16" class="c"/>
  <line class="w" x1="296" y1="67" x2="330" y2="67"/>
  <!-- NPN -->
  <line class="c" x1="330" y1="46" x2="330" y2="88"/>
  <line class="w" x1="330" y1="56" x2="352" y2="40"/>
  <line class="w" x1="330" y1="78" x2="352" y2="96"/>
  <text class="t" x="326" y="110">Q1</text>
  <line class="w" x1="352" y1="96" x2="352" y2="170"/>
  <line class="w" x1="352" y1="40" x2="400" y2="40"/>
  <!-- PNP -->
  <line class="c" x1="420" y1="20" x2="420" y2="62"/>
  <line class="w" x1="400" y1="40" x2="420" y2="40"/>
  <line class="w" x1="420" y1="30" x2="444" y2="16"/>
  <line class="w" x1="420" y1="52" x2="444" y2="68"/>
  <text class="t" x="414" y="84">Q2</text>
  <!-- motor -->
  <circle cx="470" cy="108" r="20" class="c"/>
  <text class="t" x="462" y="113">M</text>
  <line class="w" x1="444" y1="68" x2="470" y2="68"/><line class="w" x1="470" y1="68" x2="470" y2="88"/>
  <line class="w" x1="470" y1="128" x2="470" y2="170"/>
  <!-- flyback -->
  <line class="w" x1="520" y1="16" x2="520" y2="88"/>
  <polygon points="512,104 528,104 520,88" class="c"/>
  <line class="c" x1="512" y1="104" x2="528" y2="104"/>
  <line class="w" x1="520" y1="104" x2="520" y2="170"/>
  <line class="w" x1="470" y1="170" x2="520" y2="170"/>
  <text class="t" x="530" y="64">D</text>
</svg>
<figcaption>The canonical voltage-trigger solar engine. The flyback diode across the motor is not optional — see below.</figcaption>
</figure>

## What the folklore says, and what the solver measures

The usual description is that the detector fires and the capacitor dumps. Build
it in the [Studio](../../studio/index.html), put the rail on the scope, and the
honest picture is different.

With a 4700 µF store, a 22 mA panel and a detector with the datasheet's ~90 mV
of hysteresis, the measurement is:

| | value |
|---|---|
| Fires in 20 s | 685 |
| Rail swing per dump | 2.49 V → 2.36 V |
| Energy delivered per dump | **1.5 mJ** |
| Motor current while firing | 308 mA |
| Time spent firing | 1.3 ms |
| Time spent recharging | 27 ms |

The dump does not end because the capacitor is empty. It ends because the motor
loads the rail down past the detector's hysteresis window and the detector
resets. The engine **buzzes at 35 Hz** rather than lurching.

Adding mechanical load does not fix it — the Solaroller, the Symet and the bare
bench circuit all measure within a few percent of each other, because the limit
is electrical, not mechanical. What *does* fix it is widening the hysteresis:

| Hysteresis | Dumps in 20 s | Rail falls to | Energy per dump |
|---|---|---|---|
| 0.09 V (datasheet) | 685 | 2.36 V | 1.5 mJ |
| 0.3 V | 263 | 2.17 V | 3.6 mJ |
| 0.8 V | 98 | 1.69 V | 7.9 mJ |
| 1.2 V | 58 | 1.40 V | 10.0 mJ |

And here is the part worth sitting with: **total shaft rotation over those 20
seconds is the same in every row.** The panel collects what it collects. All the
hysteresis changes is the size of the parcels it gets delivered in. Whether your
robot hums or lurches is a decision about packet size, not about power.

This is why the historical designs all add something — a latch around the
transistor pair, a smaller store, a detector chosen for wide hysteresis. The
specific period schematics are among the pages the
[Archive](../../archive/index.html) is recovering; where this site states a
circuit's behaviour it is because the solver was asked, and where it states
history it will say so.

## The flyback diode

In the measurements above, the rail peaks at 3.86 V on a circuit whose trip
point is 2.5 V. That is the motor's inductance dumping its stored energy back
into the rail when the transistor turns off — a real effect, and on a real bench
it is what punches holes in transistors.

Put a Schottky diode across the motor, cathode to the positive rail. It costs
nine cents and it is the difference between a robot and a pile of dead 2N3906s.

## Modern detectors

The MN1381 is long out of production, but the function is a commodity. Anything
sold as a *voltage detector*, *supervisor* or *reset IC* does the same job:

- **TPS3839** — about 150 nA quiescent. The best modern choice by a distance;
  on a solar engine the detector's own standby current is competing with your
  panel, and 150 nA against 22 mA is free.
- **TC54VN** series (Microchip) — open drain, wide range of trip voltages.
- **MCP100 / MCP101** — through-hole TO-92, the easiest drop-in if you want to
  keep the original build style.
- **STM1061**, **NCP302/303**, **MAX803/809** — all equivalent in function.

All of these are selectable in the Studio, and swapping one in changes the
measured behaviour in exactly the way you would expect.
