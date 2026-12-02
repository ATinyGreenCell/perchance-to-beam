<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en" dir="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="keywords" content="Neuron,74AC240,74HC14,Active,BEAM,Bias point,CPG,Capacitor,Central Pattern Generator,Diode,Hypersaturation, wavefront processors" />
<link rel="shortcut icon" href="/favicon.ico" />
		<title>Neuron - BEAM Wiki</title>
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
				<h1 class="firstHeading">Neuron</h1>
		<div id="bodyContent">
			<h3 id="siteSub">From BEAM Wiki</h3>
			<div id="contentSub">(Redirected from <a href="/wiki/index.php?title=Neurons&amp;redirect=no" title="Neurons">Neurons</a>)</div>
									<div id="jump-to-nav">Jump to: <a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div>			<!-- start content -->
			<p><br />
</p>
<table id="toc" class="toc" summary="Contents"><tr><td><div id="toctitle"><h2>Contents</h2></div>
<ul>
<li class='toclevel-1'><a href="#What_is_a_BEAM_Neuron"><span class="tocnumber">1</span> <span class="toctext">What is a BEAM Neuron</span></a></li>
<li class='toclevel-1'><a href="#Calculating_the_Time"><span class="tocnumber">2</span> <span class="toctext">Calculating the Time</span></a></li>
<li class='toclevel-1'><a href="#Excitement_vs._Inhibition"><span class="tocnumber">3</span> <span class="toctext">Excitement vs. Inhibition</span></a></li>
<li class='toclevel-1'><a href="#References"><span class="tocnumber">4</span> <span class="toctext">References</span></a></li>
</ul>
</td></tr></table><script type="text/javascript"> if (window.showTocToggle) { var tocShowText = "show"; var tocHideText = "hide"; showTocToggle(); } </script>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Neuron&amp;action=edit&amp;section=1" title="Edit section: What is a BEAM Neuron">edit</a>]</div><a name="What_is_a_BEAM_Neuron"></a><h2> <b>What is a BEAM Neuron</b> </h2>
<p><b><a href="/wiki/index.php?title=BEAM" title="BEAM">BEAM</a> neurons</b> are the basic building blocks of what <b><a href="/wiki/index.php?title=Mark_W_Tilden" title="Mark W Tilden">Mark W Tilden</a></b>(the founder of <b><a href="/wiki/index.php?title=BEAM" title="BEAM">BEAM</a> <a href="/wiki/index.php?title=Robotics" title="Robotics">robotics</a></b>) called <b><a href="/wiki/index.php?title=Nervous_Network" title="Nervous Network">Nervous Networks</a></b>. They are very simple circuits that are used to mimic (in part) some of the simpler functions of <b><a href="/wiki/index.php?title=Biological&amp;action=edit" class="new" title="Biological">biological</a> neurons</b> and <b>neural systems</b>. The most common type of <b><a href="/wiki/index.php?title=Nervous_Network" title="Nervous Network">Nervous Networks</a></b> made with <b><a href="/wiki/index.php?title=BEAM" title="BEAM">BEAM</a> neurons</b> are <b><a href="/wiki/index.php?title=Central_Pattern_Generator" title="Central Pattern Generator">Central Pattern Generators</a></b> (<b><a href="/wiki/index.php?title=CPG" title="CPG">CPGs</a></b>). 
</p><p>Although <b><a href="/wiki/index.php?title=Biological&amp;action=edit" class="new" title="Biological">biological</a> neurons</b> and neural networks are far more complex and capable than <b><a href="/wiki/index.php?title=BEAM" title="BEAM">BEAM</a> neurons</b> and <b><a href="/wiki/index.php?title=Nervous_Networks" title="Nervous Networks">Nervous Networks</a></b>, these simple circuits have been used to create some very interesting and often quite capable <b><a href="/wiki/index.php?title=Robots" title="Robots">robots</a></b>.
</p><p><br />
There are two basic types of <b><a href="/wiki/index.php?title=BEAM" title="BEAM">BEAM</a> neurons</b>:
</p><p>- <b><a href="/wiki/index.php?title=Nervous_Neuron" title="Nervous Neuron">Nervous Neurons</a></b> (<b><a href="/wiki/index.php?title=Nv" title="Nv">Nvs</a></b>) respond immediately to an input, and produces an output pulse of up to a predetermined width. 
</p><p>- <b><a href="/wiki/index.php?title=Neural_Neuron" title="Neural Neuron">Neural Neurons</a></b> (<b><a href="/wiki/index.php?title=Nu" title="Nu">Nus</a></b>), respond to an input only after a predetermined delay, after which its output becomes active for at least as long as the input signal remains present.  
</p><p>Note that the essential difference between the two neurons is that the <b><a href="/wiki/index.php?title=Nv" title="Nv">Nv</a></b> responds immediately but only for a limited period of time, and the <b><a href="/wiki/index.php?title=Nu" title="Nu">Nu</a></b> waits for a period of time and holds its output active until the input is removed.
</p><p>Both <b><a href="/wiki/index.php?title=Nervous_Neuron" title="Nervous Neuron">Nervous Neurons</a></b> and <b><a href="/wiki/index.php?title=Neural_Neuron" title="Neural Neuron">Neural Neurons</a></b> come in two forms. With the <b>positive</b> (<b><a href="/wiki/index.php?title=Nv" title="Nv">Nv</a>+</b> or <b><a href="/wiki/index.php?title=Nu" title="Nu">Nu</a>+</b>) form, an <b><a href="/wiki/index.php?title=Active_Process&amp;action=edit" class="new" title="Active Process">Active Process</a></b> begins when the input is pulled low, and results in <b>Rising</b> or <b>High Going</b> output  . The active process of the more common <b>negative</b> (<b><a href="/wiki/index.php?title=Nv" title="Nv">Nv</a>-</b> or <b><a href="/wiki/index.php?title=Nu" title="Nu">Nu</a>-</b>) form begins when the input is pulled high and results in a <b>Falling</b> or<b>Low Going</b> output.
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Neuron&amp;action=edit&amp;section=2" title="Edit section: Calculating the Time">edit</a>]</div><a name="Calculating_the_Time"></a><h2> <b>Calculating the Time</b> </h2>
<p>The pulse width of the <b><a href="/wiki/index.php?title=Nv" title="Nv">Nv</a></b> and the delay period of the <b><a href="/wiki/index.php?title=Nu" title="Nu">Nu</a></b> (also called the <b><a href="/wiki/index.php?title=Time_Constant" title="Time Constant">Time Constant</a></b> or <b><a href="/wiki/index.php?title=TC" title="TC">TC</a></b>) are determined by the values used for the <b><a href="/wiki/index.php?title=Capacitor" title="Capacitor">capacitor</a></b> and the <b><a href="/wiki/index.php?title=Resistor" title="Resistor">resistor</a></b>, and by the <b><a href="/wiki/index.php?title=Threshold&amp;action=edit" class="new" title="Threshold">threshold</a></b> of <b><a href="/wiki/index.php?title=Inverter" title="Inverter">inverter</a></b> being used to make the <b>neuron</b>. The component values needed to produce a specific <b><a href="/wiki/index.php?title=Time_Constant" title="Time Constant">Time Constant</a></b> can be calculated using the formula<b>:</b>
</p><p><b>t = R x C x ln(Vi/Vf)</b>
</p><p>in which<b>:</b>
</p><p><b>t</b> is time in seconds,
</p><p><b>R</b> = <b><a href="/wiki/index.php?title=Resistance&amp;action=edit" class="new" title="Resistance">Resistance</a></b> in Ohms,
</p><p><b>C</b> = <b><a href="/wiki/index.php?title=Capacitance&amp;action=edit" class="new" title="Capacitance">capacitance</a></b> in Farads,
</p><p><b>Vi</b> = initial voltage,
</p><p><b>Vf</b> = final voltage,
</p><p><b>ln</b> is the symbol for the natural logarithm function.
</p><p><br />
The trigger <b><a href="/wiki/index.php?title=Threshold&amp;action=edit" class="new" title="Threshold">threshold</a></b> of a typically <b><a href="/wiki/index.php?title=74AC240" title="74AC240">74AC240</a></b>, is <b>1/2 <a href="/wiki/index.php?title=Vcc&amp;action=edit" class="new" title="Vcc">Vcc</a></b>. Therefore<b>:</b>
</p><p><b>Vi = <a href="/wiki/index.php?title=Vcc&amp;action=edit" class="new" title="Vcc">Vcc</a></b>, <b>Vf = <a href="/wiki/index.php?title=Vcc&amp;action=edit" class="new" title="Vcc">Vcc</a>/2</b> 
</p><p>The formula thus becomes<b>:</b>
</p><p><b>t = R x C x ln(2)</b>
</p><p>or
</p><p><b>0.69 x R x C</b>
</p><p><br />
The <b><a href="/wiki/index.php?title=74HC14" title="74HC14">74HC14</a></b> has a <b>Low Going</b> <b><a href="/wiki/index.php?title=Threshold&amp;action=edit" class="new" title="Threshold">threshold</a></b> (which is what matters on a grounded <b><a href="/wiki/index.php?title=Nv" title="Nv">Nv</a></b>) that is typically <b>1/3 <a href="/wiki/index.php?title=Vcc&amp;action=edit" class="new" title="Vcc">Vcc</a></b>. So <b>Vi = <a href="/wiki/index.php?title=Vcc&amp;action=edit" class="new" title="Vcc">Vcc</a></b>, <b>Vf = <a href="/wiki/index.php?title=Vcc&amp;action=edit" class="new" title="Vcc">Vcc</a>/3</b>  making the formula<b>:</b> 
</p><p><b>t = R x C x ln(3)</b>
</p><p>or
</p><p><b>1.08 x R x C</b>
</p><p><br />
Remember that <b>Mega</b> cancels <b>micro</b>, so for a rough approximation use<b>:</b>
<b>t</b> (in seconds) <b>= R</b> (in megohms) <b>x C</b> (in microfarads)
</p><p>If the <b><a href="/wiki/index.php?title=Inverter" title="Inverter">inverter</a></b> used is a <b><a href="/wiki/index.php?title=74AC240" title="74AC240">74AC240</a></b>, then reduce the result of the above by <b>30%</b>. 
</p><p>If the <b><a href="/wiki/index.php?title=Inverter" title="Inverter">inverter</a></b> is a <b><a href="/wiki/index.php?title=74HC14" title="74HC14">74HC14</a></b>, then increase the time by <b>10%</b>.
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Neuron&amp;action=edit&amp;section=3" title="Edit section: Excitement vs. Inhibition">edit</a>]</div><a name="Excitement_vs._Inhibition"></a><h2> <b>Excitement vs. Inhibition</b> </h2>
<p>Besides <b><a href="/wiki/index.php?title=CPG" title="CPG">CPGs</a></b>, individual <b><a href="/wiki/index.php?title=BEAM" title="BEAM">BEAM</a> neurons</b> can be used to interface various kinds of <b><a href="/wiki/index.php?title=Sensors" title="Sensors">sensors</a></b> to a <b><a href="/wiki/index.php?title=Nervous_Network" title="Nervous Network">Nervous Network</a></b> so that they can influence that <b><a href="/wiki/index.php?title=Network" title="Network">Network</a></b>. In this application, the <b>neuron</b> can be used to either <b><a href="/wiki/index.php?title=Inhibit&amp;action=edit" class="new" title="Inhibit">Inhibit</a></b> or to <b><a href="/wiki/index.php?title=Excite&amp;action=edit" class="new" title="Excite">Excite</a></b> an individual <b>neuron</b> within the a <b><a href="/wiki/index.php?title=Nervous_Network" title="Nervous Network">Nervous Network</a></b>, or the entire <b><a href="/wiki/index.php?title=Network" title="Network">Network</a></b> as a whole.
</p><p>When the output of a <b>neuron</b> is connected (generally through a <b><a href="/wiki/index.php?title=Resistor" title="Resistor">resistor</a></b> and/or <b> <a href="/wiki/index.php?title=Diode" title="Diode">diode</a></b>) to the <b>bias point</b> of a like signed (<b>+</b> or <b>-</b>) neuron it will (when <b><a href="/wiki/index.php?title=Active" title="Active">active</a></b>) <b><a href="/wiki/index.php?title=Inhibit&amp;action=edit" class="new" title="Inhibit">Inhibit</a></b> that <b>neuron</b>. That is, it will reduce the <b><a href="/wiki/index.php?title=Time_Constant" title="Time Constant">Time Constant</a></b> of that <b>neuron</b>, thus shortening the resulting pulse or delay.
</p><p>On the other hand, if its output is connected to the <b><a href="/wiki/index.php?title=Bias_point" title="Bias point">bias point</a></b> of an opposite signed neuron it will <b><a href="/wiki/index.php?title=Excite&amp;action=edit" class="new" title="Excite">Excite</a></b> that <b>neuron</b>, meaning that it will increase that <b>neuron’s</b> <b><a href="/wiki/index.php?title=Time_Constant" title="Time Constant">Time Constant</a></b> and lengthen the resulting pulse or delay.
</p><p>More detailed information is available by checking out the <b>References</b> below.
</p><p><br />
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Neuron&amp;action=edit&amp;section=4" title="Edit section: References">edit</a>]</div><a name="References"></a><h2> <b>References</b> </h2>
<p><b><a href="/wiki/index.php?title=Nv_Neurons" title="Nv Neurons">Nv Neurons</a></b>
</p><p><b><a href="/wiki/index.php?title=Nu_Neurons" title="Nu Neurons">Nu Neurons</a></b>
</p><p><b>NERVOUS NEURONS - <a href="/wiki/index.php?title=Processes_and_Transitions" title="Processes and Transitions">Processes and Transitions</a></b>
</p><p><b><a href="/wiki/index.php?title=Hypersaturation%2C_wavefront_processors" title="Hypersaturation, wavefront processors">Hypersaturation, wavefront processors</a>, -Nv/+Nv et </b>
</p>
<!-- Saved in parser cache with key db173522435:pcache:idhash:1395-0!1!0!0!!en!2 and timestamp 20080918014734 -->
<div class="printfooter">
Retrieved from "<a href="http://www.beam-wiki.org/wiki/index.php?title=Neuron">http://www.beam-wiki.org/wiki/index.php?title=Neuron</a>"</div>
			<div id="catlinks"><p class='catlinks'><a href="/wiki/index.php?title=Special:Categories&amp;article=Neuron" title="Special:Categories">Category</a>: <span dir='ltr'><a href="/wiki/index.php?title=Category:BEAM_Nervous_Networks" title="Category:BEAM Nervous Networks">BEAM Nervous Networks</a></span></p></div>			<!-- end content -->
			<div class="visualClear"></div>
		</div>
	</div>
		</div>
		<div id="column-one">
	<div id="p-cactions" class="portlet">
		<h5>Views</h5>
		<ul>
				 <li id="ca-nstab-main" class="selected"><a href="/wiki/index.php?title=Neuron">Article</a></li>
				 <li id="ca-talk" class="new"><a href="/wiki/index.php?title=Talk:Neuron&amp;action=edit">Discussion</a></li>
				 <li id="ca-edit"><a href="/wiki/index.php?title=Neuron&amp;action=edit">Edit</a></li>
				 <li id="ca-history"><a href="/wiki/index.php?title=Neuron&amp;action=history">History</a></li>
		</ul>
	</div>
	<div class="portlet" id="p-personal">
		<h5>Personal tools</h5>
		<div class="pBody">
			<ul>
				<li id="pt-login"><a href="/wiki/index.php?title=Special:Userlogin&amp;returnto=Neuron">Log in / create account</a></li>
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
				<li id="t-whatlinkshere"><a href="/wiki/index.php?title=Special:Whatlinkshere/Neuron">What links here</a></li>
				<li id="t-recentchangeslinked"><a href="/wiki/index.php?title=Special:Recentchangeslinked/Neuron">Related changes</a></li>
<li id="t-upload"><a href="/wiki/index.php?title=Special:Upload">Upload file</a></li>
<li id="t-specialpages"><a href="/wiki/index.php?title=Special:Specialpages">Special pages</a></li>
				<li id="t-print"><a href="/wiki/index.php?title=Neuron&amp;printable=yes">Printable version</a></li>				<li id="t-permalink"><a href="/wiki/index.php?title=Neuron&amp;oldid=4272">Permanent link</a></li>			</ul>
		</div>
	</div>
		</div><!-- end of the left (by default at least) column -->
			<div class="visualClear"></div>
			<div id="footer">
				<div id="f-poweredbyico"><a href="http://www.mediawiki.org/"><img src="/wiki/skins/common/images/poweredby_mediawiki_88x31.png" alt="MediaWiki" /></a></div>
			<ul id="f-list">
				<li id="lastmod"> This page was last modified 17:26, 22 August 2008.</li>
				<li id="viewcount">This page has been accessed 1,288 times.</li>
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
