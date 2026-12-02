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
<tr><td>Subject:</td><td>Bi/MicroCore Solar Walker - Additional correspondence</td></tr>
<tr><td>Date:</td><td>Tue Aug 14, 2001  9:55pm</td></tr>
<tr><td>Previous message:</td><td><a href="read.php?msgID=16573" style="text-decoration:none;color:blue;">Bi/MicroCore Solar Walker - was RE: [beam] Re: solar walker s</a> - Ivan Ivanov &lt;iscrow@b...&gt;</td></tr>
<tr><td>Next message:</td><td><a href="read.php?msgID=16575" style="text-decoration:none;color:blue;">RE: [beam] Bi/MicroCore Solar Walker - Additional correspondence</a> - Wilf Rigter &lt;wilf.rigter@p...&gt;</td></tr>
<tr><td>Attachment:</td><td><a href="/binaries/16574-MicroBiCore21.gif">16574-MicroBiCore21.gif</a></td></tr>
<tr><td bgcolor=#CCCCCC colspan=2>
<font color=#CCCCCC>.<br></font>
Hi Ivan,<br>
<br>
Thanks for the graphical analysis of the MicroBiCore motor patterns!<br>
<br>
While I wasn't watching the correspondence has unintentionally moved off<br>
list. Sorry about that. <br>
<br>
Bruce replied to me privately with essentially the same commment as you and<br>
I replied to him with a solution. To keep everyone in the loop I have<br>
attached Bruce's original conceptual drawing and our subsequent emails. <br>
<br>
regards<br>
<br>
wilf<br>
<br>
-----Original Message-----<br>
From: Ivan Ivanov<br>
To: beam@yahoogroups.com<br>
Sent: 8/14/01 1:32 PM<br>
Subject: Bi/MicroCore Solar  Walker -  was RE: [beam] Re: solar walker s<br>
<br>
Two questions here. What was Bruce's idea? For some reason I can't find<br>
the message he posted. wilf, I suppose the schematic you posted is based on<br>
that?<br>
<br>
----------------------------------------------------------------<br>
<br>
-----Original Message----- <br>
From: Bruce Robinson <br>
To: Wilf Rigter <br>
Sent: 8/13/01 8:40 PM <br>
Subject: Re: Microcore-pattern bicore. <br>
<br>
Wilf Rigter wrote: <br>
> <br>
> Attached find a simple implimentation. Synchronizing is next. <br>
<br>
Hey, that's too easy, Wilf! (And wrong, unfortunately -- I nearly made <br>
the same mistake when transposing my notes into a diagram late last <br>
night). Check out the motor connections again -- in the microcore <br>
pattern both motors have one connection to the same side of the slave <br>
bicore -- the other side of the slave bicore isn't connected at all. <br>
<br>
This tends to complicate things quite a bit -- I haven't managed it yet <br>
with just two ICs. <br>
<br>
Bruce <br>
Oh no! <br>
<br>
You mean too easy like this. <br>
<br>
(g) <br>
<br>
wilf <br>
<br>
-----Original Messages----- <br>
<br>
From: Bruce Robinson <br>
To: Wilf Rigter <br>
Sent: 8/13/01 8:40 PM <br>
Subject: Re: Microcore-pattern bicore. <br>
<br>
Wilf Rigter wrote: <br>
> <br>
> Attached find a simple implimentation. Synchronizing is next. <br>
<br>
Hey, that's too easy, Wilf! (And wrong, unfortunately -- I nearly made <br>
the same mistake when transposing my notes into a diagram late last <br>
night). Check out the motor connections again -- in the microcore <br>
pattern both motors have one connection to the same side of the slave <br>
bicore -- the other side of the slave bicore isn't connected at all. <br>
<br>
This tends to complicate things quite a bit -- I haven't managed it yet <br>
with just two ICs. <br>
<br>
Bruce <br>
<br>
From:  Wilf Rigter    <br>
To:  'Bruce Robinson '; Wilf Rigter   <br>
Subject:  RE: Microcore-pattern bicore.   <br>
Sent:  8/13/01 9:01 PM <br>
 <br>
Oh no! <br>
<br>
You mean too easy like this. (microbicore21.gif)<br>
<br>
(g) <br>
<br>
wilf <br>
<br>
From:  Bruce Robinson <br>
To:  Wilf Rigter   <br>
Subject:  Re: Microcore-pattern bicore.   <br>
Sent:  8/13/01 9:21 PM <br>
 <br>
<br>
<br>
You got it! <br>
<br>
My problem was A) I was trying to avoid the slight current loss through <br>
the 10k bypass resistors (solar, y'know), and B) when I did think of it, <br>
I was locked into the classic reverser mindset -- resistors in parallel <br>
with inverters. <br>
<br>
There is another implementation (but not with two chips -- so far) <br>
whereby you build two parallel bicores on two halves of '240 chip, <br>
sharing resistors and caps, but connected to different drivers. Enable <br>
whichever chip half you want. However, I like your version better <br>
because you don't entirely loose the impulse pattern. <br>
<br>
Synchronizing the legs might be just a matter of delaying the microcore <br>
pattern enable until everything is at the right point in the cycle. <br>
<br>
Bruce <br>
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
