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
          <div class='sectiontitle'><a title="" accesskey="0"><img src='themes/simpleblog/images/section.png' alt='Section' /></a>&nbsp;<a href='index.php?mod=none_Microbrain' title="Vai alla sezione: Microbrain" >Microbrain</a>/</div>
					<div class='sectioncontent'>
<html>




<head>
            
  <meta http-equiv="Content-Type"
 content="text/html; charset=iso-8859-1">
            
  <meta name="GENERATOR"
 content="Mozilla/4.79 [en] (Win98; U) [Netscape]">
            
  <meta name="FORMATTER" content="Arachnophilia 4.0">
            
  <meta name="Author" content="dmancini">
  <title>brainy</title>
</head>
  <body text="#000000" bgcolor="#ccffff" link="#0000ff" vlink="#800080"
 alink="#ff0000" background="../../_jpg/block-appunti.gif">
      
<blockquote>      
      <center><b><font face="Verdana"><font color="#3333ff"><font
 size="+4">uBrain</font></font></font></b> </center>
        <br>
               
      <center><b><font face="Verdana"><font color="#3333ff"><font
 size="-2">microBrain (22/04/2002)</font></font></font></b>             
 
      <p><b><font face="Verdana"><font color="#000099">ALIMENTATORE PER MODELLI 
 BIOCIBERNETICI</font></font></b></p>
        </center>
               
      <p align="justify"><font face="Verdana">Un esempio di alimentatore
per modelli biocibernetici &egrave; il seguente.&nbsp; Esso &egrave; formato
da una batteria ricaricabile che pu&ograve; essere di qualsiasi tipo (NiCd,
NiMh, Lion) <b>B1 </b>, da una cella fotovoltaica <b>SC1 </b>e da un diodo
rettificatore a bassa perdita <b>D3 </b>.</font> <br>
        <font face="Verdana">Quando la luce che colpisce la cella fotovoltaica 
 genera una tensione superiore a quella della batteria ricaricabile, una corrente
scorre verso la batteria ricaricandola, quando la tensione generata dalla
cella fotovoltaica &egrave; inferiore a quella della batteria, il diodo impedisce
che la corrente fluisca in senso inverso scaricando la batteria.</font> 
     </p>
        <font face="Verdana">Dall&#8217;alimentatore fuoriescono anche due testpoint 
 ( <font size="-2">non segnati sullo schema </font>) che servono al circuito 
 generatore di stimoli della fame e del fototropismo.</font> <br>
        <font face="Verdana">La tabella che spiega il funzionamento di questo 
 circuito &egrave; la seguente:</font> <br>
               
      <p>&nbsp; <br>
  &nbsp; </p>
               
      <center>              
      <table border="1" cols="5" width="80%" bgcolor="#66ffff">
   <tbody>
            <tr>
   <td bgcolor="#66ffff">                           
            <center><b>Caso&nbsp;</b></center>
   </td>
    <td>                           
            <center><b>Batt (in)&nbsp;</b></center>
   </td>
    <td>                           
            <center><b>Cell (in)&nbsp;</b></center>
   </td>
    <td>                           
            <center><b>Cammina (out)&nbsp;</b></center>
   </td>
    <td>                           
            <center><b>Cerca Luce (out)&nbsp;</b></center>
   </td>
   </tr>
    <tr>
   <td>                           
            <center><b>1&nbsp;</b></center>
   </td>
    <td>                           
            <center><b>0&nbsp;</b></center>
   </td>
    <td>                           
            <center><b>0&nbsp;</b></center>
   </td>
    <td>                           
            <center><b>1&nbsp;</b></center>
   </td>
    <td>                           
            <center><b>1&nbsp;</b></center>
   </td>
   </tr>
    <tr>
   <td>                           
            <center><b>2&nbsp;</b></center>
   </td>
    <td>                           
            <center><b>1&nbsp;</b></center>
   </td>
    <td>                           
            <center><b>0&nbsp;</b></center>
   </td>
    <td>                           
            <center><b>1&nbsp;</b></center>
   </td>
    <td>                           
            <center><b>0&nbsp;</b></center>
   </td>
   </tr>
    <tr>
   <td>                           
            <center><b>3&nbsp;</b></center>
   </td>
    <td>                           
            <center><b>0&nbsp;</b></center>
   </td>
    <td>                           
            <center><b>1&nbsp;</b></center>
   </td>
    <td>                           
            <center><b>0&nbsp;</b></center>
   </td>
    <td>                           
            <center><b>X&nbsp;</b></center>
   </td>
   </tr>
    <tr>
   <td>                           
            <center><b>4&nbsp;</b></center>
   </td>
    <td>                           
            <center><b>1&nbsp;</b></center>
   </td>
    <td>                           
            <center><b>1&nbsp;</b></center>
   </td>
    <td>                           
            <center><b>1&nbsp;</b></center>
   </td>
    <td>                           
            <center><b>0&nbsp;</b></center>
   </td>
   </tr>
                     
        </tbody>              
      </table>
        </center>
               
      <p align="justify"><font face="Verdana">Nei campi <b>Cell </b>e <b>Batt
       </b>il simbolo <b>0 </b>(zero) significa <b>&#8220;scarso livello di tensione&#8221;
       </b>mentre il simbolo <b>1 </b>(uno) significa <b>&#8220;sufficiente livello
 di tensione&#8221; </b>(ad esempio batteria carica).</font> </p>
               
      <p align="justify"><font face="Verdana">Nei campi <b>Cammina </b>e
      <b>Cerca Luce </b>(tropismo) il simbolo <b>1 </b>(uno) significa <b>&#8220;esegui
 il comando&#8221; </b>e quindi <b>&#8220;puoi camminare&#8221; </b>e/o <b>&#8220;dirigiti verso
