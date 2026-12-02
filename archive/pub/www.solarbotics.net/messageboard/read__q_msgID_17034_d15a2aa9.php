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
<tr><td>Subject:</td><td>RE: [beam] 'solar bicore' high leakage report #2</td></tr>
<tr><td>Date:</td><td>Tue Aug 28, 2001  6:08am</td></tr>
<tr><td>Previous message:</td><td><a href="read.php?msgID=17033" style="text-decoration:none;color:blue;">Re: [beam] 'solar bicore' high leakage report #2</a> - S. G. &lt;sgarvin@a...&gt;</td></tr>
<tr><td>Next message:</td><td><a href="read.php?msgID=17035" style="text-decoration:none;color:blue;">RE: [beam] Biology's pattern</a> - Danny Broers &lt;Danny.Broers@o...&gt;</td></tr>
<tr><td>Attachment:</td><td><a href="/binaries/17034-1381.gif">17034-1381.gif</a></td></tr>
<tr><td bgcolor=#CCCCCC colspan=2>
<font color=#CCCCCC>.<br></font>
Hi Sparky,<br>
<br>
did you check if the 1381s are backwards? Cause the way the 1381s are shown<br>
in the drawing is looking from the bottom or pin side of the package!<br>
Attached is a copy of the 1381 datasheet pinout (Pin 1 - OUT, Pin 2 - IN<br>
(+V), Pin 3 - GND ). If you don't have a voltmeter use a LED with a series<br>
1K resistor connected between +V and chip enable pin 18 (cathode). That LED<br>
should turn on when the voltage reaches 3.4V and the bicore is enabled. Let<br>
me know.<br>
<br>
later<br>
<br>
wilf<br>
<br>
<br>
-----Original Message-----<br>
From: S. G.<br>
To: beam@yahoogroups.com<br>
Sent: 8/27/01 10:32 PM<br>
Subject: Re: [beam]  'solar bicore' high  leakage report #2<br>
<br>
<br>
----- Original Message -----<br>
From: Wilf Rigter <wilf.rigter@p...><br>
Sent: Monday, August 27, 2001 9:44 PM<br>
<br>
<br>
 Checked it twice and confirmed that the drawing is as build. When<br>
you<br>
say<br>
> fire up can you be more specific?<br>
<br>
this circuit dosn't trigger, doesn't come on at all.<br>
<br>
 the problem might be:<br>
> 1. no voltage on the main cap - check with voltmeter<br>
<br>
no voltmeter,  but the cap does have charge fine,  (when tested with<br>
LED)<br>
<br>
 2. 1381s in backwards - check that both 1381 output pins goes high at<br>
> Vcap=3.4V<br>
<br>
1381s are in according to drawing but with no equipment i have no idea<br>
when<br>
outputs go high<br>
<br>
 3. diodes in backwards - if 1381 L goes high but 1381 J does not go<br>
high<br>
the<br>
> left diode is bad<br>
<br>
switched both diodes<br>
<br>
 4. if 1381 ok: is 74HC240 pin 19 high during charging and low when<br>
<br>
switched both 1381s with new ones,  switched 74hc240 with new one.<br>
<br>
 Vcap>3.4V? if not right diode is bad.<br>
<br>
put in new diode<br>
<br>
 5. step 1-5 ok: does the bicore start to oscillate when pin 19 is low<br>
- if<br>
> not connect 1M resistors on the output pins to +V instead of GND.<br>
<br>
tried that, no result<br>
<br>
Are the<br>
> bicore caps cheap and nasty? does the bicore oscillate when the 3M<br>
bicore<br>
> resistor is changed to 100K? if yes the caps or right diode are leaky.<br>
<br>
switched to new .22uf caps<br>
<br>
 6. if bicore oscillates but motor drivers do not is motor shorted?<br>
> disconnect motor and check driver output pins.<br>
<br>
hmmm. motor is fine,<br>
i noticed when pins cap leads on pins 15 and 17 touch (when caps leads<br>
touch<br>
accidently),  the circuit moves the motor one way , so main storage cap<br>
is<br>
chargng fine.<br>
<br>
If the circuit works for you as shown the only conclusion I can come up<br>
with<br>
is that there is a short in my breadboard somewhere....<br>
second conclusion is that i need to get a voltmeter!<br>
-Thanks for all the help!<br>
-Sparky<br>
<br>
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
<br>
	<br>
</td></tr>
</table>
</td>
</table>
</center>
</body>
</html>
