<script language="JavaScript">
<!--
function openPictureWindow(imageName,imageWidth,imageHeight,alt,posLeft,posTop) {
	var imgwinheight = 0;
	winHeight = Number(imageHeight) + 79;		//make window 79 pixels bigger for the top thing
	newWindow = window.open("","newWindow","width="+imageWidth+",height="+ winHeight + ",left="+posLeft+",top="+posTop);
	newWindow.document.open();
	newWindow.document.write('<html><title>'+alt+'</title>\n<'+'script type="text/javascript">\ndoClose=true;\nfunction checkClose() { if (doClose) { timeout = setTimeout("self.close()", 500); } }\n<\/'+'script><body bgcolor="#FFFFFF" leftmargin="0" topmargin="0" marginheight="0" marginwidth="0" onBlur="checkClose()">'); 
	//Code for Displaying the Table is here also:
	//You would adjust the path of the topcorner.gif and the topcorner2.gif here...
	newWindow.document.write('\n<table width = "100%" cellpadding=0 cellspacing=0>\n<tr><td width="100%" valign="middle" align="left" height="2"><img border="0" src="/images/pages/topcor0.gif"><img border="0" src="/images/pages/topcor2.gif"></td></tr>');
	newWindow.document.write('\n<tr><td width="100%" valign="top" align="left" bgcolor="#C0C0C0"><form style="margin-bottom:0;" method=post name="click"><input type=checkbox onClick="if (this.checked) {clearTimeout(timeout);window.onblur=null;doClose=false;} else self.close();">keep open :: http://www.solarbotics.com'+imageName+'</form></td></tr></table>');
	newWindow.document.write('\n<img src='+imageName+' width='+imageWidth+' height='+imageHeight+' alt='+alt+'>'); 
	newWindow.document.write('\n</body></html>');
	newWindow.document.close();
	newWindow.focus();
}
//-->
</script>

<HTML>
<HEAD>
<TITLE>Solarbotics\Robot Gallery</title>
<META name="description" content="The most comprehensive BEAM Robot Image Archive on the Internet!">
<META name="keywords" content="BEAM, Mark Tilden, bicore, microcore, robot, solar, electronic, toy, datasheet, circuits, instructions
, walkers, solarollers, turbots, photovores, misc robots..., andrew miller, dave hrynkiw, grant mckee, mark tilden, matt moses, mike trecieski, peter edmonds, richard weait, rick diaz, scott martin, another sunspot…., apv more…., bc walker, beam ant 6, beam torpedo, beercan moshers, bigman 1.0, bitman, burt2, edmonds sr, eye-stalk photopopper, flat head robot, gpim, headbots, helios twins, herbie, komodo dragon, la cucaracha, lamprey, liam and sith, magbot, magbot solaroller, micro beamant unicore, microbot, modified scoutwalker 2, moses walkers, neuspotter, original sunspot, paddler by miller, photopheeder ii, photopopper style photovore, prototypes.., pturbot, pummer, rjp, satbot, scooter, shokbot smt, shokbot!, shokpoppers, slot cars!, solarollerbug, spyder vbug 1.1, stepper turbot, stryder, stryder jr., sunscout, sunspot, sunspot series, super solaroller, symets, thermal popper, thirsty.., turbot 2.0, turbot 3.0, turbot mess, twin popper, vbug 1.0 bigfoot, vbug 1.3 lobster, vibebots, zwalker">

</HEAD>
<BODY bgcolor="#FFFFFF"  link="#808080" text="#505050" alink="#C0C0C0"  vLink="#808080">
<!-- *********************** Inc_Top  ********************************************** -->

<script>
<!--
if (window.location.hostname != "www.solarbotics.com")
	window.location.hostname = "www.solarbotics.com"

var agent = navigator.userAgent.toLowerCase();

if ((agent.indexOf('mozilla')!=-1) && (agent.indexOf('spoofer')==-1) && (agent.indexOf('compatible')==-1)
 && (agent.indexOf('opera')==-1) && (agent.indexOf('webtv')==-1) && (agent.indexof('mac')!=-1))
{
	window.location.protocol = "https:"
}

function ClearBask() {
	if (confirm("Would you like to clear your Basket?"))
		window.location.href="../order/clear.asp"
}

function ClearBask_onclick() {
	if (confirm("Would you like to clear your Basket?"))
		window.location.href="../order/clear.asp"
}

function handOn(obj) {
	//obj.style="Cursor:hand;";

}
//-->
</script>

<style>

<!--

