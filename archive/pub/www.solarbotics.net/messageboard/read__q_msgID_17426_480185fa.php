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
<tr><td>Subject:</td><td>Re: [beam] 1381 Bicore with Sync</td></tr>
<tr><td>Date:</td><td>Mon, 3 Sep 2001 11:01:27 -0700 (PDT)</td></tr>
<tr><td>Previous message:</td><td><a href="read.php?msgID=17425" style="text-decoration:none;color:blue;">RE: [beam] pentavore</a> - Wilf Rigter</td></tr>
<tr><td>Next message:</td><td><a href="read.php?msgID=17427" style="text-decoration:none;color:blue;">RE: [beam] 1381 Bicore with Sync</a> - Wilf Rigter</td></tr>
<tr><td bgcolor=#CCCCCC colspan=2>
<font color=#CCCCCC>.<br></font>
Thanks Wilf,<br>
<br>
Looks great. I'll have to give it a try and then I'll<br>
have something to send to all the folks who want to<br>
duplicate the Incredible Walking Machine but can't get<br>
the low current motors.<br>
<br>
Jeff<br>
<br>
--- Wilf Rigter <wilf.rigter@&#8230;> wrote:<br>
> <br>
> After some experimentation with 1381 control of<br>
> bicores (for walkers,<br>
> crawlers, swimmers, rollers) I found a simple<br>
> circuit which I would like to<br>
> share with you.<br>
> <br>
> It works as follows:<br>
> <br>
> Single 1381 Bicore with synchronizing: <br>
> <br>
> The 1381 Sync SE v2.0 uses part of a 74AC240 chip<br>
> for the latch function<br>
> normally provided by two transistors. Four of the<br>
> inverters are enabled with<br>
> pin 1 connected to GND. The latch uses a pair of<br>
> cross coupled inverters and<br>
> a grounded (actually a positive referenced) bicore<br>
> uses the second pair. The<br>
> bicore is disabled when one 3M timing resistor is<br>
> grounded. The latch and<br>
> bicore use uA standby current during charging.  <br>
> <br>
> The remaining four 74AC240 inverters are used as<br>
> motor drivers with pin 19<br>
> used as a tristate enable pin.<br>
> <br>
> When the solar cell charges up the main storage<br>
> capacitor (0.047F-1.0F) to<br>
> above the 1381 trigger threshold, it turns on and<br>
> the 1381 high output is<br>
> coupled through the OR diode to SET input (pin 2) of<br>
> the SE latch.<br>
> <br>
> Once the latch is set, output pin 18 goes active low<br>
> which enables the motor<br>
> drivers and turns on the LED. Pin 18 is also<br>
> connected through a 10K<br>
> resistor to the second inverter input pin 4 which<br>
> makes latch output pin 16<br>
> go high providing positive DC feedback through the<br>
> 10K resistor to pin 2 and<br>
> providing the enable reference voltage for the<br>
> Bicore timing resistor.  Once<br>
> triggered the 1381 remains on until the capacitor<br>
> voltage drops about 100mV.<br>
> This difference between the trigger and the reset<br>
> voltage is called the<br>
> hysteresis voltage. <br>
> <br>
> While the latch is set, the storage capacitor<br>
> delivers current through the<br>
> motor drivers. The capacitor should be large enough<br>
> to provide enough<br>
> current for one or more full leg cycles while the<br>
> capacitor voltage drops<br>
> 100mV. This means a gold cap of at least 0.047F.<br>
> When the capacitor  voltage<br>
> drops below the 1381 reset threshold, the 1381<br>
> output goes low but the latch<br>
> remains set through the feedback resistor from pin<br>
> 16. <br>
> <br>
> The latch remains set until reset by a synchronizing<br>
> pulse from the bicore.<br>
> The rising edge of bicore ouput pin 14, coupled<br>
> through a small (0.01uF) cap<br>
> to pin 4 of the latch, causes the latch to reset and<br>
> the motor drivers to<br>
> tri-state. <br>
> <br>
> Once the latch is reset, the Bicore is disabled<br>
> while the main storage<br>
> capacitor recharges from the solar cell. As a result<br>
> the bicore always<br>
> starts and ends with pin 12 low and pin 14 high and<br>
> always generates an<br>
> integer number of complete steps before the SE<br>
> resets for efficient<br>
> synchronized operation of the legs.<br>
> <br>
> Various combinations of motors and capacitors with a<br>
> 5V solar cell and a 60W<br>
> lamp at 12 inches gave results of one step every 5<br>
> seconds and a full 10<br>
> step sequence once a minute.   <br>
> <br>
> This basic design is easy to understand and<br>
> illustrates the principle of an<br>
> SE latch triggered by voltage and reset by a sync<br>
> pulse. The sync pulse in<br>
> the circuit example is from a bicore but a signal<br>
> from the end of a<br>
> microcore or Nv branch sequence can also be used.<br>
> <br>
> enjoy<br>
> <br>
> wilf  <br>
> <br>
> <br>
<br>
> ATTACHMENT part 2 application/octet-stream name=1381<br>
Sync SE v2.gif<br>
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
