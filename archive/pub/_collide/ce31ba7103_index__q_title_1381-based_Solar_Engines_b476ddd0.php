<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en" dir="ltr">
	<head>
		<META name="verify-v1" content="hb3qFTgMBhbWUdsS7+xuUvRky30IE26ia+DM736J7ss=" /> 
		<script defer id="snap_preview_anywhere" type="text/javascript" src="http://spa.snap.com/snap_preview_anywhere.js?ap=1&amp;key=cef425b1580b169d707cf6c6c5d5bdd7&amp;sb=0&amp;domain=www.beam-wiki.org"></script>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="keywords" content="1381-based Solar Engines,1381,1381*,Hysteresis,Miller Solar Engine,Miller solar engine,Photodiode,Resistor,SE,Transistors,VTSE" />
<link rel="shortcut icon" href="/favicon.ico" />
<link title="Creative Commons" type="application/rdf+xml" href="/wiki/index.php?title=1381-based_Solar_Engines&amp;action=creativecommons" rel="meta" />
<link rel="copyright" href="http://creativecommons.org/licenses/by-nc-sa/2.5/" />
		<title>1381-based Solar Engines - BEAM Wiki</title>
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
			</script>
	</head>
<body  class="ns-0 ltr">
	<div id="globalWrapper">
		<div id="column-content">
	<div id="content">
		<a name="top" id="top"></a>
				<h1 class="firstHeading">1381-based Solar Engines</h1>
		<div id="bodyContent">
			<h3 id="siteSub">From BEAM Wiki</h3>
			<div id="contentSub"></div>
									<div id="jump-to-nav">Jump to: <a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div>			<!-- start content -->
			<table id="toc" class="toc" summary="Contents"><tr><td><div id="toctitle"><h2>Contents</h2></div>
