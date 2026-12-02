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
<tr><td>Subject:</td><td>[beam] 1381 Bicore with Sync</td></tr>
<tr><td>Date:</td><td>Mon, 3 Sep 2001 09:32:53 -0700</td></tr>
<tr><td>Previous message:</td><td><a href="read.php?msgID=17422" style="text-decoration:none;color:blue;">Re: [beam] Re: Robot sized &quot;tazer&quot;</a> - Ori</td></tr>
<tr><td>Next message:</td><td><a href="read.php?msgID=17424" style="text-decoration:none;color:blue;">Re: [beam] Walker freeform ?s</a> - Christian Bingham</td></tr>
<tr><td bgcolor=#CCCCCC colspan=2>
<font color=#CCCCCC>.<br></font>
After some experimentation with 1381 control of bicores (for walkers,<br>
crawlers, swimmers, rollers) I found a simple circuit which I would like to<br>
share with you.<br>
<br>
It works as follows:<br>
<br>
Single 1381 Bicore with synchronizing: <br>
<br>
The 1381 Sync SE v2.0 uses part of a 74AC240 chip for the latch function<br>
normally provided by two transistors. Four of the inverters are enabled with<br>
pin 1 connected to GND. The latch uses a pair of cross coupled inverters and<br>
a grounded (actually a positive referenced) bicore uses the second pair. The<br>
bicore is disabled when one 3M timing resistor is grounded. The latch and<br>
bicore use uA standby current during charging.  <br>
<br>
The remaining four 74AC240 inverters are used as motor drivers with pin 19<br>
used as a tristate enable pin.<br>
<br>
When the solar cell charges up the main storage capacitor (0.047F-1.0F) to<br>
above the 1381 trigger threshold, it turns on and the 1381 high output is<br>
coupled through the OR diode to SET input (pin 2) of the SE latch.<br>
<br>
Once the latch is set, output pin 18 goes active low which enables the motor<br>
drivers and turns on the LED. Pin 18 is also connected through a 10K<br>
resistor to the second inverter input pin 4 which makes latch output pin 16<br>
go high providing positive DC feedback through the 10K resistor to pin 2 and<br>
providing the enable reference voltage for the Bicore timing resistor.  Once<br>
triggered the 1381 remains on until the capacitor voltage drops about 100mV.<br>
This difference between the trigger and the reset voltage is called the<br>
hysteresis voltage. <br>
<br>
While the latch is set, the storage capacitor delivers current through the<br>
motor drivers. The capacitor should be large enough to provide enough<br>
current for one or more full leg cycles while the capacitor voltage drops<br>
100mV. This means a gold cap of at least 0.047F. When the capacitor  voltage<br>
drops below the 1381 reset threshold, the 1381 output goes low but the latch<br>
remains set through the feedback resistor from pin 16. <br>
<br>
The latch remains set until reset by a synchronizing pulse from the bicore.<br>
The rising edge of bicore ouput pin 14, coupled through a small (0.01uF) cap<br>
to pin 4 of the latch, causes the latch to reset and the motor drivers to<br>
tri-state. <br>
<br>
Once the latch is reset, the Bicore is disabled while the main storage<br>
capacitor recharges from the solar cell. As a result the bicore always<br>
starts and ends with pin 12 low and pin 14 high and always generates an<br>
integer number of complete steps before the SE resets for efficient<br>
synchronized operation of the legs.<br>
<br>
Various combinations of motors and capacitors with a 5V solar cell and a 60W<br>
lamp at 12 inches gave results of one step every 5 seconds and a full 10<br>
step sequence once a minute.   <br>
<br>
This basic design is easy to understand and illustrates the principle of an<br>
SE latch triggered by voltage and reset by a sync pulse. The sync pulse in<br>
the circuit example is from a bicore but a signal from the end of a<br>
microcore or Nv branch sequence can also be used.<br>
<br>
enjoy<br>
<br>
wilf  <br>
<br>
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
</td></tr>
</table>
</td>
</table>
</center>
</body>
</html>
