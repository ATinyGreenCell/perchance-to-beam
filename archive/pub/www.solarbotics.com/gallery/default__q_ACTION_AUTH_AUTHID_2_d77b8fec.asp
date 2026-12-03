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
						<td width="315"><img border="0" src="/images/pages/topcor1.gif" width="125" height="60"></td>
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

	<font face="verdana" size="4"><b>Dave Hrynkiw</b></font>
	<br>
	<br>
<center><font face='Verdana' size='1' color='#008080'>Gallery Pages</font><br><table border='0' width='550' cellspacing='0' cellpadding='0'><tr><td width='550' align='center'><font face='Verdana' size='2' color='#008080'><b>Previous&nbsp;-&nbsp;<font face='Verdana' size='2' color='#008080'>1&nbsp;-&nbsp;</font><font face='Verdana' size='2' color='#808080'><a href='/gallery/default.asp?PG=2&ACTION=AUTH&AUTHID=2'>2</a>&nbsp;-&nbsp;<a href='/gallery/default.asp?PG=2&ACTION=AUTH&AUTHID=2'>Next</a></font></tr></table></center><br>
<a name="Herbie">

<table border="0" width="550" cellspacing="0" cellpadding="0">
	<tr>
		<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>Herbie - Solarollers</b></font></td>
	</tr>
	<tr>
		<td width="25"></td>
		<td width="525" colspan="2" bgcolor="#E7E7E7"></a><a href="mailto:&#100;&#097;&#118;&#101;&#064;&#115;&#111;&#108;&#097;&#114;&#098;&#111;&#116;&#105;&#099;&#115;&#046;&#099;&#111;&#109;"><font face="verdana" size="1">Dave Hrynkiw</font></a>
					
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
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/solarollers/dhherbie001.jpg','800','607','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/solarollers/dhherbie001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/solarollers/dhherbie002.jpg','782','680','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/solarollers/dhherbie002.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				Here is another one of my hand-constructed solarollers (1994) -<I> Herbie</I>. It's a four-wheel drive solaroller driven by a pager motor. Power is transferred from the front axle (where the pager motor drives the wheel on the rim) to the rear via 3 plastic gears I pulled from an auto-reverse walkman. The wheels were made from 1/32 model-airplane plywood that were rough-cut and mounted on a dremel tool mandrel. Run the dremel up to speed, touch the rough wheels on sandpaper, and <I>viola</I> - four identical, perfectly round wheels! After I glued on black rubber strips cut from the walkman drive belt, I had great little wheels.

<br><br>Although a good performing solaroller, it was the slowest due to the extra friction in the system from the gears linking the two axles.
			</font>		
		</td>
	</tr>
</table>
<br>	
	
<a name="Prototypes..">

<table border="0" width="550" cellspacing="0" cellpadding="0">
	<tr>
		<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>Prototypes.. - Photovores</b></font></td>
	</tr>
	<tr>
		<td width="25"></td>
		<td width="525" colspan="2" bgcolor="#E7E7E7"></a><a href="mailto:&#100;&#097;&#118;&#101;&#064;&#115;&#111;&#108;&#097;&#114;&#098;&#111;&#116;&#105;&#099;&#115;&#046;&#099;&#111;&#109;"><font face="verdana" size="1">Dave Hrynkiw</font></a>
					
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
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/photovores/dhprototypes002.jpg','597','361','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/photovores/dhprototypes002.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/photovores/dhprototypes001.jpg','320','240','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/photovores/dhprototypes001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				Shortly after attending <I>Robotix '96</I> where I was Mark's PhotoPoppers, we got to building prototypes for our PhotoPopper kit. The top one was the original PCB prototype, with the eyes way ahead of the solarcell, much like the original HBS ("Happy Birthday Singer") solarengined photovores Mark 
made back in 1991. When this prototype went around a sharp 90 degree shadow corner toward light, it made sure the <I>eyes</I> skirted the shadow, but prematurely turned the corner so the solarcell got pulled into the dark. Not good. The second prototype has the eyes located just ahead of the motors to either side of the solarcell, guaranteeing that if the eyes avoid dark, so will the solarcell.
			</font>		
		</td>
	</tr>
</table>
<br>	
	
<a name="Pturbot">

