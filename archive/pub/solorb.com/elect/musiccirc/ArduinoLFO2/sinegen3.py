#!/usr/bin/env python
#
# sinegen3:
# August 4, 2009, G. Forrest Cook
# Released under the GPLv3 license.
# Generate and display exponentially weighted sine wave patterns for
# a Vibrato/Tremolo LFO circuit.
#

from pylab import *

v1 = 0.0
v2 = 0.0
v3 = 0.0
count=0

min = 255
max = 0

wavetable = []

#steps = 511
steps = 767
#steps = 3840

# Top Heavy
#for ind in range (128,384):
# Bottom Heavy
for ind in range (0,255):
#for ind in range (steps):
#    v1 = (370 * pow (1.3, (1.0 - cos(2*pi*ind/256.0)))) - 370
#    v1 = (204 * pow (1.5, (1.0 - cos(2*pi*ind/256.0)))) - 204
#    v1 = (135 * pow (1.7, (1.0 - cos(2*pi*ind/256.0)))) - 135
    v1 = (75 * pow (2.1, (1.0 - cos(2*pi*ind/256.0)))) - 75
#    v1 = (40 * exp ((1.0 - cos(2*pi*ind/256.0)))) -40

#    v1 = 127.9 * (1.0 - cos(2*pi*ind/256.0))

#    v1 = 84 * (1.0 - cos(2*pi*ind/256.0))
#    v2 = 43 * (1.0 - cos(2*pi*ind/768.0))

#    v1 = 71.5 * (1.0 - cos(2*pi*ind/256.0))
#    v2 = 39 * (1.0 - cos(2*pi*ind/768.0))
#    v3 = 17 * (1.0 - cos(2*pi*ind/1280.0))

# Top Heavy
#    val = 255 - v1

# Bottom Heavy
    val = v1

# Calculate max and min values.
    if (val > max):
        max = val
    if (val < min):
        min = val

    wavetable.append(val)
    print ("%d," %(val)),
#    print ("[c:%d]" %(count)),
    count = count+1

print ("\n\nMin: %d, Max:%d" %(min, max))
grid(True)
plot (wavetable)
show ()
exit
