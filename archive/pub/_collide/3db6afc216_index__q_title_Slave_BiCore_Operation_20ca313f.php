<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en" dir="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="keywords" content="Slave BiCore Operation" />
<link rel="shortcut icon" href="/favicon.ico" />
		<title>Slave BiCore Operation - BEAM Wiki</title>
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
				<h1 class="firstHeading">Slave BiCore Operation</h1>
		<div id="bodyContent">
			<h3 id="siteSub">From BEAM Wiki</h3>
			<div id="contentSub"></div>
									<div id="jump-to-nav">Jump to: <a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div>			<!-- start content -->
			<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Slave_BiCore_Operation&amp;action=edit&amp;section=1" title="Edit section: Slave BiCore Operation">edit</a>]</div><a name="Slave_BiCore_Operation"></a><h2> <b>Slave BiCore Operation</b>  </h2>
<p>By&nbsp;:Wilf Rigter ----- To:beam@&#8230; ----- Date: 17 Apr 1999 
</p><p>Hello to all BiCore fans,.
</p><p>I wrote this description of the operation of a slave BiCore a little while ago but forgot to post it. I know that some readers already know this stuff but I thought you might enjoy reading it and especially the surprise ending in the next post. 
</p><p>The attached GIF of a Master-Slave BiCore shows the relevant waveforms. The description of the master BiCore was previously posted. Because of the symmetry of circuit operation, the waveforms on the bottom side of the circuit would be  identical but "upside/down". 
</p><p>In normal operation the familiar Slave BiCore is a kind of complementary Nu Neuron with feedback.
</p><p>Assume a stable condition where: 
</p><p>The outputs of the master are 1 and 0,
The inputs of the slave are 1 and 0,
The outputs of the slave are 0 and 1.
</p><p>Therefore the voltage across the slave coupling resistors (Vsr) = 0V and the voltage across the slave capacitors (Vsc) = 0V. Now assume the master BiCore has just flipped it's bits. 
</p><p>The master outputs are now  0 and 1,
The slave inputs are still 1 and 0,
The slave outputs are still 1 and 0.
</p><p>Therefore Vsr=Vcc and Vsc=0V and the slave capacitors start to charge / discharge through the "coupling" resistors. So far, no different from two Nu neurons (integrators) delaying a step input by their RC time constant&nbsp;:
</p><p>The slave inputs 1 and 0 charge towards opposite values and when either of the slave inputs reaches the switching threshold at approximately 1/2 Vcc, the corresponding slave output starts to switch from 1 or 0 to 0 or 1. Now feedback occurs, which is quite different from the Nu neuron and more like a Nv neuron:
</p><p>When the first output changes, this change is capacitively coupled into the other slave input and causes that input, already near 1/2 Vcc to cross it's threshold which in turn causes the second output to change, which is capacitively coupled into the first input. The second RC node with the
larger time constant plays no role in the timing of the slave  BiCore and the RC components can be eliminated. This positive feedback results in an rapid voltage change at both slaves input towards the value as the corresponding master outputs.  
</p><p>During this rapid change, each slave
capacitor charge is "dumped" through the slave input protection diodes so that the voltage across the caps and resistors rapidly changes to 0V. At that point the following stable condition exists: 
</p><p>The master outputs are 0 and 1,
The slave inputs are 0 and 1,
The slave outputs are 1 and 0
Vsr = 0V and Vsc = 0V
</p><p>The process repeats when the master BiCore again flips it's bits in the opposite direction.
</p><p>The formula for the delay time of a 74HC/ACxx Slave BiCore is approximately 0.7RC.
</p><p><br />
The time constant of the master BiCore is much trickier to calculate especially when components are closely matched since the switching threshold is close to 0V across the suspended resistor (ie on the flat part of the exponential discharge curve). This is what makes the master BiCore time constant long for a given RC and quite sensitive to preemptive triggering by "feedback" from the load. A rule of thumb used for determining the 74HC/AC04 or 74HC/AC240 type master BiCore time constant is approximately 1.4RC. 
</p><p>Based on the requirement for 90 degree phase delay between Master and Slave BiCores the same RC components can be used in both. The 90 degree phase shift means that the Slave BiCore output changes occur half way in time between the Master BiCore output changes. 
</p><p>enjoy
</p><p>Wilf Rigter
</p><p><br />
<a href="/wiki/index.php?title=Image:MSBICO.gif" class="image" title="Image:MSBICO.gif"><img src="/wiki/images/4/40/MSBICO.gif" alt="Image:MSBICO.gif" width="582" height="376" longdesc="/wiki/index.php?title=Image:MSBICO.gif" /></a>
</p><p><br />
- ---------------------------------------------------------------
</p><p><br />
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Slave_BiCore_Operation&amp;action=edit&amp;section=2" title="Edit section: Master Slave Monocore">edit</a>]</div><a name="Master_Slave_Monocore"></a><h2> <b>Master Slave Monocore</b> </h2>
<p>Master Slave Monocore (was Re: Slave BiCore) ----- By: Wilf Rigter ----- Date: 17 Apr 1999
</p>
<ul><li> Wilf Rigter wrote:
</li><li> I know that some readers already know this stuff but I thought you might 
</li><li> enjoy reading it and especially the surprise ending in the next post.
</li></ul>
<p>And without further delay here it is!
</p><p><a href="/wiki/index.php?title=Image:MS_Monocore.gif" class="image" title="Image:MS Monocore.gif"><img src="/wiki/images/3/3c/MS_Monocore.gif" alt="Image:MS Monocore.gif" width="525" height="342" longdesc="/wiki/index.php?title=Image:MS_Monocore.gif" /></a>
</p>
<!-- Saved in parser cache with key db173522435:pcache:idhash:2657-0!1!0!0!!en!2 and timestamp 20080802194644 -->
<div class="printfooter">
Retrieved from "<a href="http://www.beam-wiki.org/wiki/index.php?title=Slave_BiCore_Operation">http://www.beam-wiki.org/wiki/index.php?title=Slave_BiCore_Operation</a>"</div>
						<!-- end content -->
			<div class="visualClear"></div>
		</div>
	</div>
		</div>
		<div id="column-one">
	<div id="p-cactions" class="portlet">
		<h5>Views</h5>
		<ul>
				 <li id="ca-nstab-main" class="selected"><a href="/wiki/index.php?title=Slave_BiCore_Operation">Article</a></li>
				 <li id="ca-talk" class="new"><a href="/wiki/index.php?title=Talk:Slave_BiCore_Operation&amp;action=edit">Discussion</a></li>
				 <li id="ca-edit"><a href="/wiki/index.php?title=Slave_BiCore_Operation&amp;action=edit">Edit</a></li>
				 <li id="ca-history"><a href="/wiki/index.php?title=Slave_BiCore_Operation&amp;action=history">History</a></li>
		</ul>
	</div>
	<div class="portlet" id="p-personal">
		<h5>Personal tools</h5>
		<div class="pBody">
			<ul>
				<li id="pt-login"><a href="/wiki/index.php?title=Special:Userlogin&amp;returnto=Slave_BiCore_Operation">Log in / create account</a></li>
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
				<li id="t-whatlinkshere"><a href="/wiki/index.php?title=Special:Whatlinkshere/Slave_BiCore_Operation">What links here</a></li>
				<li id="t-recentchangeslinked"><a href="/wiki/index.php?title=Special:Recentchangeslinked/Slave_BiCore_Operation">Related changes</a></li>
