<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en" dir="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="keywords" content="Happy Birthday Singer Solar Engine,BEAMant" />
<link rel="shortcut icon" href="/favicon.ico" />
		<title>Happy Birthday Singer Solar Engine - BEAM Wiki</title>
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
				<h1 class="firstHeading">Happy Birthday Singer Solar Engine</h1>
		<div id="bodyContent">
			<h3 id="siteSub">From BEAM Wiki</h3>
			<div id="contentSub">(Redirected from <a href="/wiki/index.php?title=HBS&amp;redirect=no" title="HBS">HBS</a>)</div>
									<div id="jump-to-nav">Jump to: <a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div>			<!-- start content -->
			<p>A little bit of BEAM history
</p><p>The original Type 2 Solar Engine was based around the "Happy Birthday Singer" (HBS) chip that was pulled from the original Hallmark singing greeting cards. While it's no longer available, this is interesting for educational as well as historical reasons. Here are the particulars as described by Mark Tilden:
</p><p>"The happy-birthday singer is a two bit wide by n words deep programable sequencer with 4 commands: reset to start vector (00), decrease frequency (01),increase frequency (10), and pause (11). The device starts out with a 2 word vector jump at the start of memory which locates 16 positions in it's memory. This jump vector is readdressed whenever a (11) command is found in the execution table. "Happy Birthday" is the first in this chain and is at default (00-00). There are at least 6 songs already in the device which can be found by reprogramming the jump vectors. The vector locations seem to be at either 256 or 512 bit increments in a 4k or 8k memory map. These songs include "you light up my life", and xmas carols. Reprogramming the singers is not simple in either process or technology, and truth to tell I never completed my studies of the devices as it's a bugger working with an already burned-in prom. The only details solaroller builders need know are:
</p>
<pre>                             --------------------------------
                             |  Vcc   |     switch          |
                             |        |                     |
                             |---------                     |
                             |    |      gnd                |
                             |   ***  __________            |
                        clock|--**uP*-|                     |
                      whisker|  *****                       |
                             |   ***                        |
                             |   / \          Battery Holder|
                             |  |   |         (Usually cut  |
                             | [ ] [ ]         off)         |
                             --------------------------------
                            Quad outputs
