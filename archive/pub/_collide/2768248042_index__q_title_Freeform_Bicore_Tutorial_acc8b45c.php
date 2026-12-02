<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en" dir="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="keywords" content="Freeform Bicore Tutorial,74AC240,74HC240,74xx240,Bicore,Bicores,Capacitors,Inverter,Inverters,Neuron,Nv" />
<link rel="shortcut icon" href="/favicon.ico" />
		<title>Freeform Bicore Tutorial - BEAM Wiki</title>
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
				<h1 class="firstHeading">Freeform Bicore Tutorial</h1>
		<div id="bodyContent">
			<h3 id="siteSub">From BEAM Wiki</h3>
			<div id="contentSub"></div>
									<div id="jump-to-nav">Jump to: <a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div>			<!-- start content -->
			<p><br />
</p><p>What would a BEAM robotics website be without a <a href="/wiki/index.php?title=Bicore_tutorial&amp;action=edit" class="new" title="Bicore tutorial">Bicore tutorial</a>? Yes, there are many takes on free forming the <a href="/wiki/index.php?title=Bicore" title="Bicore">Bicore</a>. This tutorial details the method we use. We find it handy, particularly as it leaves plenty of room for attaching wires, resistors, and other parts.
</p>
<table id="toc" class="toc" summary="Contents"><tr><td><div id="toctitle"><h2>Contents</h2></div>
<ul>
<li class='toclevel-1'><a href="#Parts_List"><span class="tocnumber">1</span> <span class="toctext">Parts List</span></a></li>
<li class='toclevel-1'><a href="#Step_1:_Before_we_Begin"><span class="tocnumber">2</span> <span class="toctext">Step 1: Before we Begin</span></a></li>
<li class='toclevel-1'><a href="#Step_2:_Bend_Nv.2817.2C_3.29_Capacitor"><span class="tocnumber">3</span> <span class="toctext">Step 2: Bend Nv(17, 3) Capacitor</span></a></li>
<li class='toclevel-1'><a href="#Step_3:_Snip_the_Chip_and_Cap"><span class="tocnumber">4</span> <span class="toctext">Step 3: Snip the Chip and Cap</span></a></li>
<li class='toclevel-1'><a href="#Step_4:_Pin_the_Capacitor_in_place"><span class="tocnumber">5</span> <span class="toctext">Step 4: Pin the Capacitor in place</span></a></li>
<li class='toclevel-1'><a href="#Step_5:_Solder_the_Capacitor_down"><span class="tocnumber">6</span> <span class="toctext">Step 5: Solder the Capacitor down</span></a></li>
<li class='toclevel-1'><a href="#Step_6:_Bend_Nv.282.2C_18.29_Capacitor"><span class="tocnumber">7</span> <span class="toctext">Step 6: Bend Nv(2, 18) Capacitor</span></a></li>
<li class='toclevel-1'><a href="#Step_7:_Snip_the_Chip_and_Cap"><span class="tocnumber">8</span> <span class="toctext">Step 7: Snip the Chip and Cap</span></a></li>
<li class='toclevel-1'><a href="#Step_8:_Pin_the_Capacitor_in_place"><span class="tocnumber">9</span> <span class="toctext">Step 8: Pin the Capacitor in place</span></a></li>
<li class='toclevel-1'><a href="#Step_9:_Solder_the_Capacitor_down"><span class="tocnumber">10</span> <span class="toctext">Step 9: Solder the Capacitor down</span></a></li>
<li class='toclevel-1'><a href="#Step_10:_Bend_out_the_outputs"><span class="tocnumber">11</span> <span class="toctext">Step 10: Bend out the outputs</span></a></li>
<li class='toclevel-1'><a href="#Step_11:_Hook_Leads"><span class="tocnumber">12</span> <span class="toctext">Step 11: Hook Leads</span></a></li>
<li class='toclevel-1'><a href="#Step_12:_Pin_the_leads_in_place"><span class="tocnumber">13</span> <span class="toctext">Step 12: Pin the leads in place</span></a></li>
<li class='toclevel-1'><a href="#Step_13:_Solder_the_output_leads"><span class="tocnumber">14</span> <span class="toctext">Step 13: Solder the output leads</span></a></li>
<li class='toclevel-1'><a href="#Step_14:_Begin_Connecting_Ground"><span class="tocnumber">15</span> <span class="toctext">Step 14: Begin Connecting Ground</span></a></li>
<li class='toclevel-1'><a href="#Step_15:_Finish_Connecting_Ground"><span class="tocnumber">16</span> <span class="toctext">Step 15: Finish Connecting Ground</span></a></li>
<li class='toclevel-1'><a href="#Step_16:_Using_the_Bicore"><span class="tocnumber">17</span> <span class="toctext">Step 16: Using the Bicore</span></a></li>
</ul>
</td></tr></table><script type="text/javascript"> if (window.showTocToggle) { var tocShowText = "show"; var tocHideText = "hide"; showTocToggle(); } </script>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Freeform_Bicore_Tutorial&amp;action=edit&amp;section=1" title="Edit section: Parts List">edit</a>]</div><a name="Parts_List"></a><h2>Parts List</h2>
<p>1 - <a href="/wiki/index.php?title=74AC240" title="74AC240">74AC240</a> or <a href="/wiki/index.php?title=74HC240" title="74HC240">74HC240</a> (use the 74AC240 if directly driving a motor)
2 - Monolithic <a href="/wiki/index.php?title=Capacitors" title="Capacitors">Capacitors</a> (0.01µF, 0.1µF, 0.22µF, 0.47µF, or 1µF)
1 - Stripped 22-gauge wire or scrap lead
1 - Heat shrink tubing
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Freeform_Bicore_Tutorial&amp;action=edit&amp;section=2" title="Edit section: Step 1: Before we Begin">edit</a>]</div><a name="Step_1:_Before_we_Begin"></a><h2>Step 1: Before we Begin</h2>
<p>In this tutorial, we will be building traditional BEAM <a href="/wiki/index.php?title=Bicore" title="Bicore">Bicore</a>. A <a href="/wiki/index.php?title=Bicore" title="Bicore">Bicore</a> is a two <a href="/wiki/index.php?title=Neuron" title="Neuron">neuron</a> <a href="/wiki/index.php?title=Oscillator&amp;action=edit" class="new" title="Oscillator">oscillator</a>. The primary components are two <a href="/wiki/index.php?title=Capacitors" title="Capacitors">capacitors</a> and a chip. Let us take a moment to look at these before beginning.
</p><p>We will be using <a href="/wiki/index.php?title=Monolithic_capacitors&amp;action=edit" class="new" title="Monolithic capacitors">monolithic capacitors</a>, which are not polarity sensitive. However, <a href="/wiki/index.php?title=Caps&amp;action=edit" class="new" title="Caps">caps</a> that are backwards (or upside-down) are hard to read. Unless you have a excellent memory for capacitor values, we suggest soldering such that the value is facing outwards. When this tutorial mentions the left or right pin, hold the cap so you can read the value and then select the direction.
</p><p>The <a href="/wiki/index.php?title=74xx240" title="74xx240">74xx240</a> chip is illustrated in Figure 1. The left blue chip is the top up view, where the IC is sitting on its pins. The right green one is bottom up view, sitting on the plastic with the pins in the air. You may want to refer back to this pin-out as you build.
</p><p>Please see the datasheet for detailed information on the <a href="/wiki/index.php?title=74AC240" title="74AC240">74AC240</a>.
</p><p><a href="/wiki/index.php?title=Image:74ac240-pin.gif" class="image" title=""><img src="/wiki/images/thumb/1/10/74ac240-pin.gif/300px-74ac240-pin.gif" alt="" width="300" height="258" longdesc="/wiki/index.php?title=Image:74ac240-pin.gif" /></a>
</p><p>For the Bicore, we will be using the <a href="/wiki/index.php?title=Inverter" title="Inverter">inverter</a> on pins (2, 18) for one <a href="/wiki/index.php?title=Nv_neuron" title="Nv neuron">Nv neuron</a>, <a href="/wiki/index.php?title=Inverter" title="Inverter">inverter</a> (17, 3) for the other. The remaining inverters will be ganged up. This provides extra current for <a href="/wiki/index.php?title=Driving_motors&amp;action=edit" class="new" title="Driving motors">driving motors</a> plus isolates the <a href="/wiki/index.php?title=Bicore" title="Bicore">Bicore</a> from motor noise.
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Freeform_Bicore_Tutorial&amp;action=edit&amp;section=3" title="Edit section: Step 2: Bend Nv(17, 3) Capacitor">edit</a>]</div><a name="Step_2:_Bend_Nv.2817.2C_3.29_Capacitor"></a><h2>Step 2: Bend Nv(17, 3) Capacitor</h2>
<p>Start with one of the capacitors. With the value facing you, bend the left lead straight back. This bend is flush with the cap's body.
</p><p>About 3mm beneath the cap, bend the right lead to the left.
</p><p><br />
<a href="/wiki/index.php?title=Image:Bc01045.jpg" class="image" title=""><img src="/wiki/images/thumb/6/60/Bc01045.jpg/300px-Bc01045.jpg" alt="" width="300" height="225" longdesc="/wiki/index.php?title=Image:Bc01045.jpg" /></a>
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Freeform_Bicore_Tutorial&amp;action=edit&amp;section=4" title="Edit section: Step 3: Snip the Chip and Cap">edit</a>]</div><a name="Step_3:_Snip_the_Chip_and_Cap"></a><h2>Step 3: Snip the Chip and Cap</h2>
<p>Snip pin 17 (fourth over). Snip the capacitor's left lead to an approximate length of 2mm. Save the lead.
</p><p><br />
<a href="/wiki/index.php?title=Image:Bc011049.jpg" class="image" title=""><img src="/wiki/images/thumb/1/10/Bc011049.jpg/300px-Bc011049.jpg" alt="" width="300" height="225" longdesc="/wiki/index.php?title=Image:Bc011049.jpg" /></a>
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Freeform_Bicore_Tutorial&amp;action=edit&amp;section=5" title="Edit section: Step 4: Pin the Capacitor in place">edit</a>]</div><a name="Step_4:_Pin_the_Capacitor_in_place"></a><h2>Step 4: Pin the Capacitor in place</h2>
<p>Hold the capacitor so that you can read the value. Fit the capacitor's left lead into pin 17. Bend pins 18, 15, 13, 11 down flat. Use these pins to hold the capacitor in place.
</p><p><a href="/wiki/index.php?title=Image:Bc011052.jpg" class="image" title=""><img src="/wiki/images/thumb/f/f2/Bc011052.jpg/300px-Bc011052.jpg" alt="" width="300" height="225" longdesc="/wiki/index.php?title=Image:Bc011052.jpg" /></a>
</p><p>In effect, the capacitor connects the Nv output (pin 18) to three inverters' inputs.
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Freeform_Bicore_Tutorial&amp;action=edit&amp;section=6" title="Edit section: Step 5: Solder the Capacitor down">edit</a>]</div><a name="Step_5:_Solder_the_Capacitor_down"></a><h2>Step 5: Solder the Capacitor down</h2>
<p>Solder the capacitor in place. Trim the pins flush.
</p><p><a href="/wiki/index.php?title=Image:Bc011053.jpg" class="image" title=""><img src="/wiki/images/thumb/8/82/Bc011053.jpg/300px-Bc011053.jpg" alt="" width="300" height="225" longdesc="/wiki/index.php?title=Image:Bc011053.jpg" /></a>
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Freeform_Bicore_Tutorial&amp;action=edit&amp;section=7" title="Edit section: Step 6: Bend Nv(2, 18) Capacitor">edit</a>]</div><a name="Step_6:_Bend_Nv.282.2C_18.29_Capacitor"></a><h2>Step 6: Bend Nv(2, 18) Capacitor</h2>
<p>Take out the second capacitor. Bend the left lead straight back. Bend the right lead straight to the right.
</p><p><a href="/wiki/index.php?title=Image:Bc011059.jpg" class="image" title=""><img src="/wiki/images/thumb/2/2c/Bc011059.jpg/300px-Bc011059.jpg" alt="" width="300" height="224" longdesc="/wiki/index.php?title=Image:Bc011059.jpg" /></a>
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Freeform_Bicore_Tutorial&amp;action=edit&amp;section=8" title="Edit section: Step 7: Snip the Chip and Cap">edit</a>]</div><a name="Step_7:_Snip_the_Chip_and_Cap"></a><h2>Step 7: Snip the Chip and Cap</h2>
<p>Snip pin 2 (second over). Cut the capacitor's left lead, again to a length of 2mm.
</p><p><a href="/wiki/index.php?title=Image:Bc011062.jpg" class="image" title=""><img src="/wiki/images/thumb/8/82/Bc011062.jpg/300px-Bc011062.jpg" alt="" width="300" height="224" longdesc="/wiki/index.php?title=Image:Bc011062.jpg" /></a>
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Freeform_Bicore_Tutorial&amp;action=edit&amp;section=9" title="Edit section: Step 8: Pin the Capacitor in place">edit</a>]</div><a name="Step_8:_Pin_the_Capacitor_in_place"></a><h2>Step 8: Pin the Capacitor in place</h2>
<p>Bend pins 3, 4, 6, 8 down. Use these to hold the capacitor in place.
</p><p><a href="/wiki/index.php?title=Image:Bc011069.jpg" class="image" title=""><img src="/wiki/images/thumb/9/9c/Bc011069.jpg/300px-Bc011069.jpg" alt="" width="300" height="224" longdesc="/wiki/index.php?title=Image:Bc011069.jpg" /></a>
</p><p>The lead connects the <a href="/wiki/index.php?title=Nv_output&amp;action=edit" class="new" title="Nv output">Nv output</a> (pin 3) to the other three <a href="/wiki/index.php?title=Inverters" title="Inverters">inverters</a>' inputs.
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Freeform_Bicore_Tutorial&amp;action=edit&amp;section=10" title="Edit section: Step 9: Solder the Capacitor down">edit</a>]</div><a name="Step_9:_Solder_the_Capacitor_down"></a><h2>Step 9: Solder the Capacitor down</h2>
<p>Solder the capacitor to the IC and trim the pins.
</p><p><a href="/wiki/index.php?title=Image:Bc011073.jpg" class="image" title=""><img src="/wiki/images/thumb/3/32/Bc011073.jpg/300px-Bc011073.jpg" alt="" width="300" height="226" longdesc="/wiki/index.php?title=Image:Bc011073.jpg" /></a>
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Freeform_Bicore_Tutorial&amp;action=edit&amp;section=11" title="Edit section: Step 10: Bend out the outputs">edit</a>]</div><a name="Step_10:_Bend_out_the_outputs"></a><h2>Step 10: Bend out the outputs</h2>
<p>Bend pins 12, 14, 16 horizontally to the right. Bend pins 5, 7, 9 out horizontally to the left.
</p><p><a href="/wiki/index.php?title=Image:Bc011076.jpg" class="image" title=""><img src="/wiki/images/thumb/e/e8/Bc011076.jpg/300px-Bc011076.jpg" alt="" width="300" height="226" longdesc="/wiki/index.php?title=Image:Bc011076.jpg" /></a>
</p><p>Look back up at the pin-out. These pins are the outputs.
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Freeform_Bicore_Tutorial&amp;action=edit&amp;section=12" title="Edit section: Step 11: Hook Leads">edit</a>]</div><a name="Step_11:_Hook_Leads"></a><h2>Step 11: Hook Leads</h2>
<p>Take the leads cut from the two capacitors. Bend them to form hooks.
</p><p><a href="/wiki/index.php?title=Image:Bc011079.jpg" class="image" title=""><img src="/wiki/images/thumb/c/c1/Bc011079.jpg/300px-Bc011079.jpg" alt="" width="300" height="225" longdesc="/wiki/index.php?title=Image:Bc011079.jpg" /></a>
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Freeform_Bicore_Tutorial&amp;action=edit&amp;section=13" title="Edit section: Step 12: Pin the leads in place">edit</a>]</div><a name="Step_12:_Pin_the_leads_in_place"></a><h2>Step 12: Pin the leads in place</h2>
<p>Hook one lead on output pin 16, the other on pin 5. Bend the pins over these leads.
</p><p><a href="/wiki/index.php?title=Image:Bc011087.jpg" class="image" title=""><img src="/wiki/images/thumb/0/04/Bc011087.jpg/300px-Bc011087.jpg" alt="" width="300" height="225" longdesc="/wiki/index.php?title=Image:Bc011087.jpg" /></a>
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Freeform_Bicore_Tutorial&amp;action=edit&amp;section=14" title="Edit section: Step 13: Solder the output leads">edit</a>]</div><a name="Step_13:_Solder_the_output_leads"></a><h2>Step 13: Solder the output leads</h2>
<p>Solder the output pins to the leads. Trim back the leads, leaving enough space for you to attach wires.
</p><p><a href="/wiki/index.php?title=Image:Bc011099.jpg" class="image" title=""><img src="/wiki/images/thumb/0/09/Bc011099.jpg/300px-Bc011099.jpg" alt="" width="300" height="225" longdesc="/wiki/index.php?title=Image:Bc011099.jpg" /></a>
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Freeform_Bicore_Tutorial&amp;action=edit&amp;section=15" title="Edit section: Step 14: Begin Connecting Ground">edit</a>]</div><a name="Step_14:_Begin_Connecting_Ground"></a><h2>Step 14: Begin Connecting Ground</h2>
<p>Strip a section of solid 22-gauge wire. Solder it to pin 10 (Gnd). Bend it so that the wire sits flat between the two input leads.
</p><p><a href="/wiki/index.php?title=Image:Bc011107.jpg" class="image" title=""><img src="/wiki/images/thumb/6/68/Bc011107.jpg/300px-Bc011107.jpg" alt="" width="300" height="224" longdesc="/wiki/index.php?title=Image:Bc011107.jpg" /></a>
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Freeform_Bicore_Tutorial&amp;action=edit&amp;section=16" title="Edit section: Step 15: Finish Connecting Ground">edit</a>]</div><a name="Step_15:_Finish_Connecting_Ground"></a><h2>Step 15: Finish Connecting Ground</h2>
<p>Cover the Gnd wire with black heat shrink to prevent it from touching the input rails.
</p><p><a href="/wiki/index.php?title=Image:Bc011109.jpg" class="image" title=""><img src="/wiki/images/thumb/f/f8/Bc011109.jpg/300px-Bc011109.jpg" alt="" width="300" height="225" longdesc="/wiki/index.php?title=Image:Bc011109.jpg" /></a>
</p><p>Enable the inverters' output by connecting the <a href="/wiki/index.php?title=74AC240" title="74AC240">74AC240</a> enables (pin 1 and 19) to the Gnd wire. First, bend the pins in toward the wire. Then solder the connection.
</p>
<div class="editsection" style="float:right;margin-left:5px;">[<a href="/wiki/index.php?title=Freeform_Bicore_Tutorial&amp;action=edit&amp;section=17" title="Edit section: Step 16: Using the Bicore">edit</a>]</div><a name="Step_16:_Using_the_Bicore"></a><h2>Step 16: Using the Bicore</h2>
<p>Connect V+ to pin 20, Gnd- to the Gnd wire. You can power the Bicore from 3-6V DC. This completes the free form Bicore. The final step is to decide how to use this simple Nervous Net.
</p><p><a href="/wiki/index.php?title=Image:Bc011110.jpg" class="image" title=""><img src="/wiki/images/thumb/e/e8/Bc011110.jpg/300px-Bc011110.jpg" alt="" width="300" height="226" longdesc="/wiki/index.php?title=Image:Bc011110.jpg" /></a>
</p><p><a href="/wiki/index.php?title=Grounded_Bicore&amp;action=edit" class="new" title="Grounded Bicore">Grounded Bicore</a>. This requires two <a href="/wiki/index.php?title=Resistors" title="Resistors">resistors</a>. Solder the first between <a href="/wiki/index.php?title=Nv" title="Nv">Nv</a> (2,18)'s <a href="/wiki/index.php?title=Bias_point&amp;action=edit" class="new" title="Bias point">bias point</a>, pin 2, and Gnd. Solder the second <a href="/wiki/index.php?title=Resistor" title="Resistor">resistor</a> between pin 17 and Gnd. The time-out in equal 0.65(R*C) with time in seconds, resistance in M-Ohms, and capacitance in µF.
</p><p><a href="/wiki/index.php?title=Suspended_Bicore" title="Suspended Bicore">Suspended Bicore</a>. This requires one <a href="/wiki/index.php?title=Resistor" title="Resistor">resistor</a>. Solder it between pin 2 and pin 17. The time-out in seconds will be roughly ( 0.65(R*C) ) / 2.
</p><p><a href="/wiki/index.php?title=Master-Slave_Bicore&amp;action=edit" class="new" title="Master-Slave Bicore">Master-Slave Bicore</a> architecture. Free form two <a href="/wiki/index.php?title=Bicores" title="Bicores">Bicores</a>. Setup the first as a <a href="/wiki/index.php?title=Suspended_Bicore" title="Suspended Bicore">Suspended Bicore</a>. Run two resistors from the first output (pins 3 and 18) to the second Bicore’s biases (pins 2, 17). The first Bicore is the <a href="/wiki/index.php?title=Master_Bicore&amp;action=edit" class="new" title="Master Bicore">Master Bicore</a> (MB) as it sets the oscillation time. The second is the <a href="/wiki/index.php?title=Slave_Bicore&amp;action=edit" class="new" title="Slave Bicore">Slave Bicore</a> (SB), for it follows the MB’s time. If the two slave <a href="/wiki/index.php?title=Resistors" title="Resistors">resistors</a> equal the MB’s resistor, then the delay is 180-degrees. The SB does the opposite of the MB. If the slave <a href="/wiki/index.php?title=Resistors" title="Resistors">resistors</a> are wires, the SB does exactly what the MB does (0-degrees delay).
</p><p><a href="/wiki/index.php?title=Phototropic_Suspended_Bicore&amp;action=edit" class="new" title="Phototropic Suspended Bicore">Phototropic Suspended Bicore</a>. This requires two <a href="/wiki/index.php?title=Photodiodes" title="Photodiodes">photodiodes</a>. Solder (or wire) the first photodiode's cathode to the second's cathode. Connect the first photodiode's anode to pin 2, the second anode to pin 17. The time-out will be dependent upon the light level.
</p><p><a href="/wiki/index.php?title=Motor_driving&amp;action=edit" class="new" title="Motor driving">Motor driving</a>. The 74AC240 has eight inverters, two of which we use for the Bicore, six of which we use for output.
</p><div class="printfooter">
Retrieved from "<a href="http://www.beam-wiki.org/wiki/index.php?title=Freeform_Bicore_Tutorial">http://www.beam-wiki.org/wiki/index.php?title=Freeform_Bicore_Tutorial</a>"</div>
			<div id="catlinks"><p class='catlinks'><a href="/wiki/index.php?title=Special:Categories&amp;article=Freeform_Bicore_Tutorial" title="Special:Categories">Categories</a>: <span dir='ltr'><a href="/wiki/index.php?title=Category:BEAM_Tutorials" title="Category:BEAM Tutorials">BEAM Tutorials</a></span> | <span dir='ltr'><a href="/wiki/index.php?title=Category:BEAM_Assemblies" title="Category:BEAM Assemblies">BEAM Assemblies</a></span> | <span dir='ltr'><a href="/wiki/index.php?title=Category:Freeform" title="Category:Freeform">Freeform</a></span></p></div>			<!-- end content -->
			<div class="visualClear"></div>
		</div>
	</div>
		</div>
		<div id="column-one">
	<div id="p-cactions" class="portlet">
		<h5>Views</h5>
		<ul>
				 <li id="ca-nstab-main" class="selected"><a href="/wiki/index.php?title=Freeform_Bicore_Tutorial">Article</a></li>
				 <li id="ca-talk" class="new"><a href="/wiki/index.php?title=Talk:Freeform_Bicore_Tutorial&amp;action=edit">Discussion</a></li>
				 <li id="ca-edit"><a href="/wiki/index.php?title=Freeform_Bicore_Tutorial&amp;action=edit">Edit</a></li>
				 <li id="ca-history"><a href="/wiki/index.php?title=Freeform_Bicore_Tutorial&amp;action=history">History</a></li>
		</ul>
	</div>
	<div class="portlet" id="p-personal">
		<h5>Personal tools</h5>
		<div class="pBody">
			<ul>
				<li id="pt-login"><a href="/wiki/index.php?title=Special:Userlogin&amp;returnto=Freeform_Bicore_Tutorial">Log in / create account</a></li>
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
				<li id="t-whatlinkshere"><a href="/wiki/index.php?title=Special:Whatlinkshere/Freeform_Bicore_Tutorial">What links here</a></li>
				<li id="t-recentchangeslinked"><a href="/wiki/index.php?title=Special:Recentchangeslinked/Freeform_Bicore_Tutorial">Related changes</a></li>