body {

SCROLLBAR-FACE-COLOR: #428284;

SCROLLBAR-HIGHLIGHT-COLOR: #85C1C2;

SCROLLBAR-SHADOW-COLOR: #326263;

SCROLLBAR-3DLIGHT-COLOR: #85C1C2;

SCROLLBAR-ARROW-COLOR: #E7E7E7;

SCROLLBAR-TRACK-COLOR: #E7E7E7;

SCROLLBAR-DARKSHADOW-COLOR: #808080;

}

-->

</style>

<body bgcolor="#FFFFFF" link="#666666" text="#505050" alink="#808080" vLink="#666666">
<center>
<table border="0" width="750" cellspacing="0" cellpadding="0">
	<tr>
		<td width="750" colspan="2">
			
	<!-- *********************** Header ********************************************** -->
			<table border="0" width="750" cellspacing="0" cellpadding="0">
				<tr>
					<td width="135"><a href="/default.asp"><img border="0" src="/images/pages/topcor0.gif" width="135" height="60"></a></td>
						<td width="315"><img border="0" src="/images/pages/topcor2.gif" width="125" height="60"></td>
						<td width="300" valign="top">
							<table border="0" width="300" cellspacing="0" cellpadding="0" align="right">
								<tr>
									<td align="right"><img border="0" src="../images/pages/topmcor.gif" width="22" height="20"></td>
		<!-- *********************** Top Menu ********************************************** -->
									<td bgcolor="#525552" align="right" onmouseover="this.style.cursor='hand';" onclick="window.location='/default.asp';">
									
										<a href="/default.asp">
											<font face="verdana" size="2" color="#FFFFFF">
												Home</font></a>
										&nbsp;&nbsp;
									
										<a href="/info/catalog.asp">
											<font face="verdana" size="2" color="#FFFFFF">
												Our Catalog</font></a>
										&nbsp;&nbsp;
									
										<a href="/info/comments.asp">
											<font face="verdana" size="2" color="#FFFFFF">
												Web Comments</font></a>
										&nbsp;&nbsp;
										
									</td>
		<!-- *********************** End Top Menu ******************************************* -->        
								</tr>
								<tr>
									<td width="300" colspan="2" valign="top" align="right"><img border="0" src="../images/pages/topmlogo.gif" width="300" height="28"></td>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
		<!-- *********************** Middle Menu ******************************************* -->        				
						<td width="750" colspan="3" bgcolor="#CED7D6">
							<table border="0" cellspacing="3" cellpadding="2" width="750">
								<tr>
									<td bgcolor="#428284" align="center" onmouseover="this.style.cursor='hand';" onclick="window.location='/beam/default.asp';">
									
										<a href="/beam/default.asp">
											<font face="verdana" size="2" color="#FFFFFF">
												What's BEAM</font></a>
										<font face="verdana" size="2" color="#FFFFFF">|</font>
									
										<a href="/order/default.asp">
											<font face="verdana" size="2" color="#FFFFFF">
												Products</font></a>
										<font face="verdana" size="2" color="#FFFFFF">|</font>
									
										<a href="/gallery/default.asp">
											<font face="verdana" size="2" color="#FFFFFF">
												Galleries</font></a>
										<font face="verdana" size="2" color="#FFFFFF">|</font>
									
										<a href="/download/default.asp">
											<font face="verdana" size="2" color="#FFFFFF">
												Downloads</font></a>
										<font face="verdana" size="2" color="#FFFFFF">|</font>
									
										<a href="/info/link.asp">
											<font face="verdana" size="2" color="#FFFFFF">
												Links</font></a>
										<font face="verdana" size="2" color="#FFFFFF">|</font>
									
										<a href="/info/contact.asp">
											<font face="verdana" size="2" color="#FFFFFF">
												Contacts</font></a>
										<font face="verdana" size="2" color="#FFFFFF">|</font>
									
										<a href="/info/distrib.asp">
											<font face="verdana" size="2" color="#FFFFFF">
												Distributors</font></a>
										<font face="verdana" size="2" color="#FFFFFF">|</font>
									
										<a href="/info/aboutus.asp">
											<font face="verdana" size="2" color="#FFFFFF">
												About Us</font></a>
										<font face="verdana" size="2" color="#FFFFFF">|</font>
									
										<a href="http://www.solarbotics.net">
											<font face="verdana" size="2" color="#FFFFFF">
												Solarbotics.net
											</font>
										</a>
									</td>
								</tr>
							</table>
						</td>
		<!-- *********************** End Mid Menu ******************************************* -->        					
					</tr>
				</table>
	<!-- *********************** End of Header  ********************************************** -->
    </td>
  </tr>
  <tr>
    <td width="135" bgcolor="#E7E7E7" valign="top" align="center">
	<!-- *********************** News  ********************************************** -->
	
    <table border="2" width="130" bgcolor="#428284" bordercolor="#428284" bordercolorlight="#85C1C2" bordercolordark="#2B5657" cellpadding="0">
		<tr>
			<td width="145" bordercolor="#428284" bordercolorlight="#428284" bordercolordark="#428284" bgcolor="#428284">
				<b><font face="Verdana" size="2" color="#FFFFFF">
					News
				</font></b>
			</td>
		</tr>
		<tr>
			<td width="130" bgcolor="#CED7D6">
		<table border="1" cellspacing="0" cellpadding="1" bordercolor="#666666" bordercolorlight="#666666" bordercolordark="#666666">
		
		<tr>
			<td width="130" bgcolor="#CED7D6" onmouseover="this.style.cursor='hand';" onclick="window.location='/default.asp#-2119518833';">
				<a href="/#-2119518833" style="text-decoration: none">
					<font face="Verdana" size="2">
						Jemez Valley BEAM Workshops
					</font>
				</a>
			</td>
		</tr>
		
		<tr>
			<td width="130" bgcolor="#CED7D6" onmouseover="this.style.cursor='hand';" onclick="window.location='/default.asp#2138130194';">
				<a href="/#2138130194" style="text-decoration: none">
					<font face="Verdana" size="2">
						Absolute Beginner's Guide to Building Robots
					</font>
				</a>
			</td>
		</tr>
		
		<tr>
			<td width="130" bgcolor="#CED7D6" onmouseover="this.style.cursor='hand';" onclick="window.location='/default.asp#-1213087932';">
				<a href="/#-1213087932" style="text-decoration: none">
					<font face="Verdana" size="2">
						GM10 modifications
					</font>
				</a>
			</td>
		</tr>
		
		<tr>
			<td width="130" bgcolor="#CED7D6" onmouseover="this.style.cursor='hand';" onclick="window.location='/default.asp#-821522129';">
				<a href="/#-821522129" style="text-decoration: none">
					<font face="Verdana" size="2">
						Sumovore gets 'Best Engineered' Award at Robothon!
					</font>
				</a>
			</td>
		</tr>
		
		<tr>
			<td width="130" bgcolor="#CED7D6" onmouseover="this.style.cursor='hand';" onclick="window.location='/default.asp#1055083129';">
				<a href="/#1055083129" style="text-decoration: none">
					<font face="Verdana" size="2">
						The Internet hates us...
					</font>
				</a>
			</td>
		</tr>
		
		<tr>
			<td width="130" bgcolor="#CED7D6" align="center">
				<a href="/info/oldnews.asp">
					<font face="Verdana" size="1">
						Old News
					</font>
				</a>
			</td>
		</tr>
		</table>
		</td>
		</tr>
			
	</table>	
	

    <!-- ***********************  End of News  ********************************************** -->		
    <br>
	<!-- *********************** Products  ********************************************** -->
   <table border="2" width="130" bgcolor="#428284" bordercolor="#428284" bordercolorlight="#85C1C2" bordercolordark="#2B5657" cellpadding="0">
		<tr>
			<td width="130" bordercolor="#428284" bordercolorlight="#428284" bordercolordark="#428284" bgcolor="#428284">
				<b><font face="Verdana" size="2" color="#FFFFFF">
					Products
				</font></b>
			</td>
		</tr>
		<tr>
			<td width="130" bgcolor="#CED7D6">
		<table border="1" cellspacing="0" cellpadding="1" bordercolor="#666666" bordercolorlight="#666666" bordercolordark="#666666">
		
			<tr>
				<td width="130" onmouseover="this.style.cursor='hand';" onclick="window.location='/order/default.asp?ACTION=SPC&amp;SPCID=2';">
					<a href="/order/default.asp?ACTION=SPC&amp;SPCID=2" style="text-decoration: none">
						<font face="Verdana" size="2"><!--color="#990033"-->
							<b>New Items</b>
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" onmouseover="this.style.cursor='hand';" onclick="window.location='/order/default.asp?ACTION=CAT&amp;CATID=1';">
					<a href="/order/default.asp?ACTION=CAT&amp;CATID=1" style="text-decoration: none">
						<font face="Verdana" size="2">
							Kits
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" onmouseover="this.style.cursor='hand';" onclick="window.location='/order/default.asp?ACTION=CAT&amp;CATID=3';">
					<a href="/order/default.asp?ACTION=CAT&amp;CATID=3" style="text-decoration: none">
						<font face="Verdana" size="2">
							Solarcells
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" onmouseover="this.style.cursor='hand';" onclick="window.location='/order/default.asp?ACTION=CAT&amp;CATID=8';">
					<a href="/order/default.asp?ACTION=CAT&amp;CATID=8" style="text-decoration: none">
						<font face="Verdana" size="2">
							Motors
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" onmouseover="this.style.cursor='hand';" onclick="window.location='/order/default.asp?ACTION=CAT&amp;CATID=19';">
					<a href="/order/default.asp?ACTION=CAT&amp;CATID=19" style="text-decoration: none">
						<font face="Verdana" size="2">
							Wheels
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" onmouseover="this.style.cursor='hand';" onclick="window.location='/order/default.asp?ACTION=CAT&amp;CATID=5';">
					<a href="/order/default.asp?ACTION=CAT&amp;CATID=5" style="text-decoration: none">
						<font face="Verdana" size="2">
							Capacitors
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" onmouseover="this.style.cursor='hand';" onclick="window.location='/order/default.asp?ACTION=CAT&amp;CATID=9';">
					<a href="/order/default.asp?ACTION=CAT&amp;CATID=9" style="text-decoration: none">
						<font face="Verdana" size="2">
							Transistors
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" onmouseover="this.style.cursor='hand';" onclick="window.location='/order/default.asp?ACTION=CAT&amp;CATID=11';">
					<a href="/order/default.asp?ACTION=CAT&amp;CATID=11" style="text-decoration: none">
						<font face="Verdana" size="2">
							Chips/IC's
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" onmouseover="this.style.cursor='hand';" onclick="window.location='/order/default.asp?ACTION=CAT&amp;CATID=12';">
					<a href="/order/default.asp?ACTION=CAT&amp;CATID=12" style="text-decoration: none">
						<font face="Verdana" size="2">
							LEDs
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" onmouseover="this.style.cursor='hand';" onclick="window.location='/order/default.asp?ACTION=CAT&amp;CATID=4';">
					<a href="/order/default.asp?ACTION=CAT&amp;CATID=4" style="text-decoration: none">
						<font face="Verdana" size="2">
							Sensors
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" onmouseover="this.style.cursor='hand';" onclick="window.location='/order/default.asp?ACTION=CAT&amp;CATID=10';">
					<a href="/order/default.asp?ACTION=CAT&amp;CATID=10" style="text-decoration: none">
						<font face="Verdana" size="2">
							Resistors
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" onmouseover="this.style.cursor='hand';" onclick="window.location='/order/default.asp?ACTION=CAT&amp;CATID=6';">
					<a href="/order/default.asp?ACTION=CAT&amp;CATID=6" style="text-decoration: none">
						<font face="Verdana" size="2">
							Switches
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" onmouseover="this.style.cursor='hand';" onclick="window.location='/order/default.asp?ACTION=CAT&amp;CATID=7';">
					<a href="/order/default.asp?ACTION=CAT&amp;CATID=7" style="text-decoration: none">
						<font face="Verdana" size="2">
							Misc Items
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" onmouseover="this.style.cursor='hand';" onclick="window.location='/order/default.asp?ACTION=CAT&amp;CATID=17';">
					<a href="/order/default.asp?ACTION=CAT&amp;CATID=17" style="text-decoration: none">
						<font face="Verdana" size="2">
							Books
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" onmouseover="this.style.cursor='hand';" onclick="window.location='/order/default.asp?ACTION=CAT&amp;CATID=18';">
					<a href="/order/default.asp?ACTION=CAT&amp;CATID=18" style="text-decoration: none">
						<font face="Verdana" size="2">
							Rechargeable Batteries
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" onmouseover="this.style.cursor='hand';" onclick="window.location='/order/default.asp?ACTION=CAT&amp;CATID=15';">
					<a href="/order/default.asp?ACTION=CAT&amp;CATID=15" style="text-decoration: none">
						<font face="Verdana" size="2">
							Pins
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" onmouseover="this.style.cursor='hand';" onclick="window.location='/order/default.asp?ACTION=CAT&amp;CATID=16';">
					<a href="/order/default.asp?ACTION=CAT&amp;CATID=16" style="text-decoration: none">
						<font face="Verdana" size="2">
							Construction Materials
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" onmouseover="this.style.cursor='hand';" onclick="window.location='/order/sherline.asp';">
					<a href="/order/sherline.asp" style="text-decoration: none">
						<font face="Verdana" size="2"><!--color="#990033"-->
							Sherline Products
						</font>
					</a>
				</td>
			</tr>
			<tr>
				<td width="130" onmouseover="this.style.cursor='hand';" onclick="window.location='/order/ship.asp';">
					<a href="/order/ship.asp" style="text-decoration: none">
						<font face="Verdana" size="2"><!--color="#990033"-->
							<b><i>Shipping Rates</i></b>
						</font>
					</a>
				</td>
			</tr>
		</table>
				</td>
			</tr>
		</table>	
    <!-- ***********************  End of Products  ********************************************** -->		
    <br>
	<!-- *********************** Gallery ********************************************** -->
		<table border="2" width="130" bgcolor="#428284" bordercolor="#428284" bordercolorlight="#85C1C2" bordercolordark="#2B5657" cellpadding="0">
			<tr>
				<td width="130" bordercolor="#428284" bordercolorlight="#428284" bordercolordark="#428284" bgcolor="#428284"><b><font face="Verdana" size="2" color="#FFFFFF">Gallery</font></b></td>
			</tr>
				<tr>
				<td width="130" bgcolor="#CED7D6">
		<table border="1" cellspacing="0" cellpadding="1" bordercolor="#666666" bordercolorlight="#666666" bordercolordark="#666666">	
		
			<tr>
				<td width="130" bgcolor="#CED7D6" onmouseover="this.style.cursor='hand';" onclick="window.location='/gallery/default.asp?ACTION=CAT&amp;CATID=1';">
					<a href="/gallery/default.asp?ACTION=CAT&amp;CATID=1" style="text-decoration: none">
						<font face="Verdana" size="2">
							Walkers
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" bgcolor="#CED7D6" onmouseover="this.style.cursor='hand';" onclick="window.location='/gallery/default.asp?ACTION=CAT&amp;CATID=2';">
					<a href="/gallery/default.asp?ACTION=CAT&amp;CATID=2" style="text-decoration: none">
						<font face="Verdana" size="2">
							Solarollers
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" bgcolor="#CED7D6" onmouseover="this.style.cursor='hand';" onclick="window.location='/gallery/default.asp?ACTION=CAT&amp;CATID=3';">
					<a href="/gallery/default.asp?ACTION=CAT&amp;CATID=3" style="text-decoration: none">
						<font face="Verdana" size="2">
							Turbots
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" bgcolor="#CED7D6" onmouseover="this.style.cursor='hand';" onclick="window.location='/gallery/default.asp?ACTION=CAT&amp;CATID=4';">
					<a href="/gallery/default.asp?ACTION=CAT&amp;CATID=4" style="text-decoration: none">
						<font face="Verdana" size="2">
							Photovores
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" bgcolor="#CED7D6" onmouseover="this.style.cursor='hand';" onclick="window.location='/gallery/default.asp?ACTION=CAT&amp;CATID=5';">
					<a href="/gallery/default.asp?ACTION=CAT&amp;CATID=5" style="text-decoration: none">
						<font face="Verdana" size="2">
							Misc Robots...
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" bgcolor="#CED7D6" onmouseover="this.style.cursor='hand';" onclick="window.location='/gallery/default.asp';">
					<a href="/gallery/default.asp" style="text-decoration: none">
						<font face="Verdana" size="2">
							View By Creator
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" bgcolor="#CED7D6" onmouseover="this.style.cursor='hand';" onclick="window.location='/download/default.asp?INCLUDE=video.shtm';">
					<a href="/download/default.asp?INCLUDE=video.shtm" style="text-decoration: none">
						<font face="Verdana" size="2">
							Videos
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" bgcolor="#CED7D6" onmouseover="this.style.cursor='hand';" onclick="window.location='/beam/circuits.asp';">
					<a href="/beam/circuits.asp" style="text-decoration: none">
						<font face="Verdana" size="2">
							Solarbotics Circuits
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" bgcolor="#CED7D6" onmouseover="this.style.cursor='hand';" onclick="window.location='/beam/default.asp?INCLUDE=projects.shtm';">
					<a href="/beam/default.asp?INCLUDE=projects.shtm" style="text-decoration: none">
						<font face="Verdana" size="2">
							Special Projects
						</font>
					</a>
				</td>
			</tr>
		
			</table>
			</td>
			</tr>

		</table>	
    <!-- ***********************  End of Gallery  ********************************************** -->		
		<center>
		<br>
			<font face="verdana" size="2"><b>Ordering Country</b></font>
		<br>
		<a href="../country.asp?CTRY=CAN">
			<img src="../images/pages/can.gif" border="0"></a>
		<br>
		<a href="../country.asp?CTRY=US">
			<img src="../images/pages/uschecked.gif" border="0"></a>
		<br>
		<br>
			<p> 
				<img src="/images/pages/sun.gif" WIDTH="69" HEIGHT="69"><br>
				<font face="verdana" size="1">© Solarbotics Ltd.<br>2001</font>
			 </p>
		</center>
		
	<!-- *********************** BEAM WebRing ******************************* -->
		
		<table border="2" cellpadding="2" width="142" bgcolor="#428284" bordercolor="#428284" bordercolorlight="#85C1C2" bordercolordark="#2B5657">
		<tr>
			<td width="130" bordercolor="#428284" bordercolorlight="#428284" bordercolordark="#428284" bgcolor="#428284">
				<center>
				<font face="Verdana" size="2" color="#FFFFFF">
				<font size="1"><b>Member of the</font><br>
				<a href="http://renewable.org/beam/list.php" style="text-decoration:none;color:white">BEAM Ring</a></b><br>
				<font size="1">
				<a href="http://renewable.org/beam/prev.php?ring_id=7" style="text-decoration:none;color:white">prev</a> 
				| <a href="http://renewable.org/beam/random.php?ring_id=7" style="text-decoration:none;color:white">random</a> 
				| <a href="http://renewable.org/beam/next.php?ring_id=7" style="text-decoration:none;color:white">next</a>
				</font>
				</font>
				</center>
			</td>
		</tr>
		</table>
		
	<!-- ************************* End of BEAM WebRing ************************* -->

    </td>
    <td width="608" valign="top" align="center">
		<table border="2" width="608" height="950" bgcolor="#428284" bordercolor="#428284" bordercolorlight="#85C1C2" bordercolordark="#2B5657" cellpadding="0">
			<tr>
				<td bgcolor="#FFFFFF" valign="top" align="center">
				<center>
				<br>
