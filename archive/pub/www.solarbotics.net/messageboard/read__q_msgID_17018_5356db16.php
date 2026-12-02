<html>
<head>
<title>message reader</title>
</head>
<body>

<center>
<table border=1 cellspacing=1 cellpadding=1 bgcolor=#669999 bordercolorlight=#669999 bordercolordark=#669999>
<td>
<table border=0 cellspacing=0 cellpadding=1 width=600 bgcolor=#99CCCC bordercolorlight=#99CCCC bordercolordark=#99CCCC>
<tr><td width=120>From:</td><td>Dave Hrynkiw <sbcrap@s...></td></tr>
<tr><td>Subject:</td><td>Re: [beam] 74AC240 chips screwed</td></tr>
<tr><td>Date:</td><td>Mon Aug 27, 2001  10:29pm</td></tr>
<tr><td>Previous message:</td><td><a href="read.php?msgID=17017" style="text-decoration:none;color:blue;">74AC240 chips screwed</a> - NO Name &lt;EvilzMind@h...&gt;</td></tr>
<tr><td>Next message:</td><td><a href="read.php?msgID=17019" style="text-decoration:none;color:blue;">questions</a> - Christian Bingham &lt;cupotea163@h...&gt;</td></tr>
<tr><td bgcolor=#CCCCCC colspan=2>
<font color=#CCCCCC>.<br></font>
At 04:12 PM 8/27/2001, NO Name wrote:<br>
>Help man. I was prototyping the Bicore circuit from BEAM-online, however the<br>
>motor weren't oscillating for some reason.  This 74AC240 are from a while<br>
>ago, and I am uncertain if I had toasted them last time when I was<br>
>prototyping another circuit.  Actually I am not sured if it was because the<br>
>IC's were toasted or that my bread board is screwed up.<br>
<br>
<br>
What voltage you using? Anything over (absolutely max) 7V, and they are <br>
toast. Tie pins 1  19 low (turns on the gaits), with pin 20 to Vcc (+) and <br>
Pin 10 to gnd (1). (Remember, pins are numbered sequentially starting top <br>
left, down, then across and back UP to the top right corner)<br>
<br>
Attach a wire to Vcc, and hold it to pin 2. Does pin 18 go low? Good<br>
Attach the wire to Gnd, and again go to pin 2. Does 18 go high? Then the <br>
gate is good.<br>
<br>
Otherwise, the gate is toast.<br>
<br>
Repeat for the rest of the inputs/outputs.<br>
<br>
Good luck,<br>
Dave<br>
<br>
---------------------------------------------------------------<br>
Um, no - that's H,R,Y,N,K,I,W. No, not K,I,U,U, K,I,_W_.  Yes,<br>
that's right. Yes, I know it looks like HOCKYRINK. Yup, only<br>
            2 vowels. Pronounciation? _SMITH_.<br>
                 http://www.solarbotics.com <br>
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
