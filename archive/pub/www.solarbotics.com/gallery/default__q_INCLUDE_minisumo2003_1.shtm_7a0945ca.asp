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
<center>
<table border="0" width="550" cellspacing="0" cellpadding="0">
	<tr>
   		<td width="550" colspan="3" bgcolor="#428284"><b><font face="Verdana" size="3" color="#FFFFFF">Solarbotics
          Mini-Sumo Workshop: 2003</font></b></td>
	</tr>
    <tr>
	<td width="25"></td>
   <td width="525" colspan="2" bgcolor="#E7E7E7">
		<font face="Verdana" size="2">Introduction</font>
		</td>
  </tr>
    <tr>
	<td width="25"></td>
   <td width="500" >
    <font face="Verdana" size="2">On May 9, 2003, Solarbotics HQ was opened up
    to roughly two dozen aspiring roboticists to build high-quality,
    championship-class, pre-production, multi-colored, battery-operated mini-sumos.
    Late at night before the Western Canadian Robot Games, these builders
    managed to quickly assemble Solarbotics' first beta mini-sumo kits.</font>
    <p><font face="Verdana" size="2">The next day, several of these bots would
    compete at the WCRG, and one of them (Jessica Billers) even managed to snag
    4th place, among several really advanced microprocessor-based bots.</font>
    </p>
    <p><font size="2" face="Verdana">Special thanks to <a href="http://www.apcircuits.com" target="_blank">Alberta
    Printed Circuit</a>s for co-sponsoring the workshop - we couldn't have made
    it happen without their generous contribution.</font>
    </p>
    <table border="1" width="100%">
      <tr>
        <td width="100%"><font size="2" face="Verdana"><i><b>Please note: </b>These
          mini-sumo robot kits <u>are not</u> for sale yet. </i>They are
          designed using &quot;alpha&quot; schematics that we'll be using for
          our upcoming mini-sumo kit (due fall '03). If you're interested in our
          Beta-version circuit, <a href="http://downloads.solarbotics.net/PDF/SB-APC_Minisumo_schematics.pdf" target="_blank">knock
          yourself out!</a> (Our final version is a substantial redesign,
          which'll beat this circuit in the ring, so meet us in the sumo dohyo
          at your own risk!)</font></td>
      </tr>
    </table>
    <p>&nbsp;
    </p>
    </td>
	<td width="25"></td>
  </tr>
    <tr>
    <td width="25"></td>
    <td width="525" colspan="2" bgcolor="#E7E7E7"><font face="Verdana" size="2">Movies</font></td>
    </tr>
    <tr>
	<td width="25"></td>
   <td width="500">
    
    <table border="0" cellspacing="0" cellpadding="0" width="100%"><tr><td>
    
    <table border="0" width="100%" cellspacing="1" cellpadding="2" bordercolor="#808080" bordercolorlight="#808080" bordercolordark="#808080">
    <tr>
        <td bgcolor ="#FFFFFF" width="150"><a href="/images/gallery/hi-rez/Events/SBwkshp_2003/MVI_1824.mpg" target="_blank"><font face="Verdana"><img border="0" src="../../images/gallery/lo-rez/Events/SBwkshp_2003/mvi_1824.jpg" width="150" height="113"></font></a></td>
        <td bgcolor ="#FFFFFF"><font face="Verdana" size="2">Jeez, the ring size
          seems to keep shrinking! </font>
          <p><font face="Verdana" size="2">A few years back, WCRG competitors
          got an official mousepad. Hmmm... Let's see if we can make our
          mini-sumo run in <i>this</i> arena...</font></p>
        </td>
	</tr>
    </table>
    
    </td></tr></table>
    
    </td>
   <td width="25"></td>
    </tr>
    <tr>
	<td width="25"></td>
   <td width="500">
    
    <font color="#FFFFFF" face="Verdana">.</font>
    
    </td>
   <td width="25"></td>
    </tr>
    <tr>
    <td width="25"></td>
    <td width="525" colspan="2" bgcolor="#E7E7E7"><font face="Verdana" size="2">Pictures</font></td>
   </tr>
   <tr>
	<td width="25"></td>
   <td width="500">
    
    <table border="0" cellspacing="0" cellpadding="0" width="100%">
      <tr>
        <td>
    
    <table border="0" width="495" cellspacing="1" cellpadding="2" bordercolor="#808080" bordercolorlight="#808080" bordercolordark="#808080">
    <tr>
        <td bgcolor ="#FFFFFF" width="164"><a href="javascript:openPictureWindow('/images/gallery/hi-rez/Events/SBwkshp_2003/IMG_8481.jpg','650','397','Image Viewer','80','80')"><font face="Verdana" size="2"><img border="0" src="../../images/gallery/lo-rez/Events/SBwkshp_2003/IMG_8481.jpg" width="150" height="92"><br>
          </font></a><font face="Verdana" size="2">The event just starting -
          lots of room, right?</font></td>
        <td bgcolor ="#FFFFFF" width="164"><a href="javascript:openPictureWindow('/images/gallery/hi-rez/Events/SBwkshp_2003/IMG_8485.jpg','650','497','Image Viewer','80','80')"><font face="Verdana" size="2"><img border="0" src="../../images/gallery/lo-rez/Events/SBwkshp_2003/IMG_8485.jpg" width="150" height="115"><br>
          </font></a><font face="Verdana" size="2">After a while, we were all <i>quite
          </i>cozy.</font></td>
        <td bgcolor ="#FFFFFF" width="165"><a href="javascript:openPictureWindow('/images/gallery/hi-rez/Events/SBwkshp_2003/IMG_8495.jpg','650','565','Image Viewer','80','80')"><font face="Verdana" size="2"><img border="0" src="../../images/gallery/lo-rez/Events/SBwkshp_2003/IMG_8495.jpg" width="150" height="130"><br>
          </font></a><font face="Verdana" size="2">Joe Vigil of the Los Alamos
          National Labs rarely gets to sit behind a soldering iron (he's often
          running the workshops down there).</font></td>
	</tr>
    <tr>
        <td bgcolor ="#FFFFFF" width="164"><a href="javascript:openPictureWindow('/images/gallery/hi-rez/Events/SBwkshp_2003/IMG_8499.jpg','650','448','Image Viewer','80','80')"><font face="Verdana" size="2"><img border="0" src="../../images/gallery/lo-rez/Events/SBwkshp_2003/IMG_8499.jpg" width="150" height="103"><br>
          </font></a><font face="Verdana" size="2">The look quite studious,
          don't they?</font></td>
        <td bgcolor ="#FFFFFF" width="164"><a href="javascript:openPictureWindow('/images/gallery/hi-rez/Events/SBwkshp_2003/IMG_8504.jpg','650','422','Image Viewer','80','80')"><font face="Verdana" size="2"><img border="0" src="../../images/gallery/lo-rez/Events/SBwkshp_2003/IMG_8504.jpg" width="150" height="97"><br>
          </font></a><font face="Verdana" size="2">The other half of the
          workshop</font></td>
        <td bgcolor ="#FFFFFF" width="165"><a href="javascript:openPictureWindow('/images/gallery/hi-rez/Events/SBwkshp_2003/IMG_8505.jpg','650','423','Image Viewer','80','80')"><font face="Verdana" size="2"><img border="0" src="../../images/gallery/lo-rez/Events/SBwkshp_2003/IMG_8505.jpg" width="150" height="98"></font></a></td>
	</tr>
    <tr>
        <td bgcolor ="#FFFFFF" width="164"><a href="javascript:openPictureWindow('/images/gallery/hi-rez/Events/SBwkshp_2003/IMG_8534.jpg','650','350','Image Viewer','80','80')"><font face="Verdana" size="2"><img border="0" src="../../images/gallery/lo-rez/Events/SBwkshp_2003/IMG_8534.jpg" width="150" height="81"><br>
          </font></a><font face="Verdana" size="2">Some of the results of the
          workshop - working!</font></td>
        <td bgcolor ="#FFFFFF" width="164"><a href="javascript:openPictureWindow('/images/gallery/hi-rez/Events/SBwkshp_2003/IMG_8529.jpg','650','557','Image Viewer','80','80')"><font face="Verdana" size="2"><img border="0" src="../../images/gallery/lo-rez/Events/SBwkshp_2003/IMG_8529.jpg" width="150" height="128"><br>
          </font></a><font face="Verdana" size="2">Teamwork!</font></td>
        <td bgcolor ="#FFFFFF" width="165"><a href="javascript:openPictureWindow('/images/gallery/hi-rez/Events/SBwkshp_2003/IMG_8530.jpg','650','477','Image Viewer','80','80')"><font face="Verdana" size="2"><img border="0" src="../../images/gallery/lo-rez/Events/SBwkshp_2003/IMG_8530.jpg" width="150" height="110"><br>
          </font></a><font face="Verdana" size="2">Yes, this mess is ours...</font></td>
	</tr>





    </table>
    
    </td>
      </tr>
    
    </center>
    </table>
    
    </td>
   <td width="25"></td>
  </tr>
</table>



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
	