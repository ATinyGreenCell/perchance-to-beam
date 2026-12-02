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
<div align='center'><h3>none_Symet</h3><br /><table width='90%'><tr><td><font size='3'><!DOCTYPE doctype PUBLIC "-//w3c//dtd html 4.0 transitional//en">
<html>



<head>
    
  <meta http-equiv="Content-Type"
 content="text/html; charset=iso-8859-1">
    
  <meta name="GENERATOR"
 content="Mozilla/4.76 [en] (Win98; U) [Netscape]">
    
  <meta name="FORMATTER" content="Arachnophilia 4.0">
  <title>Rainbow Maker</title>
</head>
  <body text="#000000" bgcolor="#ffcc33" link="#0000ff" vlink="#800080"
 alink="#ff0000">
  
  
<div align="center"><font color="#ff6600"><big><big><big><b> 
R a i n b o w      M a k e r
</b></big></big></big></font><br>
        </div>

<center> 
<h1> <font size="+1">ovvero:</font></h1>
</center>
  
<center> 
<h1> <font size="+2">Il mio Symet</font></h1>
</center>
  
<center><b><font size="-1">(nato il 31.12.2001 - Capricorno)</font></b> 
<p><img src="sections/none_Symet/rainbow320.jpg" hspace="2" vspace="2" border="2"
 height="200" width="320">
 <br>
<font face="Comic Sans MS">Questo &egrave; l'effetto arcobaleno generato</font> 
<br>
<font face="Comic Sans MS">dal CD su cui &egrave; costruito il mio symet.</font></p>
</center>
  
<p><br>
 
<table border="1" width="100%" bgcolor="#99ff99">
 <tbody>
    <tr>
 <td colspan="2"> 
      <center><a href="sections/none_Symet/symet_schem.gif"><img src="sections/none_Symet/symet_schem.gif" height="324" width="392"></a>
 <br>
Il Symet non &egrave; un mio progetto. Questa versione con CD s&igrave;,
anche se non posso dire di essere stato il primo ad usare tale supporto al
posto dei condensatori elettrolitici. 
      <p><b><center>Principio di funzionamento</center></b>
	<br>
	<br>
Il condensatore si carica fino a che il transistor PNP riceve in base abbastanza corrente dallo zener e va in conduzione tra collettore ed emettitore. Quindi si attiva anche il transistor NPN ed il condensatore si scarica attraverso il motore. Non appena il transistor NPN va in conduzione, la resistenza da 2,2K inizia a dare corrente alla base del transistor PNP ed il circuito si attiva. Quando la tensione del condensatore scende sotto 1 volt circa, il transistor PNP torna in interdizione, conseguentemente anche il transistor NPN si interdice e disconnette il motore dal condensatore che torna a caricarsi di nuovo.

Con il condensatore scarico il circuito è in condizione di riposo con tutti i componenti non attivi o in conduzione.
Tramite la cella solare il condensatore inizia a caricarsi ed inizia ad applcarsi una certa differenza di potenziale sullo zener tramite il motore e la resistenza. 
Questo non va in conduzione perchè la tensione ai suoi capi non è sufficiente ed i transistor non vanno in conduzione. Quello PNP perchè la base è messa a Vcc tramite il motore e la resistenza, quello NPN perchè ha la base isolata.
Non appena il condensatore raggiunge la tensione di conduzione dello zener, quest'ultimo va in conduzione mettendo la base del transistor PNP ad una tensione negativa rispetto l'emettitore. In questo modo il transistor PNP va in conduzione tra emettitore e collettore.
Questo fa si che la base del transistor NPN venga messa ad una tensione positiva rispetto l'emettitore e lo stesso va perciò in conduzione tra emettitore e collettore.
Questo chiude il condensatore sui capi del motore facendo circolare corrente dentro di esso.
Il transistor NPN però mette verso massa anche la resistenza che provvederà a far scorrere corrente in base al transistor PNP anche quando lo zener uscirà dalla conduzione a causa dell'abbassamento di tensione del condensatore.
In questo modo la conduzione dei due transistor continuerà fintanto che la tensione ai capi del condensatore non scenderà sotto 1 volt.
A questo punto il transistor PNP si interdirà e di conseguenza anche quello NPN.
Da qui in poi ricomincia il ciclo descritto prima.

      </p>
      </center>
 <b><u><font size="-1">Note:</font></u></b> <br>
      <font size="-1">I transistor e i diodi possono essere sostituiti da
