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
						<td width="315"><img border="0" src="/images/pages/topcor3.gif" width="125" height="60"></td>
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
			<td width="130" bgcolor="#CED7D6" onmouseover="this.style.cursor='hand';" onclick="window.location='/default.asp#-1784024710';">
				<a href="/#-1784024710" style="text-decoration: none">
					<font face="Verdana" size="2">
						Yumpin' Yimminy - No SolarSpeeders?!?
					</font>
				</a>
			</td>
		</tr>
		
		<tr>
			<td width="130" bgcolor="#CED7D6" onmouseover="this.style.cursor='hand';" onclick="window.location='/default.asp#1716054019';">
				<a href="/#1716054019" style="text-decoration: none">
					<font face="Verdana" size="2">
						Solarbotics at the RSA Expo
					</font>
				</a>
			</td>
		</tr>
		
		<tr>
			<td width="130" bgcolor="#CED7D6" onmouseover="this.style.cursor='hand';" onclick="window.location='/default.asp#-2091959963';">
				<a href="/#-2091959963" style="text-decoration: none">
					<font face="Verdana" size="2">
						GM5a's sold out!
					</font>
				</a>
			</td>
		</tr>
		
		<tr>
			<td width="130" bgcolor="#CED7D6" onmouseover="this.style.cursor='hand';" onclick="window.location='/default.asp#272305886';">
				<a href="/#272305886" style="text-decoration: none">
					<font face="Verdana" size="2">
						Escaps back in stock!
					</font>
				</a>
			</td>
		</tr>
		
		<tr>
			<td width="130" bgcolor="#CED7D6" onmouseover="this.style.cursor='hand';" onclick="window.location='/default.asp#1083242089';">
				<a href="/#1083242089" style="text-decoration: none">
					<font face="Verdana" size="2">
						Solarbotics WCRG mini-sumo workshop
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
				<td width="130" onmouseover="this.style.cursor='hand';" onclick="window.location='/order/default.asp?ACTION=CAT&amp;CATID=13';">
					<a href="/order/default.asp?ACTION=CAT&amp;CATID=13" style="text-decoration: none">
						<font face="Verdana" size="2">
							Sherline Machines
						</font>
					</a>
				</td>
			</tr>
		
			<tr>
				<td width="130" onmouseover="this.style.cursor='hand';" onclick="window.location='/order/default.asp?ACTION=CAT&amp;CATID=14';">
					<a href="/order/default.asp?ACTION=CAT&amp;CATID=14" style="text-decoration: none">
						<font face="Verdana" size="2">
							Sherline Accessories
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

	<font face="verdana" size="4"><b>Andrew Miller</b></font>
	<br>
	<br>

<a name="BURT2">

<table border="0" width="550" cellspacing="0" cellpadding="0">
	<tr>
		<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>BURT2 - Photovores</b></font></td>
	</tr>
	<tr>
		<td width="25"></td>
		<td width="525" colspan="2" bgcolor="#E7E7E7"></a><font face="verdana" size="1">Andrew Miller</font></a>
					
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
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/photovores/amburt2002.jpg','1150','462','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/photovores/amburt2002.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/photovores/amburt2001.jpg','870','674','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/photovores/amburt2001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				Andrew Miller is the second most prolific builder of BEAM robots behind Mark Tilden. These two images show some of his earlier works (circa 1992/3), the first being "<I>BURT<SUP>2</SUP></I>". From Miller's own datasheet: 

<br><br><I>BURT squared uses two twin rails of two calculator cells for 5 volts to power up a pair of 5.5 volt 47000 µf computer memory backup capacitors. It uses a twin HBS (happy birthday singer) solarengine drive, with 3.3 k bias resistors. The drive train consists of a pair of modified oven-timers powered by recycled 5-pole pager motors, mounted on a PCB/brass tubing &amp; stainless steel wire chassis.&nbsp;

<br><br>This machine has demonstrated slight phototropic behavior but scores poorly on the race to the light pool. Sensors for this machine have the 
effect of reversing the wheel opposite to the activated sensor (mechanical H-bridge). As a result of this design, the machine has the tendency to make a 
radical turn away from the contacted object. This has proven to give it excellent wall-following behavior, in fact it circled its world's perimeter for 
a week before veering off due to contact with another robot. Because of its large high torque wheels, BURT-squared can climb over objects up to 3/8" high, in fact it has been seen trying to mate with a couple of BEAMants.

<br><br>The second image shows off Millers BEAM soccerbots. Interesting devices that use a clever arrangement of metal bars at 
the end of the throat which can be shorted by a metal "soccer ball" to activate the behavior. From Miller's own notes:

<br><br>Solar cells - twin strings of 9 minicells; 2 x 4.6 volts nominal. One subordinate string of 10; 5.1 volts nominal. Power storage shared between 2 
1500 µf 16 volt capacitors, and 1 47000 µF for the subordinate string. HBS Solarengine (Type-1), with secondary discharge engine. Drive train consists of 5-pole pager motors directly contacting the surface on a PCB chassis. The idea of team behavior is a complex one. So it is reasoned that the easiest way to learn about it is to build a team. In this case, the team is designed to play a game of robot "soccer". The rapid spin to one side propels the ball anywhere from 1 to 18" from the machine. The game is extremely slow as "kicks" come at the rate of about 1 per day. In the test area in which they reside at present, the 4 balls which accompany them seem to move in a pattern of their own. An oddity occurs in the fact that it seems like balls that have made it into corners seem most likely to get kicked. Perhaps future generations will include active tracking and directed goal scoring. MBa 2.0 (Miller's BEAM Ant) was designed around similar vehicles created by Mark Tilden called BEAMants. These machines are built to demonstrate the trend toward ultra small, robust and very efficient photovores.</I></I>

