<html>
<head>
<title>gene.solarbotics.net | ANT</title>
<META http-equiv="Content-type" content="text/html; charset=ISO-8859-1">
<META http-equiv="Pragma" content="no-cache">
<META http-equiv="Expires" content="0">
<META name="Robots" content="index,follow">
<META name="Description" content="ANT is a 2-motor 4-leg bicore walker inspired by biological product, ant. ANT is built based on the BEAM technology.">
<style>
A:link {
    color: #FFCC33;
    text-decoration: none;
    font-weight: normal;
}
A:visited {
    color: #FFCC33;
    text-decoration: none;
    font-weight: normal;
}
A:active {
    color: #FFCC33;
    text-decoration: none;
    font-weight: normal;
}
A:hover {
    color: #FFFF33;
    text-decoration: underline;
    font-weight: normal;
}
</style>
<script language="javascript" type="text/javascript">
<!--
function popup (url, desc) {
	window.open('view.php?img=' + url + '&desc=' + desc, 'popup', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=no,width=700,height=580');
}
//-->
</script>
</head>
<body bgcolor="#111111" style="color:#FFFFFF; font-family:Verdana, Arial, Helvetica, sans-serif">
<table width="100%" height="100%" border="1" style="font-size:12; border-collapse:collapse" bordercolor="#333333" cellpadding="5" cellspacing="0">
<tr><td width="3%">&nbsp;</td><td><img border="0" src="images/left.gif"> <a href="index.php">Home</a></td></tr>
<tr height="100%"><td>&nbsp;</td>
<td align="center">
<table border="1" style="font-size:12; border-collapse:collapse" bordercolor="#333333" cellpadding="5" cellspacing="0">
<tr><td align="center">ANT - Bicore Walker <img border="0" src="images/right.gif"> Schematic</td></tr>
<tr><td bgcolor="#000000">
<img src="images/schematics/ant.png">
</td></tr>
</table>
<br><div align="left" style="font-size:11px; line-height:1.5; text-align:justify">
ANT is a 2-motor 4-leg walker based on master-slave dual bicore architecture.
The circuit design is inspired by <a href="http://www.robotdirectory.org/details.cfm?id=144&cat=2">Tom Gray's "Springtail"</a> .
The original circuit by Gray is available <a href="http://www.solarbotics.net/library/circuits/bot_walker_grayJunkbot.html">here</a>.
Apparently, Gray came up with this circuit subsequent to the mod challenge given by the <a href="http://junkbots.solarbotics.com/">"Junkbots, Bugbots, and Bots on Wheels"</a> book.
ANT's circuit is almost the same circuit used in Gray's Springtail.
The only difference is the turn switch which is using SPST instead of SPDT orientation found in Gray's circuit.
This allows the use of BEAM style tactile sensor (spring).
A little modification to the turn circuit gives a short delay of turning (Contributed by Wilf!).
Signal smoothing resistor, 10K, is added for each reverse switch (as recommended by Junkbot book) to ignore accidental trigger.
0.1uF ceramic cap. across the motor acts as a noise filter.
Both motors are modified (internal PCB removed) <a href="http://www.gwsus.com/english/product/servo/sub%20micro.htm">GWS sub-micro servo model "Naro Pro/Std"</a> (D:27.0*12.7*24.65mm @ W:13.00g).
</div>
</td>
</tr>
<tr>
<td>&nbsp;</td>
<td align="right">
<img border="0" src="images/down.gif"> <a href="#bottom">Gallery</a>
</td>
</tr>
</table>
<br>
<table width="100%" height="100%" border="1" style="font-size:12; border-collapse:collapse" bordercolor="#333333" cellpadding="5" cellspacing="0">
<tr>
<td width="3%">&nbsp;</td>
<td>
<table width="100%" border="0" style="font-size:12" cellpadding="0" cellspacing="0">
<tr>
<td><img border="0" src="images/left.gif"> <a href="index.php">Home</a></td>
<td align="right"><img border="0" src="images/up.gif"> <a href="#top">Schematic</a></td>
</tr>
</table>
</td>
</tr>
<tr height="100%"><td>&nbsp;</td>
<td align="center">
<table border="1" style="font-size:12; border-collapse:collapse" bordercolor="#333333" cellpadding="5" cellspacing="0">
<tr><td align="center">ANT - Bicore Walker <img border="0" src="images/right.gif"> Gallery</td></tr>
<tr>
<td bgcolor="#000000">
<table style="font-size:12; border-collapse:collapse" bordercolor="#333333" cellpadding="2" cellspacing="0">
<tr align="center">
<td><a href="/ant.php#bottom" onClick="popup('images/ant/body.png', 'Body assembly, without leg attached')"><img src="images/ant/thumbs/body.jpg" border="0"><br>- 01 -</a></td>
<td><a href="/ant.php#bottom" onClick="popup('images/ant/battery_up.png', 'Full body assembly with batteries (slided into heat shrink tube) and legs')"><img src="images/ant/thumbs/battery_up.jpg" border="0"><br>- 02 -</a></td>
<td><a href="/ant.php#bottom" onClick="popup('images/ant/body_bottom.png', 'Underneath the hood')"><img src="images/ant/thumbs/body_bottom.jpg" border="0"><br>- 03 -</a></td>
<td><a href="/ant.php#bottom" onClick="popup('images/ant/battery.png', 'ANT is powered by 3.6V @ 600mAh NiMH battery pack (1.2V x 3)')"><img src="images/ant/thumbs/battery.jpg" border="0"><br>- 04 -</a></td>
</tr>
<tr align="center">
<td><a href="/ant.php#bottom" onClick="popup('images/ant/bicore_bottom.png', 'Bicore circuit - can act as a master or slave bicore')"><img src="images/ant/thumbs/bicore_bottom.jpg" border="0"><br>- 05 -</a></td>
<td><a href="/ant.php#bottom" onClick="popup('images/ant/bicore_top.png', 'Top view of the bicore circuit')"><img src="images/ant/thumbs/bicore_top.jpg" border="0"><br>- 06 -</a></td>
<td><a href="/ant.php#bottom" onClick="popup('images/ant/bicore_set.png', 'Master/slave bicore set - to drive front and rear servo')"><img src="images/ant/thumbs/bicore_set.jpg" border="0"><br>- 07 -</a></td>
<td><a href="/ant.php#bottom" onClick="popup('images/ant/tactile_sensor.png', 'Typical BEAM sytle tactile sensor')"><img src="images/ant/thumbs/tactile_sensor.jpg" border="0"><br>- 08 -</a></td>
</tr>
<tr align="center">
<td><a href="/ant.php#bottom" onClick="popup('images/ant/tentacle_joint.png', 'Rear tentacle - no useful function at the moment except for aesthetic purpose :)')"><img src="images/ant/thumbs/tentacle_joint.jpg" border="0"><br>- 09 -</a></td>
<td><a href="/ant.php#bottom" onClick="popup('images/ant/body_joint.png', 'These are bolts used to connect motherboard to CPU case - they are soldered together to complete the joint')"><img src="images/ant/thumbs/body_joint.jpg" border="0"><br>- 10 -</a></td>
<td><a href="/ant.php#bottom" onClick="popup('images/ant/leg_joint.png', 'Copper part of electrical terminal block is used to connect the leg to the servo horn')"><img src="images/ant/thumbs/leg_joint.jpg" border="0"><br>- 11 -</a></td>
<td><a href="/ant.php#bottom" onClick="popup('images/ant/kit.png', 'Ready to assemble! The ANT Kit :)')"><img src="images/ant/thumbs/kit.jpg" border="0"><br>- 12 -</a></td>
</tr>
</table>
</td>
</tr>
<tr><td align="right"><i>click on the image to view it at 640 x 480 pixels resolution with description</i></td></tr>
</table>
</td>
</tr>
<tr>
<td>&nbsp;</td>
<td align="right"><a name="bottom"></a>
	<!-- # of visits since April 2005 //-->
	<script type="text/javascript" language="javascript">var sc_project=639342; var sc_partition=5; var sc_security="a4448d96";</script>
	<script type="text/javascript" language="javascript" src="http://www.statcounter.com/counter/counter.js"></script>
	<noscript><a href="http://www.statcounter.com/" target="_blank"><img src="http://c6.statcounter.com/counter.php?sc_project=639342&amp;java=0&amp;security=a4448d96" alt="free website stats program" border="0"></a></noscript>
</td>
</tr>
</table>
</body>
</html>