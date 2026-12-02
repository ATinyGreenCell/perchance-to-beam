<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en" dir="ltr">
	<head>
		<META name="verify-v1" content="hb3qFTgMBhbWUdsS7+xuUvRky30IE26ia+DM736J7ss=" /> 
		<script defer id="snap_preview_anywhere" type="text/javascript" src="http://spa.snap.com/snap_preview_anywhere.js?ap=1&amp;key=cef425b1580b169d707cf6c6c5d5bdd7&amp;sb=0&amp;domain=www.beam-wiki.org"></script>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="keywords" content="Nv Neurons,Nv neurons,74HC04,74HC14,74HC240,Capacitor,Diodes,Inverter,Nu neuron,Nv neuron,Resistor" />
<link rel="shortcut icon" href="/favicon.ico" />
<link title="Creative Commons" type="application/rdf+xml" href="/wiki/index.php?title=Nv_Neurons&amp;action=creativecommons" rel="meta" />
<link rel="copyright" href="http://creativecommons.org/licenses/by-nc-sa/2.5/" />
		<title>Nv Neurons - BEAM Wiki</title>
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
				<h1 class="firstHeading">Nv Neurons</h1>
		<div id="bodyContent">
			<h3 id="siteSub">From BEAM Wiki</h3>
			<div id="contentSub">(Redirected from <a href="/wiki/index.php?title=Nv_neurons&amp;redirect=no" title="Nv neurons">Nv neurons</a>)</div>
									<div id="jump-to-nav">Jump to: <a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div>			<!-- start content -->
			<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Nv_Neurons&amp;action=edit&amp;section=1" title="Edit section: Nv vs. Nu Neurons">edit</a>]</div><a name="Nv_vs._Nu_Neurons"></a><h2>Nv vs. Nu Neurons</h2>
