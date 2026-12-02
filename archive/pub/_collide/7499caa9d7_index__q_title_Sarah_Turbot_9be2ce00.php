<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en" dir="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="keywords" content="Sarah Turbot" />
<link rel="shortcut icon" href="/favicon.ico" />
		<title>Sarah Turbot - BEAM Wiki</title>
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
				<h1 class="firstHeading">Sarah Turbot</h1>
		<div id="bodyContent">
			<h3 id="siteSub">From BEAM Wiki</h3>
			<div id="contentSub"></div>
									<div id="jump-to-nav">Jump to: <a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div>			<!-- start content -->
			<div class="thumb tright"><div style="width:202px;"><a href="/wiki/index.php?title=Image:Sarah_iso.jpg" class="internal" title="Image of the Sarah Turbot, built by J Wolfgang Goerhlich"><img src="/wiki/images/thumb/0/0f/Sarah_iso.jpg/200px-Sarah_iso.jpg" alt="Image of the Sarah Turbot, built by J Wolfgang Goerhlich" width="200" height="150" longdesc="/wiki/index.php?title=Image:Sarah_iso.jpg" /></a>  <div class="thumbcaption" ><div class="magnify" style="float:right"><a href="/wiki/index.php?title=Image:Sarah_iso.jpg" class="internal" title="Enlarge"><img src="/wiki/skins/common/images/magnify-clip.png" width="15" height="11" alt="Enlarge" /></a></div>Image of the Sarah Turbot, built by J Wolfgang Goerhlich</div></div></div>
<p><a href="/wiki/index.php?title=Image:Sarah-cs.gif" class="image" title="Image:sarah-cs.gif"><img src="/wiki/images/e/ef/Sarah-cs.gif" alt="Image:sarah-cs.gif" width="415" height="475" longdesc="/wiki/index.php?title=Image:Sarah-cs.gif" /></a>
</p><p>Nv(11,9) and Nv(8,12) form a Bicore, and hold the up/down state. If the robot is up, the tilt sensor signals Nv(8,12). The Nv becomes active. If the robot tips back over within the time-out, then the tilt sensor signals Nv(11,9). If more than three and a half seconds elapses, the Turbot automatically switches. Nv(11,9) sends either a high or low signal to a light-sensitive Bicore.
</p><p>The light-sensitive Bicore is on Nv(2,18) and Nv(17,3). The resistors are CdS cells. The neurons switch from Nv- (negative phototaxis) to Nv+ (positive phototaxis).
</p><p>Nv(2,18) and Nv(17,3) signal (e.g. charge to Vcc) two Nu- neurons, Nu(4,16) and Nu(15,5). These neurons have pull-down resistors on the inputs, and discharge in about 70 milliseconds (100K resistor with 1uF capacitor). That is to say, the Nu- will be active providing that no more than 70 ms elapses between signals from the light Bicore.
</p><p><a href="/wiki/index.php?title=Image:Sarah-bm.gif" class="image" title="Image:sarah-bm.gif"><img src="/wiki/images/3/36/Sarah-bm.gif" alt="Image:sarah-bm.gif" width="297" height="341" longdesc="/wiki/index.php?title=Image:Sarah-bm.gif" /></a>
</p><p>If the light is balanced and bright enough (about room level), the light-sensitive Bicore duty-cycle is about equal. The Bicore is pumping up the Nus faster than they are discharging, both Nus are active. The motors spin forward.
</p><p>If one side is brighter, the duty-cycle changes. If the change is enough, one Nu will not be recharged fast enough. The corresponding motor will spin in reverse. The Turbot will turn.
</p><p>This works the same whether the robot is right-side up or up-side down. This is because the main variable is the duty-cycle, which is effectively inverted when upside-down. Even if it is inverted, however, if it is still roughly 50-50, then the robot will still move forward.
</p><div class="printfooter">
Retrieved from "<a href="http://www.beam-wiki.org/wiki/index.php?title=Sarah_Turbot">http://www.beam-wiki.org/wiki/index.php?title=Sarah_Turbot</a>"</div>
			<div id="catlinks"><p class='catlinks'><a href="/wiki/index.php?title=Special:Categories&amp;article=Sarah_Turbot" title="Special:Categories">Category</a>: <span dir='ltr'><a href="/wiki/index.php?title=Category:Turbots" title="Category:Turbots">Turbots</a></span></p></div>			<!-- end content -->
			<div class="visualClear"></div>
		</div>
	</div>
		</div>
		<div id="column-one">
	<div id="p-cactions" class="portlet">
		<h5>Views</h5>
		<ul>
				 <li id="ca-nstab-main" class="selected"><a href="/wiki/index.php?title=Sarah_Turbot">Article</a></li>
				 <li id="ca-talk" class="new"><a href="/wiki/index.php?title=Talk:Sarah_Turbot&amp;action=edit">Discussion</a></li>
				 <li id="ca-edit"><a href="/wiki/index.php?title=Sarah_Turbot&amp;action=edit">Edit</a></li>
				 <li id="ca-history"><a href="/wiki/index.php?title=Sarah_Turbot&amp;action=history">History</a></li>
		</ul>
	</div>
	<div class="portlet" id="p-personal">
		<h5>Personal tools</h5>
		<div class="pBody">
			<ul>
				<li id="pt-login"><a href="/wiki/index.php?title=Special:Userlogin&amp;returnto=Sarah_Turbot">Log in / create account</a></li>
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
				<li id="t-whatlinkshere"><a href="/wiki/index.php?title=Special:Whatlinkshere/Sarah_Turbot">What links here</a></li>
				<li id="t-recentchangeslinked"><a href="/wiki/index.php?title=Special:Recentchangeslinked/Sarah_Turbot">Related changes</a></li>
<li id="t-upload"><a href="/wiki/index.php?title=Special:Upload">Upload file</a></li>
<li id="t-specialpages"><a href="/wiki/index.php?title=Special:Specialpages">Special pages</a></li>
				<li id="t-print"><a href="/wiki/index.php?title=Sarah_Turbot&amp;printable=yes">Printable version</a></li>				<li id="t-permalink"><a href="/wiki/index.php?title=Sarah_Turbot&amp;oldid=2230">Permanent link</a></li>			</ul>
		</div>
	</div>
		</div><!-- end of the left (by default at least) column -->
			<div class="visualClear"></div>
			<div id="footer">
				<div id="f-poweredbyico"><a href="http://www.mediawiki.org/"><img src="/wiki/skins/common/images/poweredby_mediawiki_88x31.png" alt="MediaWiki" /></a></div>
			<ul id="f-list">
				<li id="lastmod"> This page was last modified 19:50, 27 September 2006.</li>
				<li id="viewcount">This page has been accessed 959 times.</li>
				<li id="privacy"><a href="/wiki/index.php?title=BEAM_Wiki:Privacy_policy" title="BEAM Wiki:Privacy policy">Privacy policy</a></li>
				<li id="about"><a href="/wiki/index.php?title=BEAM_Wiki:About" title="BEAM Wiki:About">About BEAM Wiki</a></li>
				<li id="disclaimer"><a href="/wiki/index.php?title=BEAM_Wiki:General_disclaimer" title="BEAM Wiki:General disclaimer">Disclaimers</a></li>
			</ul>
		</div>
	<script type="text/javascript"> if (window.runOnloadHook) runOnloadHook();</script>
</div>
<!-- Served by infong290 in 1.01 secs. --><script src="http://www.google-analytics.com/urchin.js" type="text/javascript">
</script>
<script type="text/javascript">
_uacct = "UA-656022-1";
urchinTracker();
</script>
</body></html>
