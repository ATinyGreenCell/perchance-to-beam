<html>
<head>
<title>message reader</title>
</head>
<body>

<center>
<table border=1 cellspacing=1 cellpadding=1 bgcolor=#669999 bordercolorlight=#669999 bordercolordark=#669999>
<td>
<table border=0 cellspacing=0 cellpadding=1 width=600 bgcolor=#99CCCC bordercolorlight=#99CCCC bordercolordark=#99CCCC>
<tr><td width=120>From:</td><td>Wilf Rigter <wilf.rigter@p...></td></tr>
<tr><td>Subject:</td><td>RE: [beam] mibicorev5 - take 2</td></tr>
<tr><td>Date:</td><td>Mon Aug 20, 2001  3:19am</td></tr>
<tr><td>Previous message:</td><td><a href="read.php?msgID=16772" style="text-decoration:none;color:blue;">Re: [beam] Re: walker and a (probably stupid) schematic question</a> - Jeff Steele &lt;jbsandcs@y...&gt;</td></tr>
<tr><td>Next message:</td><td><a href="read.php?msgID=16774" style="text-decoration:none;color:blue;">This looks familiar</a> - S. G. &lt;sgarvin@a...&gt;</td></tr>
<tr><td bgcolor=#CCCCCC colspan=2>
<font color=#CCCCCC>.<br></font>
Oops, had a long day and missed a  few details on the (proposed) v6<br>
revision.<br>
<br>
The enables of the right hand 2a/2b motor drivers are connected to the<br>
reverse delay circuit and not also to ground which I inadvertently added.<br>
You must use an additional 2b inverter to generate the complementary reverse<br>
enable for 3b to avoid motor driver conflict. That would occur because the<br>
logic threshold for the 3b enable input is different from the Schmitt<br>
trigger input and which will generate a nasty phase delay between the true<br>
and complementary reverse control signals. <br>
<br>
wilf<br>
<br>
-----Original Message-----<br>
From: Wilf Rigter<br>
To: 'dkbovaird@a... '; 'beam@yahoogroups.com '<br>
Sent: 8/19/01 7:59 PM<br>
Subject: RE: [beam] mibicorev5 - take 2<br>
<br>
<br>
The idea of walkers using adaptive gait has been discussed numerous<br>
times<br>
but although the Lobster design was purported to have this capability<br>
there<br>
have been none since. So when discussing the power requirements for the<br>
Incredible walking machine and other SEless solarized walkers (eg Ian<br>
Berstein) the power requirements for the diffent gaits was discussed and<br>
the<br>
oportunity was there to open the subject of multiple gait circuits.<br>
<br>
Anyway that was the beginning of the idea and since then others have<br>
contributed including Dave with his unique mibicore design and his work<br>
on<br>
synchronizing gait mode transition with the walk cycle.<br>
<br>
So to keep the ideas flowing I did a little surgery on that circuit as<br>
shown<br>
in the attached to bring the parts count down and to illustrate a simple<br>
sync circuit. The 2b non-inverting buffer which functions as the<br>
synchronizing element is used as a latch. On every rising edge of the<br>
slave<br>
bicore (complementary) output, a 10 us pulse is applied to the tristate<br>
enable which unlatches the current state of the 2b buffer and transfers<br>
the<br>
output of the gait detect/delay circuit to the latch.  <br>
The output of the latch controls the 1a buffer tristate enable which<br>
when<br>
low enable the microcore mode and when high enables the bicore mode.<br>
There<br>
are a number of 10K resistors AND'd with tristate buffer outputs which<br>
combined act as a multiplexer to switch the signal paths for the two<br>
modes<br>
of pattern generation. <br>
<br>
Afaik all of this will work but the allocation of buffers has not been<br>
not<br>
optimized. <br>
Btw the unused 2b buffers can be used for motor drivers since the 10us<br>
tri<br>
state will have no effect on that but be careful when using these fo any<br>
other switching applications.<br>
<br>
regards<br>
<br>
wilf  <br>
<br>
<br>
That circuit    <br>
<br>
-----Original Message-----<br>
From: dkbovaird@a...<br>
To: beam@yahoogroups.com<br>
Sent: 8/19/01 1:35 PM<br>
Subject: Re: [beam] mibicorev5 - take 2<br>
<br>
Hi Steve, <br>
<br>
My understanding was that there were at least two purposes for switching<br>
the <br>
gait mode. One was, to go to a lower power drain mode (microcore) when<br>
the <br>
charge on the cap was getting very low, and the second was to go into a <br>
different mode when the bot got stuck (which could cause power drain) or<br>
<br>
encountered terrain which might warrant going into a different gait. <br>
<br>
So the gait switch that's part of Wilf's voltage monitor circuit, I<br>
thought, <br>
could be mounted down low on the leg (for example), as a sensor, rather<br>
than <br>
just mounted up in the brain area as a user option type switch. <br>
<br>
was my interpretation. <br>
<br>
There's always variations on a theme, I could repartition my circuit to<br>
only <br>
use three chips, including the reverse function, if I was willing to<br>
give up <br>
the extra gate drive needed for a less efficient motor (and the <br>
synchroniser). Also even with my three chip design, I'd use about four <br>
discretes more than Wilf's design, more or less, but since I got started<br>
on <br>
this thing, even though Wilf's is a more efficient or elegant design,<br>
I'll <br>
continue to completion, what the hey. <br>
<br>
It all depends on what you want the thing to do and what tradeoffs<br>
you're <br>
willing to live with. <br>
<br>
But seriously, your suggestion is entirely doable, why don't you build<br>
it, <br>
and then post the schematic in case others want to duplicate your<br>
efforts? <br>
<br>
There's always room on the village idiots bench that I'm sitting on, its<br>
not <br>
a bad place to kick back and watch the passing scenery. Just kidding. <br>
<br>
I always liked that line, prove to me that you're no fool, walk across<br>
my <br>
swimming pool <br>
<br>
I don't know exactly what that has to do with this discussion, but its<br>
stuck <br>
in my mind since I first heard it. <br>
<br>
welcome to the world of designers (laundry hangers local 15). <br>
<br>
dave. <br>
<br>
Yahoo! Groups Sponsor	 <br>
<br>
ADVERTISEMENT<br>
 <br>
http://rd.yahoo.com/M=211550.1562866.3121829.1261774/D=egroupweb/S=1705<br>
948923:HM/A=763352/R=0/*http://www.classmates.com/index.tf?s=5085> 	<br>
 <br>
http://us.adserver.yahoo.com/l?M=211550.1562866.3121829.1261774/D=egrou<br>
pmail/S=1705948923:HM/A=763352/rand=951595319> 	<br>
<br>
To unsubscribe from this group, send an email to:<br>
beam-unsubscribe@egroups.com<br>
<br>
<br>
<br>
Your use of Yahoo! Groups is subject to the Yahoo! Terms of Service<br>
<http://docs.yahoo.com/info/terms/> . <br>
<br>
<br>
To unsubscribe from this group, send an email to:<br>
beam-unsubscribe@egroups.com<br>
<br>
 <br>
<br>
Your use of Yahoo! Groups is subject to<br>
http://docs.yahoo.com/info/terms/ <br>
<br>
 <mibicorev6.gif>> <br>
<br>
	<br>
</td></tr>
</table>
</td>
</table>
</center>
</body>
</html>