<table border="0" width="550" cellspacing="0" cellpadding="0">
	<tr>
		<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>Pturbot - Turbots</b></font></td>
	</tr>
	<tr>
		<td width="25"></td>
		<td width="525" colspan="2" bgcolor="#E7E7E7"></a><a href="mailto:&#100;&#097;&#118;&#101;&#064;&#115;&#111;&#108;&#097;&#114;&#098;&#111;&#116;&#105;&#099;&#115;&#046;&#099;&#111;&#109;"><font face="verdana" size="1">Dave Hrynkiw</font></a>
					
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
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/turbots/dhpturbot001.jpg','637','480','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/turbots/dhpturbot001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/turbots/dhpturbot002.jpg','523','443','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/turbots/dhpturbot002.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				I built this <I>PTurbot</I> (11/1997) using a 
pair of prototype PhotoPopper circuit boards. By using much of the same 
electronics, and trimming off the rear of the board, I was able to construct a 
very effective Turbot which is a close-cousin to the PhotoPopper. I uses a pair 
of 37x33 solarcells (one on each face) to power the modified PhotoPopper 
circuitry which drives hand-made gearmotors (as used in the MiniBall Kit[<I>No longer Available</I>]).&nbsp;
<br><br>The circuitry was modified in that the small 
0.22µF capacitors in the regular PP circuit were replaced with 22µF capacitors, 
and these were charge through diodes rather than the original straight 
connections. I did this so that each arm was guaranteed to eventually move, no 
matter what the orientation of the <I>PTurbot </I>was. It would be disastrous to 
have the <I>PTurbot</I> sitting on edge with only one arm continually swinging 
uselessly in the air.
<br><br>As with most Turbots, the predatory nature of 
this one lived up to its heritage. It has been responsible for turning two 
Photovore tactile sensors into springs; several solarcell chips; three 
mechanical failures; and numerous BEAMbug-immobilizing headlocks. Sometimes it 
takes serious effort to de-tangle these messes. Ever work on one of those 
bent-metal rod puzzles? You get the idea…
			</font>		
		</td>
	</tr>
</table>
<br>	
	
<a name="Scooter">

<table border="0" width="550" cellspacing="0" cellpadding="0">
	<tr>
		<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>Scooter - Solarollers</b></font></td>
	</tr>
	<tr>
		<td width="25"></td>
		<td width="525" colspan="2" bgcolor="#E7E7E7"></a><a href="mailto:&#100;&#097;&#118;&#101;&#064;&#115;&#111;&#108;&#097;&#114;&#098;&#111;&#116;&#105;&#099;&#115;&#046;&#099;&#111;&#109;"><font face="verdana" size="1">Dave Hrynkiw</font></a>
					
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
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/solarollers/dhscooter001.jpg','943','583','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/solarollers/dhscooter001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				This is Scooter (1994), my own 2nd place winner at the 1995 BEAM World Games, which did the 1 meter distance in 1 minute and 4 seconds. It uses an old-fashioned "HBS" solarengine set for 30 second intervals. Since this picture was taken, it has been retrofit with my "secret weapon" - a horizontally mounted mercury switch. When Scooter initially accelerates, it throws the mercury ball backwards, closing the switch that shorts the storage capacitor straight to the motor, bypassing the transistors. This gives the most efficient power transfer, and the best speed.

During one race, it was placed against Slow'n'steady, a large, but steadily moving LEGO solaroller that used some very nice electronics. At 30 seconds, Scooter burst from the starting line and coasted just past the half-way point, barely catching up to the Slow'n'steady. Just as the Slow'n'steady approached the finish line, Scooter did another burst just nosing it out for the win, getting cheers from the crowd. Was the most exciting solaroller race I've ever seen (and I've seen a few).
			</font>		
		</td>
	</tr>
</table>
<br>	
	
<a name="SlotCars!">

