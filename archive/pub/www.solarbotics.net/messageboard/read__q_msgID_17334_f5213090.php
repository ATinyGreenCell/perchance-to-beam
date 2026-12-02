<html>
<head>
<title>message reader</title>
</head>
<body>

<center>
<table border=1 cellspacing=1 cellpadding=1 bgcolor=#669999 bordercolorlight=#669999 bordercolordark=#669999>
<td>
<table border=0 cellspacing=0 cellpadding=1 width=600 bgcolor=#99CCCC bordercolorlight=#99CCCC bordercolordark=#99CCCC>
<tr><td width=120>From:</td><td>Dave Hrynkiw</td></tr>
<tr><td>Subject:</td><td>Re: [beam] alt-beam closed?</td></tr>
<tr><td>Date:</td><td>Wed, 05 Sep 2001 10:44:27 -0600</td></tr>
<tr><td>Previous message:</td><td><a href="read.php?msgID=17333" style="text-decoration:none;color:blue;">Re: [beam] Multi-bicores question...</a> - Dave Hrynkiw</td></tr>
<tr><td>Next message:</td><td><a href="read.php?msgID=17335" style="text-decoration:none;color:blue;">[beam] Re: Multi-bicores question...</a> - Ivan Ivanov</td></tr>
<tr><td bgcolor=#CCCCCC colspan=2>
<font color=#CCCCCC>.<br></font>
At 09:41 AM 9/5/2001, pprovost@&#8230; wrote:<br>
>Hello all,<br>
><br>
>In researching springless leg centering using a servo's built-in<br>
>pots, I found a link to this post:<br>
><br>
>http://groups.yahoo.com/group/alt-beam/message/6432<br>
<br>
<br>
From: Wilf Rigter <Wilf.Rigter@&#8230;><br>
Date: Wed Oct 6, 1999 2:08 pm<br>
Subject: [alt-beam] uCrawler V1.0<br>
<br>
Sometimes you got to take one step back before leaping ahead as illustrated<br>
in the attached article:<br>
<br>
enjoy<br>
<br>
wilf<br>
<br>
MICRO CRAWLER V1.0 - A ONE MOTOR/TWO LEGGED WALKER<br>
04/10/99 - WILF RIGTER<br>
<br>
Hello and welcome to another BEAM article. This time I present a new<br>
generation walker and a new feedback method. The Micro Crawler is really a<br>
devolutionary step in walker design, in fact it is less of an insect and<br>
more like a tidal pool creature crawling in the mud from whence it came<br>
(more on that later). However it is also a drastic overall design<br>
simplification and has some interesting emergent behaviour and as such is<br>
perhaps worthy of consideration as a separate BEAM species. Besides,<br>
uCrawler also includes a new leg centering method which I call the BEAM<br>
feedback servo which has potential applications in higher order walkers.<br>
<br>
The inspiration for this design came from the realization that rear legs of<br>
a multi motor walker are often slaved and synchronized to the front legs and<br>
in a sense are "idler" legs. The other example that turned on the lightbulb<br>
was the simplicity of the single motor symet and in nature the lungfish or<br>
mud hoppers provide an example.<br>
<br>
The  uCrawler V1.0 is phototropic and will nicely crawl towards and follow a<br>
bright light source. The other feature of the V1.0 is it's preference for<br>
somewhat rough surfaces ie the sofa cushions and short fiber Persian carpet.<br>
Future work will attempt to optimize the "feet" to make the crawler<br>
compatible with smooth surfaces and additional work is required to add<br>
reverse motion. As variations on the theme, ideas for sand  and amphibian<br>
crawlers are also roiling on  the event horizon.<br>
<br>
THE uCRAWLER BODY<br>
<br>
The uCrawler v1.0 body is little more than a head and a tail consisting of<br>
three parts:<br>
<br>
1) A modified hobby servo with a pair of legs (or flippers) at the front of<br>
the walker.<br>
2) A long sloping PCB "tail" attached to the servo, containing photosensors,<br>
the Servo Core, and the battery pack.<br>
3) An idler wheel attached near the end of the tail supporting the battery.<br>
<br>
The side and front view drawings illustrate the overall body layout.<br>
<br>
  <<uCrawlerside.gif>>  <<uCrawlerfront.gif>><br>
