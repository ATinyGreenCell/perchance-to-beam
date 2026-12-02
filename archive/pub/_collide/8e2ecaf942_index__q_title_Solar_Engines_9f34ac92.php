<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en" dir="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="keywords" content="Solar Engines,Capacitors,FLED solar engine,HBS,Motor,Ornaments,Pummers,Solar Engine Test Stand,Solar panel,555,Crickets" />
<link rel="shortcut icon" href="/favicon.ico" />
		<title>Solar Engines - BEAM Wiki</title>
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
				<h1 class="firstHeading">Solar Engines</h1>
		<div id="bodyContent">
			<h3 id="siteSub">From BEAM Wiki</h3>
			<div id="contentSub"></div>
									<div id="jump-to-nav">Jump to: <a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div>			<!-- start content -->
			<div class="thumb tright"><div style="width:302px;"><a href="/wiki/index.php?title=Image:227262169_4ea0a4e603_b.jpg" class="internal" title="FLED solar engines on a capacitors and polyacene batteries. The red and black leads hanging off get soldered to a motor and the IC sockets on top are to plug in a solar panel."><img src="/wiki/images/thumb/9/97/227262169_4ea0a4e603_b.jpg/300px-227262169_4ea0a4e603_b.jpg" alt="FLED solar engines on a capacitors and polyacene batteries. The red and black leads hanging off get soldered to a motor and the IC sockets on top are to plug in a solar panel." width="300" height="225" longdesc="/wiki/index.php?title=Image:227262169_4ea0a4e603_b.jpg" /></a>  <div class="thumbcaption" ><div class="magnify" style="float:right"><a href="/wiki/index.php?title=Image:227262169_4ea0a4e603_b.jpg" class="internal" title="Enlarge"><img src="/wiki/skins/common/images/magnify-clip.png" width="15" height="11" alt="Enlarge" /></a></div><a href="/wiki/index.php?title=FLED_solar_engine" title="FLED solar engine">FLED solar engines</a> on a <a href="/wiki/index.php?title=Capacitors" title="Capacitors">capacitors</a> and <a href="/wiki/index.php?title=Polyacene_batteries&amp;action=edit" class="new" title="Polyacene batteries">polyacene batteries</a>. The red and black leads hanging off get soldered to a <a href="/wiki/index.php?title=Motor" title="Motor">motor</a> and the <a href="/wiki/index.php?title=IC_socket&amp;action=edit" class="new" title="IC socket">IC sockets</a> on top are to plug in a <a href="/wiki/index.php?title=Solar_panel" title="Solar panel">solar panel</a>.</div></div></div>
