<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html lang="it">
<head>
<title>BeamItaly</title>
<meta http-equiv="content-type" content="text/html; charset=ISO-8859-1">
<meta http-equiv="expires" content="0">
<meta name="resource-type" content="document">
<meta name="distribution" content="global">
<meta name="author" content="greybear">
<meta name="copyright" content="Copyright (c) 2007 by BeamItaly">
<meta name="keywords" content="personal robot, beam, robot, robots, insettoidi, hulk, zeus, minisumo, cacciatori, symet, greybear, walker, elettronica, forum, meccanica, sensori, bromografo, robofeste, neuroni, b.e.a.m., transistor, data-sheet, pulibot, sommergibile, ring, scuole, robotica, pillole beam, dobby, cibernetica
dobby, matrice, sinaptica, sinapsi, synaptic">
<meta name="description" content="BeamItaly">
<meta name="robots" content="index, follow">
<meta name="revisit-after" content="1 days">
<meta name="rating" content="general">

<!--[if lt IE 7]>
<script language="JavaScript">
function correctPNG() // correctly handle PNG transparency in Win IE 5.5 & 6.
{
   var arVersion = navigator.appVersion.split("MSIE")
   var version = parseFloat(arVersion[1])
   if ((version >= 5.5) && (document.body.filters))
   {
      for(var i=0; i<document.images.length; i++)
      {
         var img = document.images[i]
         var imgName = img.src.toUpperCase()
         if (imgName.substring(imgName.length-3, imgName.length) == "PNG")
         {
            var imgID = (img.id) ? "id='" + img.id + "' " : ""
            var imgClass = (img.className) ? "class='" + img.className + "' " : ""
            var imgTitle = (img.title) ? "title='" + img.title + "' " : "title='" + img.alt + "' "
            var imgStyle = "display:inline-block;" + img.style.cssText
            if (img.align == "left") imgStyle = "float:left;" + imgStyle
            if (img.align == "right") imgStyle = "float:right;" + imgStyle
            if (img.parentElement.href) imgStyle = "cursor:hand;" + imgStyle
            var strNewHTML = "<span " + imgID + imgClass + imgTitle
            + " style=\"" + "width:" + img.width + "px; height:" + img.height + "px;" + imgStyle + ";"
            + "filter:progid:DXImageTransform.Microsoft.AlphaImageLoader"
            + "(src=\'" + img.src + "\', sizingMethod='scale');\"></span>"
            img.outerHTML = strNewHTML
            i = i-1
         }
      }
   }
}
window.attachEvent("onload", correctPNG);
</script>
<![endif]-->

<script type="text/javascript">
<!--
function check(url){
if(confirm ("Sei sicuro di volerlo fare?"))
	window.location=url;
}
// -->
</script>


<link rel='StyleSheet' type='text/css' href='include/css/gallery.css'>
<link rel='StyleSheet' type='text/css' href='include/css/calendar.css'>
<link rel='StyleSheet' type='text/css' href='themes/simpleblog/style.css'>
<link rel="alternate" type="application/rss+xml" href="misc/backend.xml" title="BeamItaly">
<link rel="shortcut icon" href="favicon.ico">

<script type='text/javascript' src='include/javascripts/ahah.js'></script>
<script type='text/javascript' src='include/javascripts/editor.js'></script>
<script type='text/javascript' src='include/javascripts/lightbox_plus.js'></script>

</head>


<script type="text/javascript" language="javascript" 
  src="fkounter5/counter.js.php?id=sb1&mode=hidden"></script>
<body>
<a id="tooCool" href="http://www.w3junkies.com/toocool/" target="_blank"></a>