<!-- *********************** End of Inc_Top  ********************************************** -->

	<font face="verdana" size="4"><b>Mark Tilden</b></font>
	<br>
	<br>
<center><font face='Verdana' size='1' color='#008080'>Gallery Pages</font><br><table border='0' width='550' cellspacing='0' cellpadding='0'><tr><td width='550' align='center'><font face='Verdana' size='2' color='#008080'><b>Previous&nbsp;-&nbsp;<font face='Verdana' size='2' color='#008080'>1&nbsp;-&nbsp;</font><font face='Verdana' size='2' color='#808080'><a href='/gallery/default.asp?PG=2&ACTION=AUTH&AUTHID=1'>2</a>&nbsp;-&nbsp;<a href='/gallery/default.asp?PG=3&ACTION=AUTH&AUTHID=1'>3</a>&nbsp;-&nbsp;<a href='/gallery/default.asp?PG=4&ACTION=AUTH&AUTHID=1'>4</a>&nbsp;-&nbsp;<a href='/gallery/default.asp?PG=5&ACTION=AUTH&AUTHID=1'>5</a>&nbsp;-&nbsp;<a href='/gallery/default.asp?PG=6&ACTION=AUTH&AUTHID=1'>6</a>&nbsp;-&nbsp;<a href='/gallery/default.asp?PG=7&ACTION=AUTH&AUTHID=1'>7</a>&nbsp;-&nbsp;<a href='/gallery/default.asp?PG=2&ACTION=AUTH&AUTHID=1'>Next</a></font></tr></table></center><br>
<a name="AnotherSunspot….">

