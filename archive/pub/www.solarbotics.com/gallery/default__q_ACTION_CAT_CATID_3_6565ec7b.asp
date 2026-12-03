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

	<font face="verdana" size="4"><b>Turbots</b></font>
	<br>
	<br>
<center><font face='Verdana' size='1' color='#008080'>Gallery Pages</font><br><table border='0' width='550' cellspacing='0' cellpadding='0'><tr><td width='550' align='center'><font face='Verdana' size='2' color='#008080'><b>Previous&nbsp;-&nbsp;<font face='Verdana' size='2' color='#008080'>1&nbsp;-&nbsp;</font><font face='Verdana' size='2' color='#808080'><a href='/gallery/default.asp?PG=2&ACTION=CAT&CATID=3'>2</a>&nbsp;-&nbsp;<a href='/gallery/default.asp?PG=2&ACTION=CAT&CATID=3'>Next</a></font></tr></table></center><br>
<a name="gPim">

<table border="0" width="550" cellspacing="0" cellpadding="0">
<tr>
	<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>gPim - Turbots</b></font></td>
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
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/turbots/mtgpim004.jpg','800','500','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/turbots/mtgpim004.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/turbots/mtgpim003.jpg','800','523','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/turbots/mtgpim003.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/turbots/mtgpim001.jpg','480','385','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/turbots/mtgpim001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/turbots/mtgpim002.jpg','612','436','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/turbots/mtgpim002.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				Although it doesn't follow the traditional look of a Turbot, 
Mark's <I>gPim </I>(General Purpose Independent Manipulator) or <I>Snakebot</I> 
owes its heritage to Turbots. Built in the fall of 1994, this amazingly adept 
battery-powered robot has four segments powered by 3 efficient gearmotors, with 
each segment hinged 90 degrees apart from its neighbour. Approximately 18" long, 
this sinuous robot will twist and tumble its way across its environment, powered 
by a very robust <A href="glossary.asp#bicore">bicore</A> 
controller.&nbsp; 
<br><br><I>Snakebots</I> are designed to control their motion by 
the amount of angle they introduce to the last segment on each side of it. 
Imagine it this way: visualize a car axle with two wheels. Change the size of 
one of the wheels - makes it turn towards the smaller wheel, yes? With 
<I>Snakebot</I>, increasing the angle of the end segment is essentially 
increasing the "wheel size", which will make that side tumble further than the 
other side. Presently, this <I>Snakebot</I> has optical sensors embedded down 
the end of each tube on the end segment looking directly away from the robot. 
This, in theory, should give it the ability to orbit a light source, much like a 
moth orbits a light bulb. It also gives them a very snake-like motion when 
they're suspended from one end. It bends and contorts to look around in a most 
biological way.
			</font>		
		</td>
	</tr>
</table>
<br>	
	
<a name="HeliosTwins">

<table border="0" width="550" cellspacing="0" cellpadding="0">
<tr>
	<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>Helios Twins - Turbots</b></font></td>
</tr>
<tr>
	<td width="25"></td>
	<td width="525" colspan="2" bgcolor="#E7E7E7"></a><a href="mailto:grant@&#8230;"><font face="verdana" size="1">Grant McKee</font></a>
				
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
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/turbots/gmheliostwins002.jpg','600','363','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/turbots/gmheliostwins002.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/turbots/gmheliostwins003.jpg','600','410','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/turbots/gmheliostwins003.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/turbots/gmheliostwins001.jpg','600','400','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/turbots/gmheliostwins001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				Grant has been working hard at Solarbotics coming up with a viable Turbot that we could turn into a kit. One of his attempts are these &quot;Helios&quot; Twins, built as experiments to get the most capability as possible out of a single motor. Why the name &quot;Helios&quot;? Well, it's the name of the box he stores them in (it's a high-temperature lighter he uses for everything but smoking...).
<br><br>
Here's some video <a href=http://downloads.solarbotics.net/Videos/GMK_Turmets.wmv>(311k WMV windows media player)</a> <a href=http://downloads.solarbotics.net/Videos/GMK_Turmets.rm>(304k RM RealPlayer)</a> of them in action with some &quot;Vibebots&quot;.
			</font>		
		</td>
	</tr>
</table>
<br>	
	
<a name="Lamprey">

