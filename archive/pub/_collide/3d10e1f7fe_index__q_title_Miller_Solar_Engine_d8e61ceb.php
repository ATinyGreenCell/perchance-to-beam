<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en" dir="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="keywords" content="Miller Solar Engine,1381,1381*,2N3904,Capacitor,Diode,NPN transistor,Solar cell,Solar engine,Dead-bug" />
<link rel="shortcut icon" href="/favicon.ico" />
		<title>Miller Solar Engine - BEAM Wiki</title>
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
				<h1 class="firstHeading">Miller Solar Engine</h1>
		<div id="bodyContent">
			<h3 id="siteSub">From BEAM Wiki</h3>
			<div id="contentSub"></div>
									<div id="jump-to-nav">Jump to: <a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div>			<!-- start content -->
			<div class="thumb tright"><div style="width:302px;"><a href="/wiki/index.php?title=Image:Smd-miller-se.jpg" class="internal" title="Propably the smalles incarnation of the Miller SE, using SMD pieces"><img src="/wiki/images/thumb/b/b0/Smd-miller-se.jpg/300px-Smd-miller-se.jpg" alt="Propably the smalles incarnation of the Miller SE, using SMD pieces" width="300" height="225" longdesc="/wiki/index.php?title=Image:Smd-miller-se.jpg" /></a>  <div class="thumbcaption" ><div class="magnify" style="float:right"><a href="/wiki/index.php?title=Image:Smd-miller-se.jpg" class="internal" title="Enlarge"><img src="/wiki/skins/common/images/magnify-clip.png" width="15" height="11" alt="Enlarge" /></a></div>Propably the smalles incarnation of the Miller SE, using SMD pieces</div></div></div>