<table id="toc" class="toc" summary="Contents"><tr><td><div id="toctitle"><h2>Contents</h2></div>
<ul>
<li class='toclevel-1'><a href="#General"><span class="tocnumber">1</span> <span class="toctext">General</span></a></li>
<li class='toclevel-1'><a href="#Type_1_-_voltage_trigger"><span class="tocnumber">2</span> <span class="toctext">Type 1 - voltage trigger</span></a></li>
<li class='toclevel-1'><a href="#Type_2_-_Time_Trigger"><span class="tocnumber">3</span> <span class="toctext">Type 2 - Time Trigger</span></a></li>
<li class='toclevel-1'><a href="#Type_3_-_charge_curve_differentiated"><span class="tocnumber">4</span> <span class="toctext">Type 3 - charge curve differentiated</span></a></li>
<li class='toclevel-1'><a href="#Nocturnal"><span class="tocnumber">5</span> <span class="toctext">Nocturnal</span></a></li>
</ul>
</td></tr></table><script type="text/javascript"> if (window.showTocToggle) { var tocShowText = "show"; var tocHideText = "hide"; showTocToggle(); } </script>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Solar_Engines&amp;action=edit&amp;section=1" title="Edit section: General">edit</a>]</div><a name="General"></a><h2>General</h2>
<p>At the heart of most solar-powered robots is a circuit called the solar engine (variously called Solar Engines, solarengines, SEs; a.k.a,relaxation oscillators). The purpose of a solar engine is to act like a power "savings account" -- a small trickle of incoming energy is saved up until a useable amount is stored. This stored energy is then released in a burst, in order to drive some useful (if only sporadic and incremental) work.
</p><p>The solar engine has a number of advantages:
</p>
<ul><li> A solar-powered robot can be made to work, even in relatively-low light levels.
</li></ul>
<ul><li> Solar cell size is minimized
</li><li> Saves money
</li><li> Saves weight
</li><li> Allows room for the solar cell to be ruggedized.
</li></ul>
<p>There is also <a href="/wiki/index.php?title=Solar_Engine_Test_Stand" title="Solar Engine Test Stand">Solar Engine Test Stand</a> to compare the solar engines. Be sure to add your performance values.
</p><p>Four types of solar engines have been built to date:
</p>
<ol><li> Type 1 - voltage trigger
</li><li> Type 2 - time trigger
</li><li> Type 3 - charge curve differentiated
</li><li> Nocturnal
</li></ol>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Solar_Engines&amp;action=edit&amp;section=2" title="Edit section: Type 1 - voltage trigger">edit</a>]</div><a name="Type_1_-_voltage_trigger"></a><h2>Type 1 - voltage trigger</h2>
<p>Type 1 (voltage controlled) solar engines, are by far the predominant form you'll see. They are easy to build, and provide a fairly high level of efficiency. In the following sections, I attempt to describe all the type 1 solar engine designs that I've stumbled across. Each of these sections includes a text description, along with circuit diagram(s), and in some cases a PCB layout.
This is by far the predominant form of solar engine, since they are "efficient enough" for most uses, and pretty simple to build.
</p>
<ul>
<li><a href="/wiki/index.php?title=Joule_thief_engine" title="Joule thief engine">Joule thief engine</a></li>
<li><a href="/wiki/index.php?title=Solar_Revolver" title="Solar Revolver">Solar Revolver</a></li>
<li><a href="/wiki/index.php?title=Diode_triggered_Solar_Engine" title="Diode triggered Solar Engine">Diode triggered Solar Engine</a></li>
<li><a href="/wiki/index.php?title=Fred_Solar_Engine" title="Fred Solar Engine">Fred Solar Engine</a></li>
<li><a href="/wiki/index.php?title=FLED-based_Solar_Engine" title="FLED-based Solar Engine">FLED-based Solar Engine</a></li>
<li><a href="/wiki/index.php?title=Zener-based_Solar_Engines" title="Zener-based Solar Engines">Zener-based Solar Engines</a></li>
<li><a href="/wiki/index.php?title=Variable_Threshold_Solar_Engine" title="Variable Threshold Solar Engine">Variable Threshold Solar Engine</a></li>
<li><a href="/wiki/index.php?title=The_Gate_Boost_Solar_Engine" title="The Gate Boost Solar Engine">The Gate Boost Solar Engine</a></li>
<li><a href="/wiki/index.php?title=Miller_Solar_Engine" title="Miller Solar Engine">Miller Solar Engine</a></li>
<li><a href="/wiki/index.php?title=MicroPower_Solar_Engine" title="MicroPower Solar Engine">MicroPower Solar Engine</a></li>
<li><a href="/wiki/index.php?title=Mazibug_Solar_Engine" title="Mazibug Solar Engine">Mazibug Solar Engine</a></li>
<li><a href="/wiki/index.php?title=Chloroplast_Solar_Engine" title="Chloroplast Solar Engine">Chloroplast Solar Engine</a></li>
<li><a href="/wiki/index.php?title=1381-based_Solar_Engines" title="1381-based Solar Engines">1381-based Solar Engines</a></li>
</ul>
<p><br />
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Solar_Engines&amp;action=edit&amp;section=3" title="Edit section: Type 2 - Time Trigger">edit</a>]</div><a name="Type_2_-_Time_Trigger"></a><h2>Type 2 - Time Trigger</h2>
<p>These aren't terribly efficient, but are handy for 'bots that need activity at specific times.
The original Type 2 SE was based on the "Happy Birthday Singer" (HBS) chip that was pulled from greeting cards. These particular models that were modifiable are no longer available. If only for historical purposes, I've hosted an old writeup of this design here.
</p><p>You could also build a Type 2 SE based on a <a href="/wiki/index.php?title=555&amp;action=edit" class="new" title="555">555</a> chip, but a <a href="/wiki/index.php?title=555&amp;action=edit" class="new" title="555">555</a>-based timer circuit draws over 10X the power of the <a href="/wiki/index.php?title=HBS" title="HBS">HBS</a> (3-6uA for the <a href="/wiki/index.php?title=HBS" title="HBS">HBS</a>, 30-65uA for the <a href="/wiki/index.php?title=555&amp;action=edit" class="new" title="555">555</a>). 
</p>
<ul>
<li><a href="/wiki/index.php?title=Time_triggered_Solar_Engine" title="Time triggered Solar Engine">Time triggered Solar Engine</a></li>
<li><a href="/wiki/index.php?title=555-based_Solar_Engine" title="555-based Solar Engine">555-based Solar Engine</a></li>
<li><a href="/wiki/index.php?title=Happy_Birthday_Singer_Solar_Engine" title="Happy Birthday Singer Solar Engine">Happy Birthday Singer Solar Engine</a></li>
</ul>
<p><br />
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Solar_Engines&amp;action=edit&amp;section=4" title="Edit section: Type 3 - charge curve differentiated">edit</a>]</div><a name="Type_3_-_charge_curve_differentiated"></a><h2>Type 3 - charge curve differentiated</h2>
<p>Type 3 solar engine designs are charge curve differentiated (i.e., they trigger when the charge rate of the storage capacitor slows down). While theoretically the most efficient, no designs of this type existed until a number were created in just the past few months. This type of solar engine is based on the idea that the solar engine should trigger as soon as the charge-curve slope falls below a certain value (so the "differentiating" is required). If things are done correctly, the resulting trigger point corresponds to the point at which the capacitor "tops off" because the solarcell has done nearly all the charging it can. In bright light that may mean near 3.5V, or 1.2V in dim light. In any case, it should be (at least in theory) the optimum in triggering. These are theoretically the most efficient, though type 3 designs are still in their infancy.
</p>
<ul>
<li><a href="/wiki/index.php?title=EZ_Solar_Engine" title="EZ Solar Engine">EZ Solar Engine</a></li>
<li><a href="/wiki/index.php?title=Tritium_Solar_Engine" title="Tritium Solar Engine">Tritium Solar Engine</a></li>
<li><a href="/wiki/index.php?title=T3SE" title="T3SE">T3SE</a></li>
</ul>
<p><br />
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Solar_Engines&amp;action=edit&amp;section=5" title="Edit section: Nocturnal">edit</a>]</div><a name="Nocturnal"></a><h2>Nocturnal</h2>
<p>These solar engines charge up when it's light, and discharge (i.e., power a load) when it's dark.
Nocturnal solar engine designs are built for just one thing -- to provide power to a nighttime load. This means that unlike other SE designs, they charge continuously when there's light, then only release their power when it's dark -- essential behavior for BEAMbots that you only want to be active at night -- "<a href="/wiki/index.php?title=Crickets&amp;action=edit" class="new" title="Crickets">crickets</a>", <a href="/wiki/index.php?title=Night-lights&amp;action=edit" class="new" title="Night-lights">night-lights</a>, "<a href="/wiki/index.php?title=Pummers" title="Pummers">pummers</a>", and other such <a href="/wiki/index.php?title=Ornaments" title="Ornaments">ornaments</a>.
</p>
<ul>
<li><a href="/wiki/index.php?title=Smart_Cap" title="Smart Cap">Smart Cap</a></li>
<li><a href="/wiki/index.php?title=SIMD1" title="SIMD1">SIMD1</a></li>
<li><a href="/wiki/index.php?title=D1" title="D1">D1</a></li>
</ul>

