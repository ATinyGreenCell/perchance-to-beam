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
<tr><td>Subject:</td><td>RE: [beam] another bicore/microcore</td></tr>
<tr><td>Date:</td><td>Fri, 31 Aug 2001 22:11:46 -0700</td></tr>
<tr><td>Previous message:</td><td><a href="read.php?msgID=17219" style="text-decoration:none;color:blue;">[beam] RISC???</a> - thepatroit2001@&#8230;</td></tr>
<tr><td>Next message:</td><td><a href="read.php?msgID=17221" style="text-decoration:none;color:blue;">Re: [beam] RISC???</a> - Jesse W.</td></tr>
<tr><td bgcolor=#CCCCCC colspan=2>
<font color=#CCCCCC>.<br></font>
Hi Jeff,<br>
<br>
It should work indeed as you described. I have attached some timing traces<br>
which I used for similar timing in a design driving the motors from<br>
master-slave bicores with one terminal from each motor connected together to<br>
one slave output and the other terminal from each motor connected seperately<br>
to each master bocore output. This was also described by Bruce. You will<br>
note that those motor driver waveforms from the FFs are in quadrature just<br>
like a master slave bicore (but half frequency!) Reversing just requires<br>
connecting the common motor driver connection to be switched to the U2-pin8.<br>
Since you must use straight inverters (74HC04 not 74HC14), I suggest an<br>
improved reverse delay circuit as attached. Same components but snappy<br>
action and lower power.<br>
Clocked FFs are not easy to do with simple inverters so introducing 74HC74<br>
seems appropriate. There is some room for improvements and the trick is to<br>
keep it as simple as possible.<br>
<br>
<br>
regards<br>
<br>
wilf <br>
<br>
<br>
<br>
 <br>
-----Original Message-----<br>
From: Jeff Steele<br>
To: 'beam@yahoogroups.com '<br>
Sent: 8/31/01 7:42 PM<br>
Subject: [beam] another bicore/microcore<br>
<br>
I have been breadboarding and evaluating Wilf and Dave's MicroBiCore and<br>
MiBiCore circuits for a possible upgrade for my walker "The Incredible<br>
Walking Machine". While doing this I came up with an idea I tried and<br>
would like to share. Maybe this is too digital for BEAMers, all this is<br>
quite new to me and I come from a very digital background. What I have<br>
attempted to do is derive a microcore waveform from a bicore.<br>
Preliminary test seem to work very well. I have not had the time to<br>
investigate a sync circuit but was hoping the preset and clear inputs on<br>
the flip-flops might help with this (and maybe even reverse too). The<br>
"gait switch" should be a voltage sensor the would enable the microcore<br>
mode to save current when the voltage drops. Other fixes are needed to<br>
help reduce current draw but this is a test circuit. I tested this with<br>
my walker chassis teathered to the breadboard and had very good results.<br>
Let me know if you think there is any hope for this circuit. More on The<br>
Incredible Walking Machine<br>
here:http://my.net-link.net/~jbsandcs/beam/walker.html Jeff<br>
<br>
<br>
<br>
<br>
  _____  <br>
<br>
Do You Yahoo!?<br>
Get email alerts & NEW webcam video instant messaging with Yahoo!<br>
Messenger <http://rd.yahoo.com/mail_us/tag/?http://im.yahoo.com/> . <br>
<br>
Yahoo! Groups Sponsor	 <br>
<br>
ADVERTISEMENT<br>
 <br>
<http://rd.yahoo.com/M=178320.1587790.3137798.1261774/D=egroupweb/S=1705<br>
948923:HM/A=766844/R=0/*http://www.fastweb.com/ib/yahoo-57f> 	 <br>
 <br>
<http://us.adserver.yahoo.com/l?M=178320.1587790.3137798.1261774/D=egrou<br>
pmail/S=1705948923:HM/A=766844/rand=388481729> 	<br>
<br>
To unsubscribe from this group, send an email to:<br>
beam-unsubscribe@egroups.com<br>
<br>
<br>
<br>
Your use of Yahoo! Groups is subject to the Yahoo! Terms of Service<br>
<http://docs.yahoo.com/info/terms/> . <br>
 <<bi-mi-core walker.gif>> <br>
<br>
<br>
------------------------ Yahoo! Groups Sponsor ---------------------~--><br>
Learn Trading Tips the Professional Traders Use!<br>
Free Newsletter from Optionetics.com<br>
http://us.click.yahoo.com/q1ufhB/ZR9CAA/ySSFAA/7brrlB/TM<br>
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
