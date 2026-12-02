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
<tr><td>Subject:</td><td>RE: [beam] variation on the micropower se</td></tr>
<tr><td>Date:</td><td>Thu Aug 30, 2001  1:03am</td></tr>
<tr><td>Previous message:</td><td><a href="read.php?msgID=17099" style="text-decoration:none;color:blue;">RE: [beam] tracked robot</a> - Chamelio@w...</td></tr>
<tr><td>Next message:</td><td><a href="read.php?msgID=17101" style="text-decoration:none;color:blue;">cheap solar array</a> - R. Martin Keen &lt;keenerd@j...&gt;</td></tr>
<tr><td bgcolor=#CCCCCC colspan=2>
<font color=#CCCCCC>.<br></font>
 The original circuit and scope traces are shown at <br>
http://www.xs4all.nl/~sbolt/e-Ken_scope.html The circuit was simplified to generate a 74xx240 enable signal by tossing out the motor driver<br>
 (Q4) and pre-driver (Q3). The collector resistor of Q2 should probably be 22K-47K if you want to simulate the original load resistor (the 100K resistor was shunt<br>
ed by the Q3 base emitter junction).  D3 is still in the Q2 emitter but for logic zero output level  D3 should probably be put in the Q2 base. The <br>
original reset voltage of 1.2V  is probably to low for 74xx240 especially since the collector voltage of Q2 with the diode in th emitter is 0.7V which would disable the the 74xx240 (and remove the motor load) before the reset voltage is reached so th<br>
e circuit would likely "hover" at 1.4V and may never reset. To raise the reset voltage add a diode(s) in series with D3.<br>
 <br>
After experimenting with a couple of temperamental FLED circuits for micro power SE designs, I can see why they were more or less superceded by 1381 (if you can get t<br>
hem) designs. The dual 1381 solar bicore  circuit is rock steady and very repeatable.<br>
 <br>
Anyone have ideas (wish list, specs, etc) for a completely new SE circuit? <br>
<br>
 <br>
 wilf <br>
 <br>
 -----Original Message-----From: dkbovaird@&#8230; [mailto:dkbovaird@&#8230;]Sent: Wednesday, August 29, 2001 2:23 <br>
PMTo: beam@&#8230;: [beam] variation on the micropower se<br>
well, an alternative to the FRED SE (to enable a 74xx240) is a cut down version of the Ken Huntington/Steven Bolt micropower SE. A couple more discrete's but not bad. dave. <br>
<br>
<br>
<br>
<br>
<br>
<br>
 <br>
<br>
 --><br>
<br>
 <br>
<br>
Message 17100 of 17120 <br>
 | <br>
Previous<br>
|<br>
Next<br>
 [<br>
Up Thread<br>
]<br>
<br>
<br>
Message Index <br>
 <br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
Msg #<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
 <br>
<br>
<br>
<br>
Reply |  Forward |  View Source |  <br>
Unwrap Lines <br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
	Copyright  2001 Yahoo! Inc. All<br>
rights reserved.<br>

Privacy Policy - Terms of Service - Guidelines - <br>
Help
  <br>
<br>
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