la  luce&#8221; </b>(fototropismo positivo) mentre il simbolo 0 (zero) significa
      <b>&#8220;fermati&#8221;        </b>o <b>&#8220;non ho pi&ugrave; bisogno della luce,
stanne lontano&#8221; </b>.</font>        </p>
               
      <p align="justify"><font face="Verdana">Questo porta il modello biocibernetico
 ad avere quattro comportamenti legati al bisogno di nutrirsi per non morire.</font> 
       </p>
               
      <p align="justify"><font face="Verdana">Il secondo caso rappresenta
 il momento di vita normale in cui il modello ha la &#8220;pancia piena&#8221; (batteria
 carica) e quindi ha la capacit&agrave; di camminare ma non cerca il cibo
(luce) perch&eacute; &egrave; &#8220;sazio&#8221; ed anzi la rifugge come se ne avesse
fatto indigestione.</font> </p>
               
      <p align="justify"><font face="Verdana">A questa situazione seguir&agrave;
 prima o poi la condizione numero uno, dove la pancia &egrave; vuota (batteria
 quasi scarica) e non c&#8217;&egrave; abbastanza cibo (luce), perci&ograve; il
modello cammina per ricercare di cibo (luce) e lo fa avendo un fototropismo
positivo, quindi va verso di essa per poter riempire la pancia.</font> </p>
               
      <p align="justify"><font face="Verdana">Prima o poi si trover&agrave;
 (si spera per lui) nella condizione numero tre dove c&#8217;&egrave; abbondaza
di cibo (luce) e quindi si fermer&agrave; per ricaricare le batterie. In
questo caso il fototropismo non ha importanza in quanto &egrave; fermo e
lo rester&agrave; fino a che non sar&agrave; sazio o ritorner&agrave; nella
prima condizione per mancanza di luce.</font> </p>
               
      <p align="justify"><font face="Verdana">Nel momento in cui la batteria
 sar&agrave; carica il modello si trover&agrave; nella quarta condizione
in  cui riprender&agrave; la vita normale (camminare) e andr&agrave; via
dalla  luce (fototropismo negativo) perch&eacute; ormai non ne ha pi&ugrave;
bisogno.</font>        </p>
        <font face="Verdana">Se vogliamo scriverne le equazioni booleane, 
possiamo  dire che:</font> <br>
               
      <p>&nbsp; </p>
               
      <center>              
      <table border="1" cols="1" width="450" bgcolor="#ffff99">
   <tbody>
            <tr>
   <td><big><tt><b><font size="-1"><big>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; 
 ____&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  _ <br>
             </big></font></b><b><font size="-1"><big>Cammina(Cell,Batt)
 = Cell + Batt&nbsp;&nbsp;&nbsp; Y(A,B) = A+B</big></font></b><br>
             <b><font size="-1"><big>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
 ____&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
&nbsp;&nbsp;&nbsp;  _</big></font></b><br>
             <b><font size="-1"><big>Tropismo(Cell,Batt)  = Batt&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