equivalenti. La resistenza pu&ograve; essere anche da 3,3Kohm. Il condensatore
pi&ugrave; &egrave; grande, pi&ugrave; lungo &egrave; il periodo di carica
ma anche di funzionamento del Symet prima della successiva ricarica. Se togliamo 
D2 e/o D3, intensifichiamo&nbsp; i cicli on/off del motore, diminuendone anche
la durata. Il circuito pu&ograve; essere montato su una basetta di bachelite
con 5 contatti paralleli.</font> 
      <center><b><font size="-1">Il modello funziona solo se illuminato da
luce sufficiente, in estate, al sole o sotto una lampada sufficientemente
luminosa.</font></b></center>
 </td>
  <td><b><u>Elenco dei componenti:</u></b> 
      <p><font face="Gill Sans">R1 = 2.2 Kohm - 1/4 Watt - 5%</font> <br>
      <font face="Gill Sans">C1= 0.1 Farad - 5.5 Volt</font> <br>
      <font face="Gill Sans">D1= Led intermittente rosso</font> <br>
      <font face="Gill Sans">D2= 1N4004</font> <br>
      <font face="Gill Sans">D3= 1N4004</font> <br>
      <font face="Gill Sans">Q1= 2N2222A (NPN)</font> <br>
      <font face="Gill Sans">Q2 = 2N2907A (PNP)</font> <br>
      <font face="Gill Sans">M1 = motore in c.c. prelevato da un lettore per
cdrom</font> <br>
      <font face="Gill Sans">SC1= pannellino solare da 5 Volt tipo Panasonic 
BP-373334 o equiv.</font> <br>
      <font face="Gill Sans">CD= un qualsiasi cdrom&nbsp; <b>;-)</b></font> 
      </p>
      <p>&nbsp;</p>
      </td>
 </tr>
 
  </tbody>
</table>
  <br>
&nbsp; 
<table border="1" width="100%" bgcolor="#c0c0c0">
 <tbody>
    <tr>
 <td><img src="sections/none_Symet/symet_cs.gif" height="237" width="309">
      </td>
  <td> 
      <center><b><u>Circuito stampato del Symet</u></b></center>
  
      <p>Questo &egrave; il c.s. del symet, ritagliato dal circuito elettronico 
di comando del lettore cdrom. Anche il condensatore C1 &egrave; stato recuperato 
dallo stesso circuito. I numeri servono come riferimento nel montaggio dei
      <u>componenti</u> relativi allo schema elettrico <u>che sono montati 
"in aria"</u>.</p>
      </td>
 </tr>
 
  </tbody>
</table>
  <br>
&nbsp; </p>
<center>
<table border="1" cols="2" width="100%" bgcolor="#ff9900">
 <tbody>
    <tr align="left" valign="top">
 <td align="left" valign="top"> 
      <center><img src="sections/none_Symet/symet1.jpg" height="200" width="320">
 <br>
Vista laterale. Si possono notare i componenti elettronici ed il led sormontati
dal pannellino solare incollato tramite biadesivo al condensatore (verde
chiaro) montato orizzontalmente.</center>
 </td>
  <td> 
      <center><img src="sections/none_Symet/symet2.jpg" height="200" width="320">
 <br>
Vista laterale ravvicinata (ma anche sfuocata).</center>
  
      <p>&nbsp;</p>
      </td>
 </tr>
  <tr align="center" valign="top">
 <td valign="top"> 
      <center><img src="sections/none_Symet/symet3.jpg" height="200" width="320">
 <br>
Vista inferiore del symet. Possiamo notare il motore fissato con tre viti
ed il pignone che fuoriesce dal basso.</center>
 </td>
  <td> 
      <center><img src="sections/none_Symet/symet4.jpg" height="200" width="320">
 <br>
Vista da sopra del pannellino solare. Possiamo notare che il CD a causa dell'albero
del motore che fuoriesce, &egrave; inclinato di circa 5 gradi.</center>
 </td>
 </tr>
 
  </tbody>
</table>
</center>
  <br>
&nbsp; 
<center> 
<p><u><font face="Footlight MT Light"><font color="#000000"><a
 href="index.php">homepage</a></font></font></u></p>
</center>
  <br>
</body>
</html>
</font></td></tr></table><br /><br /><small>Articolo tratto da: <b>BeamItaly</b> - <a href="http://beamitaly.solarbotics.net/">http://beamitaly.solarbotics.net/</a><br />URL di riferimento: <a href="http://beamitaly.solarbotics.net/index.php?mod=none_Symet">http://beamitaly.solarbotics.net/index.php?mod=none_Symet</a></small></div>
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
