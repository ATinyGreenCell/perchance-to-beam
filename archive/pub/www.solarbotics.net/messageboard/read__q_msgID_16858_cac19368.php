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
<tr><td>Subject:</td><td>Re: [beam] Photopopper Circuit Problem</td></tr>
<tr><td>Date:</td><td>Wed Aug 22, 2001  3:08am</td></tr>
<tr><td>Previous message:</td><td><a href="read.php?msgID=16857" style="text-decoration:none;color:blue;">Re: FEES RECEIVED</a> - NuLynx@a...</td></tr>
<tr><td>Next message:</td><td><a href="read.php?msgID=16859" style="text-decoration:none;color:blue;">Re: [beam] quick s.w.2 kit question</a> - Dave Hrynkiw &lt;sbcrap@s...&gt;</td></tr>
<tr><td bgcolor=#CCCCCC colspan=2>
<font color=#CCCCCC>.<br></font>
At 05:42 PM 8/21/2001, Tai Heng wrote:<br>
>Hi guys, I'm having a little problem with my<br>
>photopopper and maybe you could help.<br>
<br>
From my clipboard file... Regards,<br>
Dave><br>
<br>
Lesson 101 on how to check your Photopopper:<br>
<br>
Preamble: Before doing ANY of the following, sit down with your soldering <br>
iron and re-touch all the solder connections. We find that 90% of the <br>
returns to Solarbotics are fixed in under 30 seconds with nothing more than <br>
a soldering iron and some solder to fix bad solder joints. DO IT. Don't <br>
think He can't mean _MY_ solder connections. Yup, I do. I have seen poor <br>
solder joints on every returned item from somebody who INSISTED that their <br>
soldering is perfect. Another thing - do not be quick to blame your <br>
problems on a faulty component. I have seen exactly 3 bad transistors <br>
_ever_. And NEVER a bad 1381. With that said, let's begin.<br>
<br>
Step 1 - Preparation: Didja mount tactile (touch) sensors on it? Remove <br>
them. It cuts down on the complexity of the debugging task.<br>
<br>
Step 2 - 1381 testing: If it is running in circles (as it most likely is), <br>
that indicates one side is obviously dead, or seriously mistuned. Crank <br>
your trimpot all one way - do you hear a slight buzzing? No? Crank it the <br>
other way. Still no buzzing? That means there's a problem with the <br>
circuitry to the 1381. Inspect your power and ground connections to the 1381.<br>
<br>
If you hear buzzing, that means the 1381 is trying to trigger, but the <br>
solarengine isn't activating. No buzzing = no 1381 action.<br>
<br>
Step 2a - 1381 testing, part deux: Run a jumper from the Vcc (positive) of <br>
your main cap or solarcell to the middle leg of the suspect 1381. This will <br>
effectively bypass all sensory inputs, and FORCE that 1381 to be the one <br>
that will trigger, everytime. Does it work now? Check the IR photodiode - <br>
may be in backwards. Did you forget to install the cap for the 1381? Is the <br>
1381 itself in backwards?<br>
<br>
What, it still doesn't work? Even after checking that there's a positive <br>
voltage on the middle pin of the 1381, and ground to the right-side pin <br>
(viewed pins down, text/flat side facing you)? Hmm. Must be the solarengine<br>
<br>
Step 3 - Solarengine testing: Run a wire from positive and _tap_ the middle <br>
leg pad of the 3904. Do this a few times while watching the motor. Does it <br>
make the motor spin? That's a good sign. Now notice carefully - does it <br>
spin a bit longer after you remove the wire? Good, that means the <br>
Solarengine portion of the circuit is working properly. If it only works <br>
while you are holding the wire to the middle (base) leg of the 3904, that <br>
means the circuit isn't latching, or staying on. Your 3906 should be inspected.<br>
<br>
If you have not found your problem by now, start reinspecting your <br>
handiwork for obvious flaws like a blob of solder bridging solder pads, or <br>
improperly installed components. Did you use glue to install the <br>
electronics? Yes, I have seen this. It doesn't work. So don't do it.<br>
<br>
These are pretty well all the steps we take to diagnose an improperly <br>
behaving PhotoPopper. If none of these work, it's time to start replacing <br>
components. We usually start in this order: the 3906 transistor, the 3904 <br>
transistor, the 1381's small capacitor, the 1381, the 2.2k resistor. It is <br>
useful to note that we have never had to progress further than replacing <br>
the 1381.<br>
<br>
<br>
(What follows here is a more in-depth procedure developed by BEAM Guru, <br>
Wilf Ritger):<br>
<br>
Cap won't charge above .7V, so you likely swapped some of the photopopper<br>
2N3904/3906 connections but which ones?<br>
<br>
Assemble and check a beam circuit one step at a time to catch problems when<br>
they occur and make some notes as you go along to understand how circuit<br>
performance can be affected by each added part.  That way you will have a<br>
better idea how to fix or  fine tune the circuit.<br>
<br>
To assemble and test  a 1381 SE or photopopper SE circuit use the following<br>
steps:<br>
<br>
1. connect solar cell to the cap. Check voltage. Full voltage? Charge up<br>
time?<br>
- if no/slow charging or low voltage check polarity of cap.<br>
<br>
2. touch motor across a fully charged cap. Runs OK? How long?<br>
- not/short running = motor is not efficient, cap is too small<br>
<br>
3. permanently connect the 2N3904 in series with the motor across the cap.<br>
Still charging ok?<br>
- cap not charging = connections/bad transistor<br>
<br>
4. after step 3, with a charged cap, check the operation of the 2N3904 by<br>
touching the 3904 base to the collector with a small screwdriver, jumper<br>
wire, etc. Motor runs OK? How long?<br>
- motor not running = 2N3904 connections swapped, motor inefficient/motor<br>
current too high for 2N3904 try 2N2222<br>
<br>
5. permanently connect the 2.2K and 2N3906 transistor. Touch 3904 base and<br>
emitter together and release. Cap still charging ok?<br>
- cap not charging = check 2.2K and 3906 connections.<br>
<br>
6. after step 5, with a fully charged cap, briefly touch 3904 base and<br>
collector together. Motor should run until cap is discharged.<br>
- motor not running = check 2.2K and 3906 connections.<br>
- motor runs for short time = increase 2.2K to 4.7K - longer run time? -<br>
increase to 10K - longer run time? keep best value.<br>
note - the SE can waste a lot of power (short motor run time) if the base<br>
currents are too high and the 2.2K controls the base current.<br>
<br>
Note - the 1381 SE circuit is also the basic circuit for the photopopper so<br>
both can be checked out the same way but step 7 applies primarily to the<br>
1381SE.<br>
<br>
7.connect 1381 per schematic - motor should pop when cap charges up and 1381<br>
is triggered - repeats at regular intervals.<br>
- cap won't charge = check 1381 connections<br>
- cap still won't charge = briefly touch 3904 base and emitter together -<br>
does it charge and pop only once? no = 1381 not resetting<br>
- cap still won't charge = touch 3904 base and emitter together -does it<br>
charge now? yes = bad 1381<br>
- cap stays fully charged and no motor pop = check 1381 connections / 1381<br>
trigger voltage rating less than voltage on cap? yes=bad 1381<br>
- motor pops once and/or circuit squeals - try different light levels and/or<br>
adjust 2.2K resistor as in step 6<br>
<br>
If step 7 is complete and motor pops over a range of light levels,  then the<br>
1381 SE circuit  is ready to be connected to a solar roller, flag waver,<br>
etc. You can still try optimizing circuit performance by using a 10K pot<br>
instead of the 2.2K resistor and try small tweaks at different settings. For<br>
example, for a solar roller record the time to move 1M  then tweak and check<br>
again. Once the best time is achieved leave the pot setting or measure the<br>
pot value and replace with nearest standard fixed resistor.<br>
<br>
Note - the 1381 SE design can be slightly modified to behave more like a<br>
photopopper and may give better performance by adding a PD (or green LED) in<br>
series with pin 2 of the 1381. This increases the trigger voltage especially<br>
in bright light when there is plenty of solar cell output. Using a green LED<br>
raises the trigger voltage even more and may require a  5V solar cell.<br>
<br>
8. To complete the photopopper circuit assembly insert the PD in series with<br>
the 1381 pin 2.<br>
<br>
use step 7 for debugging but also<br>
<br>
When connected like step 7 works fine but with PD motor pops much slower =<br>
check that the PD is in the right way/solar cell may be too low voltage<br>
type.<br>
<br>
9. add the 100K pot which should not affect the operation<br>
<br>
10. The second side of the photopopper can now be assembled and checked out<br>
using step  2 - 8<br>
<br>
11. add connection to other side of the 100K pot - with popper PD facing a<br>
bright light source, tweak 100K pot until popper waddles in a straight line<br>
towards the light.<br>
- can't adjust pot enough to straighten out popper movement = mismatched PDs<br>
or 1381 types - swap and compare<br>
<br>
congratulations - you have complete the assembly and step by step debugging<br>
along the way.  If you still have problems at least now you ask meaningful<br>
questions<br>
<br>
Instead of:<br>
<br>
I assembled my photopopper and it doesn't work! What should I do?<br>
<br>
Argh! You should have debugged it step by step!<br>
<br>
Then you can ask:<br>
<br>
I am at step 11 but the cap won't charge up what can I do to find the<br>
problem.<br>
<br>
You're almost there! Just use the procedure in step 1, 5 or 7 to debug a cap<br>
that won't charge.<br>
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