<table border="0" width="550" cellspacing="0" cellpadding="0">
	<tr>
		<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>Another Sunspot…. - Walkers</b></font></td>
	</tr>
	<tr>
		<td width="25"></td>
		<td width="525" colspan="2" bgcolor="#E7E7E7"></a><font face="verdana" size="1">Mark Tilden</font></a>
					
		</td>
	</tr>
	<tr>
		<td width="25"></td>
		<td width="175" valign="top">
			<br>
			<table border="0" width="100%" cellspacing="0" cellpadding="0" bordercolor="#428284" bordercolorlight="#85C1C2" bordercolordark="#2B5657" bgcolor="#428284">
	<!-- Pictures -->
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/walkers/mtanothersunspot….003.jpg','640','440','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/walkers/mtanothersunspot….003.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/walkers/mtanothersunspot….002.jpg','640','440','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/walkers/mtanothersunspot….002.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/walkers/mtanothersunspot….001.jpg','640','413','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/walkers/mtanothersunspot….001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				Not sure which <I>Sunspot</I> walker this one is, but it's another variation using the SMT Bicore technology utilizing <A href="/order/default.asp?ACTION=CAT&CATID=3#tar7">SC2433</A> solar power. (1999)
			</font>		
		</td>
	</tr>
</table>
<br>	
	
