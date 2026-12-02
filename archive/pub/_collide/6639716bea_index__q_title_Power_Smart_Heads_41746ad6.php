<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en" dir="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="keywords" content="Power Smart Heads,BEAM Heads 101,Wilf,Wilf Rigter" />
<link rel="shortcut icon" href="/favicon.ico" />
		<title>Power Smart Heads - BEAM Wiki</title>
		<style type="text/css" media="screen,projection">/*<![CDATA[*/ @import "/wiki/skins/monobook/main.css?7"; /*]]>*/</style>
		<link rel="stylesheet" type="text/css" media="print" href="/wiki/skins/common/commonPrint.css" />
		<!--[if lt IE 5.5000]><style type="text/css">@import "/wiki/skins/monobook/IE50Fixes.css";</style><![endif]-->
		<!--[if IE 5.5000]><style type="text/css">@import "/wiki/skins/monobook/IE55Fixes.css";</style><![endif]-->
		<!--[if IE 6]><style type="text/css">@import "/wiki/skins/monobook/IE60Fixes.css";</style><![endif]-->
		<!--[if IE 7]><style type="text/css">@import "/wiki/skins/monobook/IE70Fixes.css?1";</style><![endif]-->
		<!--[if lt IE 7]><script type="text/javascript" src="/wiki/skins/common/IEFixes.js"></script>
		<meta http-equiv="imagetoolbar" content="no" /><![endif]-->
		<script type="text/javascript">var skin = 'monobook';var stylepath = '/wiki/skins';</script>
		<script type="text/javascript" src="/wiki/skins/common/wikibits.js"><!-- wikibits js --></script>
		<script type="text/javascript" src="/wiki/index.php?title=-&amp;action=raw&amp;gen=js"><!-- site js --></script>
		<style type="text/css">/*<![CDATA[*/
@import "/wiki/index.php?title=MediaWiki:Common.css&action=raw&ctype=text/css&smaxage=18000";
@import "/wiki/index.php?title=MediaWiki:Monobook.css&action=raw&ctype=text/css&smaxage=18000";
@import "/wiki/index.php?title=-&action=raw&gen=css&maxage=18000";
/*]]>*/</style>
		<!-- Head Scripts -->
			</head>
<body  class="ns-0 ltr">
	<div id="globalWrapper">
		<div id="column-content">
	<div id="content">
		<a name="top" id="top"></a>
				<h1 class="firstHeading">Power Smart Heads</h1>
		<div id="bodyContent">
			<h3 id="siteSub">From BEAM Wiki</h3>
			<div id="contentSub"></div>
									<div id="jump-to-nav">Jump to: <a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div>			<!-- start content -->
			<p>The power smart family of head designs springs from a simple battery-powered design by <a href="/wiki/index.php?title=Wilf_Rigter" title="Wilf Rigter">Wilf Rigter</a> of British Columbia, Canada:
