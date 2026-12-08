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
						<td width="315"><img border="0" src="/images/pages/topcor7.gif" width="125" height="60"></td>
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

	<font face="verdana" size="4"><b>Photovores</b></font>
	<br>
	<br>
<center><font face='Verdana' size='1' color='#008080'>Gallery Pages</font><br><table border='0' width='550' cellspacing='0' cellpadding='0'><tr><td width='550' align='center'><font face='Verdana' size='2' color='#008080'><b>Previous&nbsp;-&nbsp;<font face='Verdana' size='2' color='#008080'>1&nbsp;-&nbsp;</font><font face='Verdana' size='2' color='#808080'><a href='/gallery/default.asp?PG=2&ACTION=CAT&CATID=4'>2</a>&nbsp;-&nbsp;<a href='/gallery/default.asp?PG=2&ACTION=CAT&CATID=4'>Next</a></font></tr></table></center><br>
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
	
<a name="Beercanmoshers">

<table border="0" width="550" cellspacing="0" cellpadding="0">
<tr>
	<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>Beercan moshers - Photovores</b></font></td>
</tr>
<tr>
	<td width="25"></td>
	<td width="525" colspan="2" bgcolor="#E7E7E7"></a><font face="verdana" size="1">Scott Martin</font></a>
				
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
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/photovores/mtbeercanmoshers001.jpg','727','433','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/photovores/mtbeercanmoshers001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				Scott Martin's Beercan moshers (1996/1997) are an interesting variation of the Flashing-LED solarengined Photovores. These also use CdS photoresistors to generate phototropic behavior. Besides being phototropic, Scott has one that can chase through a light pool until it goes directly across it, and slows down and stops at the edge, looking straight out. When something comes near it, it lunges at it! This behavior is due to the photoresistors. As it approaches the dark edge of the light pool, the CdS cells go up in resistance, and force the solarengines to stop working. And since it happens equally on both sides, it ends up coming to a dead halt. When something disrupts the light balance, one of the CdS cells suddenly drops, and fires the 
solarengine, which has been sitting there charging and charging and charging... A neat behavior, but one difficult to reproduce reliably!

<br><br>Scott has had his moshers on display at several science museums, and we now have them as an item <A href="../order/default.asp?ACTION=CAT&CATID=7#tar92">you can purchase</A>, as individual robots or as a complete "6-pack" (note: 6-pack has been sold).
			</font>		
		</td>
	</tr>
</table>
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
	
<a name="KomodoDragon">

<table border="0" width="550" cellspacing="0" cellpadding="0">
<tr>
	<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>Komodo Dragon - Photovores</b></font></td>
</tr>
<tr>
	<td width="25"></td>
	<td width="525" colspan="2" bgcolor="#E7E7E7"></a><font face="verdana" size="1">Scott Martin</font></a>
				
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
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/photovores/mtkomododragon002.jpg','661','504','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/photovores/mtkomododragon002.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/photovores/mtkomododragon001.jpg','600','525','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/photovores/mtkomododragon001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				Here's&nbsp;Scott Martin's <I>Komodo Dragon</I>. Besides Mark Tilden, Scott is the most meticulous roboticist I know, churning out designs that are very clean and functional. This robot has an unusual solarcell layout in that it uses the two forward 24x22mm solarcells for main power, and the rearward two 24x33mm solarcells (mounted on hinges) for phototropic response. This means <I>Komodo Dragon</I> can be configured for <I>very</I> quick response either in turning towards light, or quick pursuit of the light, or anywhere in between. An interesting design dating back to approximately 1995, using flashing LED solarengines!
			</font>		
		</td>
	</tr>
</table>
<br>	
	
<a name="MicroBEAMantUnicore">

<table border="0" width="550" cellspacing="0" cellpadding="0">
<tr>
	<td width="550" colspan="3" bgcolor="#428284"><font face="verdana" color="#FFFFFF"><b>Micro BEAMant Unicore - Photovores</b></font></td>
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
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/photovores/mtmicrobeamantunicore004.jpg','600','392','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/photovores/mtmicrobeamantunicore004.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/photovores/mtmicrobeamantunicore001.jpg','640','448','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/photovores/mtmicrobeamantunicore001.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/photovores/mtmicrobeamantunicore002.jpg','640','449','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/photovores/mtmicrobeamantunicore002.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/photovores/mtmicrobeamantunicore006.jpg','640','415','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/photovores/mtmicrobeamantunicore006.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/photovores/mtmicrobeamantunicore005.jpg','640','327','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/photovores/mtmicrobeamantunicore005.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
			<tr>
				<td width="100%" bgcolor="#FFFFFF" valign="center" align="center">
					<a href="javascript:openPictureWindow('/images/gallery/hi-rez/photovores/mtmicrobeamantunicore003.jpg','640','403','Image Viewer','80','80')"><img src=/images/gallery/lo-rez/photovores/mtmicrobeamantunicore003.jpg border=1></a>
					<br><br>
				</td>
			</tr>
			
	<!-- End of Pics -->
			</table>
			<br>
		</td>
		<td width="350">
			<font face="verdana">
				Not content to just use regular sized DIP-packaged (DIP - dual inline pin, the regular bug-looking chips) 74xx240's for his Unicore BEAMants, Mark Tilden had some SMT (surface mount technology) boards made. The results are these micro BEAMant Unicore photovores that exhibit the same sort of behaviors as their big brothers. Powered by micro portescap gearmotors (cost lots - ~$120/each!), they are unfortunately not as active or responsive as the big Unicore BEAMants. For one, they are using 24x33 and 24x22mm solarcells respectively, which put out about 1/2 to 2/3 of the voltage that the big 37x33mm solarcells do. Constructed in 1999, we are sure to see more added to this family of robots as Mark optimizes his designs.
			</font>		
		</td>
	</tr>
</table>
<br>	
	<br><br><center><font face='Verdana' size='1' color='#008080'>Gallery Pages</font><br><table border='0' width='550' cellspacing='0' cellpadding='0'><tr><td width='550' align='center'><font face='Verdana' size='2' color='#008080'><b>Previous&nbsp;-&nbsp;<font face='Verdana' size='2' color='#008080'>1&nbsp;-&nbsp;</font><font face='Verdana' size='2' color='#808080'><a href='/gallery/default.asp?PG=2&ACTION=CAT&CATID=4'>2</a>&nbsp;-&nbsp;<a href='/gallery/default.asp?PG=2&ACTION=CAT&CATID=4'>Next</a></font></tr></table></center><br>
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