<br>
THE IDLER WHEEL<br>
<br>
The idler wheel turns the uCrawler into a bit of a hybrid using the best of<br>
wheeled and legged creature worlds. Unlike most wheeled bot idler the<br>
ucrawler wheel does not swivel and remains always fixed in-line with the<br>
body.<br>
<br>
The idler wheel serves two functions: it supports much of the weight and<br>
acts like a resistance to the reaction of the leg motion which causes cute<br>
but otherwise useless tail wagging behaviour. In a sense it is also like a<br>
stabilizing fin or a tail rotor of a helicopter. The resistance to sideways<br>
tail motion is the reason for not allowing the wheel to swivel.<br>
<br>
In the prototype I used a soft rubber capstan idler wheel and bracket from a<br>
walkman tape recorder bolted to the bottom at the end of the 6" tail.<br>
<br>
THE STANDARD HOBBY SERVO<br>
<br>
Many readers are already familiar with the hobby servo but I will include a<br>
short description of it's design and operation. The unmodified servo<br>
consists of a boxlike housing with two mounting ears, an output shaft and 3<br>
pigtail wires for power and control signals. After removing four screws,<br>
inside the housing we find a small PCB with the control decoder and driver<br>
electronics, a small permanent magnet motor with a gear box and a feedback<br>
potentiometer connected to the output shaft. The output shaft has a<br>
mechanical stop attached which prevents the shaft from rotating more than<br>
about 180 degrees. The servo is therefore designed for partially rotating<br>
the output shaft like a bicycle steering wheel or as a powered joint for<br>
robot arms or legs.<br>
<br>
The hobby servo uses 0V and +3-6V power connected to the black and red wires<br>
respectively and the electronic driver is controlled with pulse width<br>
modulated (PWM) control signals on the white wire. (Important note: servo<br>
wire color codes vary and using the wrong hookup can destroy the servo!<br>
Always check for the correct color code for your servo) The PWM signals are<br>
narrow positive pulses which are 1.5ms in width with a maximum deviation of<br>
+/-0.25ms. This corresponds to the output shaft center position and up to<br>
+/- 90 degree clock wise (CW) and  counter clockwise (CCW) rotation.  The<br>
repetition rate of the PWM signals is usually between 20-100 pulses per<br>
second. for smooth servo control When the pulses cease the servo remains in<br>
the last position.<br>
<br>
THE MODIFIED HOBBY SERVO<br>
<br>
While it is possible to generate the required pulses using beam circuits, as<br>
reported in a previous article, most beamers just rip the electronic guts<br>
out of the servo and often remove the mechanical stops as well. Other<br>
roboticists just remove the stops and sometimes the feedback pot in order to<br>
convert the servo to a bi-directional continuous rotating gear motor for<br>
driving wheels etc. with speed and direction controlled by PWM pulses from a<br>
micro controller chip.<br>
<br>
When servos are used for BEAM bicore or microcore walker applications, the<br>
perpetual problem of centering the legs rears it's ugly head. Springs and<br>
gravity are alright but by modifying the servo we have also removed the<br>
excellent position feedback circuit which would be perfect for centering or<br>
steering legs in a BEAM walker if it weren't for the need of generating the<br>
precise control pulses.<br>
<br>
SERVOS FOR BEAM WALKERS<br>
<br>
Unlike most other servo applications, walkers require servos which<br>
constantly "reciprocate" back and forth. Beam walkers use micro core or<br>
bicore oscillators to apply a constantly reversing voltage across the motor<br>
winding. The signals are applied without output shaft feedback and instead<br>
gravity or springs are used to load (slow) the servo at the end of travel<br>
like soft mechanical stops and  to coarsely center the legs. While it would<br>
be possible to use BEAM circuits to generate the 1.5 ms pulses +/-0.25 ms,<br>
it would require a fair bit of additional circuitry to what is supposedly<br>
the simplest possible design. The uCrawler design gets around the problem by<br>
dumping the PWM control circuit and putting a very simple BEAM like<br>
oscillator in the position feedback loop. Before discussing the electronics<br>
let's first look at the required servo mods.<br>
<br>
HACKING SERVOS  - BEAM SERVO STYLE<br>
<br>
The uCrawler modifies the Servo by removing the electronics PCB and by<br>
connecting 2 wires to the motor terminals and 3 wires to the servo pot for a<br>
total of 5 wires, to connect to the external control circuit. The uCrawler<br>
circuit is so simple that a standard size version could be easily mounted<br>
inside a standard servo housing and future revisions will do just that. When<br>
using the smaller "micro" servo housing, used in the prototype, SMT<br>
components would be required for an internal control board.<br>
<br>
Since the servo pot is connected to the output shaft, the moving "wiper"<br>
contact changes the ratio of resistance for the upper and lower terminals.<br>
If the outside terminals of the pot are connected to +V and 0V, then the<br>
voltage on the wiper contact is proportional to the rotation of the output<br>
shaft and the legs connected to the servo.<br>
<br>
"Great!", you say, "let's connect the pot to the bicore to center the legs!"<br>
"Hmmm, sorry, but the resistance is only 5K and incompatible with the bicore<br>
circuit" says I (and others before me)<br>
<br>
So what is needed is a little adaptive circuit design which turns out to<br>
utterly simple.<br>
<br>
THE SIMPLEST BEAM SERVO<br>
<br>
There is a very simple circuit which is basically a HC14 Schmidt trigger<br>
circuit which uses the servo motor and potentiometer for feedback to create<br>
the oscillation and side to side rotation. This circuit's operation is very<br>
simple and easy to explain. The circuit shown in the EARLY SERVO1 drawing.<br>
<br>
  <<earlyservo1.gif>><br>
