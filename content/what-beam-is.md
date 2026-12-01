---
title: What BEAM actually is
slug: what-beam-is
kicker: Foundations
order: 1
tags: [theory, history]
blurb: An argument disguised as a hobby — that behaviour is cheap if you build the body right, and ruinously expensive if you insist on computing it.
---

BEAM stands for **Biology, Electronics, Aesthetics, Mechanics**. The acronym is
Mark W. Tilden's, and like most good acronyms it was chosen to make a point
rather than to describe a category.

The point is this. If you want a machine that walks, the obvious approach is to
measure where the legs are, work out where they should go, and command them
there. That is a control problem, and control problems want processors, sensors,
and code. Tilden's counter-proposal, worked out at Los Alamos National
Laboratory in the early 1990s, was that a walking machine does not need to know
it is walking. Give it a handful of analogue oscillators that naturally fall
into a repeating pattern, couple that pattern loosely to legs that are the right
shape, and let the floor supply the rest of the computation. What comes out the
far end looks alive, runs on a solar cell, and contains nothing you would call a
program.

## The three claims

Stripped of enthusiasm, BEAM makes three technical claims.

**Behaviour can be a property of a circuit, not of a program.** A ring of
coupled analogue neurons has a dynamical state — which neuron is firing, and how
the pulse is travelling round the loop. That state is not a variable anywhere. It
is a voltage on a capacitor, and the thing that advances it is time.

**The body is part of the controller.** A leg with the right mass and the right
pivot converts a crude alternating signal into a gait, because the mechanics
filter it. Get the mechanics wrong and no amount of signal processing rescues
you; get them right and almost any periodic signal will do. This is now
respectable under the name *morphological computation*; in 1992 it was heresy
with a soldering iron.

**Power is the real constraint, and it should be visible.** A BEAM robot
typically runs from a solar cell that cannot drive its motor. So it does not try.
It fills a capacitor over seconds or minutes and spends it in a few
milliseconds. The behaviour you see — wait, lunge, wait — is not a design
choice layered on top. It is what the energy budget looks like from outside.

## Why the aesthetics are in the acronym

The **A** is the part people assume is decorative, and it is the part Tilden was
most serious about. The argument is that elegance is diagnostic: a BEAM circuit
that is beautiful is usually beautiful because it is minimal, and it is minimal
because the designer found the actual structure of the problem instead of
bolting parts onto a misunderstanding. A solar engine with fourteen components
where five would do is not merely inelegant — it is evidence that someone has
not finished thinking.

It also shows in the construction. BEAM robots are built freeform: no circuit
board, component legs bent to meet each other and soldered where they touch, the
wiring doubling as the chassis. The result looks like an insect because it is
built the way an insect is built, with structure and function in the same
material. The [Studio](../../studio/index.html) builds circuits the same way,
for the same reason.

## What it is not

It is not a claim that processors are bad. Tilden's own later work — he went on
to design the WowWee Robosapien, which sold in the millions — happily used
microcontrollers. It is a claim about where the cheap behaviour is, and the
honest version of the argument is narrow: *for locomotion and phototaxis in
small autonomous machines, analogue nervous networks are competitive with
computation, far cheaper in power, and much harder to kill.*

It is also not a finished research programme. BEAM peaked as a hobby around
2000–2006, scattered across personal websites, and then the hosting lapsed and
the knowledge went with it. Most of what was worked out was never written up
anywhere citable. That is the reason for the [Archive](../../archive/index.html).

## Where to go next

If you want the mechanism, start with [the Nv neuron](../nv-neuron/index.html) —
one resistor, one capacitor, one inverter, and the entire basis of BEAM
behaviour. If you want to see it move, open the
[Studio](../../studio/index.html) and press Life.
