<html>
<head>
<title>message reader</title>
</head>
<body>

<center>
<table border=1 cellspacing=1 cellpadding=1 bgcolor=#669999 bordercolorlight=#669999 bordercolordark=#669999>
<td>
<table border=0 cellspacing=0 cellpadding=1 width=600 bgcolor=#99CCCC bordercolorlight=#99CCCC bordercolordark=#99CCCC>
<tr><td width=120>From:</td><td>Cliff</td></tr>
<tr><td>Subject:</td><td>[beam] A Servo Neuron</td></tr>
<tr><td>Date:</td><td>Sun, 2 Sep 2001 10:37:20 -0700 (PDT)</td></tr>
<tr><td>Previous message:</td><td><a href="read.php?msgID=17263" style="text-decoration:none;color:blue;">Re: [beam] more vore14</a> - dkbovaird@&#8230;</td></tr>
<tr><td>Next message:</td><td><a href="read.php?msgID=17265" style="text-decoration:none;color:blue;">RE: [beam] A Servo Neuron</a> - Wilf Rigter</td></tr>
<tr><td bgcolor=#CCCCCC colspan=2>
<font color=#CCCCCC>.<br></font>
  Hello all,<br>
<br>
 I have several projects going (as do so many of us),<br>
and in a few of them, I want to use hobby servos but<br>
no t hack them. Or hacked for 360 degree rotation, but<br>
with the electronics hooked intact. I also wanted to<br>
keep the active component count down.<br>
<br>
 After playing around for a while, I came up with the<br>
attached circuit.<br>
<br>
It is not a new idea. It's basically a modification of<br>
the idea behind Wilf's uServo circuits. The sizes of<br>
resistors R1, R2 and R4 worked well with the servo I<br>
tested the circuit with. But my experience with hobby<br>
servos says you may have to tweek the values for the<br>
servos you use. <br>
<br>
I am still working on some ways to allow this circuit<br>
position a servo anywhere within its range of movement<br>
as determined by input from other spiky  neurons. I<br>
will  post a full write up on my web site when I get<br>
it all worked out. For now, a few quick comments.<br>
<br>
  - R1 sets the minimum pulse width and causes the<br>
servo to turn to one side.<br>
  - When the Position selector line is pulled low R1<br>
and R2 form a voltage divider. This increases <br>
     the pules width at the output and cause the servo<br>
to move to the opposite side. <br>
- R4 acts as a current limiter when the hold line is<br>
pulled low.<br>
- The Hold line does just that. When pulled low the<br>
servo will hold its last position. Unless acted     <br>
  on by some outside force that is.<br>
 <br>
I tested the circuit using a 74HTC14 also, but it was<br>
to prone to making the servo jittery. I think this is<br>
because of the low going and high going thresholds are<br>
so close together, and at a much lower voltage then<br>
those of the 74 HC 14.<br>
<br>
 I also tried the circuit using a .001 uf cap   and<br>
with R1=2.2M and R2=5M. This was also prone to causing<br>
the servo to jitter.<br>
<br>
 The circuit presented here seems to work well and to<br>
be stable.<br>
<br>
 I've included a couple of schematics of how the<br>
circuit can be used with a Microcore or a M/S Bicore.<br>
I haven't tried them out yet, but I'm sure they should<br>
work. Again, you may have to tweek the values of R1<br>
and R2 to get the best leg movements for a walker.<br>
 <br>
 I hope someone finds this useful.<br>
<br>
<br>
__________________________________________________<br>
Do You Yahoo!?<br>
Get email alerts & NEW webcam video instant messaging with Yahoo! Messenger<br>
http://im.yahoo.com<br>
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
</td></tr>
</table>
</td>
</table>
</center>
</body>
</html>

<!-- Perchance To BEAM, 2026-12-02: in this copy each email address is shortened to the name before the @. Otherwise it is the page exactly as the Wayback Machine captured it. -->
