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
<tr><td>Subject:</td><td>RE: [beam] SmartPROHEAD</td></tr>
<tr><td>Date:</td><td>Tue Aug 14, 2001  2:47pm</td></tr>
<tr><td>Previous message:</td><td><a href="read.php?msgID=16561" style="text-decoration:none;color:blue;">Bi/MicroCore Solar Walker - was RE: [beam] Re: solar walker s</a> - Ivan Ivanov &lt;iscrow@b...&gt;</td></tr>
<tr><td>Next message:</td><td><a href="read.php?msgID=16563" style="text-decoration:none;color:blue;">RE: [beam] watsa MOSFET? + idea</a> - Tom Mairs &lt;tmairs@m...&gt;</td></tr>
<tr><td bgcolor=#CCCCCC colspan=2>
<font color=#CCCCCC>.<br></font>
The values of 2.5-5.5M for photo diodes seems very high and would make the<br>
circuit less sensitive to light difference. How did you measure this? The<br>
popular large die photodiodes have an equivalent resistance of 10K at room<br>
ambient light. In very bright light, the reverse leakage current through<br>
those PDs may be as high as 1-100 ma so you may actually need to shield<br>
them!  You can always use LDRs instead but more sensitive PDs are readily<br>
available. <br>
<br>
regards<br>
<br>
wilf <br>
-----Original Message-----<br>
From: Scott Burns [mailto:s-burns@u...]<br>
Sent: Tuesday, August 14, 2001 5:10 AM<br>
To: beam@yahoogroups.com<br>
Subject: Re: [beam] SmartPROHEAD<br>
<br>
<br>
Thanks, Wilf. I'll give it a try. One question: you are simulating the <br>
photo sensor bridge with a 10K pot. I'm using photodiodes, each of which <br>
has a resistance of 2.5M to 5.5M over a range of light levels. Does the <br>
resistance of the photo sensor make any difference?<br>
<br>
Scott<br>
<br>
At 08:51 PM 8/13/01 -0700, you wrote:<br>
<br>
Hi Scott,<br>
><br>
>Done!<br>
><br>
>I tried a number combinations of motors and ProHead timing components with<br>
>interesting results. The best combination is a Nihon lens motor with a<br>
>74HC240 Prohead circuit with 2.7M resistors to 5V and gnd and 100K<br>
resistors<br>
>between inputs and the midpoint of a 10K pot which simulates two series<br>
phot<br>
>sensors. The capacitors are 100pf and the circuit is mounted on a proto<br>
>board.  At 5V the current for full left or right rotation was 15ma. When<br>
>adjusting the pot to simulate balanced light the current rises to 20ma as<br>
>the motor slows down and when stopped the current dropped to 7ma. With the<br>
>100K/2.7M resistors the circuit is quite sensitive and the motor does not<br>
>slow down until nearly at the balance point. With 1000pf caps the current<br>
>when slowing and stopped was a lot higher and an audible whine could be<br>
>heard when stopping. The best news is that adding just a resistor and small<br>
>cap can make the ProHead smart as shown in the attached with the current<br>
>dropping to 2.4ma when stopped.<br>
>It has smooth dynamic braking near the midpoint that limits overshoot, etc.<br>
><br>
>regards<br>
><br>
>wilf<br>
><br>
><br>
>-----Original Message-----<br>
>From: Wilf Rigter<br>
>To: 'beam@yahoogroups.com'<br>
>Sent: 8/13/01 2:59 PM<br>
>Subject: RE: [beam] Re: PROHEAD question<br>
><br>
><br>
>Hi Scott,<br>
><br>
>The Prohead was not specifically designed to be low power but the I<br>
>observed<br>
>the current drop when balanced, I assumed the reason was AC impedance<br>
>and<br>
>noted it in the article. I will check out the ProHead circuit (and my<br>
>theory) tonight and let you know the results.<br>
><br>
>seeya<br>
><br>
>wilf<br>
><br>
>-----Original Message-----<br>
>From: Scott Burns [mailto:s-burns@u...]<br>
>Sent: Monday, August 13, 2001 2:22 PM<br>
>To: beam@yahoogroups.com<br>
>Subject: Re: [beam] Re: PROHEAD question<br>
><br>
><br>
>I'm also using BGM Nihons. Motor_s_, plural? My head circuit only has<br>
>one.<br>
>Are we talking about the same circuit? Or do you have a 2DOF system?<br>
><br>
>At 09:01 PM 8/13/01 +0000, you wrote:<br>
> >Strange. My motors stops dead when it locks on. What kind of motors<br>
> >are you using? Mine are BGMicro Nihon Lens Motors.<br>
> >I can feel some vibration when the motor is moving very slow getting<br>
> >ready to stop but it doesn't shake when it's off<br>
> ><br>
> >--- In beam@y..., Scott Burns <s-burns@u...> wrote:<br>
> > > I disagree. Feel that motor when it is off. It's shakin' like<br>
> >mad! That's<br>
> > > where all the power is going.<br>
> > ><br>
> > > At 06:38 PM 8/13/01 +0000, you wrote:<br>
> > > >Motor current IS reduced to minimum... but the driving logic<br>
> >current<br>
> > > >rises. The idea behind this circuit was to design light-seeking<br>
> > > >circuit that does not oscillate around a target but lock on the<br>
> > > >target steadily, the motor speed and circuit oscillation do not<br>
> > > >depend on the light levels, and the motor speed is proportional to<br>
> > > >the difference in light levels between the light sensors - thus<br>
> > > >eliminating bidirectional overshoot and swinging motion when locked<br>
> > > >on. I don't think this circuit was ever ment to be power efficient<br>
> > > >like the PowerSmart Head.<br>
> > > ><br>
> > > >Hope this helps<br>
> > > ><br>
> > > >Ivan<br>
> > > ><br>
> > > >--- In beam@y..., Scott Burns <s-burns@u...> wrote:<br>
> > > > > Hi Wilf,<br>
> > > > ><br>
> > > > > I have just built your PROHEAD circuit and it turns a gearmotor<br>
> > > >smoothly in<br>
> > > > > response to differential light levels, as advertised. But the<br>
> > > >PROHEAD<br>
> > > > > writeup on your site states:<br>
> > > > ><br>
> > > > > When driven by a symmetrical square wave, the difference of the<br>
> > > >average DC<br>
> > > > > voltage between two complementary outputs is zero and with these<br>
> > > >outputs<br>
> > > > > connected across a motor winding the average motor rotation is<br>
> >also<br>
> > > >zero<br>
> > > > > and motor current is reduced to the minimum.<br>
> > > > ><br>
> > > > > Reduced to the minimum? My tests show raised to the maximum! I<br>
> > > >don't see<br>
> > > > > any power-saving features in this circuit, such as in the<br>
> > > >PowerSmart Head.<br>
> > > > ><br>
> > > > > Perplexed in Urbana,<br>
> > > > > Scott<br>
> > > ><br>
> > > ><br>
> > > >To unsubscribe from this group, send an email to:<br>
> > > >beam-unsubscribe@egroups.com<br>
> > > ><br>
> > > ><br>
> > > ><br>
> > > >Your use of Yahoo! Groups is subject to<br>
> >http://docs.yahoo.com/info/terms/<br>
> ><br>
> ><br>
> >To unsubscribe from this group, send an email to:<br>
> >beam-unsubscribe@egroups.com<br>
> ><br>
> ><br>
> ><br>
> >Your use of Yahoo! Groups is subject to<br>
>http://docs.yahoo.com/info/terms/<br>
><br>
><br>
>To unsubscribe from this group, send an email to:<br>
>beam-unsubscribe@egroups.com<br>
><br>
><br>
><br>
>Your use of Yahoo! Groups is subject to<br>
>http://docs.yahoo.com/info/terms/<br>
><br>
><br>
>To unsubscribe from this group, send an email to:<br>
>beam-unsubscribe@egroups.com<br>
><br>
><br>
><br>
>Your use of Yahoo! Groups is subject to<br>
>http://docs.yahoo.com/info/terms/<br>
><br>
><br>
><br>
>To unsubscribe from this group, send an email to:<br>
>beam-unsubscribe@egroups.com<br>
><br>
><br>
><br>
>Your use of Yahoo! Groups is subject to http://docs.yahoo.com/info/terms/<br>
><br>
<br>
<br>
To unsubscribe from this group, send an email to:<br>
beam-unsubscribe@egroups.com<br>
<br>
 <br>
<br>
Your use of Yahoo! Groups is subject to http://docs.yahoo.com/info/terms/ <br>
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