<!-- THEME STRUCTURE START -->
<div id="tema" >

  <!-- HEADER-SITE -->
  <div id="headersite">
  </div>
  <!-- LOGO -->
  <div id="logo">
    <!-- TITLE -->
    <div id="logo1"></div>
    <div id="logo2"></div>
    <div id="themeversion"></div>
  </div>
  <!-- MENU -->
  <div class="menu">
    <a href="index.php">Home</a>&nbsp;|&nbsp;<a href="index.php?mod=01_Forum">Forum</a>&nbsp;|&nbsp;<a href="index.php?mod=02_Archivio_News">Archivio News</a>&nbsp;|&nbsp;<a href="index.php?mod=03_Download">Download</a>&nbsp;|&nbsp;<a href="index.php?mod=04_Gallery">Gallery</a>&nbsp;|&nbsp;<a href="index.php?mod=05_Vecchio_Sito">Vecchio Sito</a>&nbsp;|&nbsp;<a href="index.php?mod=06_GuestBook">GuestBook</a>  </div>
  <!-- BODY OF THE PAGE -->
  <div id="outer">
    <div id="inner">
      <!-- CENTER -->
      <div id="centerbody" >
        <div class='section'>
          <div class='sectiontitle'><a title="" accesskey="0"><img src='themes/simpleblog/images/section.png' alt='Section' /></a>&nbsp;<a href='index.php?mod=none_Zeus' title="Vai alla sezione: Zeus" >Zeus</a>/</div>
					<div class='sectioncontent'><!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
  <meta content="text/html; charset=ISO-8859-1"
 http-equiv="content-type">
  <title>zeus</title>
</head>
<body>
<table style="width: 100%; text-align: left;" border="0" cellpadding="2"
 cellspacing="2">
  <tbody>
    <tr align="center">
      <td style="vertical-align: top;"><big><big><big><big><span
 style="font-weight: bold;">Z E U S</span></big></big></big></big><br>
(Aprile 2005 - Toro)<br>
      <br>
      </td>
    </tr>
    <tr align="center">
      <td style="vertical-align: top;"><img alt=""
 src="/sections/none_Zeus/zeus.jpg"
 style="width: 640px; height: 480px;"><br>
      </td>
    </tr>
    <tr>
      <td style="vertical-align: top;"><br>
Come promesso ecco i disegni e
le foto di Zeus.<br>
Lo schema &egrave; semplice ed &egrave; derivato dallo schema di Isaac
Mumford apparso qualche anno fa sulla lista beam Canadese. Lo schema di
base &egrave; tanto semplice quanto efficace ed &egrave; fatto di
quattro neuroni Nv i quali permettono di "temporizzare" gli stimoli
provenienti dai sensori di riconoscimento dell'avversario e del bordo.<br>
I neuroni del "bordo" sono quelli "interni" e vengono pilotati
direttamente dai sensori che quando attivati mettono a +Vcc gli
ingressi caricando cos&igrave; il condensatore che poi si
scaricher&agrave; secondo un tempo T determinato dal circuito RC (vedi
le "pillole beam").<br>
I sensori dell' "avversario" invece vengono attivati dal segnale degli
sharp opportunamente invertito.<br>
I componenti sono standard ad eccezione della induttanza L1 prelevata
dal circuito elettronico interno di una lampadina&nbsp; a basso consumo.<br>
      <br>
      <br style="font-family: courier new;">
      <span style="font-family: courier new;">Part&nbsp;&nbsp;&nbsp;&nbsp;
Value&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span><br
 style="font-family: courier new;">
      <br style="font-family: courier new;">
      <span style="font-family: courier new;">C1&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
47uF 16V</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">C2&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
47uF 16V</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">C3&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
470uF 16V</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">C4&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
47uF 16V</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">C5&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
47uF 16V</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">C6&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
1uF 16V</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">C7&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
1uF 16V</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">D1&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
1N4004</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">D2&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
1N4004</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">D3&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
1N4004</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">K1&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
relay 5V 2 scambi</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">K2&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
relay 5V 2 scambi</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">K3&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
relay 5V 2 scambi</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">L1&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
Induttanza </span><br style="font-family: courier new;">
      <span style="font-family: courier new;">LED1&nbsp;&nbsp;&nbsp;&nbsp;
