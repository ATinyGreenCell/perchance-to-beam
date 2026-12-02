<html>
<head>
<title>message reader</title>
</head>
<body>

<center>
<table border=1 cellspacing=1 cellpadding=1 bgcolor=#669999 bordercolorlight=#669999 bordercolordark=#669999>
<td>
<table border=0 cellspacing=0 cellpadding=1 width=600 bgcolor=#99CCCC bordercolorlight=#99CCCC bordercolordark=#99CCCC>
<tr><td width=120>From:</td><td>CUNROE@Y...</td></tr>
<tr><td>Subject:</td><td>Re: mibicorev5 - take 2</td></tr>
<tr><td>Date:</td><td>Tue Aug 21, 2001  1:25pm</td></tr>
<tr><td>Previous message:</td><td><a href="read.php?msgID=16823" style="text-decoration:none;color:blue;">Re: [beam] Shok-Popper Question</a> - Pat Nicklas &lt;pn0853@h...&gt;</td></tr>
<tr><td>Next message:</td><td><a href="read.php?msgID=16825" style="text-decoration:none;color:blue;">Grudge Match: BEAM vs. Non-BEAM</a> - Eric Dyer &lt;dyer_eric@h...&gt;</td></tr>
<tr><td bgcolor=#CCCCCC colspan=2>
<font color=#CCCCCC>.<br></font>
just thought i'd add another idea to the awsome little walker deign.  <br>
How hard would it be to make this little thing phototropic?  Is this <br>
a finished design?  i want to add it to my circuits list but don't <br>
want to add something that won't work.<br>
Everyone has done a great job thinking through tis circuit.  I'm with <br>
everyone elese i readd all the post but don't know enough th reply or <br>
someone else responds first so I sit back read all the post and keep <br>
dreaming up robot ideas.<br>
<br>
Chris<br>
<br>
--- In beam@y..., Wilf Rigter <wilf.rigter@p...> wrote:<br>
> <br>
> The idea of walkers using adaptive gait has been discussed numerous <br>
times<br>
> but although the Lobster design was purported to have this <br>
capability there<br>
> have been none since. So when discussing the power requirements for <br>
the<br>
> Incredible walking machine and other SEless solarized walkers (eg <br>
Ian<br>
> Berstein) the power requirements for the diffent gaits was <br>
discussed and the<br>
> oportunity was there to open the subject of multiple gait circuits.<br>
> <br>
> Anyway that was the beginning of the idea and since then others have<br>
> contributed including Dave with his unique mibicore design and his <br>
work on<br>
> synchronizing gait mode transition with the walk cycle.<br>
> <br>
> So to keep the ideas flowing I did a little surgery on that circuit <br>
as shown<br>
> in the attached to bring the parts count down and to illustrate a <br>
simple<br>
> sync circuit. The 2b non-inverting buffer which functions as the<br>
> synchronizing element is used as a latch. On every rising edge of <br>
the slave<br>
> bicore (complementary) output, a 10 us pulse is applied to the <br>
tristate<br>
> enable which unlatches the current state of the 2b buffer and <br>
transfers the<br>
> output of the gait detect/delay circuit to the latch.  <br>
> The output of the latch controls the 1a buffer tristate enable <br>
which when<br>
> low enable the microcore mode and when high enables the bicore <br>
mode.  There<br>
> are a number of 10K resistors AND'd with tristate buffer outputs <br>
which<br>
> combined act as a multiplexer to switch the signal paths for the <br>
two modes<br>
> of pattern generation. <br>
> <br>
> Afaik all of this will work but the allocation of buffers has not <br>
been not<br>
> optimized. <br>
> Btw the unused 2b buffers can be used for motor drivers since the <br>
10us tri<br>
> state will have no effect on that but be careful when using these <br>
fo any<br>
> other switching applications.<br>
> <br>
> regards<br>
> <br>
> wilf  <br>
> <br>
> <br>
> That circuit    <br>
> <br>
> -----Original Message-----<br>
> From: dkbovaird@a...<br>
> To: beam@y...<br>
> Sent: 8/19/01 1:35 PM<br>
> Subject: Re: [beam] mibicorev5 - take 2<br>
> <br>
> Hi Steve, <br>
> <br>
> My understanding was that there were at least two purposes for <br>
switching<br>
> the <br>
> gait mode. One was, to go to a lower power drain mode (microcore) <br>
when<br>
> the <br>
> charge on the cap was getting very low, and the second was to go <br>
into a <br>
> different mode when the bot got stuck (which could cause power <br>
drain) or<br>
> <br>
> encountered terrain which might warrant going into a different <br>
gait. <br>
> <br>
> So the gait switch that's part of Wilf's voltage monitor circuit, I<br>
> thought, <br>
> could be mounted down low on the leg (for example), as a sensor, <br>
rather<br>
> than <br>
> just mounted up in the brain area as a user option type switch. <br>
> <br>
> was my interpretation. <br>
> <br>
> There's always variations on a theme, I could repartition my <br>
circuit to<br>
> only <br>
> use three chips, including the reverse function, if I was willing to<br>
> give up <br>
> the extra gate drive needed for a less efficient motor (and the <br>
> synchroniser). Also even with my three chip design, I'd use about <br>
four <br>
> discretes more than Wilf's design, more or less, but since I got <br>
started<br>
> on <br>
> this thing, even though Wilf's is a more efficient or elegant <br>
design,<br>
> I'll <br>
> continue to completion, what the hey. <br>
> <br>
> It all depends on what you want the thing to do and what tradeoffs<br>
> you're <br>
> willing to live with. <br>
> <br>
> But seriously, your suggestion is entirely doable, why don't you <br>
build<br>
> it, <br>
> and then post the schematic in case others want to duplicate your<br>
> efforts? <br>
> <br>
> There's always room on the village idiots bench that I'm sitting <br>
on, its<br>
> not <br>
> a bad place to kick back and watch the passing scenery. Just <br>
kidding. <br>
> <br>
> I always liked that line, prove to me that you're no fool, walk <br>
across<br>
> my <br>
> swimming pool <br>
> <br>
> I don't know exactly what that has to do with this discussion, but <br>
its<br>
> stuck <br>
> in my mind since I first heard it. <br>
> <br>
> welcome to the world of designers (laundry hangers local 15). <br>
> <br>
> dave. <br>
> <br>
> Yahoo! Groups Sponsor	 <br>
> <br>
> ADVERTISEMENT<br>
>  <br>
> <br>
<http://rd.yahoo.com/M=211550.1562866.3121829.1261774/D=egroupweb/S=17<br>
05<br>
> 948923:HM/A=763352/R=0/*http://www.classmates.com/index.tf?s=5085> <br>
	<br>
  <br>
> <http://us.adserver.yahoo.com/l?<br>
M=211550.1562866.3121829.1261774/D=egrou<br>
> pmail/S=1705948923:HM/A=763352/rand=951595319> 	<br>
> <br>
> To unsubscribe from this group, send an email to:<br>
> beam-unsubscribe@egroups.com<br>
> <br>
> <br>
> <br>
> Your use of Yahoo! Groups is subject to the Yahoo! Terms of Service<br>
> <http://docs.yahoo.com/info/terms/> .<br>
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