Let's assume that the output shaft and pot are rotating CW and that the<br>
wiper voltage is becoming more positive. When the wiper voltage crosses the<br>
positive threshold of the Schmidt at about 2/3 Vcc,  the circuit output<br>
switches and the motor reverses. Now the motor has to rotate CCW until the<br>
wiper voltage drops to 1/3 Vcc at which point the Schmidt trigger changes<br>
state once again and the motor rotates CW. This continues indefinitely with<br>
the legs moving back and forth, precisely limited to maximum CW and CCW<br>
positions. While this provides 100% position feedback, it is single minded<br>
in it's operation.<br>
<br>
ADDING SOME MORE FEEDBACK<br>
<br>
This simple HC14 circuit can be slightly modified to add features such as<br>
fine tuning the centering of the legs or to add phototropic behaviour. This<br>
is done by adding a summing network to combine the output of several<br>
feedback sources. The summing resistors should be large resistances in<br>
comparison to the feedback source resistance for signal isolation.<br>
EARLY SERVO2 shows a second centering pot and a summing resistor to fine<br>
tune the center of rotation. Since the 10M summing resistor is 10x larger<br>
than the summing resistor of the servo pot, the effect of adjusting the<br>
centering pot is about +/- 10% of the total rotation around the center<br>
point. In addition, a pair of Light Dependent Resistors (LDR) act as a<br>
voltage divider, the output of which is summed via a 10M resistor with the<br>
output of the servo feedback pot and the centering pot. Again the effect is<br>
approximately +/-10% of the total rotation around the center point. So the<br>
effect of an imbalance of the LDR network (unequal light) turns the center<br>
of leg rotation towards the light source, which makes the bot photoropic.<br>
Reverse the connections of +V and 0V to the LDRs and the bot becomes<br>
photophobic.<br>
  <<earlyservo2.gif>><br>
<br>
SIX SERVOS IN ONE CHIP<br>
<br>
Now the remarkable fact is that the BEAM feedback servo uses only 1/6 of a<br>
74HC14 IC and some resistors to provide the logic: 6 servos in one chip is<br>
well within the normal parameters of BEAM simplicity.<br>
<br>
But there is a caveat: If a leg is trapped and is prevented from reaching<br>
the end point of CW or CCW rotation the circuit will simply sit there,<br>
stalled and possibly overheating, until there is divine intervention from<br>
it's creator to free the legs and allow normal operation to continue.<br>
By comparison a Bicore walker would continue to oscillate and move and use<br>
this motor load "feedback" to shift the center of rotation providing a<br>
better chance of freeing the trapped leg. The Bicore walker doesn't really<br>
know and is not so single minded about where it is "supposed" to go. While<br>
adding a cap and one more feedback resistor can provide the desirable<br>
continuous oscillation in case of a stall, an alternative solution which<br>
also provides the motor drivers was used for the final uCrawler V1.0<br>
circuit.<br>
<br>
THE V1.0 BEAM SERVO<br>
<br>
Now let's look at the uCrawler circuit design. Like a standard Bicore it<br>
uses a 74HC240 (or better yet, a 74AC240) but the oscillator is more like a<br>
monocore circuit. The bottom line is that it uses 2 inverters for the<br>
oscillator and summing network and the 6 remaining inverters for motor<br>
drivers. The design also solves the "stalled leg" problem and of course<br>
requires no springs!<br>
With reasonably well matched LDRs I found that it was not necessary to add<br>
the "centering" pot in the final design since the center error was very<br>
small and not cumulative as it would be in a conventional Bicore design.<br>
  <<uCrawlerschem.gif>><br>
