---
title: Solar engines
slug: solar-engines
kicker: Circuits
order: 4
tags: [power, measured, solar]
blurb: A solar cell that cannot turn a motor, a capacitor that can, and a two-transistor latch that decides when. The solver agrees with the folklore, and puts a number on what the latch costs.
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

The FLED hangs from the base of a 2N3906, and the 2N3906 and a 2N3904 are wired
as a latch. Wilf Rigter's explanation, [preserved in the BEAM
wiki](../../archive/view.html?u=http%3A%2F%2Fwww.beam-wiki.org%2Fwiki%2FFLED-based_Solar_Engine),
is still the best one. When the FLED flashes, current flows through it and the
2N3906's base, so the 2N3906 turns on and feeds the 2N3904's base. The 2N3904
pulls the motor and the 2.2k resistor down to ground, which "places a voltage
across the 2.2K resistor which provides more base current for the PNP … That is
called positive feedback or latching of the circuit because both the PNP and NPN
transistors remain on untill the main capacitor is discharged". From then on the
FLED's winking no longer matters. It costs one LED, it tells you visually when
it fired, and it is the circuit most people's first BEAM robot used.

Its weakness is that the threshold is the FLED's, not yours — about 2.4 V in the
wiki's figures, 2.3 V in the Studio — and in dim light the FLED itself can be too
much. Ben Hitchcock described the "FLED lock-up problem" on the list in 2000
([archived](../../archive/view.html?u=http%3A%2F%2Fbeamlinks.solarbotics.net%2Falt-beam2%2F08929.html)):
the FLED "pulls just a bit too much current for the solar cell to replenish, but
just not enough current to turn the transistors on", so the engine sits just
short of firing.

## The voltage-trigger engine

The grown-up version replaces the FLED with a **voltage detector**: a three-pin
IC that watches its own supply and flips its output when the supply crosses a
set threshold. The community standard was the Panasonic **MN1381**, and the part
number became the name of the circuit — people still say "a 1381 solar engine"
the way they say "a 555 timer". The suffix letter, its "rank", set the trip
voltage. The [BEAM Reference Library's parts
page](../../archive/view.html?u=http%3A%2F%2Flibrary.solarbotics.net%2Fpieces%2Fparts_elect_ic.html),
by Eric Seale and Wilf Rigter, lists the 1381C at 2.0 V, the E at 2.2 V, the G at
2.4 V, the J at 2.7 V and the L at 3.0 V, and adds that each part trips anywhere
from its listed value to 0.2 V above it (0.3 V from the J up). So "a 1381C will
trigger between 2.0 and 2.2V", and Solarbotics' [Miller engine
instructions](../../archive/view.html?u=http%3A%2F%2Fbeamlinks.solarbotics.net%2Falt-beam2%2F08362.html)
call it a 2.2 V trigger. The Studio uses the listed values.