<a name="BCWalker">

<table border="0" width="550" cellspacing="0" cellpadding="0">
	<tr>
		<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>BC Walker - Walkers</b></font></td>
	</tr>
	<tr>
		<td width="25"></td>
		<td width="525" colspan="2" bgcolor="#E7E7E7"></a><font face="verdana" size="1">Mark Tilden</font></a>
					
		</td>
	</tr>
	<tr>
		<td width="25"></td>
		<td width="175" valign="top">
			<br>
			<table border="0" width="100%" cellspacing="0" cellpadding="0" bordercolor="#428284" bordercolorlight="#85C1C2" bordercolordark="#2B5657" bgcolor="#428284">
	<!-- Pictures -->
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/walkers/mtbcwalker001.jpg','833','470','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/walkers/mtbcwalker001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/walkers/mtbcwalker002.jpg','846','590','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/walkers/mtbcwalker002.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				With these SMT "BC" Boards, Mark can churn out all sorts of permutations of an idea, and quickly, too. This BC Walker (1999) uses two dissimilar motors, the rear being driven by a Escap MU915L-style 90 degree gearhead, and the front by one of the tiny Escap M707L inline gearheads.
			</font>		
		</td>
	</tr>
</table>
<br>	
	
<a name="BeamANT6">

<table border="0" width="550" cellspacing="0" cellpadding="0">
	<tr>
		<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>Beam ANT 6 - Photovores</b></font></td>
	</tr>
	<tr>
		<td width="25"></td>
		<td width="525" colspan="2" bgcolor="#E7E7E7"></a><font face="verdana" size="1">Mark Tilden</font></a>
					
		</td>
	</tr>
	<tr>
		<td width="25"></td>
		<td width="175" valign="top">
			<br>
			<table border="0" width="100%" cellspacing="0" cellpadding="0" bordercolor="#428284" bordercolorlight="#85C1C2" bordercolordark="#2B5657" bgcolor="#428284">
	<!-- Pictures -->
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/photovores/mtbeamant6003.jpg','1028','1356','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/photovores/mtbeamant6003.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/photovores/mtbeamant6001.jpg','800','793','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/photovores/mtbeamant6001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/photovores/mtbeamant6002.jpg','800','593','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/photovores/mtbeamant6002.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				The next watershed in Photovore development came about with the <I>BEAMAnt 6</I> series, built by Mark Tilden in late 1997/1998. Using 
<I>Unicore</I> architecture, Mark was able to construct robots with light seeking, obstacle avoiding behavior <I>with backup capability</I>. This is 
noteworthy, as making motors reverse direction efficiently is not a simple task with low-voltage (i.e.: Solar BEAM) robots. Properly configured, teams of these robots have sorted light and dark styrofoam blocks onto light and dark patches of a test environment. Powered by the 37x33mm solarcell charging pairs of 0.33F 2.5 caps in series, they are able to move <I>almost</I> continuously in direct sunlight, pausing only a scant 1 or 2 seconds before the next burst of motion lasting several seconds. These have the same "<B>Wow,</B> those are cool" factor I originally saw in the original PhotoPopper series.
			</font>		
		</td>
	</tr>
