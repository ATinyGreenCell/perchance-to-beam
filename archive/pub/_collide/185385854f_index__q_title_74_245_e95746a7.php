<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en" dir="ltr">
	<head>
		<META name="verify-v1" content="hb3qFTgMBhbWUdsS7+xuUvRky30IE26ia+DM736J7ss=" /> 
		<script defer id="snap_preview_anywhere" type="text/javascript" src="http://spa.snap.com/snap_preview_anywhere.js?ap=1&amp;key=cef425b1580b169d707cf6c6c5d5bdd7&amp;sb=0&amp;domain=www.beam-wiki.org"></script>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="keywords" content="74*245,2-motor walkers,74*245-based Motor Driver,Nv net,Walker" />
<link rel="shortcut icon" href="/favicon.ico" />
<link title="Creative Commons" type="application/rdf+xml" href="/wiki/index.php?title=74%2A245&amp;action=creativecommons" rel="meta" />
<link rel="copyright" href="http://creativecommons.org/licenses/by-nc-sa/2.5/" />
		<title>74*245 - BEAM Wiki</title>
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
				<h1 class="firstHeading">74*245</h1>
		<div id="bodyContent">
			<h3 id="siteSub">From BEAM Wiki</h3>
			<div id="contentSub"></div>
									<div id="jump-to-nav">Jump to: <a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div>			<!-- start content -->
			<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=74%2A245&amp;action=edit&amp;section=1" title="Edit section: 74*245">edit</a>]</div><a name="74.2A245"></a><h2>74*245</h2>
