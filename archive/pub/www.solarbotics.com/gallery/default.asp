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
						<td width="315"><img border="0" src="/images/pages/topcor4.gif" width="125" height="60"></td>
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
			<td width="130" bgcolor="#CED7D6" onmouseover="this.style.cursor='hand';" onclick="window.location='/default.asp#89269841';">
				<a href="/#89269841" style="text-decoration: none">
					<font face="Verdana" size="2">
						Interesting video...
					</font>
				</a>
			</td>
		</tr>
		
		<tr>
			<td width="130" bgcolor="#CED7D6" onmouseover="this.style.cursor='hand';" onclick="window.location='/default.asp#759378914';">
				<a href="/#759378914" style="text-decoration: none">
					<font face="Verdana" size="2">
						Sandwich PCB Parts Bundle!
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

<table border="0" width="550" cellspacing="0" cellpadding="0">
	<tr>
		<td width="550" colspan="3" bgcolor="#428284"><font face="Verdana" size="3" color="#FFFFFF"><b>Robot
			Categories</b></font>
		</td>
	</tr>

	<tr>
		<td width="25"></td>
		<td width="125"><a href="/gallery/default.asp?ACTION=CAT&CATID=1"><font face="Verdana">Walkers</font></a></td>
		<td width="400"><font face="Verdana"></a></td>
	</tr>


	<tr>
		<td width="25"></td>
		<td width="125"><a href="/gallery/default.asp?ACTION=CAT&CATID=2"><font face="Verdana">Solarollers</font></a></td>
		<td width="400"><font face="Verdana"></a></td>
	</tr>


	<tr>
		<td width="25"></td>
		<td width="125"><a href="/gallery/default.asp?ACTION=CAT&CATID=3"><font face="Verdana">Turbots</font></a></td>
		<td width="400"><font face="Verdana"></a></td>
	</tr>


	<tr>
		<td width="25"></td>
		<td width="125"><a href="/gallery/default.asp?ACTION=CAT&CATID=4"><font face="Verdana">Photovores</font></a></td>
		<td width="400"><font face="Verdana"></a></td>
	</tr>


	<tr>
		<td width="25"></td>
		<td width="125"><a href="/gallery/default.asp?ACTION=CAT&CATID=5"><font face="Verdana">Misc Robots...</font></a></td>
		<td width="400"><font face="Verdana"></a></td>
	</tr>


	<tr>
		<td width="550" colspan="3" bgcolor="#FFFFFF" >&nbsp;
		</td>
	</tr>
	<tr>
		<td width="550" colspan="3" bgcolor="#428284"><font face="Verdana" size="3" color="#FFFFFF"><b>Robot Creators</b></font>
		</td>
	</tr>

	<tr>
		<td width="25"></td>
		<td width="125"><a href="/gallery/default.asp?ACTION=AUTH&AUTHID=3"><font face="Verdana">Andrew Miller</font></a></td>
		<td width="400"><br><font face="Verdana">One of the original BEAMers, he worked with Mark in the early days of BEAM.</font><br><br></td>
	</tr>

	<tr>
		<td width="25"></td>
		<td width="125"><a href="/gallery/default.asp?ACTION=AUTH&AUTHID=2"><font face="Verdana">Dave Hrynkiw</font></a></td>
		<td width="400"><br><font face="Verdana">Founder of Solarbotics Ltd, and one of the original BEAMers.</font><br><br></td>
	</tr>

	<tr>
		<td width="25"></td>
		<td width="125"><a href="/gallery/default.asp?ACTION=AUTH&AUTHID=12"><font face="Verdana">Grant McKee</font></a></td>
		<td width="400"><br><font face="Verdana">Resident mad robotisist and solarbotics R&D guru. The next generation of corrupted BEAM robot builders.</font><br><br></td>
	</tr>

	<tr>
		<td width="25"></td>
		<td width="125"><a href="/gallery/default.asp?ACTION=AUTH&AUTHID=1"><font face="Verdana">Mark Tilden</font></a></td>
		<td width="400"><br><font face="Verdana">The Original BEAM Roboticist!</font><br><br></td>
	</tr>

	<tr>
		<td width="25"></td>
		<td width="125"><a href="/gallery/default.asp?ACTION=AUTH&AUTHID=5"><font face="Verdana">Matt Moses</font></a></td>
		<td width="400"><br><font face="Verdana">One of Mark Tilden's work-term students at the Los Alamos National Laboratories</font><br><br></td>
	</tr>

	<tr>
		<td width="25"></td>
		<td width="125"><a href="/gallery/default.asp?ACTION=AUTH&AUTHID=6"><font face="Verdana">Mike Trecieski</font></a></td>
		<td width="400"><br><font face="Verdana">Another of the original set of BEAM roboticists.</font><br><br></td>
	</tr>

	<tr>
		<td width="25"></td>
		<td width="125"><a href="/gallery/default.asp?ACTION=AUTH&AUTHID=8"><font face="Verdana">Peter Edmonds</font></a></td>
		<td width="400"><br><font face="Verdana"></font><br><br></td>
	</tr>

	<tr>
		<td width="25"></td>
		<td width="125"><a href="/gallery/default.asp?ACTION=AUTH&AUTHID=4"><font face="Verdana">Richard Weait</font></a></td>
		<td width="400"><br><font face="Verdana">Another of the original set of BEAM roboticists, and creator of the &quot;Miniball&quot; series of robots.</font><br><br></td>
	</tr>

	<tr>
		<td width="25"></td>
		<td width="125"><a href="/gallery/default.asp?ACTION=AUTH&AUTHID=9"><font face="Verdana">Rick Diaz</font></a></td>
		<td width="400"><br><font face="Verdana">Now semi-retired from BEAM, Rick has some great miniature machining skills he applied to some cool project.</font><br><br></td>
	</tr>

	<tr>
		<td width="25"></td>
		<td width="125"><a href="/gallery/default.asp?ACTION=AUTH&AUTHID=7"><font face="Verdana">Scott Martin</font></a></td>
		<td width="400"><br><font face="Verdana">Scott's one of the few roboticists we've seen with the patience and skill to be as meticulous with his robot construction as Mark Tilden!</font><br><br></td>
	</tr>

</table>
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


