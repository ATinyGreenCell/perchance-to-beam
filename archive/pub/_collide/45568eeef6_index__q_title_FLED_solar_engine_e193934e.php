<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en" dir="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="keywords" content="FLED-based Solar Engine,2N3904,2N3906,FLED,Flashing LED,NPN transistor,PNP transistor,Zener-based SE,BC337,BC327" />
<link rel="shortcut icon" href="/favicon.ico" />
		<title>FLED-based Solar Engine - BEAM Wiki</title>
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
				<h1 class="firstHeading">FLED-based Solar Engine</h1>
		<div id="bodyContent">
			<h3 id="siteSub">From BEAM Wiki</h3>
			<div id="contentSub">(Redirected from <a href="/wiki/index.php?title=FLED_solar_engine&amp;redirect=no" title="FLED solar engine">FLED solar engine</a>)</div>
									<div id="jump-to-nav">Jump to: <a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div>			<!-- start content -->
			<p>The original <a href="/wiki/index.php?title=FLED" title="FLED">FLED</a>-based SE uses a <a href="/wiki/index.php?title=Flashing_LED" title="Flashing LED">flashing LED</a> to drive a type 1 solar engine (you'll note that it's just like the <a href="/wiki/index.php?title=Zener-based_SE" title="Zener-based SE">Zener-based SE</a>, but with a <a href="/wiki/index.php?title=FLED" title="FLED">FLED</a> in the starring role). The good news is that all the parts in this solar engine are relatively easy to find; the bad news is that this solar engine design isn't particularly efficient unless you work at it.
</p>
<div class="thumb tright"><div style="width:182px;"><a href="/wiki/index.php?title=Image:227262558_26c20abf88_b.jpg" class="internal" title="FLED solar engine on a capacitor. The red and black leads hanging off get soldered to a motor and the IC sockets on top are to plug in a solar panel."><img src="/wiki/images/thumb/f/f0/227262558_26c20abf88_b.jpg/180px-227262558_26c20abf88_b.jpg" alt="FLED solar engine on a capacitor. The red and black leads hanging off get soldered to a motor and the IC sockets on top are to plug in a solar panel." width="180" height="277" longdesc="/wiki/index.php?title=Image:227262558_26c20abf88_b.jpg" /></a>  <div class="thumbcaption" ><div class="magnify" style="float:right"><a href="/wiki/index.php?title=Image:227262558_26c20abf88_b.jpg" class="internal" title="Enlarge"><img src="/wiki/skins/common/images/magnify-clip.png" width="15" height="11" alt="Enlarge" /></a></div>FLED solar engine on a capacitor. The red and black leads hanging off get soldered to a motor and the IC sockets on top are to plug in a solar panel.</div></div></div>
<p>Here's the (original) basic circuit:
</p><p><a href="/wiki/index.php?title=Image:SE_FLED.gif" class="image" title="Image:SE_FLED.gif"><img src="/wiki/images/9/93/SE_FLED.gif" alt="Image:SE_FLED.gif" width="247" height="153" longdesc="/wiki/index.php?title=Image:SE_FLED.gif" /></a>
</p><p>The idea here is that when the FLED flashes (at about 2.4 volts), it conducts. This makes the base of the <a href="/wiki/index.php?title=PNP_transistor" title="PNP transistor">PNP transistor</a> (here shown as a <a href="/wiki/index.php?title=2N3906" title="2N3906">2N3906</a>, but you could also use a <a href="/wiki/index.php?title=BC327&amp;action=edit" class="new" title="BC327">BC327</a>) go "low," so it triggers, which makes the base of the <a href="/wiki/index.php?title=NPN_transistor" title="NPN transistor">NPN transistor</a> (here shown as a <a href="/wiki/index.php?title=2N3904" title="2N3904">2N3904</a>, but you could also use a <a href="/wiki/index.php?title=BC337&amp;action=edit" class="new" title="BC337">BC337</a>) go "high," and when it triggers, current is applied through the motor. Note that once the <a href="/wiki/index.php?title=NPN_transistor" title="NPN transistor">NPN transistor</a> triggers, the <a href="/wiki/index.php?title=FLED" title="FLED">FLED</a> is essentially out of the circuit; the motor is then given power until the transistors go inactive at about 0.7 V.
</p><p>Wilf Rigter contributes this more-detailed explanation:
</p><p>The FLED is a integrated circuit that needs a minimum voltage to operate and flash the LED. While the LED is off the current through the FLED is very low. When the LED is on, a pulse of current passes through the FLED.
The solar cell charges the main capacitor until the voltage is high enough for the FLED to start flashing.  When the FLED flashes, current flows through the FLED and the base of the  PNP transistor and it turns on. Now current passes through the PNP into the base of the NPN transistor  and it turns on.  When the NPN turns on the collector which is connected to the motor and the 2.2K resistor goes low (to GND). This places a voltage across the 2.2K resistor which provides more base current for the PNP transistor which make it turn on even more. That is called positive feedback or latching of the circuit because both the PNP and NPN transistors remain on untill the main capacitor is discharged to less than 0.7V.  When the capacitor voltage drops below 0.7V the PNP and NPN transistors both turn off because of the minimum voltage required to keep the base emitter turned on.
</p><p>The 2.2K resistor sets the base current for the PNP to about 1 mA,  which is amplified by the beta (current gain) of the PNP by 50-100.
</p><p>That 50 mA of current flows into the base of the NPN and is amplified by about 10 to drive the motor. As long as the motor draws no more than 500 mA this circuit will work fine. If the motor current is much less, then increase the resistor value correspondingly. If the motor draws more current then uses a smaller resistor. Be sure to use a PN2222 or equal for the NPN for current greater than 200 mA.
</p><div class="printfooter">
Retrieved from "<a href="http://www.beam-wiki.org/wiki/index.php?title=FLED-based_Solar_Engine">http://www.beam-wiki.org/wiki/index.php?title=FLED-based_Solar_Engine</a>"</div>
			<div id="catlinks"><p class='catlinks'><a href="/wiki/index.php?title=Special:Categories&amp;article=FLED-based_Solar_Engine" title="Special:Categories">Category</a>: <span dir='ltr'><a href="/wiki/index.php?title=Category:Voltage_Controlled_Solar_Engines" title="Category:Voltage Controlled Solar Engines">Voltage Controlled Solar Engines</a></span></p></div>			<!-- end content -->
			<div class="visualClear"></div>
		</div>
	</div>
		</div>
		<div id="column-one">
	<div id="p-cactions" class="portlet">
		<h5>Views</h5>
		<ul>
				 <li id="ca-nstab-main" class="selected"><a href="/wiki/index.php?title=FLED-based_Solar_Engine">Article</a></li>
				 <li id="ca-talk" class="new"><a href="/wiki/index.php?title=Talk:FLED-based_Solar_Engine&amp;action=edit">Discussion</a></li>
				 <li id="ca-edit"><a href="/wiki/index.php?title=FLED-based_Solar_Engine&amp;action=edit">Edit</a></li>
				 <li id="ca-history"><a href="/wiki/index.php?title=FLED-based_Solar_Engine&amp;action=history">History</a></li>
		</ul>
	</div>
	<div class="portlet" id="p-personal">
		<h5>Personal tools</h5>
		<div class="pBody">
			<ul>
				<li id="pt-login"><a href="/wiki/index.php?title=Special:Userlogin&amp;returnto=FLED-based_Solar_Engine">Log in / create account</a></li>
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
				<li id="t-whatlinkshere"><a href="/wiki/index.php?title=Special:Whatlinkshere/FLED-based_Solar_Engine">What links here</a></li>
				<li id="t-recentchangeslinked"><a href="/wiki/index.php?title=Special:Recentchangeslinked/FLED-based_Solar_Engine">Related changes</a></li>
