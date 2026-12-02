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
<tr><td>Subject:</td><td>MicroBiCore V3.0</td></tr>
<tr><td>Date:</td><td>Thu Aug 16, 2001  4:16am</td></tr>
<tr><td>Previous message:</td><td><a href="read.php?msgID=16621" style="text-decoration:none;color:blue;">Re: [beam] ShokPopper/Shok Photohead schematics</a> - S. G. &lt;sgarvin@a...&gt;</td></tr>
<tr><td>Next message:</td><td><a href="read.php?msgID=16623" style="text-decoration:none;color:blue;">Re: [beam] MicroBiCore V3.0</a> - Jesse W. &lt;osmodiar@v...&gt;</td></tr>
<tr><td>Attachment:</td><td><a href="/binaries/16622-microbicore31.gif">16622-microbicore31.gif</a></td></tr>
<tr><td bgcolor=#CCCCCC colspan=2>
<font color=#CCCCCC>.<br></font>
Hello Bruce and all,<br>
<br>
Talk about a blooper! MicroBiCore V2.1 (based on Bruce's concept) works just<br>
fine and thus far is the simplest gait changer with reverse. <br>
<br>
MicorBiCore V2.2 has the advantage of generating the 1 of 4 active low<br>
microcore pattern. <br>
<br>
Note that in generating microcore signals from a MS bicore, adjusting the<br>
pulsewidth of either slave or master bicore affects two legs at a time.<br>
<br>
Enter MicroBiCore 3.0 (as shown in the attached). It has the microcore as<br>
the central pattern generator and uses selectable active low wired OR of<br>
adjacent microcore outputs to generate the overlapping bicore pattern. This<br>
circuit also uses just 2 chips but a 3rd chip would be needed for reverse.<br>
Unlike previous circuits I had to use a 74HC244 tristate non-inverting<br>
buffer to OR with the non-inverting signals passing through the 10K<br>
resistors. <br>
<br>
Next I have attached MicroBiCoreV3.1 which is similar to V3.0 but includes<br>
reversing. V3.1 does the active low wired OR thing with 4 NPN transistors!<br>
Also check out the reversing mux which uses the non-inverting buffers. If<br>
you don't have the 74AC244 on hand V3.1, you can use a 74AC240 instead but<br>
the reverser must be slighly rewired (swap A and C connections at the<br>
inputs) to the conventional Matt mux design. <br>
With single motor driver output buffers the output drive is reduce<br>
correspondingly. Still working on the synchronizing part. <br>
<br>
enjoy<br>
<br>
wilf<br>
<br>
-----Original Message-----<br>
From: Wilf Rigter<br>
To: ''beam@yahoogroups.com ' '<br>
Sent: 8/14/01 4:38 PM<br>
Subject: RE: [beam] Bi/MicroCore Solar  Walker - Additional correspondence<br>
<br>
By now everyone probably gloating having figured out the MicorBiCore<br>
V2.1 won't work as advertised. <br>
<br>
Not!<br>
<br>
	<br>
</td></tr>
</table>
</td>
</table>
</center>
</body>
</html>