</p>
<table id="toc" class="toc" summary="Contents"><tr><td><div id="toctitle"><h2>Contents</h2></div>
<ul>
<li class='toclevel-1'><a href="#Original_Version"><span class="tocnumber">1</span> <span class="toctext">Original Version</span></a></li>
<li class='toclevel-1'><a href="#Solarized_Power_Smart_Head"><span class="tocnumber">2</span> <span class="toctext">Solarized Power Smart Head</span></a></li>
<li class='toclevel-1'><a href="#2_Degrees_of_Freedom_Version"><span class="tocnumber">3</span> <span class="toctext">2 Degrees of Freedom Version</span></a></li>
<li class='toclevel-1'><a href="#Power_Smart_Head_Version_3"><span class="tocnumber">4</span> <span class="toctext">Power Smart Head Version 3</span></a></li>
</ul>
</td></tr></table><script type="text/javascript"> if (window.showTocToggle) { var tocShowText = "show"; var tocHideText = "hide"; showTocToggle(); } </script>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Power_Smart_Heads&amp;action=edit&amp;section=1" title="Edit section: Original Version">edit</a>]</div><a name="Original_Version"></a><h2>Original Version</h2>
<p><b><a href="/wiki/index.php?title=Wilf" title="Wilf">Wilf</a>'s</b> Original <b>Power Smart Head</b> article  <b><a href="/wiki/index.php?title=BEAM_Heads_101" title="BEAM Heads 101">BEAM Heads 101</a></b> contains a complete explanation of his original design, but he recently posted this explanation of its workings<b>:</b>
</p><p><br />
<a href="/wiki/index.php?title=Image:Psh.gif" class="image" title="Image:psh.gif"><img src="/wiki/images/b/bb/Psh.gif" alt="Image:psh.gif" width="353" height="215" longdesc="/wiki/index.php?title=Image:Psh.gif" /></a>
</p><p>The PD1 / PD2 photobridge acts as a voltage divider with the midpoint at Vcc / 2 when the light on each PD is equal. The response is linear over a wide range of ambient light levels. Some PDs are very efficient and may need some light shielding (i.e. heat shrink) to reduce the photo current level in very bright light.
</p><p>The hi / lo oscillator uses R1 / C1 to set the basic frequency. Resistor R3 connected from the photobridge midpoint to the R / C node of the oscillator is used to influence that frequency. That frequency depends on the voltage of the midpoint as well as the absolute resistance of the PDs. In general, the frequency is the lowest when the PD bridge center voltage is near the threshold of the 7AC240 inverter input.
</p><p>With an R1 to R3 = 10 to 1 ratio, the frequency and the duty cycle varies when the PD output voltage is within 10% (+ / -) of the threshold. Voltage levels above and below that +/-10% range will cause the output of the oscillator to stop and will be steady high or low, inverted with respect to the input voltage. The band of oscillation can be made more or less by decreasing or increasing the ratio of R1 and R3 values (i.e. if R1=R3 it always oscillates). I use typical ratios of between 2 to 1 and 10 to 1. If the ratio is high, the sensitivity is greater but the tendency to wiggle is also greater. Remember a shaky head is not power efficient.
</p><p>For some applications that have lots of build in damping (i.e. Submarine head, Mazola head) R3 can be 0 ohms&nbsp;;).
</p><p>The Nv / Nu driver (also called Nx driver) both differentiates and integrates the complementary outputs from the oscillator. When the oscillator oscillates, the Nx driver AC couples the output pulses noninverted as the Nx time constant is longer than the oscillator period. With AC coupled (non-inverted AC) pulses in phase across the motor, the PSHead is in the power save mode but with the brake on! That is important to be able to stop the motor rotation quickly to avoid mechanical overshoot when the head is aligned with the light source.
</p><p>When the oscillator stops oscillating theres are no pulses to AC couple and instead, the steady output is DC coupled (and inverted) to cause a differential voltage across the motor which then rotates.
</p><p>The ratio of the R1 / C1 and R2 / C2 time constant should be about 1 to 10 for low standby power. Smaller ratios can be used for faster and more "varied" response but sometimes higher standby current. Since the R1 / C1 time constant is influenced by R3 and the photo bridge output voltage, that ratio will vary with light level. The ratios of those two RC time constant component values cause a variety of behaviour, sensitivity and efficiency.
</p><p>For solar powered PS Heads, the time constant of R2 / C2 should (probably) be much shorter than the duration of the SE pop or some unpredictable (perhaps interesting) side effects may occur.
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Power_Smart_Heads&amp;action=edit&amp;section=2" title="Edit section: Solarized Power Smart Head">edit</a>]</div><a name="Solarized_Power_Smart_Head"></a><h2>Solarized Power Smart Head</h2>
<p>This PowerSmart head circuit was solarized, courtesy of Darrell Johnson, and dubbed the Solar Power Smart Head (SPSH). The SPSH circuit has been tweaked from time to time (each time improving its efficiency); the most recent update posted by Wilf is shown here:
</p><p><a href="/wiki/index.php?title=Image:SPSH.gif" class="image" title="Image:SPSH.gif"><img src="/wiki/images/4/47/SPSH.gif" alt="Image:SPSH.gif" width="668" height="284" longdesc="/wiki/index.php?title=Image:SPSH.gif" /></a>
</p><p><a href="/wiki/index.php?title=Image:SPSH_layout.gif" class="image" title="Image:SPSH_layout.gif"><img src="/wiki/images/a/af/SPSH_layout.gif" alt="Image:SPSH_layout.gif" width="226" height="470" longdesc="/wiki/index.php?title=Image:SPSH_layout.gif" /></a>
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Power_Smart_Heads&amp;action=edit&amp;section=3" title="Edit section: 2 Degrees of Freedom Version">edit</a>]</div><a name="2_Degrees_of_Freedom_Version"></a><h2>2 Degrees of Freedom Version</h2>
<p>There's also a corresponding 2 degree of freedom (i.e., for a 2-axis head) version of this circuit:
</p><p><a href="/wiki/index.php?title=Image:SPSH_2DOF.gif" class="image" title="Image:SPSH_2DOF.gif"><img src="/wiki/images/d/d0/SPSH_2DOF.gif" alt="Image:SPSH_2DOF.gif" width="362" height="331" longdesc="/wiki/index.php?title=Image:SPSH_2DOF.gif" /></a>
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Power_Smart_Heads&amp;action=edit&amp;section=4" title="Edit section: Power Smart Head Version 3">edit</a>]</div><a name="Power_Smart_Head_Version_3"></a><h2>Power Smart Head Version 3</h2>
<p>Recently, Wilf posted version 3 of the SPSH -- this time with an LED flasher circuit. Here's Wilf's explanation:
</p><p>I checked some RS FLEDs I have and the average current is about 2 ma. I designed a new 74HC240 LED flasher circuit which has an average current of about 100 uA. The LED flashes much brighter than the FLEDs. The circuit provides some voltage boost so it works down to 1.5V. The low power LED flasher comes on when the SE triggers and stays on until the SE resets. The rest of the SPSH layout has been changed somewhat to simplify connections between IC pins. A SPSH4 design is next that replaces the 1381 with two transistors and provides dual motor drivers.
</p><p><a href="/wiki/index.php?title=Image:Spsh3_schem.gif" class="image" title="Image:spsh3_schem.gif"><img src="/wiki/images/e/ea/Spsh3_schem.gif" alt="Image:spsh3_schem.gif" width="548" height="283" longdesc="/wiki/index.php?title=Image:Spsh3_schem.gif" /></a>
</p><p><a href="/wiki/index.php?title=Image:Spsh3_layout.gif" class="image" title="Image:spsh3_layout.gif"><img src="/wiki/images/e/e6/Spsh3_layout.gif" alt="Image:spsh3_layout.gif" width="267" height="305" longdesc="/wiki/index.php?title=Image:Spsh3_layout.gif" /></a>
</p>
<!-- Saved in parser cache with key db173522435:pcache:idhash:1717-0!1!0!0!!en!2 and timestamp 20081011220111 -->
<div class="printfooter">
Retrieved from "<a href="http://www.beam-wiki.org/wiki/index.php?title=Power_Smart_Heads">http://www.beam-wiki.org/wiki/index.php?title=Power_Smart_Heads</a>"</div>
			<div id="catlinks"><p class='catlinks'><a href="/wiki/index.php?title=Special:Categories&amp;article=Power_Smart_Heads" title="Special:Categories">Categories</a>: <span dir='ltr'><a href="/wiki/index.php?title=Category:Heads" title="Category:Heads">Heads</a></span> | <span dir='ltr'><a href="/wiki/index.php?title=Category:Photophiles" title="Category:Photophiles">Photophiles</a></span></p></div>			<!-- end content -->
			<div class="visualClear"></div>
		</div>
	</div>
		</div>
		<div id="column-one">
	<div id="p-cactions" class="portlet">
		<h5>Views</h5>
		<ul>
				 <li id="ca-nstab-main" class="selected"><a href="/wiki/index.php?title=Power_Smart_Heads">Article</a></li>
				 <li id="ca-talk" class="new"><a href="/wiki/index.php?title=Talk:Power_Smart_Heads&amp;action=edit">Discussion</a></li>
				 <li id="ca-edit"><a href="/wiki/index.php?title=Power_Smart_Heads&amp;action=edit">Edit</a></li>
				 <li id="ca-history"><a href="/wiki/index.php?title=Power_Smart_Heads&amp;action=history">History</a></li>
		</ul>
	</div>
	<div class="portlet" id="p-personal">
		<h5>Personal tools</h5>
		<div class="pBody">
			<ul>
				<li id="pt-login"><a href="/wiki/index.php?title=Special:Userlogin&amp;returnto=Power_Smart_Heads">Log in / create account</a></li>
			</ul>
		</div>
	</div>
	<div class="portlet" id="p-logo">
		<a style="background-image: url(extensions/logo.png);" href="/wiki/index.php?title=Main_Page" title="Main Page"></a>
	</div>
	<script type="text/javascript"> if (window.isMSIE55) fixalpha(); </script>
		<div class='portlet' id='p-navigation'>
		<h5>Navigation</h5>
		<div class='pBody'>
			<ul>
				<li id="n-mainpage"><a href="/wiki/index.php?title=Main_Page">Main Page</a></li>
				<li id="n-portal"><a href="/wiki/index.php?title=BEAM_Wiki:Community_Portal">Community portal</a></li>
				<li id="n-currentevents"><a href="/wiki/index.php?title=Current_events">Current events</a></li>
				<li id="n-recentchanges"><a href="/wiki/index.php?title=Special:Recentchanges">Recent changes</a></li>
				<li id="n-randompage"><a href="/wiki/index.php?title=Special:Random">Random page</a></li>
				<li id="n-help"><a href="/wiki/index.php?title=Help:Contents">Help</a></li>
				<li id="n-sitesupport"><a href="/wiki/index.php?title=BEAM_Wiki:Site_support">Donations</a></li>
			</ul>
		</div>
	</div>
		<div id="p-search" class="portlet">
		<h5><label for="searchInput">Search</label></h5>
		<div id="searchBody" class="pBody">
			<form action="/wiki/index.php?title=Special:Search" id="searchform"><div>
				<input id="searchInput" name="search" type="text" accesskey="f" value="" />
				<input type='submit' name="go" class="searchButton" id="searchGoButton"	value="Go" />&nbsp;
				<input type='submit' name="fulltext" class="searchButton" value="Search" />
			</div></form>
		</div>
	</div>
	<div class="portlet" id="p-tb">
		<h5>Toolbox</h5>
		<div class="pBody">
			<ul>
				<li id="t-whatlinkshere"><a href="/wiki/index.php?title=Special:Whatlinkshere/Power_Smart_Heads">What links here</a></li>
				<li id="t-recentchangeslinked"><a href="/wiki/index.php?title=Special:Recentchangeslinked/Power_Smart_Heads">Related changes</a></li>