<table border="0" width="550" cellspacing="0" cellpadding="0">
	<tr>
		<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>Slot Cars! - Solarollers</b></font></td>
	</tr>
	<tr>
		<td width="25"></td>
		<td width="525" colspan="2" bgcolor="#E7E7E7"></a><a href="mailto:&#100;&#097;&#118;&#101;&#064;&#115;&#111;&#108;&#097;&#114;&#098;&#111;&#116;&#105;&#099;&#115;&#046;&#099;&#111;&#109;"><font face="verdana" size="1">Dave Hrynkiw</font></a>
					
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
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/solarollers/dhslotcars!001.jpg','1188','604','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/solarollers/dhslotcars!001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				You don't have to build your own frame to make a solaroller - you can retrofit an old slot-car racer, like these. At one BEAM buildfest, the group of us tore apart 16 of these and outfit them with different solarengine variations. It was neat watching them race around an outdoor slot-car track bumping into each other. The fun we had with these inspired our SolarSpeeder kit! 

<br><br>In fact, the exact components of a SolarSpeeder kit can be used to construct your own solar slot-car. Rip out the brick-type motor, and 
tuck in the 0.33F cap, a free-form 1381 solarengine, and the motor in the same spot. The trickiest part is mounting the gear that used to be on the brick-motor to the pager motor instead. You can shim up the diameter of the pager motor shaft with a layer of heat-shrink tubing. If it's then too big, put power to the motor, and use sandpaper to sand down the diameter until it mates with the gear. A dab of glue later, and you're off to the solar slot-car races!
			</font>		
		</td>
	</tr>
</table>
<br>	
	
<a name="StryderJr.">

<table border="0" width="550" cellspacing="0" cellpadding="0">
	<tr>
		<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>Stryder Jr. - Walkers</b></font></td>
	</tr>
	<tr>
		<td width="25"></td>
		<td width="525" colspan="2" bgcolor="#E7E7E7"></a><a href="mailto:&#100;&#097;&#118;&#101;&#064;&#115;&#111;&#108;&#097;&#114;&#098;&#111;&#116;&#105;&#099;&#115;&#046;&#099;&#111;&#109;"><font face="verdana" size="1">Dave Hrynkiw</font></a>
					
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
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/walkers/dhstryderjr.001.jpg','600','489','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/walkers/dhstryderjr.001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/walkers/dhstryderjr.002.jpg','600','452','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/walkers/dhstryderjr.002.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				Stryder Jr. (1998-9) I (Dave Hrynkiw) built Stryder Jr. to see how reproducible Mark's Stryder Bicore arrangement was. Surprisingly, I struggled over a period of months to get a reliable walking gait out of the basic platform. After much geometry adjusting, electronics swapping and swearing, Mr. Tilden was nice enough to point out that the inherent noise of a pair of master/slave bicores may be too much for a walking gait to converge. The answer to this was to install a simple 2 Nv suspended bicore oscillator to act as a pace-maker for the whole system. With that installed, Stryder Jr. is a much better behaved little robot. 
<br><br>Oh, and the planned head (like the original) has been scrapped. It was that, or resign myself to the fact that this robot would never be finished!
<br><br>As built, it uses 4 modified Canon DG12 gearhead motors, with aluminum adapter blocks machined to interface an RPM-type Namiki pager motor to the 1:132 gear reduction units. The brains are cut from a set of Mark Tilden SMT Gold Fabricated PCB's (no, these aren't for sale - they were a 
gift!), using a suspended bicore for each of the front legs, which have slave bicores for the rear legs. The master suspended bicores are "paced" by a 2-neuron oscillator that sets the master frequency. Power is provided by a (now-dead) set of NiMH rechargables cushioned by a pair of 0.33F 2.5V AL gold capacitors wired in series. Those NiMH batteries do crap out if they're not charged properly! Overall dimensions are 8cm x 8cm x 8cm. Once rebuilt with good batteries, video will be put online.
			</font>		
		</td>
	</tr>
</table>
<br>	
	<br><br><center><font face='Verdana' size='1' color='#008080'>Gallery Pages</font><br><table border='0' width='550' cellspacing='0' cellpadding='0'><tr><td width='550' align='center'><font face='Verdana' size='2' color='#008080'><b>Previous&nbsp;-&nbsp;<font face='Verdana' size='2' color='#008080'>1&nbsp;-&nbsp;</font><font face='Verdana' size='2' color='#808080'><a href='/gallery/default.asp?PG=2&ACTION=AUTH&AUTHID=2'>2</a>&nbsp;-&nbsp;<a href='/gallery/default.asp?PG=2&ACTION=AUTH&AUTHID=2'>Next</a></font></tr></table></center><br>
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


