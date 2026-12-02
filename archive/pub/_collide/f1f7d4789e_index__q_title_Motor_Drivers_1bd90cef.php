<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en" dir="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="keywords" content="Motor Drivers,Actuators,Dynamic Braking,Sensory-Motor System" />
<link rel="shortcut icon" href="/favicon.ico" />
		<title>Motor Drivers - BEAM Wiki</title>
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
				<h1 class="firstHeading">Motor Drivers</h1>
		<div id="bodyContent">
			<h3 id="siteSub">From BEAM Wiki</h3>
			<div id="contentSub"></div>
									<div id="jump-to-nav">Jump to: <a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div>			<!-- start content -->
			<p>What they are, how they're used
</p><p>Motor drivers are essentially little current amplifiers; their function is to take a low-current control signal, and turn it into a proportionally higher-current signal that can drive a motor. Note here that the control signal is likely on the order of 10 mA, and the motor may require 100's of mA to make it turn.
</p><p>You can think of motor drivers connecting control circuits and motors, very simply, as a "wrapper" around the motor. Schematically, the arrangement looks like this:
</p><p><a href="/wiki/index.php?title=Image:Motor_driver_layout.gif" class="image" title="Image:motor_driver_layout.gif"><img src="/wiki/images/9/9e/Motor_driver_layout.gif" alt="Image:motor_driver_layout.gif" width="174" height="94" longdesc="/wiki/index.php?title=Image:Motor_driver_layout.gif" /></a>
</p><p>There are a whole slew of motor driver designs available to meet most any robotic need -- they all vary in the requirements they try to meet (so read their descriptions very closely).
</p><p>There are some things to look for in a driver design, based on your requirements (bear in mind that there are always trade-offs):
</p>
<ul><li> Output power capability -- as a rule you don't want overkill here; higher-gain drivers generally also have higher power consumption, among other costs
</li></ul>
<ul><li> Number of circuit connections -- this is a good indication of how difficult it will be to build the circuit. This is particularly important if you're making your own PCB, since drilling lots of holes can be a pain if you don't have a drill press (and honestly, it can be a pain even with one).
</li></ul>
<ul><li> "Smoke proof" (or not) design -- unless you're amplifying a signal from a bicore, your bridge design needs to be "smoke proof". Drivers generally have two control inputs; "smoke proof" designs won't self-destruct if both control inputs are "low", or if both inputs are "high".
</li></ul>
<ul><li> Cost and availability of parts
</li></ul>
<ul><li> Size -- more-compact designs are easier to fit into an arbitrary BEAMbot design
</li></ul>
<ul><li> Reversability -- most (but not all) motor driver designs allow your motor to run in both forward and reverse
</li></ul>
<ul><li> Output voltage -- some drivers provide (or at least allow for) output voltages higher than the input (control signal) voltage
</li></ul>
<ul><li> Braking circuitry -- if you are using really good motors, you'll need to provide an electronic motor brake to keep the motors from moving around when no control signal is being applied.
</li></ul>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Motor_Drivers&amp;action=edit&amp;section=1" title="Edit section: Availlable Motor Drivers">edit</a>]</div><a name="Availlable_Motor_Drivers"></a><h2>Availlable Motor Drivers</h2>
<ul>
<li><a href="/wiki/index.php?title=H_Bridges" title="H Bridges">H Bridges</a></li>
<li><a href="/wiki/index.php?title=Adaptive_Bicore_Biomech_Motor_Controller_%28Abcore%29" title="Adaptive Bicore Biomech Motor Controller (Abcore)">Adaptive Bicore Biomech Motor Controller (Abcore)</a></li>
<li><a href="/wiki/index.php?title=74%2A240-based_Motor_Driver" title="74*240-based Motor Driver">74*240-based Motor Driver</a></li>
<li><a href="/wiki/index.php?title=74%2A245-based_Motor_Driver" title="74*245-based Motor Driver">74*245-based Motor Driver</a></li>
</ul>
<p><br />
</p><p><br />
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Motor_Drivers&amp;action=edit&amp;section=2" title="Edit section: Also See:">edit</a>]</div><a name="Also_See:"></a><h2> Also See: </h2>
<p><b><a href="/wiki/index.php?title=Actuators" title="Actuators">Actuators</a></b>
</p><p><b><a href="/wiki/index.php?title=Dynamic_Braking" title="Dynamic Braking">Dynamic Braking</a></b>
</p><p><b><a href="/wiki/index.php?title=Sensory-Motor_System" title="Sensory-Motor System">Sensory-Motor System</a></b>
</p>
<!-- Saved in parser cache with key db173522435:pcache:idhash:1551-0!1!0!0!!en!2 and timestamp 20081002161221 -->
<div class="printfooter">
Retrieved from "<a href="http://www.beam-wiki.org/wiki/index.php?title=Motor_Drivers">http://www.beam-wiki.org/wiki/index.php?title=Motor_Drivers</a>"</div>
			<div id="catlinks"><p class='catlinks'><a href="/wiki/index.php?title=Special:Categories&amp;article=Motor_Drivers" title="Special:Categories">Categories</a>: <span dir='ltr'><a href="/wiki/index.php?title=Category:BEAM_Assemblies" title="Category:BEAM Assemblies">BEAM Assemblies</a></span> | <span dir='ltr'><a href="/wiki/index.php?title=Category:BEAM_Techniques" title="Category:BEAM Techniques">BEAM Techniques</a></span></p></div>			<!-- end content -->
			<div class="visualClear"></div>
		</div>
	</div>
		</div>
		<div id="column-one">
	<div id="p-cactions" class="portlet">
		<h5>Views</h5>
		<ul>
				 <li id="ca-nstab-main" class="selected"><a href="/wiki/index.php?title=Motor_Drivers">Article</a></li>
				 <li id="ca-talk" class="new"><a href="/wiki/index.php?title=Talk:Motor_Drivers&amp;action=edit">Discussion</a></li>
				 <li id="ca-edit"><a href="/wiki/index.php?title=Motor_Drivers&amp;action=edit">Edit</a></li>
				 <li id="ca-history"><a href="/wiki/index.php?title=Motor_Drivers&amp;action=history">History</a></li>
		</ul>
	</div>
	<div class="portlet" id="p-personal">
		<h5>Personal tools</h5>
		<div class="pBody">
			<ul>
				<li id="pt-login"><a href="/wiki/index.php?title=Special:Userlogin&amp;returnto=Motor_Drivers">Log in / create account</a></li>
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
				<li id="t-whatlinkshere"><a href="/wiki/index.php?title=Special:Whatlinkshere/Motor_Drivers">What links here</a></li>
				<li id="t-recentchangeslinked"><a href="/wiki/index.php?title=Special:Recentchangeslinked/Motor_Drivers">Related changes</a></li>