</table>
<br>	
	
<a name="Bitman">

<table border="0" width="550" cellspacing="0" cellpadding="0">
	<tr>
		<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>Bitman - Walkers</b></font></td>
	</tr>
	<tr>
		<td width="25"></td>
		<td width="525" colspan="2" bgcolor="#E7E7E7"></a><font face="verdana" size="1">Mark Tilden</font></a>
					
		</td>
	</tr>
	<tr>
		<td width="25"></td>
		<td width="175" valign="top">
			<br>
			<table border="0" width="100%" cellspacing="0" cellpadding="0" bordercolor="#428284" bordercolorlight="#85C1C2" bordercolordark="#2B5657" bgcolor="#428284">
	<!-- Pictures -->
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/walkers/mtbitman001.jpg','640','410','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/walkers/mtbitman001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				Mark's <I>Bitman</I> series of walkers (1996) were his attempts at the tiniest autonomous walking machines to date. Powered by modified lady's stepper watch mechanisms and solar powered, these bicore-driven walkers were very fragile, but able enough to travel over (very) smooth surfaces.
			</font>		
		</td>
	</tr>
</table>
<br>	
	
<a name="Eye-StalkPhotoPopper">

<table border="0" width="550" cellspacing="0" cellpadding="0">
	<tr>
		<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>Eye-Stalk PhotoPopper - Photovores</b></font></td>
	</tr>
	<tr>
		<td width="25"></td>
		<td width="525" colspan="2" bgcolor="#E7E7E7"></a><font face="verdana" size="1">Mark Tilden</font></a>
					
		</td>
	</tr>
	<tr>
		<td width="25"></td>
		<td width="175" valign="top">
			<br>
			<table border="0" width="100%" cellspacing="0" cellpadding="0" bordercolor="#428284" bordercolorlight="#85C1C2" bordercolordark="#2B5657" bgcolor="#428284">
	<!-- Pictures -->
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/photovores/mteye-stalkphotopopper001.jpg','848','544','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/photovores/mteye-stalkphotopopper001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/photovores/mteye-stalkphotopopper002.jpg','1022','832','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/photovores/mteye-stalkphotopopper002.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				Here's another interesting variation of the PhotoPopper using IR sensors on long eye-stalks. This was Mark Tilden's experiment to see if wider eye configurations were optimal. The increase in visual range was offset by the increase in power it took to swing these eyes left and right every time the robot triggered. Conclusion: Eh. Eyes just barely wider than the robot body were suitably effective. Built in 1996.
			</font>		
		</td>
	</tr>