LED rosso 5MM</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">LED2&nbsp;&nbsp;&nbsp;&nbsp;
LED rosso 5MM</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">LED3&nbsp;&nbsp;&nbsp;&nbsp;
LED rosso 5MM</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">LED4&nbsp;&nbsp;&nbsp;&nbsp;
LED rosso 5MM</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">Q1&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
2N2222A</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">Q2&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
2N2222A</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">Q3&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
2N2222A</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">Q4&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
2N2222A</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">Q5&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
2N2222A</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">Q6&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
2N2906A</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">Q7&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
2N2906A</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">R1&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
TRIMM 5K</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">R2&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
TRIMM 5K</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">R3&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
TRIMM 100K</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">R4&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
TRIMM 5K</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">R5&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
TRIMM 5K</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">R6&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
1 K</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">R7&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
1 ohm</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">R8&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
1 K</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">R9&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
1 ohm</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">R10&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
220 ohm</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">R11&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
220 ohm</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">S1&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
switch</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">SV1&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
(conn. 3 posti) QRD1114</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">SV2&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
(conn. 3 posti) QRD1114</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">SV3&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
conn. 3 posti</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">SV4&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
(conn. 3 posti) motore Solarbotics SBGM9</span><br
 style="font-family: courier new;">
      <span style="font-family: courier new;">SV5&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
(conn. 3 posti) motore Solarbotics SBGM9</span><br
 style="font-family: courier new;">
      <span style="font-family: courier new;">SV6&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
Sharp GP2Y0D340K</span><br style="font-family: courier new;">
      <span style="font-family: courier new;">SV8&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
Sharp GP2Y0D340K</span><br>
      <br>
      </td>
    </tr>
    <tr align="center">
      <td style="vertical-align: top;"><a href="/sections/none_Zeus/se.jpg"><img
 alt=""
 src="/sections/none_Zeus/se.jpg"
 style="width: 590px; height: 159px;"></a><br>
Schema elettrico (c) 2005<br><br>
      </td>
    </tr>

    <tr align="center">
      <td style="vertical-align: top;"><a href="/sections/none_zeus/sensore_bordo.png"><img
 alt=""
 src="/sections/none_Zeus/sensore_bordo.png"
 style="width: 166px; height: 255px;"></a><br>
Schema elettrico dei sensori del bordo(c) 2005<br><br>
      </td>
    </tr>

    <tr align="center">
      <td style="vertical-align: top;"><br>
      <img alt=""
 src="/sections/none_Zeus/board.jpg"
 style="width: 425px; height: 470px;"><br>
Piano di montaggio (c) 2005. I connettori SV6 e SV8 in realtà non esistono. Al loro posto vanno montati i sensori Sharp.<br>
      </td>
    </tr>
    <tr align="center">
      <td style="vertical-align: top;">
      <br>
      <img alt=""
 src="/sections/none_Zeus/zeus_sensori.jpg"
 style="width: 640px; height: 480px;"><br>
Particolare dei sensori del bordo e dell'avversario<br>
      </td>
    </tr>
    <tr align="center">
      <td style="vertical-align: top;">
      <br>
      <img alt=""
 src="/sections/none_Zeus/zeus_post.jpg"
 style="width: 640px; height: 480px;"><br>
Vista posteriore<br>
      </td>
    </tr>
  </tbody>
</table>
<br>
<br>
</body>
</html>
<br /><div align='right'><a href='print.php?mod=none_Zeus/' target='new' title="Stampa"><img src='themes/simpleblog/images/print.png' border='0' alt='print' /></a></div><hr size='1' />  </div>
				</div>      </div>
      <!-- RIGHT -->
      <div id="rightbody" >
          <div class='block'>
					<div class='blocktitle'>Cerca con Google</div>
					<div class='blockcontent'><div align="center">
<b></b>
<form action="http://www.google.com/search" method="GET" target="_blank">
  <input type="text" name="q" value="cerca nel sito" onclick="value=''">
  <input type="hidden" name="as_sitesearch" value="http://beamitaly.solarbotics.net" readonly size="0">
  <input type="submit" name="btnG"  value="Cerca">
  <br>
</form>
</div>

  </div>
				</div><br /><div class='block'>
					<div class='blocktitle'>Slide Show</div>
					<div class='blockcontent'>
