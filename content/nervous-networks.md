---
title: Nervous networks — bicores, microcores and gaits
slug: nervous-networks
kicker: Circuits
order: 3
tags: [nervous networks, theory, measured]
blurb: Close a ring of Nv neurons and a pulse starts chasing itself forever. Tap the ring and you have a gait generator with no clock, no code and no idea what it is doing.
---

A single [Nv neuron](../nv-neuron/index.html) fires once and goes quiet. Wire the
output of one into the input of the next and close the loop, and something more
interesting happens: the pulse never runs out of places to go.

## The bicore

Two neurons, each driving the other, is the smallest nervous network with a
behaviour of its own. Neither can rest while the other is active, so the pair
oscillates indefinitely, each half of the cycle lasting roughly its own
`0.69 RC`.

<figure>
<svg viewBox="0 0 520 210" role="img" aria-label="Two inverters wired in a ring, each output coupled through a capacitor to the other's input, with a resistor from each input to ground." style="width:100%;height:auto">
  <style>
    .w{stroke:var(--copper-br);stroke-width:2;fill:none;stroke-linecap:round}
    .c{stroke:var(--solder);stroke-width:2;fill:none}
    .t{fill:var(--text-dim);font:12px var(--f-mono)}
  </style>
  <polygon points="150,30 150,78 198,54" class="c"/><circle cx="204" cy="54" r="5" class="c"/>
  <text class="t" x="160" y="22">A</text>
  <polygon points="370,132 370,180 322,156" class="c"/><circle cx="316" cy="156" r="5" class="c"/>
  <text class="t" x="340" y="200">B</text>
  <!-- A out to B in -->
  <line class="w" x1="209" y1="54" x2="300" y2="54"/>
  <line class="w" x1="300" y1="54" x2="300" y2="120"/>
  <line class="c" x1="288" y1="120" x2="312" y2="120"/><line class="c" x1="288" y1="130" x2="312" y2="130"/>
  <text class="t" x="318" y="129">C</text>
  <line class="w" x1="300" y1="130" x2="300" y2="156"/>
  <line class="w" x1="300" y1="156" x2="322" y2="156"/>
  <circle cx="300" cy="156" r="4" fill="var(--phosphor)"/>
  <line class="w" x1="300" y1="156" x2="256" y2="156"/>
  <rect x="232" y="144" width="24" height="24" class="c"/><text class="t" x="228" y="188">R</text>
  <line class="w" x1="232" y1="156" x2="214" y2="156"/>
  <line class="c" x1="214" y1="148" x2="214" y2="164"/>
  <!-- B out to A in -->
  <line class="w" x1="311" y1="156" x2="311" y2="156"/>
  <line class="w" x1="370" y1="156" x2="420" y2="156"/>
  <line class="w" x1="420" y1="156" x2="420" y2="54"/>
  <line class="w" x1="420" y1="54" x2="120" y2="54"/>
  <line class="c" x1="108" y1="42" x2="108" y2="66"/><line class="c" x1="120" y1="42" x2="120" y2="66"/>
  <text class="t" x="96" y="86">C</text>
  <line class="w" x1="108" y1="54" x2="60" y2="54"/>
  <circle cx="150" cy="54" r="4" fill="var(--amber)"/>
  <line class="w" x1="150" y1="54" x2="150" y2="54"/>
</svg>
<figcaption>A bicore. Each neuron's output is the other's input, so the pair can never settle.</figcaption>
</figure>

A bicore is already a usable robot brain. Drive one motor from each output and
you have a two-legged walker whose gait is the oscillation. Make the two timing
capacitors unequal and the two halves of the stride stop matching — which is
precisely how you steer a nervous-net walker. You give it a limp on purpose.

## The microcore

Extend the ring to three or more neurons and you get Tilden's **microcore**. A
single pulse travels around the loop, each neuron holding it for its own
`0.69 RC` before handing it on. With *N* neurons the loop time is roughly

> **T ≈ N · 0.69 · R · C**

For three neurons at 1 MΩ and 0.22 µF that predicts about 2.2 Hz. The simulator
measures **2.5 Hz** — close, with the difference coming from the clamp diodes
and the finite edge rate, both of which shorten each hand-off slightly.

Watch it on the scope in the [Studio](../../studio/index.html) and the structure
is unmistakable: three traces, each low in strict rotation, never two at once.
That rotation is the gait. A walker tapped off a microcore lifts its legs in
sequence because the pulse is physically travelling around a ring of
capacitors, and for no other reason.

## Why this is not just a ring oscillator

It is tempting to dismiss a microcore as an odd-stage ring oscillator. The
difference is what you can do to it from outside.

Each neuron's input is a summing node. Inject current into it — from a
photocell, a whisker switch, a bias resistor — and you change how long that
neuron holds the pulse, *this time round only*. The ring keeps running; it just
runs lopsided while the stimulus lasts. So a sensor does not interrupt the
behaviour and hand control to something else. It **deforms** the behaviour,
continuously and reversibly, and the deformation is the response.

That is the actual content of the phrase "nervous network", and it is why the
community distinguished the Nv (the timing/"nervous" unit) from the **Nu** unit,
which was developed to give a neuron a second, differently-weighted input so
that stimuli could be mixed more deliberately. The Nu designs in particular were
worked out in public by hobbyists — Wilf Rigter's circuit pages are the ones
most often cited — and the originals are among the pages the
[Archive](../../archive/index.html) is recovering.

## Making it drive something

A 74HC-family output can source a few milliamps, which is enough for an LED and
nothing like enough for a motor. Three ways out, all used historically:

1. **74AC240.** Its outputs are rated for ±24 mA and will shift a pager motor
   directly. This is why the 240 turns up in so many BEAM schematics.
2. **A transistor per output.** One NPN low-side switch per neuron. Cheap,
   robust, and costs you a diode drop.
3. **A MOSFET per output.** Modern and better: an AO3400 in SOT-23 has about
   30 mΩ of on-resistance and needs no gate current at all, which matters when
   your entire energy budget is a capacitor.

The [Bicore walker preset](../../studio/index.html) uses option 3, and the
[Build sheet](../../studio/index.html) will give you the part numbers.

## Tuning one

There is no calibration procedure. You turn a trimpot until it looks right. That
sounds unserious until you have done it, at which point you discover it is a
genuine search in a two or three dimensional space with a very clear objective
function — *does it look alive* — that your eyes evaluate faster than any
instrument. The Studio's corner analysis exists to answer the follow-up
question: having found a setting you like, will it survive the component
tolerances of the parts that actually arrive in the post?
