<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en" dir="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="keywords" content="Capacitors,Batteries,Battery,Motor,Nv,Nv nets,Nv neurons,Photopoppers,Solar engines,Symet,Dual SE photopopper" />
<link rel="shortcut icon" href="/favicon.ico" />
		<title>Capacitors - BEAM Wiki</title>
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
				<h1 class="firstHeading">Capacitors</h1>
		<div id="bodyContent">
			<h3 id="siteSub">From BEAM Wiki</h3>
			<div id="contentSub"></div>
									<div id="jump-to-nav">Jump to: <a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div>			<!-- start content -->
			<table id="toc" class="toc" summary="Contents"><tr><td><div id="toctitle"><h2>Contents</h2></div>
<ul>
<li class='toclevel-1'><a href="#Introduction"><span class="tocnumber">1</span> <span class="toctext">Introduction</span></a></li>
<li class='toclevel-1'><a href="#Non-polarized_fixed_capacitor"><span class="tocnumber">2</span> <span class="toctext">Non-polarized fixed capacitor</span></a></li>
<li class='toclevel-1'><a href="#Polarized_fixed_capacitor"><span class="tocnumber">3</span> <span class="toctext">Polarized fixed capacitor</span></a></li>
<li class='toclevel-1'><a href="#Abbreviations"><span class="tocnumber">4</span> <span class="toctext">Abbreviations</span></a></li>
<li class='toclevel-1'><a href="#Capacitator_Usage_in_BEAM_bots"><span class="tocnumber">5</span> <span class="toctext">Capacitator Usage in BEAM bots</span></a>
<ul>
<li class='toclevel-2'><a href="#Filter_capacitors"><span class="tocnumber">5.1</span> <span class="toctext">Filter capacitors</span></a></li>
<li class='toclevel-2'><a href="#Usage_guide"><span class="tocnumber">5.2</span> <span class="toctext">Usage guide</span></a></li>
<li class='toclevel-2'><a href="#Choosing_the_right_size_storage_capacitor"><span class="tocnumber">5.3</span> <span class="toctext">Choosing the right size storage capacitor</span></a></li>
</ul>
</li>
<li class='toclevel-1'><a href="#Other_References"><span class="tocnumber">6</span> <span class="toctext">Other References</span></a></li>
</ul>
</td></tr></table><script type="text/javascript"> if (window.showTocToggle) { var tocShowText = "show"; var tocHideText = "hide"; showTocToggle(); } </script>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Capacitors&amp;action=edit&amp;section=1" title="Edit section: Introduction">edit</a>]</div><a name="Introduction"></a><h2>Introduction</h2>
<p>A device used to store charge in an electrical circuit. A capacitor functions much like a <a href="/wiki/index.php?title=Battery" title="Battery">battery</a>, but charges and discharges much more efficiently (<a href="/wiki/index.php?title=Batteries" title="Batteries">batteries</a>, though, can store much more charge).
</p><p>A basic capacitor is made up of two conductors separated by an insulator, or dielectric. The dielectric can be made of paper, plastic, mica, ceramic, glass, a vacuum or nearly any other nonconductive material. Some capacitors are called electrolytics, meaning that their dielectric is made up of a thin layer of oxide formed on a aluminum or tantalum foil conductor.
</p><p>Capacitor electron storing ability (called capacitance) is measured in Farads. One Farad is actually a huge amount of charge (6,280,000,000,000,000,000 electrons to be exact), so we usually rate capacitors in microfarads (uF = 0.000,001F) and picofarads (pF = 0.000,000,000,001F ). Capacitors are also graded by their breakdown (i.e., smoke) voltage. Capacitors rated for lower voltages are generally smaller in size and weight; you don't want to use too low a voltage rating, though, unless you enjoy replacing burnt-out capacitors in your creation.
</p><p>For BEAMbots, you'll need to know about 2 main types of capacitors:
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Capacitors&amp;action=edit&amp;section=2" title="Edit section: Non-polarized fixed capacitor">edit</a>]</div><a name="Non-polarized_fixed_capacitor"></a><h2> Non-polarized fixed capacitor</h2>
<p><a href="/wiki/index.php?title=Image:Symbol_capacitor.gif" class="image" title="Image:symbol_capacitor.gif"><img src="/wiki/images/9/9d/Symbol_capacitor.gif" alt="Image:symbol_capacitor.gif" width="18" height="22" longdesc="/wiki/index.php?title=Image:Symbol_capacitor.gif" /></a> <a href="/wiki/index.php?title=Image:Symbol_capacitor2.gif" class="image" title="Image:symbol_capacitor2.gif"><img src="/wiki/images/9/95/Symbol_capacitor2.gif" alt="Image:symbol_capacitor2.gif" width="21" height="22" longdesc="/wiki/index.php?title=Image:Symbol_capacitor2.gif" /></a>
</p><p>A non-polarized ("non polar") capacitor is a type of capacitor that has no implicit polarity -- it can be connected either way in a circuit. Ceramic, mica and some electrolytic capacitors are non-polarized. You'll also sometimes hear people call them "bipolar" capacitors.
</p><p><br />
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Capacitors&amp;action=edit&amp;section=3" title="Edit section: Polarized fixed capacitor">edit</a>]</div><a name="Polarized_fixed_capacitor"></a><h2>Polarized fixed capacitor</h2>
<p><a href="/wiki/index.php?title=Image:Symbol_capacitor_elect.gif" class="image" title="Image:symbol_capacitor_elect.gif"><img src="/wiki/images/0/04/Symbol_capacitor_elect.gif" alt="Image:symbol_capacitor_elect.gif" width="21" height="22" longdesc="/wiki/index.php?title=Image:Symbol_capacitor_elect.gif" /></a>
</p><p>A polarized ("polar") capacitor is a type of capacitor that have implicit polarity -- it can only be connected one way in a circuit. The positive lead is shown on the schematic (and often on the capacitor) with a little "+" symbol. The negative lead is generally not shown on the schematic, but may be marked on the capacitor with a bar or "-" symbol. Polarized capacitors are generally electrolytics.
</p><p>Note that you really need to pay attention to correctly hooking a polarized capacitor up (both with respect to polarity, as well as not pushing a capacitor past its rated voltage). If you "push" a polarized capacitor hard enough, it is possible to begin "electrolyzing" the moist electrolyte. Modern electrolytic capacitors usually have a pressure relief vent to prevent catastrophic failure of the aluminum can (but don't bet your eyesight on this).
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Capacitors&amp;action=edit&amp;section=4" title="Edit section: Abbreviations">edit</a>]</div><a name="Abbreviations"></a><h2>Abbreviations</h2>
<p>Capacitor values are given as a combination of numbers and letters, where the `N' stands for `nF' or nano-farad. In the same fashion, a `P' would mean `pF', or pico-farad.
While the range of letters one might use is longer, you'll mostly encounter:
</p>
<ul><li> P (pico) 10 to the -12
</li><li> N (nano) 10 to the -9
</li><li> uF (micro) 10 to the -6
</li><li> mF (milli) 10 to the -3
</li></ul>
<p>Note that on any real capacitor, you are unlikely to read something as straightforward as `100N' or even `100nF'. For reasons obscure to me, it might be `100nS', or, somewhat less obscure, `104' (meaning 10 with 4 zeroes behind). Or, again for reasons beyond my understanding, you may unable to read anything at all because the lettering is incredibly tiny and in low-contrast colors...
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Capacitors&amp;action=edit&amp;section=5" title="Edit section: Capacitator Usage in BEAM bots">edit</a>]</div><a name="Capacitator_Usage_in_BEAM_bots"></a><h2>Capacitator Usage in BEAM bots</h2>
<p>As a rule, BEAM robots tend to use capacitors in two, very different roles -- small ones in <a href="/wiki/index.php?title=Nv_neurons" title="Nv neurons">Nv neurons</a> and <a href="/wiki/index.php?title=Solar_engines" title="Solar engines">solar engines</a> (filter capacitors), and bigger ones as energy storage devices (storage capacitors).
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Capacitors&amp;action=edit&amp;section=6" title="Edit section: Filter capacitors">edit</a>]</div><a name="Filter_capacitors"></a><h3>Filter capacitors</h3>
<p>The following 4 sizes of filter caps seem to be most often used in BEAM bots (you'll want to stock up on these):
</p>
<ul><li> 0.1 uF -- normal <a href="/wiki/index.php?title=Nv" title="Nv">Nv</a> timing usage
</li><li> 0.22 uF -- <a href="/wiki/index.php?title=Nv_nets" title="Nv nets">Nv nets</a> with longer delays
</li><li> 0.47 uF -- across <a href="/wiki/index.php?title=Motor" title="Motor">motor</a> power leads (power stabilization)
</li><li> 4.7 uF -- storage cap internal resistance mitigation (i.e., attached in parallel to main storage cap)
</li></ul>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Capacitors&amp;action=edit&amp;section=7" title="Edit section: Usage guide">edit</a>]</div><a name="Usage_guide"></a><h3>Usage guide</h3>
<p><a href="/wiki/index.php?title=Photopoppers" title="Photopoppers">Photopoppers</a> (and BEAM bots with motors, in general) require the use of storage capacitors with internal resistance of less than half an ohm. As a general rule, a decent cap for driving a motor is longer than it is wide by a factor of 2 or more. (eg. 10 mm diameter, 20 mm long). This is due to the way that they're constructed. Long and skinny generally means low internal resistance.
</p><p>You can, of course, also put a small-but-efficient capacitor (namely, a filter cap -- maybe 4.7 uF) in parallel to your storage cap in order to reduce its effective internal resistance.
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Capacitors&amp;action=edit&amp;section=8" title="Edit section: Choosing the right size storage capacitor">edit</a>]</div><a name="Choosing_the_right_size_storage_capacitor"></a><h3>Choosing the right size storage capacitor</h3>
<p>First you need to think about what your application is. Do you want a motor to spin for a long time or just a a few turns? If you want it to spin for a long time then you're going to need a capacitor with higher capacitance. If you want a motor to spin for only a quick burst then a smaller capacitor is what you want.
</p><p>Nothing comes for free, of course, so the bigger the capacitor you have, the longer it will take to charge up and move. So a 2200uF (0.0022 F) capacitor might take only a second to charge but a 1F capacitor could take 8 minutes.
</p><p>Here's a few sizes commonly used
</p>
<ul><li> <a href="/wiki/index.php?title=Dual_SE_photopopper&amp;action=edit" class="new" title="Dual SE photopopper">Dual SE photopopper</a> -- 3300 uF (0.0033 F)
</li><li> <a href="/wiki/index.php?title=Solaroller&amp;action=edit" class="new" title="Solaroller">Solaroller</a> -- 0.033 - 0.047 F (depends on solar cell size)
</li><li> <a href="/wiki/index.php?title=Symet" title="Symet">Symet</a> -- 3000 uF (3 x 1000 uF)
</li></ul>
<p><br />
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Capacitors&amp;action=edit&amp;section=9" title="Edit section: Other References">edit</a>]</div><a name="Other_References"></a><h2> <b>Other References</b> </h2>
<p><b>Wikipedia on Capacitors</b>: <a href="http://en.wikipedia.org/wiki/Capacitors" class='external autonumber' title="http://en.wikipedia.org/wiki/Capacitors" rel="nofollow">[1]</a>
</p><p><b>Electric double-layer capacitor</b> (<b>Super Caps</b>)&nbsp;: <a href="http://en.wikipedia.org/wiki/Supercapacitor" class='external autonumber' title="http://en.wikipedia.org/wiki/Supercapacitor" rel="nofollow">[2]</a>
</p>
<!-- Saved in parser cache with key db173522435:pcache:idhash:1435-0!1!0!0!!en!2 and timestamp 20081002211701 -->
<div class="printfooter">
Retrieved from "<a href="http://www.beam-wiki.org/wiki/index.php?title=Capacitors">http://www.beam-wiki.org/wiki/index.php?title=Capacitors</a>"</div>
			<div id="catlinks"><p class='catlinks'><a href="/wiki/index.php?title=Special:Categories&amp;article=Capacitors" title="Special:Categories">Category</a>: <span dir='ltr'><a href="/wiki/index.php?title=Category:Electrical_Parts" title="Category:Electrical Parts">Electrical Parts</a></span></p></div>			<!-- end content -->
			<div class="visualClear"></div>
		</div>
	</div>
		</div>
		<div id="column-one">
	<div id="p-cactions" class="portlet">
		<h5>Views</h5>
		<ul>
				 <li id="ca-nstab-main" class="selected"><a href="/wiki/index.php?title=Capacitors">Article</a></li>
				 <li id="ca-talk" class="new"><a href="/wiki/index.php?title=Talk:Capacitors&amp;action=edit">Discussion</a></li>
				 <li id="ca-edit"><a href="/wiki/index.php?title=Capacitors&amp;action=edit">Edit</a></li>
				 <li id="ca-history"><a href="/wiki/index.php?title=Capacitors&amp;action=history">History</a></li>
		</ul>
	</div>
	<div class="portlet" id="p-personal">
		<h5>Personal tools</h5>
		<div class="pBody">
			<ul>
				<li id="pt-login"><a href="/wiki/index.php?title=Special:Userlogin&amp;returnto=Capacitors">Log in / create account</a></li>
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
				<li id="t-whatlinkshere"><a href="/wiki/index.php?title=Special:Whatlinkshere/Capacitors">What links here</a></li>
				<li id="t-recentchangeslinked"><a href="/wiki/index.php?title=Special:Recentchangeslinked/Capacitors">Related changes</a></li>
<li id="t-upload"><a href="/wiki/index.php?title=Special:Upload">Upload file</a></li>
<li id="t-specialpages"><a href="/wiki/index.php?title=Special:Specialpages">Special pages</a></li>
				<li id="t-print"><a href="/wiki/index.php?title=Capacitors&amp;printable=yes">Printable version</a></li>				<li id="t-permalink"><a href="/wiki/index.php?title=Capacitors&amp;oldid=4308">Permanent link</a></li>			</ul>
		</div>
	</div>
		</div><!-- end of the left (by default at least) column -->
			<div class="visualClear"></div>
			<div id="footer">
				<div id="f-poweredbyico"><a href="http://www.mediawiki.org/"><img src="/wiki/skins/common/images/poweredby_mediawiki_88x31.png" alt="MediaWiki" /></a></div>
			<ul id="f-list">
				<li id="lastmod"> This page was last modified 21:50, 22 August 2008.</li>
				<li id="viewcount">This page has been accessed 3,159 times.</li>
				<li id="privacy"><a href="/wiki/index.php?title=BEAM_Wiki:Privacy_policy" title="BEAM Wiki:Privacy policy">Privacy policy</a></li>
				<li id="about"><a href="/wiki/index.php?title=BEAM_Wiki:About" title="BEAM Wiki:About">About BEAM Wiki</a></li>
				<li id="disclaimer"><a href="/wiki/index.php?title=BEAM_Wiki:General_disclaimer" title="BEAM Wiki:General disclaimer">Disclaimers</a></li>
			</ul>
		</div>
	<script type="text/javascript"> if (window.runOnloadHook) runOnloadHook();</script>
</div>
<!-- Served by infong290 in 0.63 secs. --><script src="http://www.google-analytics.com/urchin.js" type="text/javascript">
</script>
<script type="text/javascript">
_uacct = "UA-656022-1";
urchinTracker();
</script>
</body></html>