</table>
<br>	
	
<a name="FlatHeadRobot">

<table border="0" width="550" cellspacing="0" cellpadding="0">
	<tr>
		<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>Flat Head Robot - Misc Robots...</b></font></td>
	</tr>
	<tr>
		<td width="25"></td>
		<td width="525" colspan="2" bgcolor="#E7E7E7"></a><font face="verdana" size="1">Mark Tilden</font></a>
					
		</td>
	</tr>
	<tr>
		<td width="25"></td>
		<td width="175" valign="top">
			<br>
			<table border="0" width="100%" cellspacing="0" cellpadding="0" bordercolor="#428284" bordercolorlight="#85C1C2" bordercolordark="#2B5657" bgcolor="#428284">
	<!-- Pictures -->
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/otherrobots/mtflatheadrobot001.jpg','640','636','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/otherrobots/mtflatheadrobot001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/otherrobots/mtflatheadrobot002.jpg','640','508','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/otherrobots/mtflatheadrobot002.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				Another of Mark Tilden's original head mechanisms, but only as a 1 DOF (left/right), and its solar powered. This uses a pair of PhotoPopper-like circuits to seek left/right, and then blinks when it's locked on to the target. Mark tends to build devices and groups, and this one is no exception, as this was built in the same period as the above 2 DOF model (1996).
			</font>		
		</td>
	</tr>
