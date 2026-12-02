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
<tr><td>Subject:</td><td>RE: [beam] Wilf's 'solar bicore' and high supply leakage</td></tr>
<tr><td>Date:</td><td>Sun Aug 26, 2001  8:10pm</td></tr>
<tr><td>Previous message:</td><td><a href="read.php?msgID=16979" style="text-decoration:none;color:blue;">Re: [beam] This looks familiar</a> - Luca Crisi &lt;klaus@g...&gt;</td></tr>
<tr><td>Next message:</td><td><a href="read.php?msgID=16981" style="text-decoration:none;color:blue;">my bookmarks</a> - dkbovaird@a...</td></tr>
<tr><td>Attachment:</td><td><a href="/binaries/16980-dual1381SEbicore.gif">16980-dual1381SEbicore.gif</a></td></tr>
<tr><td bgcolor=#CCCCCC colspan=2>
<font color=#CCCCCC>.<br></font>
 Hi Sparky,<br>
<br>
Working weekends leaves little time for wilf to play. <br>
<br>
But here is the specific solution you requested for a hyper efficient<br>
solar SE. It may not bear much resemblance the Hyperpopper, but that circuit<br>
was the inspiration for the Dual 1381 SE.<br>
The SE circuit draws microamps while charging and a few 10s of microamps<br>
while the SE is triggered. The motor driver inputs are terminated with 1M<br>
resistors to GND to eliminate supply leakage current while the bicore is<br>
tristated. The diode between the bicore input and the enable input holds the<br>
bicore inputs at near +V while the SE is charging. The trigger and reset<br>
voltages are set by the 1381s and can be selected as required. The value of<br>
the main storage cap is selected by the user to give frequent short motor<br>
current pulses or infrequent longer pulses. <br>
<br>
enjoy<br>
<br>
wilf<br>
<br>
<br>
-----Original Message-----<br>
From: S. G.<br>
To: beam@yahoogroups.com<br>
Sent: 8/25/01 2:21 PM<br>
Subject: Re: [beam] Wilf's 'solar bicore' and high supply leakage<br>
<br>
Thanks Wilf.....  especially where:<br>
________________<br>
>In addition, there are<br>
> cases where an analog voltage is present at the input pin by design<br>
for<br>
> example a 74HCxx input connected to a slowly charging delay capacitor<br>
or a<br>
> LDR/PD sensor.<br>
><br>
> Even if the HC240 chip is tristated/disabled, this increased supply<br>
current<br>
> is not eliminated.<br>
________________<br>
Yup thats my problem...<br>
here is the specific circuit we are dealing with (see attached)<br>
-Sparky<br>
<br>
	<br>
</td></tr>
</table>
</td>
</table>
</center>
</body>
</html>