<p>The basic <a href="/wiki/index.php?title=Nv_neuron" title="Nv neuron">Nv neuron</a> responds to a rising input by switching its normally high output to a low one for a varying amount of time. Given an input that goes from high to low to high again, on the low-to-high transition, the output will go from high to low. After a delay (determined by the <a href="/wiki/index.php?title=Resistor" title="Resistor">resistor</a> and <a href="/wiki/index.php?title=Capacitor" title="Capacitor">capacitor</a> values), the output will switch back to high. This allows you to chain <a href="/wiki/index.php?title=Nv_neurons" title="Nv neurons">Nv neurons</a> together and have a signal travel slowly along the chain.
</p><p>The basic <a href="/wiki/index.php?title=Nu_neuron" title="Nu neuron">Nu neuron</a> responds to a prolonged change in input. If a high signal is applied to the input, after a delay, the output will switch from high to low and will remain low as long as the input stays high.
</p><p>In its simplest version, an Nv neuron is formed from just a <a href="/wiki/index.php?title=Capacitor" title="Capacitor">capacitor</a>, <a href="/wiki/index.php?title=Resistor" title="Resistor">resistor</a>, and <a href="/wiki/index.php?title=Inverter" title="Inverter">inverter</a>; the most common form is shown below (although a number of variants have been built):
</p><p><a href="/wiki/index.php?title=Image:Nv_Schematic.gif" class="image" title="A basic Nv neuron"><img src="/wiki/images/a/a1/Nv_Schematic.gif" alt="A basic Nv neuron" width="188" height="79" longdesc="/wiki/index.php?title=Image:Nv_Schematic.gif" /></a>
</p><p>This forms a "differentiating element" in a circuit (since the input is coupled via a <a href="/wiki/index.php?title=Capacitor" title="Capacitor">capacitor</a>, it responds to changes in input voltage, rather than the input voltage per se), and it consists of just 3 elements -- a <a href="/wiki/index.php?title=Capacitor" title="Capacitor">capacitor</a>, a <a href="/wiki/index.php?title=Resistor" title="Resistor">resistor</a>, and an <a href="/wiki/index.php?title=Inverter" title="Inverter">inverter</a>.
</p><p>With Vcc = 5 Volts, let's say the input switches from 0 Volts to +5 Volts. A positive rising voltage transition is applied to the Nv capacitor input. The voltage on the other side of the Nv capacitor and across the resistor at the Nv inverter input will rise instantaneously to +5 V. With the Nv inverter input at +5V, the Nv inverter output drops to 0 volts in a matter of a few nanoseconds. If the capacitor input remains high, the voltage on the inverter input will immediately start to decay exponentially towards 0 volts as the capacitor discharges. During this time the voltage across the capacitor increases while the voltage across the resistor drops. At some point, the voltage at the Nv inverter input will cross the switching threshold, the Nv "times out" and Nv inverter output switches back to +5V thereby generating a positive voltage transition.
</p><p>We assume that the slowly changing waveform at the Nv input produces a single output transition when it crosses the Nv switching threshold. This is accomplished by using a <a href="/wiki/index.php?title=74HC14" title="74HC14">74HC14</a> or similar CMOS <a href="/wiki/index.php?title=Schmitt_trigger" title="Schmitt trigger">Schmitt trigger</a>. When <a href="/wiki/index.php?title=74HC04" title="74HC04">74HC04</a> or <a href="/wiki/index.php?title=74HC240" title="74HC240">74HC240s</a> are used for Nv inverters some nasty oscillations occur during switching which makes these inverters unsuitable for most <a href="/wiki/index.php?title=Nv_networks&amp;action=edit" class="new" title="Nv networks">Nv networks</a> greater than 2 Nv in series.
</p><p>While the output voltage of an Nv neuron will fluctuate with time (and as a function of its input voltage), the two states we are most concerned with are (1) when the output voltage is "high" (at or near the circuit's supply voltage, Vcc), and (2) when the output voltage is "low" (at or near the circuit's ground). For reasons lost in the mists of time, Nv neurons (and the circuits built from them) are described in terms of negative logic, and so Nv neurons are deemed to be active when their output voltage is "low."
</p><p>If you're experienced with electronics, you'll notice something odd about the above circuit -- namely, that it shouldn't work! In theory this circuit shouldn't work without an extra pair of <a href="/wiki/index.php?title=Diodes" title="Diodes">diodes</a> connected to the inverter input. However, all modern <a href="/wiki/index.php?title=CMOS_IC_families&amp;action=edit" class="new" title="CMOS IC families">CMOS IC families</a> (C, HC, AC, etc) have those diodes built in for static protection; by using CMOS chips for our creations, we'll be covered.
</p><p>The <a href="/wiki/index.php?title=CMOS_protective_input_diodes&amp;action=edit" class="new" title="CMOS protective input diodes">CMOS protective input diodes</a> play an important role in resetting the charge on the Nv input capacitor to 0 volts prior to the next positive transition. This occurs when an Nv input drops to 0 volts. This negative voltage transition is capacitively coupled to the inverter input where the protective input diode clamps the input voltage to -0.6 V. This means the charge across the capacitor is nearly 0 volts and ensures a repeatable Nv time out period when the input is driven positive.
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Nv_Neurons&amp;action=edit&amp;section=2" title="Edit section: Variants">edit</a>]</div><a name="Variants"></a><h2>Variants</h2>
<p>Although the basic diagram shows one input through one resistor (the simplest form), the Nu neuron is potentially a very complex device. You can create an Nu with multiple inputs by giving each input its own resistor, often with different values. You can also put a diode in series with each resistor to determine under what conditions the input will have an effect (to create separate "on" delays and "off" delays, so the cap will charge much more rapidly then it discharges, or vice versa). And you can have inhibitory inputs that tend to cancel the effects of the other inputs. Thus, whether an Nu fires or not depends on the combined effects of its inputs. In fact, you will sometimes have a tough time actually identifying a complex Nu neuron in a circuit.
</p><p>Another major "flavor" of the Nu neuron involves connecting the capacitor to Vcc instead of ground. In this case, input and output conditions are the reverse of what is described above (i.e., "off" is low, a low input causes the neuron to fire).
</p><p><a href="/wiki/index.php?title=Tilden%27s_patent" title="Tilden's patent">Tilden's patent</a> itself identifies three variants of the Nu:
</p><p><a href="/wiki/index.php?title=Image:Patent_nu1.gif" class="image" title="Image:patent_nu1.gif"><img src="/wiki/images/a/a6/Patent_nu1.gif" alt="Image:patent_nu1.gif" width="427" height="147" longdesc="/wiki/index.php?title=Image:Patent_nu1.gif" /></a>
</p><p><a href="/wiki/index.php?title=Image:Patent_nu2.gif" class="image" title="Image:patent_nu2.gif"><img src="/wiki/images/1/19/Patent_nu2.gif" alt="Image:patent_nu2.gif" width="416" height="144" longdesc="/wiki/index.php?title=Image:Patent_nu2.gif" /></a>
</p><p><a href="/wiki/index.php?title=Image:Patent_nu3.gif" class="image" title="Image:patent_nu3.gif"><img src="/wiki/images/d/d6/Patent_nu3.gif" alt="Image:patent_nu3.gif" width="430" height="142" longdesc="/wiki/index.php?title=Image:Patent_nu3.gif" /></a>
</p>
<!-- Saved in parser cache with key db173522435:pcache:idhash:1399-0!1!0!0!!en!2 and timestamp 20071028132746 -->
<div class="printfooter">
Retrieved from "<a href="http://www.beam-wiki.org/wiki/index.php?title=Nv_Neurons">http://www.beam-wiki.org/wiki/index.php?title=Nv_Neurons</a>"</div>
			<div id="catlinks"><p class='catlinks'><a href="/wiki/index.php?title=Special:Categories&amp;article=Nv_Neurons" title="Special:Categories">Category</a>: <span dir='ltr'><a href="/wiki/index.php?title=Category:BEAM_Nervous_Networks" title="Category:BEAM Nervous Networks">BEAM Nervous Networks</a></span></p></div>			<!-- end content -->
			<div class="visualClear"></div>
		</div>
	</div>
		</div>
		<div id="column-one">
	<div id="p-cactions" class="portlet">
		<h5>Views</h5>
		<ul>
				 <li id="ca-nstab-main" class="selected"><a href="/wiki/index.php?title=Nv_Neurons">Article</a></li>
				 <li id="ca-talk" class="new"><a href="/wiki/index.php?title=Talk:Nv_Neurons&amp;action=edit">Discussion</a></li>
				 <li id="ca-edit"><a href="/wiki/index.php?title=Nv_Neurons&amp;action=edit">Edit</a></li>
				 <li id="ca-history"><a href="/wiki/index.php?title=Nv_Neurons&amp;action=history">History</a></li>
		</ul>
	</div>
	<div class="portlet" id="p-personal">
		<h5>Personal tools</h5>
		<div class="pBody">
			<ul>
				<li id="pt-login"><a href="/wiki/index.php?title=Special:Userlogin&amp;returnto=Nv_Neurons">Log in / create account</a></li>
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
				<li id="t-whatlinkshere"><a href="/wiki/index.php?title=Special:Whatlinkshere/Nv_Neurons">What links here</a></li>
				<li id="t-recentchangeslinked"><a href="/wiki/index.php?title=Special:Recentchangeslinked/Nv_Neurons">Related changes</a></li>