A TAIL OF A PCB<br>
<br>
The PCB shown in the top layout drawing is a proposed layout: the prototype<br>
uses a 3"x4" solderless proto board and 3V battery pack taped to a plastic<br>
strut. Without the extra weight of the protoboard and the 4.5V batteries I<br>
expect a pretty lively. There is enough detail in the layout drawing that<br>
would allow an ambitious BEAMER to make his own PCB. In the prototype and<br>
PCB the LDR pair should be facing forwards and bend towards the front of the<br>
crawler one LDR on each side of the servo housing. The fixed resistors can<br>
be replaced with pots and you will have a lot of fun like I did to determine<br>
useful combinations of resistor values. The fixed values shown are a the<br>
best combination of resistors to date.  Like any good fish story , I can<br>
imagine an aquatic version of the crawler with flippers swimming (or more<br>
accurately paddling) around the pool with a long tail and fin replacing the<br>
idler wheel. Alternately drive the tail with the servo and use pectoral fins<br>
for stabilization. Afraid of water? Perhaps let your imagination fly and<br>
fancy dress the uCrawler in feathers (no tar please) or with modified feet<br>
perhaps sand's your game.  A final comment on the prototype: the legs are<br>
bent at 90 degrees apart and each is about 2" long. The tip (1/4") of each<br>
leg is also bent back so that it slides forward with little resistance but<br>
when pushing back, the tips digs in for good "purchase" (look it up in the<br>
dictionary heheh!) The speed of the prototype is about 1-2" per second<br>
depending on the surface.<br>
<br>
  <<uCrawlerlayout.gif>><br>
<br>
IT'S A WRAP<br>
<br>
Well we've come full circle and back to the beginning of the tale of the<br>
simplest of all beam walkers. I will continue crawler development especially<br>
searching for a reversing uCrawler, so any suggestions along those lines<br>
will be appreciated.<br>
<br>
<br>
enjoy<br>
<br>
           Wilf Rigter    mailto:wilf.rigter@&#8230;<br>
<br>
<sorry, attachment links didn't seem to follow><br>
Attachment<br>
uCrawlerside.gif<br>
Type: image/gif<br>
Size: 3k Download<br>
<br>
Attachment<br>
uCrawlerfront.gif<br>
Type: image/gif<br>
Size: 2k Download<br>
<br>
Attachment<br>
earlyservo1.gif<br>
Type: image/gif<br>
Size: 2k Download<br>
<br>
Attachment<br>
earlyservo2.gif<br>
Type: image/gif<br>
Size: 3k Download<br>
<br>
Attachment<br>
uCrawlerschem.gif<br>
Type: image/gif<br>
Size: 5k Download<br>
<br>
Attachment<br>
uCrawlerlayout.gif<br>
Type: image/gif<br>
Size: 7k Download<br>
<br>
<br>
<br>
---------------------------------------------------------------<br>
"Um, no - that's H,R,Y,N,K,I,W. No, not K,I,U,U, K,I,_W_.  Yes,<br>
that's right. Yes, I know it looks like "HOCKYRINK." Yup, only<br>
            2 vowels. Pronounciation? _SMITH_".<br>
                 http://www.solarbotics.com <br>
<br>
<br>
------------------------ Yahoo! Groups Sponsor ---------------------~--><br>
FREE COLLEGE MONEY<br>
CLICK HERE to search<br>
600,000 scholarships!<br>
http://us.click.yahoo.com/47cccB/4m7CAA/ySSFAA/7brrlB/TM<br>
---------------------------------------------------------------------~-><br>
<br>
To unsubscribe from this group, send an email to:<br>
beam-unsubscribe@egroups.com<br>
<br>
 <br>
<br>
Your use of Yahoo! Groups is subject to http://docs.yahoo.com/info/terms/ <br>
<br>
<br>
<br>
<br>
</td></tr>
</table>
</td>
</table>
</center>
</body>
</html>

<!-- Perchance To BEAM, 2026-12-02: in this copy each email address is shortened to the name before the @. Otherwise it is the page exactly as the Wayback Machine captured it. -->