<li id="t-upload"><a href="/wiki/index.php?title=Special:Upload">Upload file</a></li>
<li id="t-specialpages"><a href="/wiki/index.php?title=Special:Specialpages">Special pages</a></li>
				<li id="t-print"><a href="/wiki/index.php?title=Slave_BiCore_Operation&amp;printable=yes">Printable version</a></li>				<li id="t-permalink"><a href="/wiki/index.php?title=Slave_BiCore_Operation&amp;oldid=3488">Permanent link</a></li>			</ul>
		</div>
	</div>
		</div><!-- end of the left (by default at least) column -->
			<div class="visualClear"></div>
			<div id="footer">
				<div id="f-poweredbyico"><a href="http://www.mediawiki.org/"><img src="/wiki/skins/common/images/poweredby_mediawiki_88x31.png" alt="MediaWiki" /></a></div>
			<ul id="f-list">
				<li id="lastmod"> This page was last modified 18:23, 1 August 2008.</li>
				<li id="viewcount">This page has been accessed 37 times.</li>
				<li id="privacy"><a href="/wiki/index.php?title=BEAM_Wiki:Privacy_policy" title="BEAM Wiki:Privacy policy">Privacy policy</a></li>
				<li id="about"><a href="/wiki/index.php?title=BEAM_Wiki:About" title="BEAM Wiki:About">About BEAM Wiki</a></li>
				<li id="disclaimer"><a href="/wiki/index.php?title=BEAM_Wiki:General_disclaimer" title="BEAM Wiki:General disclaimer">Disclaimers</a></li>
			</ul>
		</div>
	<script type="text/javascript"> if (window.runOnloadHook) runOnloadHook();</script>
</div>
<!-- Served by infong290 in 0.64 secs. --><script src="http://www.google-analytics.com/urchin.js" type="text/javascript">
</script>
<script type="text/javascript">
_uacct = "UA-656022-1";
urchinTracker();
</script>
</body></html>

<!-- Perchance To BEAM, 2026-12-02: in this copy each email address is shortened to the name before the @. Otherwise it is the page exactly as the Wayback Machine captured it. -->