<p>The Miller solar engine uses a <a href="/wiki/index.php?title=1381%2A" title="1381*">1381*</a> voltage detector (a.k.a., a voltage supervisor) IC to drive a voltage-based (type 1) <a href="/wiki/index.php?title=Solar_engine" title="Solar engine">solar engine</a>. The <a href="/wiki/index.php?title=1381" title="1381">1381</a> is normally used to reset CPUs and Micros when the power supply drops too low for reliable operation. So <a href="/wiki/index.php?title=1381" title="1381">1381s</a> detect and switch when the input voltage crosses the rated upper and lower threshold voltages. The upper- and lower-switching voltages are slightly overlapped so that the turn-on voltage is a few hundred mV above the turn-off voltage. This hysteresis keeps input noise (around the switching threshold) from resulting in multiple output cycles as the transition occurs.
</p><p>The Miller SE is designed to increase the <a href="/wiki/index.php?title=1381" title="1381">1381</a> hysteresis to a larger value. This is done by putting a small <a href="/wiki/index.php?title=Capacitor" title="Capacitor">capacitor</a> across the input legs of the 1381, and a <a href="/wiki/index.php?title=Diode" title="Diode">diode</a> between the <a href="/wiki/index.php?title=1381" title="1381">1381</a> and the "true" ground.
</p><p>Here's the basic circuit (Ii is shown as a modification to the "vanilla" <a href="/wiki/index.php?title=1381" title="1381">1381</a> circuit, where added components are red, deleted components are grayed out, and common components are in black):
</p><p><a href="/wiki/index.php?title=Image:SE_1381_mse.gif" class="image" title="Miller SE schematic"><img src="/wiki/images/7/75/SE_1381_mse.gif" alt="Miller SE schematic" width="257" height="158" longdesc="/wiki/index.php?title=Image:SE_1381_mse.gif" /></a>
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Miller_Solar_Engine&amp;action=edit&amp;section=1" title="Edit section: How it works">edit</a>]</div><a name="How_it_works"></a><h2>How it works</h2>
<p>As the <a href="/wiki/index.php?title=Solar_cell" title="Solar cell">solar cell</a> charges the (4700 uF) storage <a href="/wiki/index.php?title=Capacitor" title="Capacitor">capacitor</a>, the voltage across the capacitor increases with time. Eventually it reaches the <a href="/wiki/index.php?title=1381" title="1381">1381</a>'s trip point, and the <a href="/wiki/index.php?title=1381" title="1381">1381</a> applies voltage to the base of the <a href="/wiki/index.php?title=2N3904" title="2N3904">2N3904</a>. Since this is an <a href="/wiki/index.php?title=NPN_transistor" title="NPN transistor">NPN transistor</a>, it "trips" and applies current to the motor. This state of affairs will continue until the <a href="/wiki/index.php?title=1381" title="1381">1381</a> sees a voltage that looks like its trip point less 0.3 V, at which point the <a href="/wiki/index.php?title=2N3904" title="2N3904">2N3904</a> goes "quiescent," and the <a href="/wiki/index.php?title=Solar_cell" title="Solar cell">solar cell</a> resumes charging the storage capacitor.
</p><p>By choosing values for <i>C1</i> and <i>R1</i>, we can "tweak" the performance of this circuit. If the load is (as shown above) a motor, we'll want R1 to be zero (i.e., no resistor), and C1 to be about 0.47 uF. 
</p>
<ul><li> Larger values for C1 result in longer (but less-frequent) "bursts" of motor activity.
</li><li> smaller values result in shorter (but more-frequent) activity. 
</li><li> Larger values of R1 reduce the power going through the motor, as well as lengthening the "bursts" of motor activity. If the load is an LED or something similar, you'll need less power to drive it, and probably then want a non-zero value for R1.
</li></ul>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Miller_Solar_Engine&amp;action=edit&amp;section=2" title="Edit section: Freeforming">edit</a>]</div><a name="Freeforming"></a><h2>Freeforming</h2>
<p>If you want to build a "freeform" version of this circuit, here's a very compact layout (note that the layout shows the <a href="/wiki/index.php?title=2N3904" title="2N3904">2N3904</a> and <a href="/wiki/index.php?title=1381" title="1381">1381</a> in "<a href="/wiki/index.php?title=Dead-bug&amp;action=edit" class="new" title="Dead-bug">dead-bug</a>" fashion, i.e., with their legs pointing towards you).
</p><p>Start by glueing the <a href="/wiki/index.php?title=2N3904" title="2N3904">2N3904</a> and <a href="/wiki/index.php?title=1381" title="1381">1381</a> together ("face to face"). As is usual for things this small, you should then solder your connections starting in the middle (i.e., work your way out).
</p><p><a href="/wiki/index.php?title=Image:SE_1381MSE_freeform.gif" class="image" title="MSE freeform layout"><img src="/wiki/images/a/ab/SE_1381MSE_freeform.gif" alt="MSE freeform layout" width="188" height="104" longdesc="/wiki/index.php?title=Image:SE_1381MSE_freeform.gif" /></a>
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Miller_Solar_Engine&amp;action=edit&amp;section=3" title="Edit section: Calculating the 1381 Voltage">edit</a>]</div><a name="Calculating_the_1381_Voltage"></a><h2> Calculating the 1381 Voltage </h2>
<p>To calculate the matching voltage of the <a href="/wiki/index.php?title=1381" title="1381">1381</a> you for 80% of the output given in ambient light (rather than 80% of the rated output).
Put the cell in the environment that you expect the robot to work under. Measure and determine 80% from there.
</p><p>Also, remember to add in the diode's voltage drop. So, measure the
cell's voltage in room lighting. Multiply that number by .8.
Subtract sonthing like .7V for the diode (it is better to test this first). 
</p><p>The result will give you the target voltage for the <a href="/wiki/index.php?title=1381" title="1381">1381</a>.
</p>
<!-- Saved in parser cache with key db173522435:pcache:idhash:1670-0!1!0!0!!en!2 and timestamp 20081011120420 -->
<div class="printfooter">
Retrieved from "<a href="http://www.beam-wiki.org/wiki/index.php?title=Miller_Solar_Engine">http://www.beam-wiki.org/wiki/index.php?title=Miller_Solar_Engine</a>"</div>
			<div id="catlinks"><p class='catlinks'><a href="/wiki/index.php?title=Special:Categories&amp;article=Miller_Solar_Engine" title="Special:Categories">Categories</a>: <span dir='ltr'><a href="/wiki/index.php?title=Category:Voltage_Controlled_Solar_Engines" title="Category:Voltage Controlled Solar Engines">Voltage Controlled Solar Engines</a></span> | <span dir='ltr'><a href="/wiki/index.php?title=Category:Freeform" title="Category:Freeform">Freeform</a></span></p></div>			<!-- end content -->
			<div class="visualClear"></div>
		</div>
	</div>
		</div>
		<div id="column-one">
	<div id="p-cactions" class="portlet">
		<h5>Views</h5>
		<ul>
				 <li id="ca-nstab-main" class="selected"><a href="/wiki/index.php?title=Miller_Solar_Engine">Article</a></li>
				 <li id="ca-talk" class="new"><a href="/wiki/index.php?title=Talk:Miller_Solar_Engine&amp;action=edit">Discussion</a></li>
				 <li id="ca-edit"><a href="/wiki/index.php?title=Miller_Solar_Engine&amp;action=edit">Edit</a></li>
				 <li id="ca-history"><a href="/wiki/index.php?title=Miller_Solar_Engine&amp;action=history">History</a></li>
		</ul>
	</div>
	<div class="portlet" id="p-personal">
		<h5>Personal tools</h5>
		<div class="pBody">
			<ul>
				<li id="pt-login"><a href="/wiki/index.php?title=Special:Userlogin&amp;returnto=Miller_Solar_Engine">Log in / create account</a></li>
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
				<li id="t-whatlinkshere"><a href="/wiki/index.php?title=Special:Whatlinkshere/Miller_Solar_Engine">What links here</a></li>
				<li id="t-recentchangeslinked"><a href="/wiki/index.php?title=Special:Recentchangeslinked/Miller_Solar_Engine">Related changes</a></li>
