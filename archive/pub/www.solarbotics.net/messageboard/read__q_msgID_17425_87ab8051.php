<html>
<head>
<title>message reader</title>
</head>
<body>

<center>
<table border=1 cellspacing=1 cellpadding=1 bgcolor=#669999 bordercolorlight=#669999 bordercolordark=#669999>
<td>
<table border=0 cellspacing=0 cellpadding=1 width=600 bgcolor=#99CCCC bordercolorlight=#99CCCC bordercolordark=#99CCCC>
<tr><td width=120>From:</td><td>Wilf Rigter</td></tr>
<tr><td>Subject:</td><td>RE: [beam] pentavore</td></tr>
<tr><td>Date:</td><td>Mon, 3 Sep 2001 10:29:45 -0700</td></tr>
<tr><td>Previous message:</td><td><a href="read.php?msgID=17424" style="text-decoration:none;color:blue;">Re: [beam] Walker freeform ?s</a> - Christian Bingham</td></tr>
<tr><td>Next message:</td><td><a href="read.php?msgID=17426" style="text-decoration:none;color:blue;">Re: [beam] 1381 Bicore with Sync</a> - Jeff Steele</td></tr>
<tr><td bgcolor=#CCCCCC colspan=2>
<font color=#CCCCCC>.<br></font>
In search of the holy grail of the ultimate SE, designs that use multiple<br>
Solar engines or sequence storage capacitors (as in the "pentavore")come up<br>
from time to time. Counter-intuitive as it may seem these complex circuits<br>
generally have no advantage over a single SE in terms of efficiency, let<br>
alone simplicity.  But as an exercise in circuit design they can turn up<br>
some ideas or subsystems for other applications. Asuming the circuit should<br>
function for the intended application, I would first point out that<br>
resistors are needed in the PNP bases.<br>
<br>
Also note that with the circuit as shown the HC14 will trigger at about Vcc<br>
(HC240) of 1.8V and may or may not reset at .6V. Most likely the circuit<br>
will "hover" at 1.2V with no motor current and without further voltage rise.<br>
This is because the solar cell charges the capacitors in parallel and<br>
therefore the cap with the lowest voltage always gets all the current. It<br>
also means the 74HC14 Vcc can never rise to the required 3-4V at which the<br>
proportional HC14 trigger thresholds would be 2.0V-2.3V<br>
required for the 74HC240 Vcc and motors in this application.<br>
<br>
I believe the intent was to use the transistors to switch the solar cell<br>
between the caps and not to switch the load between the caps. (back to the<br>
drawing board)<br>
<br>
If the solar cell is multiplexed between a supply cap for the HC14 and one<br>
for the HC240, then the 74HC14 Vcc supply could rise to nearly the full<br>
solar cell voltage. Note the photodiodes connected to the HC14 ouput will<br>
turn on and clamp the Vcc(HC14) voltage to 1.2V higher than the Vcc(HC240).<br>
To prevent this add a forward biased silicon diode in series with each PD.<br>
There is still the problem of the reverse delay cap always coming up in the<br>
discharged state when the 240 is triggered. As a first approximation move<br>
the cap in parallel with the timing resistor.<br>
<br>
regards<br>
<br>
wilf<br>
<br>
 <br>
<br>
-----Original Message-----<br>
From: dkbovaird@&#8230;<br>
To: beam@yahoogroups.com<br>
Sent: 9/3/01 1:11 AM<br>
Subject: [beam] pentavore<br>
<br>
So its not my holy grail, and no one can accuse me of being a<br>
minimalist, but <br>
here's something you can do with five left over schmitt inverters. And<br>
if <br>
you're too overwhelmed, you can build Martin's single 240 photovore, he<br>
seems <br>
to be quite the BEAM minimalist (it looked pretty slick to me). <br>
<br>
The pentacore is intended to enable five pass transistors (and their <br>
associated caps) in turn to maintain a more or less constant voltage<br>
supply <br>
to the reversing photovore. The RC network values will have to be<br>
optimized <br>
to gate each cap for a period of time selected to allow the caps to<br>
discharge <br>
and recharge within the overall loop time. And because of the losses<br>
through <br>
the diodes and transistors, a 5v cell or two 3v solar cells wired in<br>
series <br>
would probably work best. <br>
<br>
Probably not the best thing for a standard photovore chassis but it<br>
might be <br>
pretty good for a tracked or wheeled vehicle. Now all I have to do is <br>
convince my wife that despite the fact that I might shop in Toy stores<br>
for a <br>
tracked vehicle chassis, this is actually a serious scientific<br>
endeavor... <br>
<br>
dave. <br>
<br>
Yahoo! Groups Sponsor	 <br>
<br>
ADVERTISEMENT<br>
 <br>
<http://rd.yahoo.com/M=210544.1579876.3135161.1261774/D=egroupweb/S=1705<br>
948923:HM/A=776676/R=0/*http://ads.track-star.com/adspace.ts?ts=1;2;217;<br>
107_221_105_264> Lose 20 lbs by November 5th!	<br>
 <br>
<http://us.adserver.yahoo.com/l?M=210544.1579876.3135161.1261774/D=egrou<br>
pmail/S=1705948923:HM/A=776676/rand=186965546> 	<br>
<br>
To unsubscribe from this group, send an email to:<br>
beam-unsubscribe@egroups.com<br>
<br>
<br>
<br>
Your use of Yahoo! Groups is subject to the Yahoo! Terms of Service<br>
<http://docs.yahoo.com/info/terms/> . <br>
 <<pentavore.gif>> <br>
<br>
------------------------ Yahoo! Groups Sponsor ---------------------~--><br>
The Nissan Sentra<br>
Everything but compact<br>
http://NissanDriven.com<br>
http://us.click.yahoo.com/3vsIKC/txlCAA/ySSFAA/7brrlB/TM<br>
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
