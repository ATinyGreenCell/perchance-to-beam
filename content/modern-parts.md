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
it has not been made for years. Its suffix letter was its trip voltage — C 2.0 V,
E 2.2 V, G 2.4 V, J 2.7 V, L 3.0 V — though the [BEAM Reference Library's
table](../../archive/view.html?u=http%3A%2F%2Flibrary.solarbotics.net%2Fpieces%2Fparts_elect_ic.html)
adds that each part tripped anywhere from that value to 0.2 V above it (0.3 V from
the J up), so a 1381C fires at 2.0–2.2 V. Choose a replacement by voltage. Any
three-pin voltage detector does the job, but on a solar engine two more numbers
matter: the output type and the supply current.

| Instead of | Use | Why |
|---|---|---|
| MN1381 (through-hole) | **MCP112** | Push-pull, about 1 µA, TO-92. Drops straight into the classic circuit. The MCP111 is the open-drain version. |
| MN1381 | **TC54VC** series | Push-pull, about 1 µA, TO-92 or SOT-23, wide choice of trip voltages. The TC54VN is the open-drain version. |
| MN1381 (SMD) | **TPS3839** | Push-pull, about 150 nA, the lowest of the lot. Surface mount only. |
| MN1381 | **STM1061**, **NCP302/303**, **MAX803/809** | The same function; check the output type and the current. |

Avoid the **MCP100** and **MCP101**. They come in TO-92, but they draw about
45 µA, which in dim light is a large share of what a small panel makes. This page
used to recommend them.

Prefer a push-pull output. An open-drain part needs a pull-up resistor —
leaving it out is the single most common reason a rebuilt solar engine does
nothing — and that resistor bleeds the capacitor the whole time it charges.

## Transistors

The **2N3904** and **2N3906** still exist and are still perfectly good. Their
surface-mount equivalents are **MMBT3904** and **MMBT3906** in SOT-23, same die,
a tenth of the board area. Their leakage is not a problem either: small-signal
silicon leaks nanoamps (the 2N3904 is guaranteed under 50 nA at 30 V), far less
than the trigger or the storage capacitor draws while an engine charges.

Where you should genuinely upgrade is the output stage, for two reasons.

**The 2N3904 is a weak motor switch.** It is a 200 mA part whose gain is only
guaranteed to be 30 at 100 mA. Steven Bolt measured one on the list in 1999
([archived](../../archive/view.html?u=http%3A%2F%2Fbeamlinks.solarbotics.net%2Falt-beam2%2F00484.html)):
0.24 V across it at 100 mA, 1.2 V at 240 mA, and "not really an appropriate
driver in most cases". In through-hole the easy upgrade is the **BC337-40**
(NPN) and **BC327-40** (PNP): 800 mA parts with a gain of 250–630 at 100 mA,
still in production. Ben Hitchcock was driving motors with BC337s and BC327s in
1999
([archived](../../archive/view.html?u=http%3A%2F%2Fbeamlinks.solarbotics.net%2Falt-beam2%2F01102.html)).
The Zetex **ZTX618** that some BEAM pages suggest saturates better still, but it
and its E-Line relatives went to last-time-buy in October 2026.

**Base current is energy.** In the classic solar-engine latch the base current is
set by a resistor, not by the transistor, and with a small motor it can take
almost a quarter of every dump — see [Solar engines](../solar-engines/index.html#where-the-charge-goes).
A logic-level MOSFET's gate draws nothing once it has switched. The catch is the
threshold: through-hole MOSFETs such as the 2N7000 and BS170 are not specified to
turn fully on at 2–3 V. The SOT-23 parts are:

| Job | 1995 | Now |
|---|---|---|
| Low-side motor switch | 2N3904 | **AO3400** (SOT-23, ~30 mΩ on) |
| High-side switch | 2N3906 | **AO3401** (the P-channel complement) |
| General-purpose N-FET | 2N7000 | **BSS138** (SOT-23, logic level) |

The AO3400 will dump a capacitor into a motor harder than any TO-92 bipolar,
and it does it on a gate charge of a few nanocoulombs.

For the sensing transistors in a discrete trigger, where the currents are
microamps, use the high-gain grades: **BC549C** or **BC550C** (NPN) and
**BC559C** or **BC560C** (PNP), with gains of 420–800. Hitchcock used BC549Cs and
BC559Cs as voltage sensors, and Steven Bolt built Ken Huntington's MicroPower
solar engine with them. Mind the pinout: the BC parts are C-B-E and the 2N3904
and 2N3906 are E-B-C, so a straight swap puts the collector where the emitter
was.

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

Aluminium electrolytics are cheap and leaky. A general-purpose one is only
guaranteed to leak less than 0.01 × C × V microamps — about 300 µA for a 4700 µF,
6.3 V part — and although real ones do far better once formed and run well below
their rating, the store is often the biggest drain on an engine while it
charges. Buy one rated well above your trip voltage, or a low-leakage series.
Tantalums are small and unforgiving about reverse voltage; **supercapacitors** (0.1–1 F) are the modern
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