<br><br><B><I>Note:</I></B> Don't you find Miller's notes interesting? If you are a BEAM robot builder and host your own website, try to put this sort of detail into your descriptions - makes for a fascinating read!
			</font>		
		</td>
	</tr>
</table>
<br>	
	
<a name="PaddlerbyMiller">

<table border="0" width="550" cellspacing="0" cellpadding="0">
	<tr>
		<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>Paddler by Miller - Misc Robots...</b></font></td>
	</tr>
	<tr>
		<td width="25"></td>
		<td width="525" colspan="2" bgcolor="#E7E7E7"></a><font face="verdana" size="1">Andrew Miller</font></a>
					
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
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/otherrobots/ampaddlerbymiller002.jpg','1334','720','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/otherrobots/ampaddlerbymiller002.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				Andrew Miller came up with this solar Bicore-powered paddle catamaran (1996?). (A bicore is a simple BEAM oscillator circuit with built-in motor drivers) The pontoons are &quot;water spikes&quot; originally used for keeping flower stems moist. The actuator is a self-centering meter movement. What more is there to say other than it's effective?
			</font>		
		</td>
	</tr>
</table>
<br>	
	
<a name="PhotoPheederII">

<table border="0" width="550" cellspacing="0" cellpadding="0">
	<tr>
		<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>PhotoPheeder II - Photovores</b></font></td>
	</tr>
	<tr>
		<td width="25"></td>
		<td width="525" colspan="2" bgcolor="#E7E7E7"></a><font face="verdana" size="1">Andrew Miller</font></a>
					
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
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/photovores/amphotopheederii001.jpg','640','435','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/photovores/amphotopheederii001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				Blast from the Past! Andrew Miller's PhotoPheeder II, circa 1992. From Miller's dossier, here's some details:

<br><br><B>Solarcells:</B> two multicell packets, calculator cells, 5V nominal each<BR><B>Capacitance:</B> Twin 94,000uF 5V drive supplies; one 4700uF 5V "reverse panic" supply<BR><B>Battery:</B> Two 3V lithium cells (currently dead), source for "reverse panic"<BR><B>Engine type:</B> Twin 
HBS drive engines with 3.3k bias resistors, 3.1V nominal trigger; Single HBS reverse engine, nominal 2.7V trigger<BR><B>Drive:</B> Gear reduction via 3V cassette deck motors in tank-style drive using modified printer paper feeders<BR><B>Chassis:</B> Paper feeders bridged by glued perf board, brass 
tubing and stainless steel wire, plus a removable solar array and circuit board

<br><br><B>Behavior:</B> <I>This is the most complex of my machines </I>(note: this was written in 1994)<I>. It starts with the most simple of behaviors. Basic phototropic behavior, with mechanical tactile sensors for obstacle avoidance. A more difficult behavior was introduced to allow the machine to "back up" should it enter a zone of darkess such as a cave. This is accomplished by using a photoresistor to rigger the "reverse panic" system powered by the lithium battery "body fat".</I>

<br><br><I>In an attempt to avoid potential problems with other </I><I>competitors who follow the classic phototropic behavior model, this machine was created as a "semi light pool avoider". That is to say that it begins its behavior with phototropic intent, but when the light intensity becomes greater than a preset level, the machine will become "semi-photophobic". This behavior allows the machine to circle a light pool at a fairly even radius (that one bounded by the specific light intensity). This behavior could be considered self preservation, as the robot now avoids conflict with other competitors who are holding Tilden's 3rd law of robotics as the highest priority. This light pool avoidance technique works best in low light conditions such as 100W bulbs, but can be carried to situations with much brighter and more uniform lighting. The introduction of a moving light source, such as sun up/sunset, creates even more possible behaviors.</I>

<br><br>On another technical note, I can tell you that there seems to be a pair of tactile sensors. The inside pair (going from memory here...) are connected to a pair of "cherry" leaf switches stacked side by side so it acts as a single double-throw double-pole switch (DPDT). When you have a 
DPDT switch, it's a relatively easy task to make it reverse a motor when the switch is thrown. So in this layout, Miller's PhotoPheeder runs the power going to each motor through one of these switches. When the switch gets activated, it reverses the motor connects so it can then move away.
			</font>		
		</td>
	</tr>
</table>
<br>	
	
<a name="SuperSolaroller">

<table border="0" width="550" cellspacing="0" cellpadding="0">
	<tr>
		<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>Super Solaroller - Solarollers</b></font></td>
	</tr>
	<tr>
		<td width="25"></td>
		<td width="525" colspan="2" bgcolor="#E7E7E7"></a><font face="verdana" size="1">Andrew Miller</font></a>
					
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
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/solarollers/amsupersolaroller001.jpg','400','230','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/solarollers/amsupersolaroller001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/solarollers/amsupersolaroller002.jpg','962','388','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/solarollers/amsupersolaroller002.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				Let's start this series of pictures of one of the fastest solarollers out there. This is Andrew Miller's Solaroller (1995), originally built around a FLED Solarengine, but has since been converted to a light-dependent-pulse-width modulated 1381 solarengine. What's that mean? It means Miller used a phototransistor on his 1381 to pulse the power to the motor. Does it work? Well, it covers the 1 meter distance in under 12 seconds in direct sunlight! 
<br><br>Note the use of lightweight aluminum tube for the frame, ball bearings on all the wheels, and a high-efficiency surplus Escap gearmotor. It has yet to win an official BEAM solaroller race, having been hung up on the black-electrician's tape starting line at the 1995 BEAM Games. But watch out if 
it ever shows up at another event!
			</font>		
		</td>
	</tr>
</table>
<br>	
	<br><br>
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