<ul>
<li class='toclevel-1'><a href="#General"><span class="tocnumber">1</span> <span class="toctext">General</span></a></li>
<li class='toclevel-1'><a href="#How_it_works"><span class="tocnumber">2</span> <span class="toctext">How it works</span></a></li>
<li class='toclevel-1'><a href="#Tweaking"><span class="tocnumber">3</span> <span class="toctext">Tweaking</span></a></li>
<li class='toclevel-1'><a href="#Freeforming"><span class="tocnumber">4</span> <span class="toctext">Freeforming</span></a></li>
<li class='toclevel-1'><a href="#Circuit_variants"><span class="tocnumber">5</span> <span class="toctext">Circuit variants</span></a></li>
<li class='toclevel-1'><a href="#Calculating_the_1381_Voltage"><span class="tocnumber">6</span> <span class="toctext">Calculating the 1381 Voltage</span></a></li>
</ul>
</td></tr></table><script type="text/javascript"> if (window.showTocToggle) { var tocShowText = "show"; var tocHideText = "hide"; showTocToggle(); } </script>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=1381-based_Solar_Engines&amp;action=edit&amp;section=1" title="Edit section: General">edit</a>]</div><a name="General"></a><h2>General</h2>
<p>The 1381 solar engine uses a <a href="/wiki/index.php?title=1381%2A" title="1381*">1381*</a> voltage detector (a.k.a., a voltage supervisor) IC to drive a voltage-based (type 1) solar engine. The 1381 is normally used to reset CPUs and Micros when the power supply drops too low for reliable operation. So 1381s detect and switch when the input voltage crosses the rated upper and lower threshold voltages. The upper- and lower-switching voltages are slightly overlapped so that the turn-on voltage is a few hundred mV above the turn-off voltage. This hysteresis keeps input noise (around the switching threshold) from resulting in multiple output cycles as the transition occurs.
</p><p>The 1381 SE is designed to increase the 1381 <a href="/wiki/index.php?title=Hysteresis" title="Hysteresis">hysteresis</a> from 0.2 - 0.3 V to a much larger value (2 - 4.6 V). This is done by essentially dropping the turn-off voltage to zero, while allowing SE to "fire" at the 1381's rated turn-on voltage.
</p><p>Here's the basic circuit:
</p><p><a href="/wiki/index.php?title=Image:SE_1381_basic.gif" class="image" title="Image:SE_1381_basic.gif"><img src="/wiki/images/e/e3/SE_1381_basic.gif" alt="Image:SE_1381_basic.gif" width="247" height="139" longdesc="/wiki/index.php?title=Image:SE_1381_basic.gif" /></a>
</p><p>Note: This is just a more complex variant for the <a href="/wiki/index.php?title=Miller_Solar_Engine" title="Miller Solar Engine">Miller Solar Engine</a>
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=1381-based_Solar_Engines&amp;action=edit&amp;section=2" title="Edit section: How it works">edit</a>]</div><a name="How_it_works"></a><h2>How it works</h2>
<p>As the solar cell charges the (4700 uF) storage capacitor, the voltage across the capacitor increases with time. Eventually it reaches the 1381's trip point, and the 1381 applies voltage to the base of the 2N3904. Since this is an NPN transistor, it "trips" and applies current to the motor. Meanwhile, it has brought the base of the 2N3906 "low," which causes it to conduct to the 2N3904's base as well (so at this point, the 1381 is essentially out of the circuit). This state of affairs will continue until the capacitor is fully drained, at which point the 2N3906 and 2N3904 both go "quiescent," and the solar cell resumes charging the capacitor.
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=1381-based_Solar_Engines&amp;action=edit&amp;section=3" title="Edit section: Tweaking">edit</a>]</div><a name="Tweaking"></a><h2>Tweaking</h2>
<p>You can "tweak" the performance of the <a href="/wiki/index.php?title=SE" title="SE">SE</a> by adjusting the value of the <a href="/wiki/index.php?title=Resistor" title="Resistor">resistor</a>:
</p>
<ul><li> Increase the size of the <a href="/wiki/index.php?title=Resistor" title="Resistor">resistor</a> for longer running time (generally more-efficient), but lower starting torque
</li><li> Decrease the size of the <a href="/wiki/index.php?title=Resistor" title="Resistor">resistor</a> for shorter running time, but higher starting torque
</li></ul>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=1381-based_Solar_Engines&amp;action=edit&amp;section=4" title="Edit section: Freeforming">edit</a>]</div><a name="Freeforming"></a><h2>Freeforming</h2>
<p>If you want to build a "<a href="/wiki/index.php?title=Freeform&amp;action=edit" class="new" title="Freeform">freeform</a>" version of this circuit, here's a very compact layout (note that the layout shows the <a href="/wiki/index.php?title=Transistors" title="Transistors">transistors</a> and <a href="/wiki/index.php?title=1381" title="1381">1381</a> in "<a href="/wiki/index.php?title=Dead-bug&amp;action=edit" class="new" title="Dead-bug">dead-bug</a>" fashion, i.e., with their legs pointing towards you).
</p><p>You should start by glueing the <a href="/wiki/index.php?title=Transistors" title="Transistors">transistors</a> and <a href="/wiki/index.php?title=1381" title="1381">1381</a> together. As is usual for things this small, you should then solder your connections starting in the middle (i.e., work your way out).
</p><p><a href="/wiki/index.php?title=Image:SE_1381_freeform.gif" class="image" title="1381 freeform layout"><img src="/wiki/images/0/0d/SE_1381_freeform.gif" alt="1381 freeform layout" width="206" height="117" longdesc="/wiki/index.php?title=Image:SE_1381_freeform.gif" /></a>
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=1381-based_Solar_Engines&amp;action=edit&amp;section=5" title="Edit section: Circuit variants">edit</a>]</div><a name="Circuit_variants"></a><h2>Circuit variants</h2>
<p>You can also build a variant of this circuit with a <a href="/wiki/index.php?title=Photodiode" title="Photodiode">photodiode</a> to provide light sensitivity:
</p><p><a href="/wiki/index.php?title=Image:SE_1381_photosens.gif" class="image" title="Image:SE_1381_photosens.gif"><img src="/wiki/images/7/77/SE_1381_photosens.gif" alt="Image:SE_1381_photosens.gif" width="252" height="139" longdesc="/wiki/index.php?title=Image:SE_1381_photosens.gif" /></a>
</p><p>This version of the circuit is often used in pairs in <a href="/wiki/index.php?title=Photopoppers&amp;action=edit" class="new" title="Photopoppers">photopoppers</a>.
</p><p>If this page just doesn't whet your appetite for 1381-based solar engine designs, you ought to check out the <a href="/wiki/index.php?title=Miller_solar_engine" title="Miller solar engine">Miller solar engine</a> and <a href="/wiki/index.php?title=VTSE" title="VTSE">VTSE</a> pages.
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=1381-based_Solar_Engines&amp;action=edit&amp;section=6" title="Edit section: Calculating the 1381 Voltage">edit</a>]</div><a name="Calculating_the_1381_Voltage"></a><h2> Calculating the 1381 Voltage </h2>
<p>To calculate the matching voltage of the <a href="/wiki/index.php?title=1381" title="1381">1381</a> you for 80% of the output given in ambient light (rather than 80% of the rated output).
Put the cell in the environment that you expect the robot to work under. Measure and determine 80% from there.
</p><p>So, measure the cell's voltage in room lighting. Multiply that number by .8.
</p><p><br />
The result will give you the target voltage for the <a href="/wiki/index.php?title=1381" title="1381">1381</a>.
</p>
<!-- Saved in parser cache with key db173522435:pcache:idhash:1652-0!1!0!0!!en!2 and timestamp 20071020162102 -->
<div class="printfooter">
Retrieved from "<a href="http://www.beam-wiki.org/wiki/index.php?title=1381-based_Solar_Engines">http://www.beam-wiki.org/wiki/index.php?title=1381-based_Solar_Engines</a>"</div>
			<div id="catlinks"><p class='catlinks'><a href="/wiki/index.php?title=Special:Categories&amp;article=1381-based_Solar_Engines" title="Special:Categories">Category</a>: <span dir='ltr'><a href="/wiki/index.php?title=Category:Voltage_Controlled_Solar_Engines" title="Category:Voltage Controlled Solar Engines">Voltage Controlled Solar Engines</a></span></p></div>			<!-- end content -->
			<div class="visualClear"></div>
		</div>
	</div>
		</div>
		<div id="column-one">
	<div id="p-cactions" class="portlet">
		<h5>Views</h5>
		<ul>
				 <li id="ca-nstab-main" class="selected"><a href="/wiki/index.php?title=1381-based_Solar_Engines">Article</a></li>
				 <li id="ca-talk" class="new"><a href="/wiki/index.php?title=Talk:1381-based_Solar_Engines&amp;action=edit">Discussion</a></li>
				 <li id="ca-edit"><a href="/wiki/index.php?title=1381-based_Solar_Engines&amp;action=edit">Edit</a></li>
				 <li id="ca-history"><a href="/wiki/index.php?title=1381-based_Solar_Engines&amp;action=history">History</a></li>
		</ul>
	</div>
	<div class="portlet" id="p-personal">
		<h5>Personal tools</h5>
		<div class="pBody">
			<ul>
				<li id="pt-login"><a href="/wiki/index.php?title=Special:Userlogin&amp;returnto=1381-based_Solar_Engines">Log in / create account</a></li>
			</ul>
		</div>
	</div>
	<div class="portlet" id="p-logo">
		<a style="background-image: url(/wiki/skins/common/images/logo.png);" href="/wiki/index.php?title=Main_Page" title="Main Page"></a>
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
				<li id="t-whatlinkshere"><a href="/wiki/index.php?title=Special:Whatlinkshere/1381-based_Solar_Engines">What links here</a></li>
				<li id="t-recentchangeslinked"><a href="/wiki/index.php?title=Special:Recentchangeslinked/1381-based_Solar_Engines">Related changes</a></li>