&nbsp;&nbsp;&nbsp; Y(A,B) = B</big></font></b></tt></big><br>
             </td>
            </tr>
                   
        </tbody>              
      </table>
        </center>
                      
      <center>              </center>
                      
      <center>              </center>
                      
      <center>              </center>
                      
      <center>              </center>
               
      <p><font face="Courier New,Courier">&nbsp;</font>&nbsp;</p>
       
      <p><font face="Verdana">E quindi possiamo disegnarne lo schema elettrico:</font></p>
               
      <center>               
      <p>
<a href="/sections/none_Microbrain/ubrain_se.jpg"><img src="/sections/none_Microbrain/ubrain_se.jpg" height="165" width="305">
      </a></p>
      </center>
               
      <p align="justify"><font face="Verdana">I due trimmer VR1 e VR2 servono
 per modificare la soglia di intervento. E' da notare che questo circuito
ha bisogno di adattamenti nel caso che la batteria superi i 6Volt e quindi
vada al di fuori delle possibilit&agrave; dei circuiti TTL funzionanti a
5Volt.</font>       <br>
        <font face="Verdana">E' evidente inoltre che non essendoci circuiti 
 di soglia precisi, tutte le regolazioni e gli interventi potranno sembrare, 
 a volte, regolati pi&ugrave; dal caso che dalla logica.</font> </p>
        <font face="Verdana">Concludendo possiamo dire che questo alimentatore 
 a carica solare integra una logica a basso livello di tipo istintivo necessario 
 alla mera sopravvivenza, formata se vogliamo, da due soli neuroni di tipo 
       <b>Nu </b>(neural net) anche se in questo caso non c'&egrave; propagazioni
 di impulsi ma di stati logici.</font> <br>
               
      <p>&nbsp; <br>
  &nbsp; <br>
   <br>
   </p>
               
      <center>               
      <p><b><u><font face="Verdana">Qui sotto possiamo vedere il circuito
 completo.</font></u></b> </p>
               
      <p><a href="/sections/none_Microbrain/ubrain_alim_se.jpg"><img src="/sections/none_Microbrain/ubrain_alim_se.jpg" height="263" width="348">
   </a></p>
               
      <p><b><u><font face="Verdana">... e la foto del prototipo sotto test.</font></u></b> 
       </p>
        </center>
        <br>
               
      <center>              
      <p>&nbsp; </p>
               
      <p><a ref="/sections/none_Microbrain/ubrain.jpg"><img src="/sections/none_Microbrain/ubrain.jpg" height="200" width="320">
        </p>
        </center>
               
      <p align="justify"><font face="Verdana">E' sottinteso che all'alimentazione
 solare possiamo sostituire qualsiasi forma di energia, inclusa una presa
di corrente a 6Volt per la batteria a 5Volt e cos&igrave; via. La fantasia
in questo caso non ha limiti.</font> <br>
        <font face="Verdana">Non ho volutamente usato un OR (7432) al posto 
 dei due diodi per poter risparmiare un micrologico. Al posto del 7404 possiamo 
 usare un 7414 che forse funziona anche meglio.</font> <br>
        <font face="Verdana">Se poi vogliamo possiamo farne una variante
usando  un 7428 completo (quadruplo NOR).</font> </p>
        <font face="Verdana"><b>P.S.</b> Il grosso elettrolitico che si vede 
 in foto serve per simulare la batteria, che se montata sotto test avrebbe 
 avuto tempi di ricarica troppo lunghi.</font> <br>
               
      <p>&nbsp; <br>
  &nbsp; <br>
   <br>
   </p>
               
      <center>               
      <p><b><u><font face="Footlight MT Light"><font color="#000000"><a
 href="index.php">homepage</a></font></font></u></b></p>
        </center>
        <br>
  </blockquote>
               <br>
 <br>
</body>
</html>
<br /><div align='right'><a href='print.php?mod=none_Microbrain/' target='new' title="Stampa"><img src='themes/simpleblog/images/print.png' border='0' alt='print' /></a></div><hr size='1' />  </div>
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
					<div class='blockcontent'><b>Persone&nbsp;on-line:</b><br /><img src="images/useronline/group-admins.gif" alt="admins" />&nbsp;<b>0</b>&nbsp;amministratori<br /><img src="images/useronline/group-users.gif" alt="users" />&nbsp;<b>0</b> utenti<br /><img src="images/useronline/group-guests.gif" alt="guests" />&nbsp;<b>2</b> ospiti<br />  </div>
				</div><br /><div class='block'>
					<div class='blocktitle'>Statistiche</div>
					<div class='blockcontent'>Visite: 21518 <br>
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
	Page generated in 0.0183 seconds.  </small>
</div>
</body>
</html>