<!-- Saved in parser cache with key db173522435:pcache:idhash:1620-0!1!0!0!!en!2 and timestamp 20080802210129 -->
<div class="printfooter">
Retrieved from "<a href="http://www.beam-wiki.org/wiki/index.php?title=Solar_Engines">http://www.beam-wiki.org/wiki/index.php?title=Solar_Engines</a>"</div>
			<div id="catlinks"><p class='catlinks'><a href="/wiki/index.php?title=Special:Categories&amp;article=Solar_Engines" title="Special:Categories">Category</a>: <span dir='ltr'><a href="/wiki/index.php?title=Category:BEAM_Assemblies" title="Category:BEAM Assemblies">BEAM Assemblies</a></span></p></div>			<!-- end content -->
			<div class="visualClear"></div>
		</div>
	</div>
		</div>
		<div id="column-one">
	<div id="p-cactions" class="portlet">
		<h5>Views</h5>
		<ul>
				 <li id="ca-nstab-main" class="selected"><a href="/wiki/index.php?title=Solar_Engines">Article</a></li>
				 <li id="ca-talk" class="new"><a href="/wiki/index.php?title=Talk:Solar_Engines&amp;action=edit">Discussion</a></li>
				 <li id="ca-edit"><a href="/wiki/index.php?title=Solar_Engines&amp;action=edit">Edit</a></li>
				 <li id="ca-history"><a href="/wiki/index.php?title=Solar_Engines&amp;action=history">History</a></li>
		</ul>
	</div>
	<div class="portlet" id="p-personal">
		<h5>Personal tools</h5>
		<div class="pBody">
			<ul>
				<li id="pt-anonuserpage"><a href="/wiki/index.php?title=User:209.234.171.44" class="new">209.234.171.44</a></li>
				<li id="pt-anontalk"><a href="/wiki/index.php?title=User_talk:209.234.171.44" class="new">Talk for this IP</a></li>
				<li id="pt-anonlogin"><a href="/wiki/index.php?title=Special:Userlogin&amp;returnto=Solar_Engines">Log in / create account</a></li>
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
				<li id="t-whatlinkshere"><a href="/wiki/index.php?title=Special:Whatlinkshere/Solar_Engines">What links here</a></li>
				<li id="t-recentchangeslinked"><a href="/wiki/index.php?title=Special:Recentchangeslinked/Solar_Engines">Related changes</a></li>
