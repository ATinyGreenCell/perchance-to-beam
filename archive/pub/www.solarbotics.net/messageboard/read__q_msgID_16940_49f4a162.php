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
<tr><td>Date:</td><td>Sat Aug 25, 2001  4:45am</td></tr>
<tr><td>Previous message:</td><td><a href="read.php?msgID=16939" style="text-decoration:none;color:blue;">Re: Robot sized tazer</a> - caf_fred@h...</td></tr>
<tr><td>Next message:</td><td><a href="read.php?msgID=16941" style="text-decoration:none;color:blue;">RE: [beam] Re: Robot sized tazer</a> - Wilf Rigter &lt;wilf.rigter@p...&gt;</td></tr>
<tr><td bgcolor=#CCCCCC colspan=2>
<font color=#CCCCCC>.<br></font>
 Hi Sparky, <br>
<br>
Just enough time for a reply now, with more to come tomorrow night.<br>
<br>
To continue on with the discussion on leakage current: <br>
<br>
A 74HCxx chip used at low frequencies with an input voltage near Vcc or GND<br>
is normally a very low power device requiring little or no supply current.<br>
The chip supply current starts to increase when the voltage at an input pin<br>
is not Vcc or GND. The maximum chip supply current occurs when the input<br>
voltage approaches the switching threshold level. Then the supply current,<br>
or rather the internal leakage current from Vcc to GND, rises dramatically.<br>
For example, a 74HC240 chip with Vcc=5V and Vin =2.5V will have a supply<br>
current of 10-20ma and a  74AC240 chip  with the same Vcc has 40-80ma of<br>
leakage current. THis can be multiplied by the number of pins in that<br>
condition.  At lower Vcc, the supply leakage current is much less dropping<br>
to 1-2ma per input pin at Vcc=2.5V and Vin=1.25V.<br>
<br>
Similar increased supply current problems occur when floating input pins<br>
accumulate a potential near the switching threshold from an electrostatic<br>
charge or stray leakage currents from nearby pins . In addition, there are<br>
cases where an analog voltage is present at the input pin by design for<br>
example a 74HCxx input connected to a slowly charging delay capacitor or a<br>
LDR/PD sensor.<br>
<br>
Even if the HC240 chip is tristated/disabled, this increased supply  current<br>
is not eliminated. <br>
<br>
For solar applications the extra supply drawn by the chip is very<br>
significant especially during charging and every effort must be made to keep<br>
input pin voltages away from the threshold region.<br>
<br>
Some solutions:<br>
<br>
One micropower design uses a narrow pulse generator to sample analog<br>
voltages such as the trigger voltage for a 74HCxx SE thereby reducing the<br>
average leakage current proportional to the duty cycle. (designed in the<br>
past by Steven Bolt and others) <br>
<br>
Add resistors to 74HCxx input pins which are connected to outputs that can<br>
be tri-stated, so that the input pin will be connected to Vcc or GND when<br>
the output is disabled.<br>
<br>
For 74HCxx suspended Bicores that are tristated, connect a diode between on<br>
bicore input (cathode) and the enable pin (anode) so that the bicore inputs<br>
are pulled to Vcc when the bicore is disabled.<br>
<br>
For long delay R/C input pins or for voltage detector circuits, use a<br>
transistor or 1381 front end between the analog voltage and the 74HCxx input<br>
pin.<br>
<br>
For 74HCxx designs with logic pins controlled by an SE, use a variable<br>
threshold or dual 1381 to switch between GND and Vcc to reduce chip supply<br>
leakage current to microamps. <br>
<br>
Each of these ideas can be adapted to a particular application but some<br>
feedback is needed to determine the most appropriate solution. <br>
<br>
regards<br>
<br>
wilf   <br>
<br>
<br>
-----Original Message-----<br>
From: S. G.<br>
To: beam@yahoogroups.com<br>
Sent: 8/24/01 8:16 PM<br>
Subject: [beam] Wilf's 'solar bicore' and high supply leakage<br>
<br>
on 1/08/01 Wilf wrote:<br>
<br>
I have not shown the solution to the intermittent<br>
problem of high supply leakage current caused<br>
by the floating inputs of the bicore and motor<br>
driver stages during the time they are tri-stated.<br>
That is a problem which is never mentioned but<br>
nevertheless very important in efficient SE design.<br>
There area number of ways to deal with this ie high<br>
value resistors to either supply line and grounded<br>
bicores would not have this problem. However the<br>
suspended bicore inputs are problematic because<br>
of the unreferenced high value bias point resistor.<br>
I have some ideas...<br>
<br>
Wilf,  what are your ideas on preventing the leakage?  so far nothing<br>
has been offered on this matter.  but you hinted that you might be rolling<br>
something around in your head...<br>
<br>
please reply!<br>
thanx!<br>
-Sparky<br>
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
