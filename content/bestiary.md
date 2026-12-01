---
title: The bestiary
slug: bestiary
kicker: Taxonomy
order: 5
tags: [creatures, taxonomy]
blurb: BEAM classified its robots the way a naturalist would — by what they do and how they move, not by what is inside them. The names stuck.
---

One of the quietly clever things about BEAM was that it named its robots after
behaviours rather than mechanisms. A *photovore* is anything that moves toward
light, whether it does so with two transistors or twenty. The taxonomy is
functional, which means it survives changes in technology — and it reads like a
field guide, which was the point.

What follows is the working vocabulary. The classification is the community's,
developed through the 1990s and consolidated in the reference sites the
[Archive](../../archive/index.html) is recovering; descriptions of behaviour here
are checked against the simulator where a circuit exists for them.

## By how it gets about

**Solaroller.** A solar engine with wheels. The purest BEAM object, and the
subject of the sport: the Solaroller race gave each entrant one square inch of
solar cell and one metre of track, and asked how much of the sun you could turn
into forward motion. That constraint drove a decade of argument about trigger
voltages and gear ratios.

**Symet.** A solar engine on a symmetrical frame — often three or four feet and
a motor with an off-centre weight on the shaft. It cannot steer and has no
sensors, yet it wanders, pauses, and works its way out of corners. The
simulator reproduces this: in the [Symet preset](../../studio/index.html) the
body wanders a few hundred millimetres with nothing resembling a decision
anywhere in it.

**Vibrobot.** The same eccentric-mass trick without the solar engine — battery,
motor, off-centre weight, bristles or springy legs. Worth understanding
properly, because the mechanism is not "it shakes". Over a full rotation the
horizontal force averages to zero. The drift comes from the *vertical*
component: when the weight swings up it unloads the feet, friction falls, and
the body slides; half a turn later it presses down and the body stays put.
Slide one way, stick the other. A vibrating parts feeder works identically, and
the simulator's stick-slip model produces about 23 mm/s from a 9500 rpm pager
motor — the right ballpark for the real thing.

**Walker.** Legs driven from a [nervous network](../nervous-networks/index.html).
Two motors and a bicore gives the simplest useful gait; a microcore with more
neurons gives longer, more elaborate sequences. The gait is the ring's rotation,
not a trajectory anyone planned.

**Turbot.** A body that flips or tumbles rather than walking or rolling, usually
with arms that drive it over. Mechanically the strangest class and the one most
obviously designed for the aesthetics.

**Crawler, climber, swimmer, jumper.** Less common, all variations on the same
principle: find a body shape where a crude periodic signal produces useful
displacement.

## By what it is for

**Photovore.** Seeks light. Two eyes, two motors, wired across so that more
light on the left drives the right motor harder and the creature swings toward
the brighter side. There is no controller — the behaviour is a property of the
wiring, and uncrossing one connection converts a light-seeker into a
light-avoider. The [Photovore preset](../../studio/index.html) starts 71° off
axis and settles pointing at the lamp to within a few thousandths of a radian,
with nothing in it that knows what a lamp is.

**Photopopper.** A photovore running on a solar engine rather than a battery, so
it hunts light in discrete hops. Charmingly difficult to tune, because the thing
it needs to see is also the thing it runs on.

**Head.** A sensor turret that tracks light or motion without a body attached.
Often the most expressive BEAM object, since all the behaviour is visible in one
degree of freedom.

**Audiophile.** Responds to sound. The class name is Tilden's, and the usual
implementation is a piezo element as both microphone and voice.

**Beacon, flasher, thermovore, and the rest.** The taxonomy was always open —
anything with a coherent behaviour got a name ending in *-vore*, *-phile* or
*-bot* and joined the list.

## By nervous system

Cutting the other way, you can classify by what is driving it:

| | |
|---|---|
| **Type 0** | no nervous system at all — a solar engine wired straight to a motor |
| **Nv-based** | one or more [Nv neurons](../nv-neuron/index.html); bicore, microcore and larger rings |
| **Nu-augmented** | neurons with a second weighted input so sensors can be mixed deliberately |
| **Hybrid** | a nervous network for locomotion with a microcontroller supervising |

The hybrid category was contentious at the time and is obviously correct in
retrospect. Tilden himself went on to put a microcontroller in a robot that sold
in the millions.

## Building one

Every class above except the turbot has a worked preset in the
[Studio](../../studio/index.html), simulated from device physics, with a
[Build sheet](../../studio/index.html) that gives the bill of materials, the
solder order and the modern part numbers.