<li id="t-upload"><a href="/wiki/index.php?title=Special:Upload">Upload file</a></li>
<li id="t-specialpages"><a href="/wiki/index.php?title=Special:Specialpages">Special pages</a></li>
				<li id="t-print"><a href="/wiki/index.php?title=Solar_Engines&amp;printable=yes">Printable version</a></li>				<li id="t-permalink"><a href="/wiki/index.php?title=Solar_Engines&amp;oldid=3243">Permanent link</a></li>			</ul>
		</div>
	</div>
		</div><!-- end of the left (by default at least) column -->
			<div class="visualClear"></div>
			<div id="footer">
				<div id="f-poweredbyico"><a href="http://www.mediawiki.org/"><img src="/wiki/skins/common/images/poweredby_mediawiki_88x31.png" alt="MediaWiki" /></a></div>
			<ul id="f-list">
				<li id="lastmod"> This page was last modified 21:08, 6 June 2008.</li>
				<li id="viewcount">This page has been accessed 7,829 times.</li>
				<li id="privacy"><a href="/wiki/index.php?title=BEAM_Wiki:Privacy_policy" title="BEAM Wiki:Privacy policy">Privacy policy</a></li>
				<li id="about"><a href="/wiki/index.php?title=BEAM_Wiki:About" title="BEAM Wiki:About">About BEAM Wiki</a></li>
				<li id="disclaimer"><a href="/wiki/index.php?title=BEAM_Wiki:General_disclaimer" title="BEAM Wiki:General disclaimer">Disclaimers</a></li>
			</ul>
		</div>
	<script type="text/javascript"> if (window.runOnloadHook) runOnloadHook();</script>
</div>
<!-- Served by infong290 in 0.53 secs. --><script src="http://www.google-analytics.com/urchin.js" type="text/javascript">
</script>
<script type="text/javascript">
_uacct = "UA-656022-1";
urchinTracker();
</script>
</body></html>