<table border="0" width="550" cellspacing="0" cellpadding="0">
<tr>
	<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>Lamprey - Turbots</b></font></td>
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
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/turbots/mtlamprey003.jpg','640','329','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/turbots/mtlamprey003.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/turbots/mtlamprey001.jpg','640','345','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/turbots/mtlamprey001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/turbots/mtlamprey002.jpg','640','422','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/turbots/mtlamprey002.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				A distant cousin to Mark's <I>Snakebot</I> is the robot <I>Lamprey.</I> It is practically a flattened <I>Snakebot,</I> using 8 
Mac disk-eject gearmotors driven by the associated <A href="glossary.asp#bicore">bicore</A> mounted above it. The large head contains the batteries (blue cylinders) and the master bicore used to process sensory input and set the "rhythm" of the robot. Built in June, 1998 at the <A href="http://www.klab.caltech.edu/~timmer/telluride.html" target="asdf">1998 Annual Neuromorphic Workshop</A> in Telluride, Colorado, it was an experiment to model the motion of a real Lamprey using Mark's technology. It's very interesting to watch side-wind across a surface.
			</font>		
		</td>
	</tr>
</table>
<br>	
	
<a name="LiamandSith">

<table border="0" width="550" cellspacing="0" cellpadding="0">
<tr>
	<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>Liam and Sith - Turbots</b></font></td>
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
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/turbots/mtliamandsith004.jpg','659','462','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/turbots/mtliamandsith004.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/turbots/mtliamandsith003.jpg','740','412','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/turbots/mtliamandsith003.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/turbots/mtliamandsith001.jpg','524','539','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/turbots/mtliamandsith001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/turbots/mtliamandsith002.jpg','359','475','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/turbots/mtliamandsith002.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				You want nifty? Check out these incredible 
little turbots! The first two images are of <I>Liam </I>and the second pair are 
of <I>Sith </I>(1999). (Can you tell what movie Mark had just come from seeing 
when he built these two?).
<br><br>They are constructed using prototyping boards 
Mark had manufactured through the Los Alamos National Labs. These particular 
boards are called "BC2" (Bicore-v.2) and "UC0" (Unicore-v.0). These custom 
boards allow Mark to construct many new and <I>tiny </I>robots in very short 
periods of time - the case for <I>Liam</I> in the second picture is an "Altoids" 
peppermint case, barely 3" x 2" in size.
<br><br>These Turbots are somewhat different in nature 
from Mark's previous versions in that they are battery powered, and have the 
unique ability to reverse the rotation of the flagella. He presently has them 
configured so they are attracted to light, but run away if the light intensity 
gets too great. Like most other Turbots, these fascinating devices have a 
fabulous ability to scramble over their environment. The motors are <I>very 
expensive</I> escap gearheads (over $100/ea), driving high-density spring wire 
exactly like our own <A href="../order/default.asp?ACTION=CAT&CATID=4#tar10">TACT1 sensor 
springs</A>.
			</font>		
		</td>
	</tr>
</table>
<br>	
	
<a name="MicroBot">

<table border="0" width="550" cellspacing="0" cellpadding="0">
<tr>
	<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>MicroBot - Turbots</b></font></td>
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
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/turbots/mtmicrobot001.jpg','580','497','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/turbots/mtmicrobot001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/turbots/mtmicrobot002.jpg','684','464','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/turbots/mtmicrobot002.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				Even smaller than Liam and Sith are these tiny MicroTurbots (1999). Unlike their bigger brothers, these guys run the motor directly from the UC0 board, not needing the extra power amplification that the BC2 boards provide. 

At this scale, these Turbots start to lose their effectiveness, and tend to pathetically crawl along the surface. The size is impressive, but they lack the capability exhibited by Liam and Sith.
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
	<br><br><center><font face='Verdana' size='1' color='#008080'>Gallery Pages</font><br><table border='0' width='550' cellspacing='0' cellpadding='0'><tr><td width='550' align='center'><font face='Verdana' size='2' color='#008080'><b>Previous&nbsp;-&nbsp;<font face='Verdana' size='2' color='#008080'>1&nbsp;-&nbsp;</font><font face='Verdana' size='2' color='#808080'><a href='/gallery/default.asp?PG=2&ACTION=CAT&CATID=3'>2</a>&nbsp;-&nbsp;<a href='/gallery/default.asp?PG=2&ACTION=CAT&CATID=3'>Next</a></font></tr></table></center><br>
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



<!-- Perchance To BEAM, 2026-12-02: in this copy each email address is shortened to the name before the @. Otherwise it is the page exactly as the Wayback Machine captured it. -->
