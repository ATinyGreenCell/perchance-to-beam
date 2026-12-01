---
title: Building BEAM with parts you can still buy
slug: modern-parts
kicker: Practice
order: 6
tags: [parts, practice, smd]
blurb: The MN1381 is gone, cadmium photocells are restricted, and a transistor that was state of the art in 1995 is now worse than a SOT-23 you can buy for pennies. Here is the substitution table.
---

Most BEAM schematics on the web are twenty to thirty years old, and a
disconcerting number of the parts in them are obsolete, restricted, or simply
worse than what is available now. None of that is a problem — every function is
still a commodity — but you need the translation table.

This is also where the modern case for BEAM gets interesting. A 1990s Nv neuron
needed a 14-pin DIP. Today one neuron fits in a 2 mm SC-70 package, which means
a nervous network that used to be the size of a matchbox is now the size of a
grain of rice. The circuits did not get better; the packages did.

## Voltage triggers

The **Panasonic MN1381** is the part the classic solar engine is named after and
it has not been made for years. Replace it with any three-pin voltage detector:

| Instead of | Use | Why |
|---|---|---|
| MN1381 | **TPS3839** | ~150 nA quiescent. On a solar engine the detector competes with your panel for current, and this one essentially does not. |
| MN1381 | **TC54VN** series | Open drain, wide choice of trip voltages, cheap. |
| MN1381 (through-hole) | **MCP100 / MCP101** | TO-92, drops straight into a 1990s build. |
| MN1381 | **STM1061**, **NCP302/303**, **MAX803/809** | All the same function. |

Check whether the output is push-pull or open drain before you wire it — an
open-drain part needs a pull-up resistor, and leaving it out is the single most
common reason a rebuilt solar engine does nothing.

## Transistors

The **2N3904** and **2N3906** still exist and are still perfectly good. Their
surface-mount equivalents are **MMBT3904** and **MMBT3906** in SOT-23, same die,
a tenth of the board area.

Where you should genuinely upgrade is the output stage. A bipolar transistor
needs base current — on a robot whose entire energy budget is a charged
capacitor, that is energy you are throwing away. A modern logic-level MOSFET
needs none:

| Job | 1995 | Now |
|---|---|---|
| Low-side motor switch | 2N3904 | **AO3400** (SOT-23, ~30 mΩ on) |
| High-side switch | 2N3906 | **AO3401** (the P-channel complement) |
| General-purpose N-FET | 2N7000 | **BSS138** (SOT-23, logic level) |

The AO3400 will dump a capacitor into a motor harder than any TO-92 bipolar,
and it does it on a gate charge of a few nanocoulombs.

## Inverters and neurons

| Instead of | Use | Notes |
|---|---|---|
| 74AC240 | **74AC240** — still made | Strong outputs; drives small motors directly. Still the right answer if you want the neuron and the muscle in one package. |
| CD4069UB | **CD4069UB** — still made | The unbuffered transfer curve gives the softest, most analogue-feeling neuron. |
| 74HC14 | **74HC14** or **74LVC1G14** | The single-gate version is one Schmitt inverter in SC-70: **one neuron per 2 mm package**. |

That last row is the one worth dwelling on. A microcore that needed a DIP-14 and
a hand-wired ring in 1998 is now five SC-70 parts you could lose in the carpet.

## Eyes

**CdS photocells** (the little orange serpentine discs) are the classic BEAM
eye: no bias, no polarity, works at any supply voltage. They also contain
cadmium and are restricted under RoHS in the EU and UK, so new designs usually
avoid them. They remain available for hobby use in many places, but if you want
to make something you can sell or ship, use:

- **Phototransistor** (LTR-4206, PT331C): milliamps in ordinary room light,
  enough to drive a motor transistor straight from the eye. The closest
  behavioural substitute.
- **Photodiode** (BPW34, SFH 203): fast and linear, but microamps — it wants an
  amplifier behind it.
- **TEMT6000** or similar ambient-light parts in 0805: tiny, and already biased.

Sizing the load resistor is the real work either way, and it is why every
photovore schematic has a trimpot: the load has to put the transistor at its
knee *in the light level the robot will actually live in*. Too small and the
robot is blind; too large and both eyes saturate and it drives straight. The
[Studio](../../studio/index.html) makes this easy to feel — change the resistor
and watch the creature stop steering.

## Solar cells

Small amorphous panels of the kind Solarbotics sold are still made and still the
right thing for the aesthetic. Monocrystalline cells of the same area give you
more current at a lower voltage, which may or may not suit your trigger — match
the panel's open-circuit voltage to the trigger, not to the motor.

## Storage

Aluminium electrolytics are cheap and leaky; tantalums are small and
unforgiving about reverse voltage; **supercapacitors** (0.1–1 F) are the modern
option and move the whole behaviour onto a timescale of minutes. A supercap
solar engine is a very different creature — it sits still for a long time and
then does something substantial — and it is a corner of the design space the
1990s hardware could not reach.

## Soldering it

Freeform, as always: no board, legs bent to meet, solder where they touch. A
quarter-watt resistor leg will span about 15 mm unsupported before it wants
help. Surface-mount parts are not an obstacle to this style — an SOT-23 will sit
quite happily on the ends of two bent resistor legs, and because it is tiny it
disappears into the sculpture rather than dominating it.

Tin the iron, bend the legs to shape *before* soldering so nothing is under
tension, and keep the joints small and shiny. The
[Build sheet](../../studio/index.html) for any circuit in the Studio gives you
the order to do it in.