<li id="t-upload"><a href="/wiki/index.php?title=Special:Upload">Upload file</a></li>
<li id="t-specialpages"><a href="/wiki/index.php?title=Special:Specialpages">Special pages</a></li>
				<li id="t-print"><a href="/wiki/index.php?title=Nv_Neurons&amp;printable=yes">Printable version</a></li>				<li id="t-permalink"><a href="/wiki/index.php?title=Nv_Neurons&amp;oldid=2542">Permanent link</a></li>			</ul>
		</div>
	</div>
		</div><!-- end of the left (by default at least) column -->
			<div class="visualClear"></div>
			<div id="footer">
				<div id="f-poweredbyico"><a href="http://www.mediawiki.org/"><img src="/wiki/skins/common/images/poweredby_mediawiki_88x31.png" alt="MediaWiki" /></a></div>
				<div id="f-copyrightico"><a href="http://creativecommons.org/licenses/by-nc-sa/2.5/"><img src="http://creativecommons.org/images/public/somerights20.png" alt='Attribution-NonCommercial-ShareAlike 2.5 (if not otherwise stated)' /></a></div>
			<ul id="f-list">
				<li id="lastmod"> This page was last modified 15:36, 31 December 2006.</li>
				<li id="viewcount">This page has been accessed 1,622 times.</li>
				<li id="copyright">Content is available under <a href="http://creativecommons.org/licenses/by-nc-sa/2.5/" class='external ' title="http://creativecommons.org/licenses/by-nc-sa/2.5/" rel="nofollow">Attribution-NonCommercial-ShareAlike 2.5 (if not otherwise stated)</a>.</li>
				<li id="privacy"><a href="/wiki/index.php?title=BEAM_Wiki:Privacy_policy" title="BEAM Wiki:Privacy policy">Privacy policy</a></li>
				<li id="about"><a href="/wiki/index.php?title=BEAM_Wiki:About" title="BEAM Wiki:About">About BEAM Wiki</a></li>
				<li id="disclaimer"><a href="/wiki/index.php?title=BEAM_Wiki:General_disclaimer" title="BEAM Wiki:General disclaimer">Disclaimers</a></li>
			</ul>
		</div>
	<script type="text/javascript"> if (window.runOnloadHook) runOnloadHook();</script>
</div>
<!-- Served by infong290 in 1.21 secs. -->
<script src="http://www.google-analytics.com/urchin.js" type="text/javascript">
</script>
<script type="text/javascript">
_uacct = "UA-656022-1";
urchinTracker();
</script>

</body></html>
