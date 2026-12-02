<html>
<head>
<title>message reader</title>
</head>
<body>

<center>
<table border=1 cellspacing=1 cellpadding=1 bgcolor=#669999 bordercolorlight=#669999 bordercolordark=#669999>
<td>
<table border=0 cellspacing=0 cellpadding=1 width=600 bgcolor=#99CCCC bordercolorlight=#99CCCC bordercolordark=#99CCCC>
<tr><td width=120>From:</td><td>Danny Broers</td></tr>
<tr><td>Subject:</td><td>RE: [beam] variation on the micropower se</td></tr>
<tr><td>Date:</td><td>Fri, 31 Aug 2001 08:41:18 +0200</td></tr>
<tr><td>Previous message:</td><td><a href="read.php?msgID=17147" style="text-decoration:none;color:blue;">Re: [beam] I'm new to b.e.a.m...</a> - Dave Hrynkiw</td></tr>
<tr><td>Next message:</td><td><a href="read.php?msgID=17149" style="text-decoration:none;color:blue;">RE: [beam] I'm new to b.e.a.m...</a> - Danny Broers</td></tr>
<tr><td bgcolor=#CCCCCC colspan=2>
<font color=#CCCCCC>.<br></font>
there is a circuit for driving chips (like bicores). I don't remeber where I<br>
found it, but it's called the PM1 SE. Haven't tried it. Maybe someone here<br>
can tell you more.<br>
<br>
Regards,<br>
Danny<br>
<br>
> -----Oorspronkelijk bericht-----<br>
> Van:	Tom Blitch [SMTP:riodrager@&#8230;]<br>
> Verzonden:	vrijdag 31 augustus 2001 7:26<br>
> Aan:	beam@yahoogroups.com<br>
> Onderwerp:	Re: [beam] variation on the micropower se<br>
> <br>
>  Yeah how about one that works for driving chips insted of just inductive<br>
> loads. <br>
> <br>
> Tom Blitch <br>
> <br>
>   GrantM <gmbeam@&#8230;> wrote: <br>
> <br>
> 	SE wish list eh?<br>
> 	 <br>
> 	here is what I would ideally like (hypothetically speaking...)<br>
> 	 <br>
> 	A 6 pin DIP package 2 pins for power ( + and - ), 2 complementary<br>
> output pins, 1 pin for setting voltage trigger and one more pin for<br>
> setting hysteresis. <br>
> 	 <br>
> 	Outputs use low voltage FET that could sink/source at least 500 mA,<br>
> voltage operation between 1V and 24V. Operating current of less than 1uA.<br>
> 	 <br>
> 	One can dream... someday...<br>
> 	 <br>
> 	miss anything?<br>
> 	 <br>
> 	GrantM<br>
> 	 <br>
> <br>
> 		----- Original Message ----- <br>
> 		From: Wilf Rigter <mailto:wilf.rigter@&#8230;> <br>
> 		To: 'beam@yahoogroups.com' <mailto:'beam@yahoogroups.com'> <br>
> 		Sent: Wednesday, August 29, 2001 6:03 PM<br>
> 		Subject: RE: [beam] variation on the micropower se<br>
> <br>
> 		 The original circuit and scope traces are shown at<br>
> <http://www.xs4all.nl/~sbolt/e-Ken_scope.html> The circuit was simplified<br>
> to generate a 74xx240 enable signal by tossing out the motor driver (Q4)<br>
> and pre-driver (Q3). The collector resistor of Q2 should probably be<br>
> 22K-47K if you want to simulate the original load resistor (the 100K<br>
> resistor was shunted by the Q3 base emitter junction).  D3 is still in the<br>
> Q2 emitter but for logic zero output level  D3 should proba! bly be put in<br>
> the Q2 base. The original reset voltage of 1.2V  is probably to low for<br>
> 74xx240 especially since the collector voltage of Q2 with the diode in th<br>
> emitter is 0.7V which would disable the the 74xx240 (and remove the motor<br>
> load) before the reset voltage is reached so the circuit would likely<br>
> "hover" at 1.4V and may never reset. To raise the reset voltage add a<br>
> diode(s) in series with D3.<br>
> 		 <br>
> 		After experimenting with a couple of temperamental FLED<br>
> circuits for micro power SE designs, I can see why they were more or less<br>
> superceded by 1381 (if you can get them) designs. The dual 1381 solar<br>
> bicore  circuit is rock steady and very repeatable.<br>
> 		 <br>
> 		Anyone have ideas (wish list, specs, etc) for a completely<br>
> new SE circuit? <br>
> 		 <br>
> 		 wilf <br>
> 		 <br>
> 		 <br>
> <br>
> <br>
> <br>
> 	To unsubscribe from this group, send an email to:<br>
> 	beam-unsubscribe@egroups.com<br>
> 	<br>
> 	<br>
> 	<br>
> 	Your use of Yahoo! Groups is subject to the Yahoo! Terms of Service<br>
> <http://docs.yahoo.com/info/terms/>. <br>
> 	<br>
> <br>
> <br>
> <br>
>   _____  <br>
> <br>
> Do You Yahoo!?<br>
> Get email alerts & NEW webcam video instant messaging with Yahoo!<br>
> Messenger <http://rd.yahoo.com/mail_us/tag/?http://im.yahoo.com/>. <br>
> <br>
> Yahoo! Groups Sponsor	 <br>
> ADVERTISEMENT<br>
> `-D<br>
> <http://rd.yahoo.com/M=211550.1562866.3121829.1261774/D=egroupweb/S=170594<br>
> 8923:HM/A=763352/R=0/*http://www.classmates.com/index.tf?s=5085>	<br>
>  `-D<br>
> <http://us.adserver.yahoo.com/l?M=211550.1562866.3121829.1261774/D=egroupm<br>
> ail/S=1705948923:HM/A=763352/rand=122071468>	<br>
> <br>
> To unsubscribe from this group, send an email to:<br>
> beam-unsubscribe@egroups.com<br>
> <br>
> <br>
> <br>
> Your use of Yahoo! Groups is subject to the Yahoo! Terms of Service<br>
> <http://docs.yahoo.com/info/terms/>. <br>
<br>
------------------------ Yahoo! Groups Sponsor ---------------------~--><br>
FREE COLLEGE MONEY<br>
CLICK HERE to search<br>
600,000 scholarships!<br>
http://us.click.yahoo.com/zoU8wD/4m7CAA/ySSFAA/7brrlB/TM<br>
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
