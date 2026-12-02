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
<tr><td>Subject:</td><td>RE: [beam] re: upowvore</td></tr>
<tr><td>Date:</td><td>Fri, 31 Aug 2001 23:13:46 -0700</td></tr>
<tr><td>Previous message:</td><td><a href="read.php?msgID=17223" style="text-decoration:none;color:blue;">[beam] kind of a url problem (was: Announcement: Solarbotics  Experimenter's PCB...feedback?)</a> - Jean auBois</td></tr>
<tr><td>Next message:</td><td><a href="read.php?msgID=17225" style="text-decoration:none;color:blue;">Re: [beam] Announcement: Solarbotics Experimenter's  PCB...feedback?</a> - Dave Hrynkiw</td></tr>
<tr><td bgcolor=#CCCCCC colspan=2>
<font color=#CCCCCC>.<br></font>
Hi Dave,<br>
<br>
FInally had a chance to look at your circuit and so here is some feedback: <br>
<br>
There are some fundamental problems with the upowvore1 design:<br>
<br>
1. The solar cell always charges the cap with the lowest voltage first.<br>
<br>
To fix this multiplex the solar cell charging current to the three supply<br>
caps.<br>
 <br>
2. with non-identical storage cap capacitance values the smaller cap will<br>
fire many times before the larger cap<br>
<br>
The mux alternately applies a voltage from each of two storage cap to the<br>
SE. Let's say that one cap (C1) is slightly smaller and reaches the trigger<br>
voltage first. The SE triggers and the motor starts. This causes the C1<br>
voltage to drop and the solar cell now only charges C1 which has the lowest<br>
voltage until the SE triggers again. The voltage of C1 will always rise<br>
above the larger cap first although the difference will get smaller and<br>
smaller until the large cap fires once.<br>
<br>
To fix see 1<br>
<br>
3. The logic state of one cap is transferred to the other.<br>
<br>
The upower SE has three input states corresponding to the capacitor voltage<br>
waveform<br>
<br>
a. trigger (cap rises above the trigger threshold)<br>
b. trigger latched (cap voltage dropping) <br>
c. reset (cap drops below reset threshold)<br>
d. reset latched (cap voltage rising)<br>
<br>
SEs have only two outputs states: TRIGGERED(output low)/RESET(output high)<br>
<br>
When one cap is triggered and that state is latched by the SE. It is also<br>
transferred into the motor driver enable latch. When the mux samples the<br>
other cap, the SE will not reset since that cap voltage is above the reset<br>
level and the trigger state is transferred to the other motor drive latch.<br>
Similarly whichever cap falls below the reset level causes the SE to reset<br>
and  that state is immidiately transferred to both motor latches. As a<br>
result one cap will stay more or less depleted while the other cap remains<br>
more or less full! and only one motor will receive the lion's share of<br>
power.<br>
<br>
To fix use a special SE with three output states: above trigger<br>
threshold(output low), below reset thrsehold (output high), between<br>
thresholds (output tristate) <br>
<br>
4. The 74HC14 are supposed have a relatively "constant" power supply. But<br>
the HC14 have an output voltage swing larger than the HC244 supply. As a<br>
result the 74HC14 outputs will dump current through the HC244 input<br>
protection diodes. <br>
<br>
To fix this uses large resistors between output and inputs.<br>
<br>
This lowers the HC14 supply but the reverse delay circuits have a stored<br>
charge on the cap. As the HC14 threshold is proportional to the supply<br>
voltage a charging delay circuit will effectively reset as the HC14 supply<br>
voltage drops. Use a modified delay circuit with positive feedback to avoid<br>
this last problem.<br>
<br>
<br>
5. In general, a reverse circuit should not time out while the supply is<br>
charging other wise the reverse delay always times out before the motor<br>
driver is enable again.<br>
<br>
To fix this isolate delay capacitor from delay resistor and delay inverter<br>
input. <br>
<br>
Depending on the final design not all fixes may be required since there is<br>
some overlap in the effect of each fix.<br>
<br>
hope this helps<br>
<br>
regards<br>
<br>
wilf  <br>
 <br>
    <br>
<br>
------------------------ Yahoo! Groups Sponsor ---------------------~--><br>
Get your FREE credit report with a FREE CreditCheck<br>
Monitoring Service trial<br>
http://us.click.yahoo.com/M8mxkD/bQ8CAA/ySSFAA/7brrlB/TM<br>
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