<li id="t-upload"><a href="/wiki/index.php?title=Special:Upload">Upload file</a></li>
<li id="t-specialpages"><a href="/wiki/index.php?title=Special:Specialpages">Special pages</a></li>
				<li id="t-print"><a href="/wiki/index.php?title=Power_Smart_Heads&amp;printable=yes">Printable version</a></li>				<li id="t-permalink"><a href="/wiki/index.php?title=Power_Smart_Heads&amp;oldid=3958">Permanent link</a></li>			</ul>
		</div>
	</div>
		</div><!-- end of the left (by default at least) column -->
			<div class="visualClear"></div>
			<div id="footer">
				<div id="f-poweredbyico"><a href="http://www.mediawiki.org/"><img src="/wiki/skins/common/images/poweredby_mediawiki_88x31.png" alt="MediaWiki" /></a></div>
			<ul id="f-list">
				<li id="lastmod"> This page was last modified 23:38, 13 August 2008.</li>
				<li id="viewcount">This page has been accessed 4,402 times.</li>
				<li id="privacy"><a href="/wiki/index.php?title=BEAM_Wiki:Privacy_policy" title="BEAM Wiki:Privacy policy">Privacy policy</a></li>
				<li id="about"><a href="/wiki/index.php?title=BEAM_Wiki:About" title="BEAM Wiki:About">About BEAM Wiki</a></li>
				<li id="disclaimer"><a href="/wiki/index.php?title=BEAM_Wiki:General_disclaimer" title="BEAM Wiki:General disclaimer">Disclaimers</a></li>
			</ul>
		</div>
	<script type="text/javascript"> if (window.runOnloadHook) runOnloadHook();</script>
</div>
<!-- Served by infong290 in 0.44 secs. --><script src="http://www.google-analytics.com/urchin.js" type="text/javascript">
</script>
<script type="text/javascript">
_uacct = "UA-656022-1";
urchinTracker();
</script>
</body></html>