<li id="t-upload"><a href="/wiki/index.php?title=Special:Upload">Upload file</a></li>
<li id="t-specialpages"><a href="/wiki/index.php?title=Special:Specialpages">Special pages</a></li>
				<li id="t-print"><a href="/wiki/index.php?title=Motor_Drivers&amp;printable=yes">Printable version</a></li>				<li id="t-permalink"><a href="/wiki/index.php?title=Motor_Drivers&amp;oldid=4993">Permanent link</a></li>			</ul>
		</div>
	</div>
		</div><!-- end of the left (by default at least) column -->
			<div class="visualClear"></div>
			<div id="footer">
				<div id="f-poweredbyico"><a href="http://www.mediawiki.org/"><img src="/wiki/skins/common/images/poweredby_mediawiki_88x31.png" alt="MediaWiki" /></a></div>
			<ul id="f-list">
				<li id="lastmod"> This page was last modified 00:07, 30 September 2008.</li>
				<li id="viewcount">This page has been accessed 1,422 times.</li>
				<li id="privacy"><a href="/wiki/index.php?title=BEAM_Wiki:Privacy_policy" title="BEAM Wiki:Privacy policy">Privacy policy</a></li>
				<li id="about"><a href="/wiki/index.php?title=BEAM_Wiki:About" title="BEAM Wiki:About">About BEAM Wiki</a></li>
				<li id="disclaimer"><a href="/wiki/index.php?title=BEAM_Wiki:General_disclaimer" title="BEAM Wiki:General disclaimer">Disclaimers</a></li>
			</ul>
		</div>
	<script type="text/javascript"> if (window.runOnloadHook) runOnloadHook();</script>
</div>
<!-- Served by infong290 in 0.61 secs. --><script src="http://www.google-analytics.com/urchin.js" type="text/javascript">
</script>
<script type="text/javascript">
_uacct = "UA-656022-1";
urchinTracker();
</script>
</body></html>
