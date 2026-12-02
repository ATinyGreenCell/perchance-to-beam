<html>
<head>
<title>message reader</title>
</head>
<body>

<center>
<table border=1 cellspacing=1 cellpadding=1 bgcolor=#669999 bordercolorlight=#669999 bordercolordark=#669999>
<td>
<table border=0 cellspacing=0 cellpadding=1 width=600 bgcolor=#99CCCC bordercolorlight=#99CCCC bordercolordark=#99CCCC>
<tr><td width=120>From:</td><td>Jeff Steele</td></tr>
<tr><td>Subject:</td><td>RE: [beam] another bicore/microcore</td></tr>
<tr><td>Date:</td><td>Sat, 1 Sep 2001 06:29:06 -0700 (PDT)</td></tr>
<tr><td>Previous message:</td><td><a href="read.php?msgID=17371" style="text-decoration:none;color:blue;">Re: [beam] Announcement: Solarbotics Experimenter's PCB...feedback?</a> - Jeff Steele</td></tr>
<tr><td>Next message:</td><td><a href="read.php?msgID=17373" style="text-decoration:none;color:blue;">Re: [beam] another bicore/microcore</a> - Jeff Steele</td></tr>
<tr><td bgcolor=#CCCCCC colspan=2>
<font color=#CCCCCC>.<br></font>
Wilf,<br>
<br>
Thanks very much for the feedback. You have saved me<br>
some time researching the solution to the delay<br>
circuit. It is much appreciated because time is<br>
something I have too little of.<br>
<br>
The timing drawing is right on and helps alot for<br>
people to see how the circuit works.<br>
<br>
Thanks,<br>
<br>
Jeff<br>
<br>
--- Wilf Rigter <wilf.rigter@&#8230;> wrote:<br>
> <br>
> <br>
> Hi Jeff,<br>
> <br>
> It should work indeed as you described. I have<br>
> attached some timing traces<br>
> which I used for similar timing in a design driving<br>
> the motors from<br>
> master-slave bicores with one terminal from each<br>
> motor connected together to<br>
> one slave output and the other terminal from each<br>
> motor connected seperately<br>
> to each master bocore output. This was also<br>
> described by Bruce. You will<br>
> note that those motor driver waveforms from the FFs<br>
> are in quadrature just<br>
> like a master slave bicore (but half frequency!)<br>
> Reversing just requires<br>
> connecting the common motor driver connection to be<br>
> switched to the U2-pin8.<br>
> Since you must use straight inverters (74HC04 not<br>
> 74HC14), I suggest an<br>
> improved reverse delay circuit as attached. Same<br>
> components but snappy<br>
> action and lower power.<br>
> Clocked FFs are not easy to do with simple inverters<br>
> so introducing 74HC74<br>
> seems appropriate. There is some room for<br>
> improvements and the trick is to<br>
> keep it as simple as possible.<br>
> <br>
> <br>
> regards<br>
> <br>
> wilf <br>
> <br>
> <br>
> <br>
>  <br>
> -----Original Message-----<br>
> From: Jeff Steele<br>
> To: 'beam@yahoogroups.com '<br>
> Sent: 8/31/01 7:42 PM<br>
> Subject: [beam] another bicore/microcore<br>
> <br>
> I have been breadboarding and evaluating Wilf and<br>
> Dave's MicroBiCore and<br>
> MiBiCore circuits for a possible upgrade for my<br>
> walker "The Incredible<br>
> Walking Machine". While doing this I came up with an<br>
> idea I tried and<br>
> would like to share. Maybe this is too digital for<br>
> BEAMers, all this is<br>
> quite new to me and I come from a very digital<br>
> background. What I have<br>
> attempted to do is derive a microcore waveform from<br>
> a bicore.<br>
> Preliminary test seem to work very well. I have not<br>
> had the time to<br>
> investigate a sync circuit but was hoping the preset<br>
> and clear inputs on<br>
> the flip-flops might help with this (and maybe even<br>
> reverse too). The<br>
> "gait switch" should be a voltage sensor the would<br>
> enable the microcore<br>
> mode to save current when the voltage drops. Other<br>
> fixes are needed to<br>
> help reduce current draw but this is a test circuit.<br>
> I tested this with<br>
> my walker chassis teathered to the breadboard and<br>
> had very good results.<br>
> Let me know if you think there is any hope for this<br>
> circuit. More on The<br>
> Incredible Walking Machine<br>
><br>
here:http://my.net-link.net/~jbsandcs/beam/walker.html<br>
> Jeff<br>
> <br>
> <br>
> <br>
> <br>
>   _____  <br>
> <br>
> Do You Yahoo!?<br>
> Get email alerts & NEW webcam video instant<br>
> messaging with Yahoo!<br>
> Messenger<br>
><br>
<http://rd.yahoo.com/mail_us/tag/?http://im.yahoo.com/><br>
> . <br>
> <br>
> Yahoo! Groups Sponsor	 <br>
> <br>
> ADVERTISEMENT<br>
>  <br>
><br>
<http://rd.yahoo.com/M=178320.1587790.3137798.1261774/D=egroupweb/S=1705<br>
><br>
948923:HM/A=766844/R=0/*http://www.fastweb.com/ib/yahoo-57f><br>
> 	 <br>
>  <br>
><br>
<http://us.adserver.yahoo.com/l?M=178320.1587790.3137798.1261774/D=egrou<br>
> pmail/S=1705948923:HM/A=766844/rand=388481729> 	<br>
> <br>
> To unsubscribe from this group, send an email to:<br>
> beam-unsubscribe@egroups.com<br>
> <br>
> <br>
> <br>
> Your use of Yahoo! Groups is subject to the Yahoo!<br>
> Terms of Service<br>
> <http://docs.yahoo.com/info/terms/> . <br>
>  <<bi-mi-core walker.gif>> <br>
> <br>
> <br>
<br>
> ATTACHMENT part 2 application/octet-stream<br>
name=bi-mi-time.gif<br>
<br>
<br>
> ATTACHMENT part 3 application/octet-stream<br>
name=reverse.gif<br>
<br>
<br>
<br>
__________________________________________________<br>
Do You Yahoo!?<br>
Get email alerts & NEW webcam video instant messaging with Yahoo! Messenger<br>
http://im.yahoo.com<br>
<br>
------------------------ Yahoo! Groups Sponsor ---------------------~--><br>
Get your FREE credit report with a FREE CreditCheck<br>
Monitoring Service trial<br>
http://us.click.yahoo.com/MDsVHB/bQ8CAA/ySSFAA/7brrlB/TM<br>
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