<head>
	<title>Galleria di presentazione</title>
	<meta name="Owner" content="HTML.it srl" /> 
	<meta name="Author" content="HTML.it srl" />  
	<meta name="Copyright" content="HTML.it srl" />
</head>
<body >

<div align="center">


<script type="text/javascript" language="JavaScript">
<!--
var slideshow_width='144px'
var slideshow_height='108px'
var pause=3000 
var slidebgcolor="#ffffff"

var dropimages=new Array()
dropimages[0]="/sections/none_slider/img/1.jpg"
dropimages[1]="/sections/none_slider/img/2.jpg"
dropimages[2]="/sections/none_slider/img/3.jpg"
dropimages[3]="/sections/none_slider/img/4.jpg"
dropimages[4]="/sections/none_slider/img/5.jpg"
dropimages[5]="/sections/none_slider/img/6.jpg"
dropimages[6]="/sections/none_slider/img/7.jpg"
dropimages[7]="/sections/none_slider/img/8.jpg"
dropimages[8]="/sections/none_slider/img/9.jpg"
dropimages[9]="/sections/none_slider/img/10.jpg"
dropimages[10]="/sections/none_slider/img/11.jpg"
dropimages[11]="/sections/none_slider/img/12.jpg"
dropimages[12]="/sections/none_slider/img/13.jpg"
dropimages[13]="/sections/none_slider/img/14.jpg"
dropimages[14]="/sections/none_slider/img/15.jpg"
dropimages[15]="/sections/none_slider/img/16.jpg"
dropimages[16]="/sections/none_slider/img/17.jpg"
dropimages[17]="/sections/none_slider/img/18.jpg"
dropimages[18]="/sections/none_slider/img/19.jpg"
dropimages[19]="/sections/none_slider/img/20.jpg"
dropimages[20]="/sections/none_slider/img/21.jpg"
dropimages[21]="/sections/none_slider/img/22.jpg"
dropimages[22]="/sections/none_slider/img/23.jpg"
dropimages[23]="/sections/none_slider/img/24.jpg"
dropimages[24]="/sections/none_slider/img/25.jpg"
dropimages[25]="/sections/none_slider/img/26.jpg"
dropimages[26]="/sections/none_slider/img/27.jpg"
dropimages[27]="/sections/none_slider/img/28.jpg"
dropimages[28]="/sections/none_slider/img/29.jpg"
dropimages[29]="/sections/none_slider/img/30.jpg"
dropimages[30]="/sections/none_slider/img/31.jpg"
dropimages[31]="/sections/none_slider/img/32.jpg"
dropimages[32]="/sections/none_slider/img/33.jpg"
dropimages[33]="/sections/none_slider/img/34.jpg"
dropimages[34]="/sections/none_slider/img/35.jpg"


var droplinks=new Array()
droplinks[0]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[1]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[2]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[3]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[4]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[5]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[6]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[7]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[8]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[9]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[10]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[11]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[12]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[13]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[14]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[15]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[16]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[17]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[18]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[19]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[20]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[21]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[22]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[23]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[24]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[25]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[26]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[27]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[28]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[29]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[30]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[31]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[32]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[33]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"
droplinks[34]="http://beamitaly.solarbotics.net/index.php?mod=04_Gallery"

var preloadedimages=new Array()
for (p=0;p<dropimages.length;p++){
preloadedimages[p]=new Image()
preloadedimages[p].src=dropimages[p]
}

var ie4=document.all
var dom=document.getElementById

if (ie4||dom)
document.write('<div style="position:relative;width:'+slideshow_width+';height:'+slideshow_height+';overflow:hidden"><div id="canvas0" style="position:absolute;width:'+slideshow_width+';height:'+slideshow_height+';background-color:'+slidebgcolor+';left:-'+slideshow_width+'"></div><div id="canvas1" style="position:absolute;width:'+slideshow_width+';height:'+slideshow_height+';background-color:'+slidebgcolor+';left:-'+slideshow_width+'"></div></div>')
else
document.write('<a href="javascript:rotatelink()"><img name="defaultslide" src="'+dropimages[0]+'" border=0></a>')

