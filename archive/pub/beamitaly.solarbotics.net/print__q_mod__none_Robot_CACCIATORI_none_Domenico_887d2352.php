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
<div align='center'><h3>/none_Robot_CACCIATORI/none_Domenico</h3><br /><table width='90%'><tr><td><font size='3'><!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
  <meta content="text/html; charset=ISO-8859-1"
 http-equiv="content-type">
  <title>Robot Cacciatore di Palline</title>
</head>
<body>
<div style="text-align: center; font-family: courier new;"><span
 style="font-weight: bold;">Robot Cacciatore categoria BEAM</span><br>
<span style="font-weight: bold;">Domenico Mancini</span><br>
<span style="font-weight: bold;">Roma 6-2-2005 (Rev.12-2-2005)</span><br>
<span style="font-weight: bold;"></span></div>
<span style="font-weight: bold; font-family: courier new;"><br>
<br>
Introduzione</span><br style="font-family: courier new;">
<br style="font-family: courier new;">
In questo scritto vi presento il progetto, in realt&agrave; non molto
dettagliato ma sufficiente, di un robot cacciatore di palline
presentato alla robofesta di Pisa del 15 gennaio 2005. Il robot ha la
caratteristica
di cercare in modo random le palline nel campo di gara (vedi sezione
Regolamento) e, una volta trovata, la ingloba nel telaio trasportandola
fino al luogo di raccolta. A questo punto la rilascia, indietreggia e
torna alla ricerca di un'altra pallina. Al momento non &egrave;
presente la sezione ottica di tracking e tutto &egrave; fatto usando
sensori meccanici.<br style="font-family: courier new;">
<br>
<table style="width: 100%; text-align: left;" border="0" cellpadding="2"
 cellspacing="2">
  <tbody>
    <tr align="center">
      <td style="vertical-align: top;"><img alt=""
 src="sections/none_Robot_CACCIATORI/none_Domenico/cacciatorefinito.jpg"
 style="width: 640px; height: 480px;"><br>
      <br>
      </td>
    </tr>
    <tr>
      <td style="vertical-align: top;"><span style="font-style: italic;">Fig.1
- Si possono vedere i tre sensori di navigazione, uno dei due sensori
della zona raccolta ed in basso dentro il robot&nbsp; in posizione
orizzontale, il sensore per la pallina. Si vede anche il secondo vano
batterie per l'alimentazione del solenoide.</span><br>
      </td>
    </tr>
  </tbody>
</table>
<br>
<br>
<br style="font-family: courier new;">
<span style="font-weight: bold; font-family: courier new;">Caratteristiche</span><br
 style="font-family: courier new;">
<br style="font-family: courier new;">
Telaio in lamiera metallica forata (catalogo Opitec) con circuito
stampato millefori portante.<br>
Motoriduttori standard (catalogo Solarbotics) con ruote da 65mm.<br>
Due Superneuroni .<br>
Driver motori a rel&egrave;.<br>
Logica di aggancio/sgancio della pallina a porte logiche della sezione
Dima Ottica.<br>
Attuatore di sgancio meccanico a solenoide prelevato da un VCR Philips
rotto.<br>
Sensori meccanici dei bordi a cilindro di ottone e corda di chitarra
(mi cantino)<br style="font-family: courier new;">
<br>
<table style="width: 100%; text-align: left;" border="0" cellpadding="2"
 cellspacing="2">
  <tbody>
    <tr align="center">
      <td style="vertical-align: top;"><img alt=""
 src="sections/none_Robot_CACCIATORI/none_Domenico/base.jpg"
 style="width: 640px; height: 480px;"><br>
      <br>
      </td>
    </tr>
    <tr>
      <td style="vertical-align: top;"><span style="font-style: italic;">Fig.2
- La basetta millefori con montati i motoriduttori ed il primo vano
batterie che alimenta motori e circuiti.</span><br>
      </td>
    </tr>
  </tbody>
</table>
<br>
<br>
<br style="font-family: courier new;">
<span style="font-weight: bold; font-family: courier new;">Componenti
attivi</span><br style="font-family: courier new;">
<br>
2 Superneuroni (vedi sezione su questo sito)<br>
1 transistor 2N2222<br>
1 SN74S11<br>
1 SN74LS08<br>
1 SN7400<br>
<br>
<table style="width: 90%; text-align: left;" border="0" cellpadding="2"
 cellspacing="2">
  <tbody>
    <tr align="center">
      <td style="vertical-align: top;"><img alt=""
 src="sections/none_Robot_CACCIATORI/none_Domenico/P1010618.jpg"
 style="width: 640px; height: 480px;"><br>
      <br>
      </td>
    </tr>
    <tr>
      <td style="vertical-align: top;"><span style="font-style: italic;">Fig.3
- Il robot parzialmente montato. Si pu&ograve; notare il ballcaster
anteriore e, in sequenza montati in verticale, lo stadio di potenza ed
i due Superneuroni.</span><br>
      </td>
    </tr>
  </tbody>
</table>
<br>
<br>
<br style="font-family: courier new;">
<span style="font-weight: bold; font-family: courier new;">Funzionamento</span><br
 style="font-family: courier new;">