<li id="t-upload"><a href="/wiki/index.php?title=Special:Upload">Upload file</a></li>
<li id="t-specialpages"><a href="/wiki/index.php?title=Special:Specialpages">Special pages</a></li>
				<li id="t-print"><a href="/wiki/index.php?title=Freeform_Bicore_Tutorial&amp;printable=yes">Printable version</a></li>				<li id="t-permalink"><a href="/wiki/index.php?title=Freeform_Bicore_Tutorial&amp;oldid=3225">Permanent link</a></li>			</ul>
		</div>
	</div>
		</div><!-- end of the left (by default at least) column -->
			<div class="visualClear"></div>
			<div id="footer">
				<div id="f-poweredbyico"><a href="http://www.mediawiki.org/"><img src="/wiki/skins/common/images/poweredby_mediawiki_88x31.png" alt="MediaWiki" /></a></div>
			<ul id="f-list">
				<li id="lastmod"> This page was last modified 18:25, 18 May 2008.</li>
				<li id="viewcount">This page has been accessed 1,772 times.</li>
				<li id="privacy"><a href="/wiki/index.php?title=BEAM_Wiki:Privacy_policy" title="BEAM Wiki:Privacy policy">Privacy policy</a></li>
				<li id="about"><a href="/wiki/index.php?title=BEAM_Wiki:About" title="BEAM Wiki:About">About BEAM Wiki</a></li>
				<li id="disclaimer"><a href="/wiki/index.php?title=BEAM_Wiki:General_disclaimer" title="BEAM Wiki:General disclaimer">Disclaimers</a></li>
			</ul>
		</div>
	<script type="text/javascript"> if (window.runOnloadHook) runOnloadHook();</script>
</div>
<!-- Served by infong290 in 6.59 secs. --><script src="http://www.google-analytics.com/urchin.js" type="text/javascript">
</script>
<script type="text/javascript">
_uacct = "UA-656022-1";
urchinTracker();
</script>
</body></html>
