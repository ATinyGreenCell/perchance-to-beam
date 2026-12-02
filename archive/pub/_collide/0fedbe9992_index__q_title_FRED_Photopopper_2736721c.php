<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en" dir="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="keywords" content="FRED Photopopper,FLED,FLED-based SE,Fred SE,Freeform,Photopopper,Phototropic,SE,Solar Bug Tutorial,Toturial" />
<link rel="shortcut icon" href="/favicon.ico" />
		<title>FRED Photopopper - BEAM Wiki</title>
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
				<h1 class="firstHeading">FRED Photopopper</h1>
		<div id="bodyContent">
			<h3 id="siteSub">From BEAM Wiki</h3>
			<div id="contentSub"></div>
									<div id="jump-to-nav">Jump to: <a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div>			<!-- start content -->
			<p><br />
</p>
<table id="toc" class="toc" summary="Contents"><tr><td><div id="toctitle"><h2>Contents</h2></div>
<ul>
<li class='toclevel-1'><a href="#Description"><span class="tocnumber">1</span> <span class="toctext">Description</span></a></li>
<li class='toclevel-1'><a href="#Schematics"><span class="tocnumber">2</span> <span class="toctext">Schematics</span></a></li>
<li class='toclevel-1'><a href="#Shadow_Protection"><span class="tocnumber">3</span> <span class="toctext">Shadow Protection</span></a>
<ul>
<li class='toclevel-2'><a href="#Circuit_Analysis"><span class="tocnumber">3.1</span> <span class="toctext">Circuit Analysis</span></a></li>
</ul>
</li>
<li class='toclevel-1'><a href="#Tutorial"><span class="tocnumber">4</span> <span class="toctext">Tutorial</span></a></li>
</ul>
</td></tr></table><script type="text/javascript"> if (window.showTocToggle) { var tocShowText = "show"; var tocHideText = "hide"; showTocToggle(); } </script>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=FRED_Photopopper&amp;action=edit&amp;section=1" title="Edit section: Description">edit</a>]</div><a name="Description"></a><h2>Description</h2>
<p>Ben's use of the <a href="/wiki/index.php?title=Fred_SE" title="Fred SE">Fred SE</a> for a <a href="/wiki/index.php?title=Photopopper" title="Photopopper">photopopper</a> takes advantage of an interesting feature of <a href="/wiki/index.php?title=FLED" title="FLED">FLEDs</a> -- they are photo-sensitive. In particular, light shining on a <a href="/wiki/index.php?title=FLED" title="FLED">FLED</a> causes that FLED's SE to be inhibited (to perform more poorly). So if you're building a <a href="/wiki/index.php?title=Phototropic" title="Phototropic">phototropic</a> FLED -based BEAMbot, you may have problems in bright light (both SEs in your 'bot are being inhibited, so neither side of your 'bot wants to fire) -- you can address this by partially shielding your FLEDs with heat-shrink tubing, or some paint (be careful here, you're trying to give your 'bot sunglasses, not blinders). Meanwhile, if you're using a <a href="/wiki/index.php?title=FLED-based_SE" title="FLED-based SE">FLED-based SE</a> on a non-phototrope, you'll want to completely cover the FLED (with heat-shrink tubing, or black electrical tape, or dark paint...).
</p><p>Once you understand how the independent <a href="/wiki/index.php?title=Fred_SE" title="Fred SE">solar engines</a> work, you are ready to consider the dynamics of putting two <a href="/wiki/index.php?title=Fred_SE" title="Fred SE">Fred SE</a>'s together. These are coupled in two ways:
</p>
<ol><li> Electrically (through the supply rail)
</li><li> Mechanically (the two SE's are physically connected together)
</li></ol>
<p>The electrical coupling means that both <a href="/wiki/index.php?title=SE" title="SE">SE</a>'s will be constantly trying to trigger, but the first <a href="/wiki/index.php?title=SE" title="SE">SE</a> to trigger will make the supply voltage drop, and therefore stop the other <a href="/wiki/index.php?title=SE" title="SE">SE</a> from getting that tiny bit of extra voltage it needed to fire. In other words, the dark side fires first.
</p><p>The mechanical coupling is quite loose, and means that if side 1 is in brightness then the side 2 will fire more often. After a while side 2 will turn the body of the Fred around, so that side 1 is 'darker' than it was before, and therefore more likely to fire first.
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=FRED_Photopopper&amp;action=edit&amp;section=2" title="Edit section: Schematics">edit</a>]</div><a name="Schematics"></a><h2>Schematics</h2>
<p><a href="/wiki/index.php?title=Image:Popper_fred.png" class="image" title="Image:popper_fred.png"><img src="/wiki/images/7/75/Popper_fred.png" alt="Image:popper_fred.png" width="313" height="248" longdesc="/wiki/index.php?title=Image:Popper_fred.png" /></a>
</p><p><b>Component Values</b>
</p>
<table>
<tr>
<td>C1 </td><td> 3000 uF
</td></tr>
<tr>
<td>C2 </td><td> 0.22 uF
</td></tr>
<tr>
<td>R1 </td><td> 3.3 K
</td></tr>
<tr>
<td>R2 </td><td> 33 K
</td></tr>
<tr>
<td>R3 </td><td> 1 K
</td></tr></table>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=FRED_Photopopper&amp;action=edit&amp;section=3" title="Edit section: Shadow Protection">edit</a>]</div><a name="Shadow_Protection"></a><h2>Shadow Protection</h2>
<p><a href="/wiki/index.php?title=Image:Popper_fred_sp.png" class="image" title="Image:popper_fred_sp.png"><img src="/wiki/images/e/e2/Popper_fred_sp.png" alt="Image:popper_fred_sp.png" width="413" height="257" longdesc="/wiki/index.php?title=Image:Popper_fred_sp.png" /></a>
</p><p><b>Component Values</b>
</p>
<table>
<tr>
<td>C1 </td><td> > 1 F
</td></tr>
<tr>
<td>C2 </td><td> 0.22 uF
</td></tr>
<tr>
<td>C3 </td><td> 470 uF
</td></tr>
<tr>
<td>R1 </td><td> 3.3 K
</td></tr>
<tr>
<td>R2 </td><td> 33 K
</td></tr>
<tr>
<td>R3 </td><td> 2.2 K
</td></tr></table>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=FRED_Photopopper&amp;action=edit&amp;section=4" title="Edit section: Circuit Analysis">edit</a>]</div><a name="Circuit_Analysis"></a><h3>Circuit Analysis</h3>
<p>C3 provides enough power for the PNP transistors to latch the circuit. When C3 discharges, the Fred SE resets. C3 then charges from C1. This allows C1 to be a higher value, storing more power and keeping the voltage closer to the solar cell's peak power point.
</p><p>The standard Fred SE continues to fire until the voltage in C1 falls below the forward voltage drop of the transistors. When this occurs, the two transistors cannot source the current needed to keep latched. Both of the transistors turn off and the SE resets.
</p><p>This limits the total amount of capacitance on C1. Ideally, for the photopopper to be phototropic, C1 provides enough power for the SE that triggers to move the robot about 45-degrees. Any more than that and the popper ceases to effectively track the light.
</p><p>Because the robot cannot store more energy than is needed for a single firing, the robot cannot “survive” the light source being removed. A shadow, for instance, can deprive the robot of power. This modification corrects that by allowing the robot to store up enough energy for several pops after the light source is removed.
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=FRED_Photopopper&amp;action=edit&amp;section=5" title="Edit section: Tutorial">edit</a>]</div><a name="Tutorial"></a><h2> Tutorial </h2>
<p>A <a href="/wiki/index.php?title=Freeform" title="Freeform">freeform</a> <a href="/wiki/index.php?title=Toturial" title="Toturial">toturial</a> can be found <a href="/wiki/index.php?title=Solar_Bug_Tutorial" title="Solar Bug Tutorial"> here</a>.
</p>
<!-- Saved in parser cache with key db173522435:pcache:idhash:1733-0!1!0!0!!en!2 and timestamp 20081011222903 -->
<div class="printfooter">
Retrieved from "<a href="http://www.beam-wiki.org/wiki/index.php?title=FRED_Photopopper">http://www.beam-wiki.org/wiki/index.php?title=FRED_Photopopper</a>"</div>
			<div id="catlinks"><p class='catlinks'><a href="/wiki/index.php?title=Special:Categories&amp;article=FRED_Photopopper" title="Special:Categories">Categories</a>: <span dir='ltr'><a href="/wiki/index.php?title=Category:Poppers" title="Category:Poppers">Poppers</a></span> | <span dir='ltr'><a href="/wiki/index.php?title=Category:Photophiles" title="Category:Photophiles">Photophiles</a></span> | <span dir='ltr'><a href="/wiki/index.php?title=Category:BEAM_Tutorials" title="Category:BEAM Tutorials">BEAM Tutorials</a></span></p></div>			<!-- end content -->
			<div class="visualClear"></div>
		</div>
	</div>
		</div>
		<div id="column-one">
	<div id="p-cactions" class="portlet">
		<h5>Views</h5>
		<ul>
				 <li id="ca-nstab-main" class="selected"><a href="/wiki/index.php?title=FRED_Photopopper">Article</a></li>
				 <li id="ca-talk" class="new"><a href="/wiki/index.php?title=Talk:FRED_Photopopper&amp;action=edit">Discussion</a></li>
				 <li id="ca-edit"><a href="/wiki/index.php?title=FRED_Photopopper&amp;action=edit">Edit</a></li>
				 <li id="ca-history"><a href="/wiki/index.php?title=FRED_Photopopper&amp;action=history">History</a></li>
		</ul>
	</div>
	<div class="portlet" id="p-personal">
		<h5>Personal tools</h5>
		<div class="pBody">
			<ul>
				<li id="pt-login"><a href="/wiki/index.php?title=Special:Userlogin&amp;returnto=FRED_Photopopper">Log in / create account</a></li>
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
				<li id="t-whatlinkshere"><a href="/wiki/index.php?title=Special:Whatlinkshere/FRED_Photopopper">What links here</a></li>
				<li id="t-recentchangeslinked"><a href="/wiki/index.php?title=Special:Recentchangeslinked/FRED_Photopopper">Related changes</a></li>
<li id="t-upload"><a href="/wiki/index.php?title=Special:Upload">Upload file</a></li>
<li id="t-specialpages"><a href="/wiki/index.php?title=Special:Specialpages">Special pages</a></li>
				<li id="t-print"><a href="/wiki/index.php?title=FRED_Photopopper&amp;printable=yes">Printable version</a></li>				<li id="t-permalink"><a href="/wiki/index.php?title=FRED_Photopopper&amp;oldid=3206">Permanent link</a></li>			</ul>
		</div>
	</div>
		</div><!-- end of the left (by default at least) column -->
			<div class="visualClear"></div>
			<div id="footer">
				<div id="f-poweredbyico"><a href="http://www.mediawiki.org/"><img src="/wiki/skins/common/images/poweredby_mediawiki_88x31.png" alt="MediaWiki" /></a></div>
			<ul id="f-list">
				<li id="lastmod"> This page was last modified 18:53, 12 May 2008.</li>
				<li id="viewcount">This page has been accessed 6,121 times.</li>
				<li id="privacy"><a href="/wiki/index.php?title=BEAM_Wiki:Privacy_policy" title="BEAM Wiki:Privacy policy">Privacy policy</a></li>
				<li id="about"><a href="/wiki/index.php?title=BEAM_Wiki:About" title="BEAM Wiki:About">About BEAM Wiki</a></li>
				<li id="disclaimer"><a href="/wiki/index.php?title=BEAM_Wiki:General_disclaimer" title="BEAM Wiki:General disclaimer">Disclaimers</a></li>
			</ul>
		</div>
	<script type="text/javascript"> if (window.runOnloadHook) runOnloadHook();</script>
</div>
<!-- Served by infong290 in 0.98 secs. --><script src="http://www.google-analytics.com/urchin.js" type="text/javascript">
</script>
<script type="text/javascript">
_uacct = "UA-656022-1";
urchinTracker();
</script>
</body></html>