<li id="t-upload"><a href="/wiki/index.php?title=Special:Upload">Upload file</a></li>
<li id="t-specialpages"><a href="/wiki/index.php?title=Special:Specialpages">Special pages</a></li>
				<li id="t-print"><a href="/wiki/index.php?title=Miller_Solar_Engine&amp;printable=yes">Printable version</a></li>				<li id="t-permalink"><a href="/wiki/index.php?title=Miller_Solar_Engine&amp;oldid=3222">Permanent link</a></li>			</ul>
		</div>
	</div>
		</div><!-- end of the left (by default at least) column -->
			<div class="visualClear"></div>
			<div id="footer">
				<div id="f-poweredbyico"><a href="http://www.mediawiki.org/"><img src="/wiki/skins/common/images/poweredby_mediawiki_88x31.png" alt="MediaWiki" /></a></div>
			<ul id="f-list">
				<li id="lastmod"> This page was last modified 17:47, 18 May 2008.</li>
				<li id="viewcount">This page has been accessed 6,719 times.</li>
				<li id="privacy"><a href="/wiki/index.php?title=BEAM_Wiki:Privacy_policy" title="BEAM Wiki:Privacy policy">Privacy policy</a></li>
				<li id="about"><a href="/wiki/index.php?title=BEAM_Wiki:About" title="BEAM Wiki:About">About BEAM Wiki</a></li>
				<li id="disclaimer"><a href="/wiki/index.php?title=BEAM_Wiki:General_disclaimer" title="BEAM Wiki:General disclaimer">Disclaimers</a></li>
			</ul>
		</div>
	<script type="text/javascript"> if (window.runOnloadHook) runOnloadHook();</script>
</div>
<!-- Served by infong290 in 0.81 secs. --><script src="http://www.google-analytics.com/urchin.js" type="text/javascript">
</script>
<script type="text/javascript">
_uacct = "UA-656022-1";
urchinTracker();
</script>
</body></html>