<figure>
<svg viewBox="0 0 560 236" role="img" aria-label="Solar cell and storage capacitor across the rail. A three pin voltage detector drives the base of NPN transistor Q1. The motor runs from the positive rail to Q1's collector, with a flyback diode across it. R1 runs from Q1's collector to the base of PNP transistor Q2, whose emitter is on the positive rail and whose collector feeds Q1's base: the latch." style="width:100%;height:auto">
  <style>
    .w{stroke:var(--copper-br);stroke-width:2;fill:none;stroke-linecap:round}
    .c{stroke:var(--solder);stroke-width:2;fill:none}
    .a{fill:var(--solder)}
    .j{fill:var(--copper-br)}
    .t{fill:var(--text-dim);font:11px var(--f-mono)}
    .r{fill:var(--copper-br);font:11px var(--f-ui);letter-spacing:.08em}
  </style>
  <!-- rails -->
  <line class="w" x1="43" y1="20" x2="520" y2="20"/>
  <text class="r" x="226" y="14">V+ rail</text>
  <line class="w" x1="43" y1="214" x2="470" y2="214"/>
  <text class="r" x="226" y="230">ground</text>
  <!-- solar cell -->
  <rect x="16" y="44" width="54" height="46" class="c" fill="rgba(90,179,224,.10)"/>
  <text class="t" x="16" y="106">solar</text>
  <line class="w" x1="43" y1="44" x2="43" y2="20"/>
  <line class="w" x1="43" y1="90" x2="43" y2="214"/>
  <!-- storage capacitor -->
  <line class="w" x1="110" y1="20" x2="110" y2="96"/>
  <line class="c" x1="92" y1="96" x2="128" y2="96"/><line class="c" x1="92" y1="108" x2="128" y2="108"/>
  <line class="w" x1="110" y1="108" x2="110" y2="214"/>
  <text class="t" x="132" y="106">C</text>
  <!-- detector -->
  <rect x="160" y="100" width="60" height="44" class="c"/>
  <text class="t" x="174" y="126">1381</text>
  <line class="w" x1="190" y1="100" x2="190" y2="20"/>
  <line class="w" x1="190" y1="144" x2="190" y2="214"/>
  <line class="w" x1="220" y1="122" x2="306" y2="122"/>
  <circle class="j" cx="306" cy="122" r="3"/>
  <!-- Q2, PNP: emitter to the rail, collector to Q1's base -->
  <line class="c" x1="330" y1="44" x2="330" y2="84"/>
  <line class="w" x1="306" y1="38" x2="330" y2="54"/>
  <polygon class="a" points="324,50 316.2,49 320.2,43.2"/>
  <line class="w" x1="306" y1="38" x2="306" y2="20"/>
  <line class="w" x1="330" y1="74" x2="306" y2="90"/>
  <line class="w" x1="306" y1="90" x2="306" y2="160"/>
  <text class="t" x="338" y="100">Q2</text>
  <!-- R1, from Q2's base to the motor's low side -->
  <line class="w" x1="330" y1="64" x2="356" y2="64"/>
  <rect x="356" y="56" width="36" height="16" class="c"/>
  <text class="t" x="356" y="50">R1 2.2k</text>
  <line class="w" x1="392" y1="64" x2="430" y2="64"/>
  <line class="w" x1="430" y1="64" x2="430" y2="112"/>
  <line class="w" x1="430" y1="112" x2="470" y2="112"/>
  <!-- motor -->
  <line class="w" x1="470" y1="20" x2="470" y2="46"/>
  <circle cx="470" cy="62" r="16" class="c"/>
  <text class="t" x="466" y="67">M</text>
  <line class="w" x1="470" y1="78" x2="470" y2="112"/>
  <circle class="j" cx="470" cy="112" r="3"/>
  <!-- flyback diode across the motor, cathode to the rail -->
  <line class="w" x1="520" y1="20" x2="520" y2="52"/>
  <line class="c" x1="512" y1="52" x2="528" y2="52"/>
  <polygon points="512,68 528,68 520,52" class="c"/>
  <line class="w" x1="520" y1="68" x2="520" y2="112"/>
  <line class="w" x1="520" y1="112" x2="470" y2="112"/>
  <text class="t" x="532" y="64">D</text>
  <!-- Q1, NPN: collector to the motor, emitter to ground -->
  <line class="c" x1="448" y1="140" x2="448" y2="180"/>
  <line class="w" x1="448" y1="150" x2="470" y2="134"/>
  <line class="w" x1="470" y1="134" x2="470" y2="112"/>
  <line class="w" x1="448" y1="170" x2="470" y2="186"/>
  <polygon class="a" points="466,183 458.2,181.7 462.4,176.1"/>
  <line class="w" x1="470" y1="186" x2="470" y2="214"/>
  <line class="w" x1="306" y1="160" x2="448" y2="160"/>
  <text class="t" x="414" y="200">Q1</text>
</svg>
<figcaption>The 1381 solar engine as the BEAM Reference Library drew it. The detector turns Q1 on; Q1 pulls the motor's low side down, which turns Q2 on through R1; Q2 then holds Q1 on. The flyback diode across the motor is not optional — see below.</figcaption>
</figure>

The detector does not run the motor; it only starts the latch. Eric Seale's page
in the [BEAM Reference
Library](../../archive/view.html?u=http%3A%2F%2Flibrary.solarbotics.net%2Fcircuits%2Fse_t1_1381.html)
says that once the 2N3906 conducts to the 2N3904's base "the 1381 is essentially
out of the circuit", and describes the circuit as raising the 1381's hysteresis
from 0.2–0.3 V to 2–4.6 V. The motor runs until the capacitor is nearly empty.

## What the solver measures

Build it in the [Studio](../../studio/index.html) and put the rail on the
scope. With a 1381J, a 4700 µF store, a Solarbotics GM2 gearmotor and an
SCC3733 panel in full sun, the solver agrees with the folklore:

| | value |
|---|---|
| Dumps in 20 s | 36 |
| Fires at | 2.70 V |
| Lets go at | 0.93 V |
| Each dump lasts | 158 ms |
| Recharge | 0.38 s |
| Peak motor current | 293 mA |

The motor stays on until the capacitor is below a volt; the detector's own
hysteresis never comes into it. The FLED engine behaves the same way: in the
same sun, with the same motor, it fires at about 2.3 V and lets go at about
0.85 V.

> **Correction, 7 December 2026.** Earlier versions of this page said the 1381
> engine let go after only 90 mV and buzzed at 35 Hz, and presented that as a
> correction of the folklore. The mistake was the Studio's: its model of the
> circuit had left the latch out. With the latch in, the circuit does what its
> builders said it did.