var curpos=parseInt(slideshow_width)*(-1)
var degree=10
var curcanvas="canvas0"
var curimageindex=linkindex=0
var nextimageindex=1

function movepic(){
if (curpos<0){
curpos=Math.min(curpos+degree,0)
tempobj.style.left=curpos+"px"
}
else{

clearInterval(dropslide)
nextcanvas=(curcanvas=="canvas0")? "canvas0" : "canvas1"
tempobj=ie4? eval("document.all."+nextcanvas) : document.getElementById(nextcanvas)
var slideimage='<img src="'+dropimages[curimageindex]+'" border=0>'
tempobj.innerHTML=(droplinks[curimageindex]!="")? '<a href="'+droplinks[curimageindex]+'">'+slideimage+'</a>' : slideimage
nextimageindex=(nextimageindex<dropimages.length-1)? nextimageindex+1 : 0
setTimeout("rotateimage()",pause)
}
}

function rotateimage(){
if (ie4||dom){
resetit(curcanvas)
var crossobj=tempobj=ie4? eval("document.all."+curcanvas) : document.getElementById(curcanvas)
crossobj.style.zIndex++
var temp='setInterval("movepic()",50)'
dropslide=eval(temp)
curcanvas=(curcanvas=="canvas0")? "canvas1" : "canvas0"
}
else
document.images.defaultslide.src=dropimages[curimageindex]
linkindex=curimageindex
curimageindex=(curimageindex<dropimages.length-1)? curimageindex+1 : 0
}

function rotatelink(){
if (droplinks[linkindex]!="")
window.location=droplinks[linkindex]
}

function resetit(what){
curpos=parseInt(slideshow_width)*(-1)
var crossobj=ie4? eval("document.all."+what) : document.getElementById(what)
crossobj.style.left=curpos+"px"
}

function startit(){
var crossobj=ie4? eval("document.all."+curcanvas) : document.getElementById(curcanvas)
crossobj.innerHTML='<a href="'+droplinks[curimageindex]+'"><img src="'+dropimages[curimageindex]+'" border=0></a>'
rotateimage()
}

if (ie4||dom)
window.onload=startit
else
setInterval("rotateimage()",pause)

//-->
</script>

</div>
</body>
</html>
  </div>
				</div><br /><div class='block'>
					<div class='blocktitle'>Progetti</div>
					<div class='blockcontent'><a href="index.php?mod=none_INDICE_PROGETTI">INDICE PROGETTI</a>
<br>
<a href="index.php?mod=none_Hulk">greybear</a>
<br>
<a href="index.php?mod=none_Luciano">Luciano</a>
<br>
<a href="index.php?mod=none_ZeroFroze">ZeroFroze</a>
<br>
<a href="index.php?mod=none_c3po">c3po</a>
<br>
<a href="index.php?mod=none_Robot_CACCIATORI">Robot Cacciatori</a>
<br>
<a href="index.php?mod=none_GreyWalter">Tartaruga di G.Walter</a>
<br>

  </div>
				</div><br /><div class='block'>
					<div class='blocktitle'>Teoria BEAM</div>
					<div class='blockcontent'><a href="index.php?mod=none_Microcore_e_Neuroni">Microcore e Neuroni</a>
<br>
<a href="index.php?mod=none_Beam_in_Pillole">Beam in Pillole</a>
<br>
<a href="index.php?mod=none_Applicazioni">Applicazioni</a>
<br>
<a href="index.php?mod=none_Elettronica">Appunti di Robotica</a>
<br>
  </div>
				</div><br /><div class='block'>
					<div class='blocktitle'>Varie</div>
					<div class='blockcontent'><a href="index.php?mod=none_Dove_Comprare">Dove Comprare</a>
<br>
<a href="index.php?mod=none_Recensioni_Robofeste">Recensioni Robofeste</a>
<br>
<a href="index.php?mod=none_Minisumo">Minisumo</a>
<br>
<a href="index.php?mod=none_Le_Parole_Difficili">Le Parole Difficili</a>
<br>
  </div>
				</div><br /><div class='block'>
					<div class='blocktitle'>I nostri Amici</div>
					<div class='blockcontent'><a href="http://www.minisumo.net"><img src="blocks/dx/none_minisumo.net11.png" height="21" width="127"></a><br>
