<html>
<head>
<title>message reader</title>
</head>
<body>

<center>
<table border=1 cellspacing=1 cellpadding=1 bgcolor=#669999 bordercolorlight=#669999 bordercolordark=#669999>
<td>
<table border=0 cellspacing=0 cellpadding=1 width=600 bgcolor=#99CCCC bordercolorlight=#99CCCC bordercolordark=#99CCCC>
<tr><td width=120>From:</td><td>Bruce Robinson <Bruce_Robinson@t...></td></tr>
<tr><td>Subject:</td><td>Re: [beam] Beam. Help!</td></tr>
<tr><td>Date:</td><td>Wed Aug 22, 2001  8:22pm</td></tr>
<tr><td>Previous message:</td><td><a href="read.php?msgID=16874" style="text-decoration:none;color:blue;">Re: [beam] stupid synchroniser</a> - Bruce Robinson &lt;Bruce_Robinson@t...&gt;</td></tr>
<tr><td>Next message:</td><td><a href="read.php?msgID=16876" style="text-decoration:none;color:blue;">Re: Beam. Help!</a> - Eric Seale &lt;Eric.Seale@p...&gt;</td></tr>
<tr><td bgcolor=#CCCCCC colspan=2>
<font color=#CCCCCC>.<br></font>
Hank Miller wrote:<br>
> <br>
> When he talks about testing the microcore, with the PIC and PNC<br>
> switch, what does he mean?<br>
<br>
The PIC (Pulse Initiating Circuit) injects a pulse into the microcore.<br>
It's only needed if you manage to suppress all the pulses. The PNC<br>
(Pulse Neutralzing Circuit) is what we now call the Nu neuron, and in<br>
the micorcore it is used to kill off the extra pulse you get you first<br>
fire up the microcore.<br>
<br>
 Is ti a real switch that you turn on anf off?<br>
<br>
For testing and playing around, yes. Or you can just touch a wire to the<br>
circuit. Connect one end of the wire to Vcc (+) and touch it to one of<br>
the inverter inputs and hold it there. The neuron you're touching will<br>
switch on and stay on. You'll see the other pulse move around the<br>
micorcore until it gets to the neuron you're touching, where it gets<br>
absorbed. When you realease the wire, the remaining pulse beings to move<br>
around the microcore. This is how a PIC works.<br>
<br>
To simulate the PNC do the same thing, but this time with a wire<br>
connected to ground. This will eat pulses as the come around, until<br>
the microcore is dead. No activity. To get it going again, use your PIC<br>
wire.<br>
<br>
When you're done playing and you have a good idea of how these things<br>
work, then you can look at adding a circuit to do the same thing.<br>
However, the PNC/PIC circuit idea is pretty much obsolete. Wilf's<br>
PNC-free microcore adds just two diodes to the basic microcore to cause<br>
it to instantly start up with exactly one pulse every time.<br>
<br>
 And also, the 74als245,The octal bus Transeiver, is that the<br>
> same as what solarbotics  has?<br>
<br>
The ALS family isn't used much any more. Use a 74AC245 or a 74AC240 to<br>
drive a smallish motor.<br>
<br>
 Where can I attatch a reverser and tactile sensor and photodiodes<br>
> to The miller microcore?<br>
<br>
The reverser goes between ONE of the motor drivers and the two micorcore<br>
neurons it connects to. Easy enough to do. Tactile sensors are usually<br>
used to trigger a reverser circuit. Photodiodes can cause the walker to<br>
take bigger steps on one side, causing it to turn (slowly). These are<br>
all add-ons to the basic microcore. I'd suggest you play around with the<br>
microcore a lot and really try to get a feel for how it's working. Try<br>
changing the value of ONE of the Neuron resistors to see how a turning<br>
circuit would affect it. If you're using LEDs to tell you what's<br>
happening, try doubling the value of a resistor, or halving it.<br>
<br>
Bruce<br>
<br>
	<br>
</td></tr>
</table>
</td>
</table>
</center>
</body>
</html>
