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
<div align='center'><h3>none_ZeroFroze</h3><br /><table width='90%'><tr><td><font size='3'><!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
  <meta http-equiv="content-type"
 content="text/html; charset=ISO-8859-1">
  <title>ZeroFroze_Symet</title>
</head>
<body>
<table cellpadding="2" cellspacing="2" border="1"
 style="text-align: left; width: 100%;">
  <tbody>
    <tr align="center">
      <td style="vertical-align: top;"><big><big><big><span
 style="font-weight: bold;">Il Symet di ZeroFroze</span></big></big></big><br>
      <br>
      <br>
      <div
 style="text-align: justify; color: rgb(0, 0, 102); font-weight: bold;">
      <div
 style="text-align: center; color: rgb(0, 0, 0); font-weight: bold; font-family: helvetica,arial,sans-serif;">Ragazzi,
ecco la prima realizzazione di Zero Froze.<br>
      <br>
      </div>
      <span
 style="color: rgb(0, 0, 0); font-family: helvetica,arial,sans-serif; font-weight: normal;">Devo
dire che la realizzazione &egrave; eccellente ed anche il resoconto
&egrave; ben fatto, non &egrave; pedante e visualizza molto bene in
pochi passi la sequenza delle fasi realizzative. Che dire di
pi&ugrave;? Il symet &egrave; un ottimo inizio perch&egrave; &egrave;
una componente fondamentale di un robot beam solare e ZeroFroze lo ha
realizzato con estrema perizia.</span><br>
      </div>
      <br>
      <br>
      </td>
    </tr>
    <tr align="center">
      <td style="vertical-align: top;">
      <div style="text-align: center;"><br>
Fri, 10 Sep 2004 11:54:00 +0200
      </div>
      <br>
      <div style="text-align: justify;"><br>
Ciao Greybear, come promesso ti invio qualche fotografia e una breve
descrizione della mia prima creatura :) il Symet ZF01.<br>
      </div>
      <br>
      <img src="sections/none_ZeroFroze/819f05b.jpg" width="514" height="313" alt="819f05b.jpg"><br>
      <div style="text-align: justify;">Questo &egrave; il semplice
circuito che d&agrave; vita al Symet, &egrave; un solar engine ed
usa come "interruttore" un fled (led lampeggiante), quando nei
4 condensatori si raggiunge una tensione di circa 2.4V il fled fa
passare
la corrente attraverso i transistor e quindi attiva il motore. <br>
      </div>
      <br>
      <img src="sections/none_ZeroFroze/819f141.jpg" width="600" height="450" alt="819f141.jpg"><br>
      <br>
      <div style="text-align: justify;">Il valore di C1 e di R1 li ho
trovati facendo varie prove su bread board,
scegliendo cos&igrave; i valori che davano al symet un movimento
pi&ugrave; continuo;
il tutto &egrave; alimentato da una cella solare di dimensioni
ridottisime ( 24
x 22 mm) e che fornisce un massimo di 3.5V / 6mA.<br>
Il Symet ZF01 non &egrave; certo un mostro di velocit&agrave;, avrei
potuto usare una
cella solare pi&ugrave; potente, ma volevo farlo il pi&ugrave; piccolo
possibile.<br>
Comunque per essere la mia prima creazione sono pi&ugrave; che
sooddisfatto.<br>
      </div>
      <br>
      <img src="sections/none_ZeroFroze/819f2be.jpg" width="600" height="450" alt="819f2be.jpg"><br>
      <br>
      <div style="text-align: justify;">Il tutto &egrave; free formed,
il che ha comportato non poche difficolt&agrave; nell'
eseguire le saldature. <br>
Da notare che il telaio del motore viene usato come collegamento ( - ),
mentre l'anello di ferro superiore viene usato come collegamento ( +
).<br>
      </div>
      <br>
      <img src="sections/none_ZeroFroze/819f41c.jpg" width="600" height="450" alt="819f41c.jpg"><br>
      <br>
E per concludere un paio di foto del Symet completo.<br>
      <br>
      <img src="sections/none_ZeroFroze/819f61b.jpg" width="600" height="450" alt="819f61b.jpg"><br>
      <br>
      <br>
      <img src="sections/none_ZeroFroze/ZF01_6.jpg" width="600" height="450" alt="ZF01_6.jpg"><br>
      <br>
Grazie ancora per i preziosi consigli che mi hai dato per
costruirlo.<br>
      <br>
      <br>
      </td>
    </tr>
  </tbody>
</table>
<br>
</body>
</html>
</font></td></tr></table><br /><br /><small>Articolo tratto da: <b>BeamItaly</b> - <a href="http://beamitaly.solarbotics.net/">http://beamitaly.solarbotics.net/</a><br />URL di riferimento: <a href="http://beamitaly.solarbotics.net/index.php?mod=none_ZeroFroze">http://beamitaly.solarbotics.net/index.php?mod=none_ZeroFroze</a></small></div>
<script type="text/javascript" language="javascript1.2">
<!--
// Do print the page
if (typeof(window.print) != 'undefined') {
    window.print();
    }
    //-->
    </script>

</body>
</html>
