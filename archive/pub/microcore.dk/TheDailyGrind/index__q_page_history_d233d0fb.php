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

<h1>History</h1>

<table style="width: 750px;" border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td style="width: 16px; height: 16px; background-image: url('gfx/container_topleft.png');"><!-- //--></td>
		<td style="height: 16px; background-image: url('gfx/container_top.png'); background-repeat: repeat-x;"><!-- //--></td>
		<td style="width: 16px; height: 16px; background-image: url('gfx/container_topright.png');"><!-- //--></td>
	</tr>
	<tr>
		<td style="width: 16px; height: 16px; background-image: url('gfx/container_left.png');"><!-- //--></td>
		<td style="background-color: #EBEFF2;">

<h2>Known issues</h2>
Creating multiple instances of TheDailyGrind will corrupt timers across instances. Until this has been remedied with an upcoming release please do not create more than one instance of TheDailyGrind.
<br /><br />

<h2>Version2.0.2</h2>
<ul>
	<li>Fix for a bug that under certain circumstances would render the add button useless</li>
</ul>

<h2>Version2.0.1</h2>
<ul>
	<li>Fix for a bug that would garble the user interface when adding new trackers</li>
	<li>Fix for a bug that would apply a non-existent label color to a tracker label when certain conditions were met
</ul>

<h2>Version2.0</h2>
<ul>
	<li>Drag and drop reordering of trackers</li>
	<li>Edit hours, minutes seconds fields</li>
	<li>Drawer like settings interface with additional functionality</li>
	<li>Label tracker by color</li>
	<li>Reset timer</li>
	<li>Date created / last changed fields</li>
	<li>Alt-key activated button functions
		<ul>
			<li>Alt-click label to cycle through colors</li>
			<li>Alt-click play/pause to reset timer</li>
			<li>Alt-click settings to delete tracker</li>
		</ul>
	</li>
	<li>Bugfixes</li>
</ul>

<h2>Version1.0</h2>
<ul>
	<li>Initial public release</li>
	<li>Add an arbitrary number of trackers<br />
		(currently limited only by vertical screen real estate)</li>
	<li>Edit tracker label</li>
	<li>start / pause timers</li>
	<li>Delete timers</li>
	<li>Copy tracker label and time recorded to clipboard</li>
	<li>Retains trackers across reboots</li>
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