<br style="font-family: courier new;">
Il robot in questo stadio &egrave; completamente cieco, quindi non
prevede una funzione attiva per la ricerca ed il tracking
dell'obiettivo ma dispone di tre sensori meccanici per la rilevazione
dell'ostacolo pi&ugrave; un sensore di rilevamento dell'avvenuta
cattura della pallina e due sensori meccanici per la rilevazione del
settore di raccolta.<br>
I motori non vanno alla stessa velocit&agrave; permettendo cos&igrave;
un movimento leggermente cicloidale che permette una ricerca randomica
delle palline. Se cos&igrave; non fosse il robot non farebbe altro che
andare avanti e indietro lungo l'asse di partenza. Il robot va
cos&igrave; alla ricerca delle palline evitando gli ostacoli con una
rotazione vicina a 90&deg; attivata da uno dei sensori laterali. Gli
angoli di sterzata sono determinati dalla capacit&agrave; applicata ai
Superneuroni e non sono eguali. La sterzata si attua invertendo il
senso di rotazione della ruota. Un Superneurone determina una sterzata
di almeno 45&deg; mentre l'altro determina una sterzata superiore di
almeno 30&deg;. Questo perch&egrave; il sensore dell'ostacolo frontale
attiva entrambi i sensori laterali determinando l'arretramento del
robot che con una ruota arretrer&agrave; per un tempo T1, con l'altro
arretrer&agrave; per un tempo T2. Il tempo di sterzata &egrave; dato da
T1-T2.<br>
Quando la pallina entra del corpo del robot, un sensore meccanico
riveler&agrave; la sua presenza ed azioner&agrave; il dispositivo di
aggancio che chiuder&agrave; lo sportellino anteriore impedendo
cos&igrave; la fuoriuscita della pallina dal corpo del robot che
continuer&agrave; il suo vagabondare all'interno del campo. Una volta
arrivato sulla zona di raccolta, due sensori inferiori individueranno
lo scalino del bordo aprendo lo sportellino anteriore che
permetter&agrave; la fuoriuscita delle palline nel settire di raccolta.
Gli stessi sensori daranno il comando di arretramento sullo stesso
ingresso del sensore anteriore permettendo al robot di disimpegnarsi e
continuare la ricerca delle palline.<br>
<br>
<table style="width: 100%; text-align: left;" border="0" cellpadding="2"
 cellspacing="2">
  <tbody>
    <tr align="center">
      <td style="vertical-align: top;"><img alt=""
 src="sections/none_Robot_CACCIATORI/none_Domenico/P1010626.jpg"
 style="width: 640px; height: 480px;"><br>
      <br>
      </td>
    </tr>
    <tr>
      <td style="vertical-align: top;"><span style="font-style: italic;">Fig.4
- In questa foto si possono notare i baffi laterali con due
condensatori aggiuntivi di temporizzazione.</span><br>
      </td>
    </tr>
  </tbody>
</table>
<br style="font-family: courier new;">
<br>
<br style="font-weight: bold; font-family: courier new;">
<span style="font-weight: bold; font-family: courier new;">Schema
elettrico</span><br style="font-family: courier new;">
<br style="font-family: courier new;">
<table style="width: 90%; text-align: left;" border="0" cellpadding="2"
 cellspacing="2">
  <tbody>
    <tr align="center">
      <td style="vertical-align: top;">
	<a href="sections/none_Robot_CACCIATORI/none_Domenico/schema-completo.jpg">
      <img alt="" src="sections/none_Robot_CACCIATORI/none_Domenico/schema-completo.jpg"
            style="width: 640px; height: 493px;"><br>
      <br>
      </td>
	</a>
    </tr>
    <tr>
      <td style="vertical-align: top;">Fig.5 - Lo schema elettrico
completo della sezione ottica non implementata.<br>
      </td>
    </tr>
  </tbody>
</table>
<br style="font-family: courier new;">
<br>
<br>
<span style="font-weight: bold; font-family: courier new;">Particolari
del meccanismo dello sportellino</span><br
 style="font-family: courier new;">
<br style="font-family: courier new;">
<table style="width: 90%; text-align: left;" border="0" cellpadding="2"
 cellspacing="2">
  <tbody>
    <tr align="center">
      <td style="vertical-align: top;"><img alt=""
 src="sections/none_Robot_CACCIATORI/none_Domenico/meccanismo-completo.jpg"
 style="width: 640px; height: 493px;"><br>
      <img alt=""
 src="sections/none_Robot_CACCIATORI/none_Domenico/particolare-meccanismo.jpg"
 style="width: 640px; height: 493px;"><br>
      <img alt=""
 src="sections/none_Robot_CACCIATORI/none_Domenico/sensore-palline.jpg"
 style="width: 640px; height: 493px;"><br>
      <br>
      </td>
    </tr>
    <tr>
      <td style="vertical-align: top;">Fig.6 - Tre fotografie dove si
vede il meccanismo dello sportellino e del sistema a leva che trasforma
il movimento lineare del solenoide in movimento angolare. Niente di
nuovo sotto il sole ma solo i ricordi dei giocattoli meccanici
giapponesi della mia infanzia (1968) che prontamente smontavo per
vedere come erano fatti.<br>
      </td>
    </tr>
  </tbody>
</table>
<br style="font-family: courier new;">
<br style="font-family: courier new;">
</body>
</html>
</font></td></tr></table><br /><br /><small>Articolo tratto da: <b>BeamItaly</b> - <a href="http://beamitaly.solarbotics.net/">http://beamitaly.solarbotics.net/</a><br />URL di riferimento: <a href="http://beamitaly.solarbotics.net/index.php?mod=/none_Robot_CACCIATORI/none_Domenico">http://beamitaly.solarbotics.net/index.php?mod=/none_Robot_CACCIATORI/none_Domenico</a></small></div>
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
