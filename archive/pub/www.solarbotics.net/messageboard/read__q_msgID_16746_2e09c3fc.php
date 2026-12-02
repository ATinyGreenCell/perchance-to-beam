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
<tr><td>Date:</td><td>Sun Aug 19, 2001  6:04am</td></tr>
<tr><td>Previous message:</td><td><a href="read.php?msgID=16745" style="text-decoration:none;color:blue;">Re: [beam] mibicorev5 - take 2</a> - dkbovaird@a...</td></tr>
<tr><td>Next message:</td><td><a href="read.php?msgID=16747" style="text-decoration:none;color:blue;">Re: [beam] The Life And Times Of Solarbotics.Net</a> - Daniel Grace &lt;lifebytes_98@y...&gt;</td></tr>
<tr><td>Attachment:</td><td><a href="/binaries/16746-synch.gif">16746-synch.gif</a></td></tr>
<tr><td bgcolor=#CCCCCC colspan=2>
<font color=#CCCCCC>.<br></font>
Hi Dave,<br>
<br>
Sorry for the delay in responding.<br>
<br>
Here is the way I see the problem: In order to make a smooth transition<br>
between gaits the synchroniser was added to switch mode at precisely one<br>
point of the leg sequence. In this case, on the negative edge of one slave<br>
bicore output. The RS latch you used has inputs that are sensitive to level<br>
not transitions.<br>
<br>
Attached is the latch circuit (slightly simplfied to show how one inverter<br>
and the transistor could be scrubbed) with the relevant waveforms. The Gait<br>
Mode sel. signal comes from the undervoltage detector circuit. The slave<br>
bicore signal is from the 2b output. <br>
<br>
Also shown are the resulting true and inverted tristate enable signals for<br>
1a and 1b. As you can see, the enable signals which actually control the<br>
gait can change in the middle of the bicore output signal and not precisely<br>
on the negative edge as intended.  <br>
<br>
Hope I'm wrong but fear that I'm right.<br>
<br>
regards<br>
<br>
wilf<br>
<br>
 <br>
-----Original Message-----<br>
From: dkbovaird@a...<br>
To: beam@yahoogroups.com<br>
Sent: 8/18/01 9:10 PM<br>
Subject: Re: [beam] mibicorev5 - take 2<br>
<br>
<br>
If you still see a problem ....<br>
<br>
	<br>
</td></tr>
</table>
</td>
</table>
</center>
</body>
</html>