</table>
<br>	
	<br><br><center><font face='Verdana' size='1' color='#008080'>Gallery Pages</font><br><table border='0' width='550' cellspacing='0' cellpadding='0'><tr><td width='550' align='center'><font face='Verdana' size='2' color='#008080'><b>Previous&nbsp;-&nbsp;<font face='Verdana' size='2' color='#008080'>1&nbsp;-&nbsp;</font><font face='Verdana' size='2' color='#808080'><a href='/gallery/default.asp?PG=2&ACTION=AUTH&AUTHID=1'>2</a>&nbsp;-&nbsp;<a href='/gallery/default.asp?PG=3&ACTION=AUTH&AUTHID=1'>3</a>&nbsp;-&nbsp;<a href='/gallery/default.asp?PG=4&ACTION=AUTH&AUTHID=1'>4</a>&nbsp;-&nbsp;<a href='/gallery/default.asp?PG=5&ACTION=AUTH&AUTHID=1'>5</a>&nbsp;-&nbsp;<a href='/gallery/default.asp?PG=6&ACTION=AUTH&AUTHID=1'>6</a>&nbsp;-&nbsp;<a href='/gallery/default.asp?PG=7&ACTION=AUTH&AUTHID=1'>7</a>&nbsp;-&nbsp;<a href='/gallery/default.asp?PG=2&ACTION=AUTH&AUTHID=1'>Next</a></font></tr></table></center><br>
	</center>


<!-- ****************************** Inc_End ************************************-->    
						<br>
						<br>
						</center>
					</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td width="135"  bgcolor="#E7E7E7">&nbsp;</td>
		<td width="615">
			<center>
				<font face="verdana" size="1">Problems? Comments? Contact the </font>
				<a href="mailto:&#101;&#114;&#105;&#99;&#64;&#115;&#111;&#108;&#97;&#114;&#98;&#111;&#116;&#105;&#99;&#115;&#46;&#99;&#111;&#109;">
					<font face="verdana" size="1">
						Webmaster
					</font>
				</a>
				&nbsp;
				<a href="../info/disclaimer.asp">
					<font face="verdana" size="1">
						Disclaimer of Liability
					</font>
				</a>
			</center>
		</td>
	</tr>
</table>
</center>
<!-- ****************************** End of Inc_End ************************************-->    
	

</body>
</html>


