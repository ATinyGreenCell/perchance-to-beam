<?xml version="1.0" encoding="iso-8859-1"?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

	<head>
		<META name="verify-v1" content="heZuE4R3CKTNL4c698kT1rKiRFrfXk3rTe15p3V/QHs=" />
		<meta http-equiv="content-type" content="text/html;charset=iso-8859-1"/>
		<title>TheDailyGrind Homepage</title>
		<link href="stylesheet.css" rel="stylesheet" media="screen"/>
		
		<script src="http://www.google-analytics.com/urchin.js" type="text/javascript"></script>
		<script type="text/javascript">
			_uacct = "UA-1480068-1";
			urchinTracker();
		</script>
		<script type="text/javascript" language="Javascript">
		
			function init() {
			
				updateClockDisplay();
				setInterval(function() { updateClockDisplay(); }, 1000);
			
			}
			
			function updateClockDisplay() {
			
				var now = new Date();
				
				var hours = now.getHours();
				var minutes = now.getMinutes();
				var seconds = now.getSeconds();
				
				var clockString = ((hours < 10) ? "0" + hours : hours) + "." + ((minutes < 10) ? "0" + minutes : minutes) + "." + ((seconds < 10) ? "0" + seconds : seconds);
				document.getElementById('clock').innerHTML = clockString;
			
			}
		
		
		</script>
	</head>

	<body onLoad="init();">

	<div class="global_content_outer_container">

	<div class="global_header">
		<img src="gfx/Header_v2.png" alt="" width="750" height="250" />
	</div>
	
	<div id="clock" class="clock"></div>

	

<div class="global_menu">

<a href="/TheDailyGrind/index.php?page=welcome">Welcome</a> | <a href="/TheDailyGrind/index.php?page=docs">Docs</a> | <a href="/TheDailyGrind/index.php?page=history">History</a> | <a href="/TheDailyGrind/index.php?page=download">Download</a> | <a href="/TheDailyGrind/index.php?page=donate">Donate</a> | <a href="/TheDailyGrind/index.php?page=credits">Credits</a>

</div>
<div class="body_container">

<h1>Credits</h1>

<table style="width: 750px;" border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td style="width: 16px; height: 16px; background-image: url('gfx/container_topleft.png');"><!-- //--></td>
		<td style="height: 16px; background-image: url('gfx/container_top.png'); background-repeat: repeat-x;"><!-- //--></td>
		<td style="width: 16px; height: 16px; background-image: url('gfx/container_topright.png');"><!-- //--></td>
	</tr>
	<tr>
		<td style="width: 16px; height: 16px; background-image: url('gfx/container_left.png');"><!-- //--></td>
		<td style="background-color: #EBEFF2;">

<strong>Author:</strong><br />
Programming and artwork by Thomas Pilgaard Miller.
<br /><br />
You are welcome to contact me at <a href="mailto:&#116;hed&#97;&#105;&#108;&#121;&#103;&#114;&#105;&#110;&#100;&#64;&#109;i&#99;r&#111;&#99;o&#114;&#101;&#46;&#100;&#107;">&#116;hed&#97;&#105;&#108;&#121;&#103;r&#105;&#110;&#100;&#64;&#109;i&#99;&#114;&#111;c&#111;&#114;&#101;&#46;&#100;k</a> with feature requests, suggestions for improvements, bugs to report or for any other reason I haven't thougth of.
<br /><br />
<strong>Many thanks:</strong><br />
<ul>
	<li><a href="http://homepage.mac.com/sabulatodd/Menu66.html" target="_blank">Todd Papke</a></li>
	<li>Josh Heyer</li>
	<li>Peter Fizgal</li>
	<li>Justin Davidson</li>
</ul>
<strong>Testers:</strong><br />
<ul>
<li><a href="http://theundersigned.net/" target="_blank">Silkjaer</a></li>
<li>kbs</li>
<li>jens-peter</li>
<li><a href="http://luckysoftware.dk" target="_blank">ptx</a></li>
<li>bitkid</li>
<li>Josh Heyer</li>
<li>Peter Fizgal</li>
<li>Justin Davidson</li>
<li>Sozz</li>
</ul>
		</td>
		<td style="width: 16px; height: 16px; background-image: url('gfx/container_right.png');"><!-- //--></td>
	</tr>
	<tr>
		<td style="width: 16px; height: 16px; background-image: url('gfx/container_bottomleft.png');"><!-- //--></td>
		<td style="height: 16px; background-image: url('gfx/container_bottom.png'); background-repeat: repeat-x;"><!-- //--></td>
		<td style="width: 16px; height: 16px; background-image: url('gfx/container_bottomright.png');"><!-- //--></td>
	</tr>
</table>

</div>

	</div>

	</body>

</html>