</pre>
<ul><li> Soldering a cap between the thin clock whisker and Vcc gives an approximate ratio of 1 second period = 0.1 uF.
</li><li> Device operates from 0.98 V to 5 V with a significant current drain happening around 3.1 V (approx 3 mA nominal). Device works optimally from 1.2 V to 2.3 V. A short of the power pins will reset the device but the device has a power down mode between 0.3 and 0.98 V where it will keep it's internal count position without resetting. The input impedance of the clock whisker is very high, and is obviously a direct link to the internal resistor-cap junction of the internal oscillator. This pin has the classic cap charge-discharge curve when probed. Resistors to this pin will also work, but at a significant current increase for low power applications.
</li><li> Operating current of the device at 1.5 V is in the microamps with the piezo removed.
</li><li> The outputs are rail to rail drivers at about 2-3 mA per transition. The outputs are quadrature encoded, so they are always opposite polarity to each other. They can be direct shorted for long periods without affecting the device and handle positive and negative current spikes well.
</li><li> The only way of destroying them under nominal conditions is to power them up backwards. They die very quietly and then the only way to test is by reattaching the piezo crystal to hear if the oscillator has stopped. Another fault is when the cap soldered to the whisker is not superglued down after being attached. There is no cure for this as the whisker is usually lifted right from the pcb. Replace the device with another one."
</li></ul>
<p><br /> 
</p><p>Dave Hrynkiw of Solarbotics fame then adds this:
</p><p>To turn the HBS into a controller for a dual-solarengined photovore, use the following technique:
</p><p>Tie each separate solarengine trigger switch to each of the HBS outputs, you can get alternating motions going. Mark Tilden uses this technique in his <a href="/wiki/index.php?title=BEAMant" title="BEAMant">BEAMants</a>, which are layed out with two motor output shafts as "legs", and a third "dead leg" to maintain balance. As the motors trigger, the effect is that the <a href="/wiki/index.php?title=BEAMant" title="BEAMant">BEAMant</a> "walks" left-right-left-right on the motor shafts. By adding a pair of hair-trigger switches to the front of the beast, you can inhibit the trigger signal reaching the other-side motor. So if it bumps into a wall on it's right side, the sensor inhibits any further "triggers" to the left side motor, so it then pivots about it and walks away from the obstacle. Just shorting the trigger lead to positive will keep that circuit from triggering.
</p>
<!-- Saved in parser cache with key db173522435:pcache:idhash:1648-0!1!0!0!!en!2 and timestamp 20080607224123 -->
<div class="printfooter">
Retrieved from "<a href="http://www.beam-wiki.org/wiki/index.php?title=Happy_Birthday_Singer_Solar_Engine">http://www.beam-wiki.org/wiki/index.php?title=Happy_Birthday_Singer_Solar_Engine</a>"</div>
			<div id="catlinks"><p class='catlinks'><a href="/wiki/index.php?title=Special:Categories&amp;article=Happy_Birthday_Singer_Solar_Engine" title="Special:Categories">Category</a>: <span dir='ltr'><a href="/wiki/index.php?title=Category:Time_Controlled_Solar_Engines" title="Category:Time Controlled Solar Engines">Time Controlled Solar Engines</a></span></p></div>			<!-- end content -->
			<div class="visualClear"></div>
		</div>
	</div>
		</div>
		<div id="column-one">
	<div id="p-cactions" class="portlet">
		<h5>Views</h5>
		<ul>
				 <li id="ca-nstab-main" class="selected"><a href="/wiki/index.php?title=Happy_Birthday_Singer_Solar_Engine">Article</a></li>
				 <li id="ca-talk" class="new"><a href="/wiki/index.php?title=Talk:Happy_Birthday_Singer_Solar_Engine&amp;action=edit">Discussion</a></li>
				 <li id="ca-edit"><a href="/wiki/index.php?title=Happy_Birthday_Singer_Solar_Engine&amp;action=edit">Edit</a></li>
				 <li id="ca-history"><a href="/wiki/index.php?title=Happy_Birthday_Singer_Solar_Engine&amp;action=history">History</a></li>
		</ul>
	</div>
	<div class="portlet" id="p-personal">
		<h5>Personal tools</h5>
		<div class="pBody">
			<ul>
				<li id="pt-login"><a href="/wiki/index.php?title=Special:Userlogin&amp;returnto=Happy_Birthday_Singer_Solar_Engine">Log in / create account</a></li>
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
				<li id="t-whatlinkshere"><a href="/wiki/index.php?title=Special:Whatlinkshere/Happy_Birthday_Singer_Solar_Engine">What links here</a></li>
				<li id="t-recentchangeslinked"><a href="/wiki/index.php?title=Special:Recentchangeslinked/Happy_Birthday_Singer_Solar_Engine">Related changes</a></li>
<li id="t-upload"><a href="/wiki/index.php?title=Special:Upload">Upload file</a></li>
<li id="t-specialpages"><a href="/wiki/index.php?title=Special:Specialpages">Special pages</a></li>
				<li id="t-print"><a href="/wiki/index.php?title=Happy_Birthday_Singer_Solar_Engine&amp;printable=yes">Printable version</a></li>				<li id="t-permalink"><a href="/wiki/index.php?title=Happy_Birthday_Singer_Solar_Engine&amp;oldid=2322">Permanent link</a></li>			</ul>
		</div>
	</div>
		</div><!-- end of the left (by default at least) column -->
			<div class="visualClear"></div>
			<div id="footer">
				<div id="f-poweredbyico"><a href="http://www.mediawiki.org/"><img src="/wiki/skins/common/images/poweredby_mediawiki_88x31.png" alt="MediaWiki" /></a></div>
			<ul id="f-list">
				<li id="lastmod"> This page was last modified 08:48, 21 November 2006.</li>
				<li id="viewcount">This page has been accessed 671 times.</li>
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