<p>Octal Tri-state Bus Transceiver
</p><p><a href="/wiki/index.php?title=Image:74xx245.gif" class="image" title="Image:74xx245.gif"><img src="/wiki/images/3/30/74xx245.gif" alt="Image:74xx245.gif" width="399" height="109" longdesc="/wiki/index.php?title=Image:74xx245.gif" /></a> <a href="/wiki/index.php?title=Image:74hct245.jpg" class="image" title=""><img src="/wiki/images/thumb/7/70/74hct245.jpg/100px-74hct245.jpg" alt="" width="100" height="79" longdesc="/wiki/index.php?title=Image:74hct245.jpg" /></a>(images courtesy of Solarbotics)
</p><p><br />
The '245 is an octal buffer chip, and so has 8 channels of buffering power available for our misuse. This chip was designed for data transmission uses, but we'll misuse it as a <a href="/wiki/index.php?title=74%2A245-based_Motor_Driver" title="74*245-based Motor Driver">motor driver</a> chip (each buffer essentially amplifies current) to drive motors from <a href="/wiki/index.php?title=Nv_net" title="Nv net">Nv net</a> signals (80 ma per channel). Since the '245 has 8 buffers (i.e., 8 current "amplifiers"), it can drive up to 4 motors in 2 directions each, or you can "buddy up" inputs and outputs to drive fewer motors at higher current.
</p><p>If you need even more current, you can stack '245s, like so: <a href="/wiki/index.php?title=Image:Stacked_245.gif" class="image" title="Image:stacked_245.gif"><img src="/wiki/images/5/5a/Stacked_245.gif" alt="Image:stacked_245.gif" width="42" height="30" longdesc="/wiki/index.php?title=Image:Stacked_245.gif" /></a>
</p><p>If you plan on "pushing" your stacked chips' current outputs close to their limits, you should attempt to get an "air-gap" between the chips (put a thin sliver of cardboard between the chips when you solder them together).
</p><p>For maximum drive current output, you'll want to use the AC / ACT "flavors" of this chip (use ACT only if you have well-regulated 5V power available in your circuit). Note that if you need more than about 200 mA per motor, you'll need to use an H-bridge, or some similar motor driver, in conjunction with (or instead of) this chip. Let's compare output current capabilities:
</p>
<ul><li> 74HC245 -- 35 mA per output; maximum of 75 mA per chip
</li><li> 74AC245 -- 50 mA per output; no maximum per chip
</li></ul>
<p>The *245 is good for <a href="/wiki/index.php?title=2-motor_walkers" title="2-motor walkers">2-motor walkers</a>; if you want to build a <a href="/wiki/index.php?title=Walker" title="Walker">walker</a> with more motors, or one capable of reversing, some folks prefer to use the [[74*2449] instead.
</p><div class="printfooter">
Retrieved from "<a href="http://www.beam-wiki.org/wiki/index.php?title=74%2A245">http://www.beam-wiki.org/wiki/index.php?title=74%2A245</a>"</div>
			<div id="catlinks"><p class='catlinks'><a href="/wiki/index.php?title=Special:Categories&amp;article=74%2A245" title="Special:Categories">Category</a>: <span dir='ltr'><a href="/wiki/index.php?title=Category:Integrated_Circuits" title="Category:Integrated Circuits">Integrated Circuits</a></span></p></div>			<!-- end content -->
			<div class="visualClear"></div>
		</div>
	</div>
		</div>
		<div id="column-one">
	<div id="p-cactions" class="portlet">
		<h5>Views</h5>
		<ul>
				 <li id="ca-nstab-main" class="selected"><a href="/wiki/index.php?title=74%2A245">Article</a></li>
				 <li id="ca-talk" class="new"><a href="/wiki/index.php?title=Talk:74%2A245&amp;action=edit">Discussion</a></li>
				 <li id="ca-edit"><a href="/wiki/index.php?title=74%2A245&amp;action=edit">Edit</a></li>
				 <li id="ca-history"><a href="/wiki/index.php?title=74%2A245&amp;action=history">History</a></li>
		</ul>
	</div>
	<div class="portlet" id="p-personal">
		<h5>Personal tools</h5>
		<div class="pBody">
			<ul>
				<li id="pt-login"><a href="/wiki/index.php?title=Special:Userlogin&amp;returnto=74%2A245">Log in / create account</a></li>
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
				<li id="t-whatlinkshere"><a href="/wiki/index.php?title=Special:Whatlinkshere/74%2A245">What links here</a></li>
				<li id="t-recentchangeslinked"><a href="/wiki/index.php?title=Special:Recentchangeslinked/74%2A245">Related changes</a></li>
<li id="t-upload"><a href="/wiki/index.php?title=Special:Upload">Upload file</a></li>
<li id="t-specialpages"><a href="/wiki/index.php?title=Special:Specialpages">Special pages</a></li>
				<li id="t-print"><a href="/wiki/index.php?title=74%2A245&amp;printable=yes">Printable version</a></li>				<li id="t-permalink"><a href="/wiki/index.php?title=74%2A245&amp;oldid=1566">Permanent link</a></li>			</ul>
		</div>
	</div>
		</div><!-- end of the left (by default at least) column -->
			<div class="visualClear"></div>
			<div id="footer">
				<div id="f-poweredbyico"><a href="http://www.mediawiki.org/"><img src="/wiki/skins/common/images/poweredby_mediawiki_88x31.png" alt="MediaWiki" /></a></div>
				<div id="f-copyrightico"><a href="http://creativecommons.org/licenses/by-nc-sa/2.5/"><img src="http://creativecommons.org/images/public/somerights20.png" alt='Attribution-NonCommercial-ShareAlike 2.5 (if not otherwise stated)' /></a></div>
			<ul id="f-list">
				<li id="lastmod"> This page was last modified 17:35, 19 August 2006.</li>
				<li id="viewcount">This page has been accessed 547 times.</li>
				<li id="copyright">Content is available under <a href="http://creativecommons.org/licenses/by-nc-sa/2.5/" class='external ' title="http://creativecommons.org/licenses/by-nc-sa/2.5/" rel="nofollow">Attribution-NonCommercial-ShareAlike 2.5 (if not otherwise stated)</a>.</li>
				<li id="privacy"><a href="/wiki/index.php?title=BEAM_Wiki:Privacy_policy" title="BEAM Wiki:Privacy policy">Privacy policy</a></li>
				<li id="about"><a href="/wiki/index.php?title=BEAM_Wiki:About" title="BEAM Wiki:About">About BEAM Wiki</a></li>
				<li id="disclaimer"><a href="/wiki/index.php?title=BEAM_Wiki:General_disclaimer" title="BEAM Wiki:General disclaimer">Disclaimers</a></li>
			</ul>
		</div>
	<script type="text/javascript"> if (window.runOnloadHook) runOnloadHook();</script>
</div>
<!-- Served by infong290 in 4.13 secs. -->
<script src="http://www.google-analytics.com/urchin.js" type="text/javascript">
</script>
<script type="text/javascript">
_uacct = "UA-656022-1";
urchinTracker();
</script>

</body></html>