## Where the charge goes

The latch has a cost, and Wilf Rigter's explanation already contains it. The
2.2k resistor "sets the base current for the PNP to about 1 mA, which is
amplified by the beta (current gain) of the PNP by 50-100. That 50 mA of current
flows into the base of the NPN and is amplified by about 10 to drive the motor.
As long as the motor draws no more than 500 mA this circuit will work fine. If
the motor current is much less, then increase the resistor value
correspondingly."

That last sentence matters more than it looks, because base current comes out
of the same capacitor as motor current. The solver uses the 2N3904 and 2N3906
as their maker's SPICE models describe them. It finds that the 2.2k pushes
nearly 80 mA into the 2N3904's base at the start of a dump, enough for a 500 mA
motor, while the GM2 never draws 300 mA:

| R1 | Peak 2N3904 base current | Share of each dump through the motor | Lets go at | Output shaft in 20 s |
|---|---|---|---|---|
| 2.2k, as published | 78 mA | 77% | 0.93 V | 2.16 turns |
| 10k | 32 mA | 93% | 1.13 V | 2.66 turns |
| 10k, plus 2.2k from the detector to the 2N3904's base | 25 mA | 90% | 0.90 V | 2.73 turns |
| 22k, plus 2.2k from the detector | 14 mA | 95% | 0.94 V | 2.87 turns |

With the published 2.2k, almost a quarter of every dump goes through the
2N3904's base instead of the motor. Scaling R1 to the motor, as Wilf advised,
turns the same sunlight into a quarter to a third more shaft rotation. The extra
resistor in the last two rows is a modern addition. With only R1 raised, the
detector's output pulls the 2N3904's base down once the detector resets, and the
weaker latch lets go at 1.1 V instead of 0.9 V. The FLED engine has the same
latch and pays the same way: 15% of each dump goes into the 2N3904's base with
the 2.2k, 6% with a 10k.

Eric Seale's 1381 page gave the same advice and named its price: a larger
resistor for "longer running time (generally more-efficient), but lower starting
torque". With the GM2 the price is small — at 22k the solver's peak motor
current falls only from 293 mA to 289 mA — but a motor that needs a harder kick
to start will feel it sooner.

The 2.2k is the safe value: it will latch almost any motor a solar engine is
likely to meet. With a small one it is also an expensive value.

These figures come from
[`tools/measure_se.mjs`](https://github.com/ATinyGreenCell/perchance-to-beam/blob/main/tools/measure_se.mjs)
in this site's repository, so anyone can check them and run them again.

## The flyback diode

When the latch lets go, the current in the motor's winding has nowhere to go but
up through the 2N3904's collector. Take the diode out of the Studio's 1381
engine and the collector spikes to about 97 V at the end of every dump. The solver's
transistors cannot break down, so that number is notional: a real 2N3904 is
rated for 40 V and avalanches before it gets there, which is how they die. With
the diode in, the collector never rises more than 0.2 V above the rail.

Put a Schottky diode across the motor, cathode to the positive rail. It costs
nine cents and it is the difference between a robot and a pile of dead 2N3904s.

## Modern detectors

The MN1381 is long out of production, but the function is a commodity. Anything
sold as a *voltage detector*, *supervisor* or *reset IC* does the same job. The
two things to check are the output type and the supply current:

- **MCP112** (Microchip) — push-pull, about 1 µA, in TO-92 as well as SOT-23.
  The closest through-hole stand-in for a 1381: in the Studio it drops straight
  into the circuit above. The MCP111 is the open-drain version.
- **TC54VC** (Microchip) — push-pull, about 1 µA, with a wide choice of trip
  voltages; the TC54VN is the open-drain version. Some TO-92 versions are being
  discontinued, so check stock.
- **TPS3839** (TI) — push-pull, about 150 nA, surface mount only.
- **STM1061**, **NCP302/303**, **MAX803/809** — the same function; check the
  output type and the current.

Pick a push-pull output. An open-drain detector needs a pull-up resistor before
it can turn the 2N3904 on, and that resistor draws on the capacitor the whole
time it charges. Avoid the **MCP100** and **MCP101**: they draw about 45 µA,
which in dim light is a large slice of what a small panel makes. Earlier
versions of this page recommended them.

For an engine with no chip at all, Ken Huntington's [MicroPower
SE](../../archive/view.html?u=http%3A%2F%2Flibrary.solarbotics.net%2Fcircuits%2Fse_t1_micropwr.html)
uses an LED and two diodes as its voltage reference, and its builders report
that it runs a pager motor from 10 µA. Its later revision added a 390 Ω
resistor to limit the motor transistor's base current, "which meant that more
current became available for the motor" — the same lesson as R1 above.