<li id="t-upload"><a href="/wiki/index.php?title=Special:Upload">Upload file</a></li>
<li id="t-specialpages"><a href="/wiki/index.php?title=Special:Specialpages">Special pages</a></li>
				<li id="t-print"><a href="/wiki/index.php?title=1381-based_Solar_Engines&amp;printable=yes">Printable version</a></li>				<li id="t-permalink"><a href="/wiki/index.php?title=1381-based_Solar_Engines&amp;oldid=2644">Permanent link</a></li>			</ul>
		</div>
	</div>
		</div><!-- end of the left (by default at least) column -->
			<div class="visualClear"></div>
			<div id="footer">
				<div id="f-poweredbyico"><a href="http://www.mediawiki.org/"><img src="/wiki/skins/common/images/poweredby_mediawiki_88x31.png" alt="MediaWiki" /></a></div>
				<div id="f-copyrightico"><a href="http://creativecommons.org/licenses/by-nc-sa/2.5/"><img src="http://creativecommons.org/images/public/somerights20.png" alt='Attribution-NonCommercial-ShareAlike 2.5 (if not otherwise stated)' /></a></div>
			<ul id="f-list">
				<li id="lastmod"> This page was last modified 12:34, 2 August 2007.</li>
				<li id="viewcount">This page has been accessed 1,530 times.</li>
				<li id="copyright">Content is available under <a href="http://creativecommons.org/licenses/by-nc-sa/2.5/" class='external ' title="http://creativecommons.org/licenses/by-nc-sa/2.5/" rel="nofollow">Attribution-NonCommercial-ShareAlike 2.5 (if not otherwise stated)</a>.</li>
				<li id="privacy"><a href="/wiki/index.php?title=BEAM_Wiki:Privacy_policy" title="BEAM Wiki:Privacy policy">Privacy policy</a></li>
				<li id="about"><a href="/wiki/index.php?title=BEAM_Wiki:About" title="BEAM Wiki:About">About BEAM Wiki</a></li>
				<li id="disclaimer"><a href="/wiki/index.php?title=BEAM_Wiki:General_disclaimer" title="BEAM Wiki:General disclaimer">Disclaimers</a></li>
			</ul>
		</div>
	<script type="text/javascript"> if (window.runOnloadHook) runOnloadHook();</script>
</div>
<!-- Served by infong290 in 0.38 secs. -->
<script src="http://www.google-analytics.com/urchin.js" type="text/javascript">
</script>
<script type="text/javascript">
_uacct = "UA-656022-1";
urchinTracker();
</script>

</body></html>