<a href="http://www.gammitalia.org"><img src="blocks/dx/none_gamm.png" height="39" width="127"></a><br>
<a href="http://roboforum.altervista.org"><img src="blocks/dx/none_roboforum.png" height="33" width="127"></a><br>
<a href="http://www.robot-italy.net"><img src="blocks/dx/none_robot-italy-small.png" height="26" width="127"></a><br>
  </div>
				</div><br /><div class='block'>
					<div class='blocktitle'>Servizi</div>
					<div class='blockcontent'><a href="index.php?mod=none_Segnala_News">Segnala News</a><br>
<a href="index.php?mod=none_Search">Ricerca</a><br>  </div>
				</div><br /><div class='block'>
					<div class='blocktitle'>Ingresso Sito</div>
					<div class='blockcontent'><div align="center">
	<form action="index.php?mod=none_Login" method="post">
	<input type="hidden" name="action" value="login" />
	<input type="hidden" name="from" value="home" />
	<label for="username">Nome utente:</label><br />
	<input alt="username" name="nome" size="10" id="username" /><br />
	<label for="password">Password</label>:<br />
	<input alt="password di accesso" name="logpassword" type="password" size="10" id="password" /><br /><div style="margin:1em;"><label for="rememberlogin">Ricorda login</label><input type="checkbox" alt="remember_login" name="rememberlogin" id="rememberlogin" /><br /></div><input type="submit" value="Entra" />
	</form>Non sei ancora registrato?<br /><a href="index.php?mod=none_Login&amp;action=visreg" title="Registrati ora!"><b>Registrati ora!</b></a><div style='padding-left:0.5em;'></div></div>  </div>
				</div><br /><div class='block'>
					<div class='blocktitle'>Utenti</div>
					<div class='blockcontent'><b>Persone&nbsp;on-line:</b><br /><img src="images/useronline/group-admins.gif" alt="admins" />&nbsp;<b>0</b>&nbsp;amministratori<br /><img src="images/useronline/group-users.gif" alt="users" />&nbsp;<b>0</b> utenti<br /><img src="images/useronline/group-guests.gif" alt="guests" />&nbsp;<b>1</b> ospiti<br />  </div>
				</div><br /><div class='block'>
					<div class='blocktitle'>Statistiche</div>
					<div class='blockcontent'>Visite: 21537 <br>
<center><a href="index.php?mod=none_Statistiche">Statistiche</a></center>

  </div>
				</div><br />      </div>
      <!-- CLEAR -->
      <div class="clr">
      </div>
    </div>
  </div>
  <!-- FOOTER-SITE -->
  <div id="footersite" >
  </div>
  <!-- CLEAR -->
  <div class="clr">
  </div>

<!-- THEME STRUCTURE END -->
</div>
<div class="footer" align="center">
  <a href="http://www.flatnuke.org/" target="_blank" title="FlatNuke">
    <img align="middle" border="0" src="images/validate/flatnuke_powered.png" alt="FlatNuke" /></a> |
  <a href="http://validator.w3.org/check/referer" target="_blank" title="Valid HTML 4.01!">
    <img align="middle" border="0" src="images/validate/valid_html401.png" alt="Valid HTML 4.01!" /></a> |
  <a href="http://jigsaw.w3.org/css-validator/check/referer" target="_blank" title="Valid CSS!">
    <img align="middle" border="0" src="images/validate/valid_css.png" alt="Valid CSS!" /></a> |
  <a href="misc/backend.xml" target="_blank" title="Get RSS 2.0 Feed">
    <img align="middle" border="0" src="images/validate/rss20_powered.png" alt="Get RSS 2.0 Feed" /></a> |
  <a href="mailto:mettere_un_post_nel_forum" title="Site admin: greybear">
    <img align="middle" border="0" src="images/validate/email.png" alt="Mail me!" /></a>
  <br />
  <small>
    This is a free software released under the GNU General Public License.	<br />
	Page generated in 0.0158 seconds.  </small>
</div>
</body>
</html>