<li id="t-upload"><a href="/wiki/index.php?title=Special:Upload">Upload file</a></li>
<li id="t-specialpages"><a href="/wiki/index.php?title=Special:Specialpages">Special pages</a></li>
				<li id="t-print"><a href="/wiki/index.php?title=FLED-based_Solar_Engine&amp;printable=yes">Printable version</a></li>				<li id="t-permalink"><a href="/wiki/index.php?title=FLED-based_Solar_Engine&amp;oldid=3163">Permanent link</a></li>			</ul>
		</div>
	</div>
		</div><!-- end of the left (by default at least) column -->
			<div class="visualClear"></div>
			<div id="footer">
				<div id="f-poweredbyico"><a href="http://www.mediawiki.org/"><img src="/wiki/skins/common/images/poweredby_mediawiki_88x31.png" alt="MediaWiki" /></a></div>
			<ul id="f-list">
				<li id="lastmod"> This page was last modified 07:25, 1 May 2008.</li>
				<li id="viewcount">This page has been accessed 2,155 times.</li>
				<li id="privacy"><a href="/wiki/index.php?title=BEAM_Wiki:Privacy_policy" title="BEAM Wiki:Privacy policy">Privacy policy</a></li>
				<li id="about"><a href="/wiki/index.php?title=BEAM_Wiki:About" title="BEAM Wiki:About">About BEAM Wiki</a></li>
				<li id="disclaimer"><a href="/wiki/index.php?title=BEAM_Wiki:General_disclaimer" title="BEAM Wiki:General disclaimer">Disclaimers</a></li>
			</ul>
		</div>
	<script type="text/javascript"> if (window.runOnloadHook) runOnloadHook();</script>
</div>
<!-- Served by infong290 in 1.51 secs. --><script src="http://www.google-analytics.com/urchin.js" type="text/javascript">
</script>
<script type="text/javascript">
_uacct = "UA-656022-1";
urchinTracker();
</script>
</body></html>
