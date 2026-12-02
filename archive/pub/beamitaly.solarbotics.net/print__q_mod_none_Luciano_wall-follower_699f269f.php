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
<div align='center'><h3>none_Luciano/wall-follower</h3><br /><table width='90%'><tr><td><font size='3'><!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
  <meta content="text/html; charset=ISO-8859-1"
 http-equiv="content-type">
  <title>wallfollower</title>
</head>
<body>
<table style="width: 100%; text-align: left;" border="0" cellpadding="2"
 cellspacing="2">
  <tbody>
    <tr align="center">
      <td style="vertical-align: top;">
<big>
<big>
<big>
<span style="font-weight: bold; font-family: comic sans ms;">Wall Follower<br>
      </span>
<small style="font-family: comic sans ms;">
<small>
L'insetto che cerca la via d'uscita del labirinto
<br>
<small>

(Luciano, Dicembre 2004)

</small>
<br>
      <br>
      </small>
</small>
</big>
</big>
</big>

      <div style="text-align: justify;">
<big>

<small style="font-family: comic sans ms;">Viene qui descritto un
insetto robot che ha la capacit&agrave; di trovare la via di uscita da
un labirinto nello stesso modo in cui uscirebbe un insetto incapace di
volare ma solo di camminare con l'aiuto delle antenne. "Un insetto a
ruote?" voi voi direte... Si a ruote,
perch&egrave; quando si sperimentano dei comportamenti o le loro
imitazioni, quello che conta non &egrave; l'imitazione
dell'esteriorit&agrave; ma l'imitazione dell'interiore. A posteriori si
pu&ograve; poi perfezionare l'esteticit&agrave; (la A. del BEAM).
      <br>
      &nbsp;Questo insetto BEAM &egrave; stato presentato alla Fiera di Novegro (Milano) nel
padiglione del GAMM ed ha riscosso un notevole successo tra adulti e
bambini. Questi ultimi sono stati quelli che mi hanno dato la
soddisfazione maggiore in quanto a differenza degli adulti non danno
niente per scontato ed inoltre fanno domande veramente pertinenti. Vi
lascio alla descrizione di Luciano.<br>
      <br>
Buona lettura,<br>
      <br>
Greybear<br>
      <br>
      </span></div>
      <big><big><big><span style="font-weight: bold;"></span></big></big></big></td>
    </tr>
    <tr align="center">
      <td style="vertical-align: top;"><img alt=""
 src="sections/none_Luciano/wall-follower/insieme-rosso_v-r-640.jpg" style="width: 640px; height: 480px;"><br>
      </td>
    </tr>
    <tr>
      <td style="vertical-align: top;"><br>
      <br>
      <big><span style="font-weight: bold; font-family: courier;">Questo
robot &egrave; in grado di:</span></big><br
 style="font-family: courier;">
      <br style="font-family: courier;">
      <div style="text-align: justify;"><span
 style="font-family: courier;">1) cercare fino a che trova un bordo</span><br
 style="font-family: courier;">
      <span style="font-family: courier;">2) appena lo tocca con una
estremit&agrave; si muove contornando il bordo stesso, sia che il bordo
giri all'interno sia che giri all'esterno</span><br
 style="font-family: courier;">
      <span style="font-family: courier;">3) se per caso si stacca dal
bordo (es se c'&egrave; un'apertura) esso ritorna contro il bordo
stesso se invece lo perde per un certo intervallo (circa 3 secondi),
ricomincia ad andare in giro a cercare un altro bordo</span><br
 style="font-family: courier;">
      <br style="font-family: courier;">
      <span style="font-family: courier;">in pratica &egrave; in grado
di uscire da moltissimi labirinti, usando la tecnica di seguire sempre
un lato. questo robot per&ograve; &egrave; piu intelligente in quanto
puo andare a cercare anche un altro lato e ricominciare, se per qualche
ragione lo dovesse perdere.</span><br style="font-family: courier;">
      </div>
      <br>
      <br style="font-family: courier;">
      <span style="font-weight: bold; font-family: courier;"><big>Elettronica:</big><br>
      <br style="font-family: courier;">
      </span>
      <div style="text-align: justify;"><span
 style="font-family: courier;">il cuore del circuito &egrave;
costituito da un solo inverter, che presenta una memoria data dal
condesatore (0.22uF, ho usato 2 condens da 100nF di recupero, posti in
parallelo): questo fa cambiare di stato l'inverter a seconda degli
impulsi che arrivano dai sensori tattili, e quindi imposta l'esecuzione
di movimento (spostati verso il bordo, tocca, avanza, e ricomincia) da
una parte o dall'altra a seconda del lato che ha toccato il bordo</span><br
 style="font-family: courier;">
      <br style="font-family: courier;">
      <span style="font-family: courier;">notare che TUTTO il robot si
costruisce con 1 solo integrato!!! conviene comunque sovrapporre almeno
un altro integrato identico per aumentare la corrente disponibile (nel
mio caso sono bastati 2 soli integrati per pilotare il robot (malgrado
in effetti sia molto pesante).</span><br style="font-family: courier;">
      <br style="font-family: courier;">
      <span style="font-family: courier;">lo schema riporta sia la
parte teorica (la ho modificata rispetto all'originale di W.Rigter, al
fine di poter usare tutta la tensione disponibile su ciascuno dei
motori) che il freeformin, sia teorico che nella realizzazione pratica
in foto.</span><br style="font-family: courier;">
      </div>
      <br>
      <br style="font-family: courier;">
      <span style="font-weight: bold; font-family: courier;"><big>Meccanica:</big><br>
      <br style="font-family: courier;">
      </span>
      <div style="text-align: justify;"><span
 style="font-family: courier;">la cosa critica sono i sensori: devono
essere sufficiente mente rigidi e flessibili, e posti in posizioni
diverse, per poter vedere l'ostacolo nei vari punti. ho sfruttato la
versatilit&agrave; del meccano e i 2 sensori risultanti sono in
realt&agrave; costituiti, ciascuno, da 3 interruttori, posti in
parallelo, per cui uno spostamento qualunque attiva il circuito
relativo. in quest modo il robot risponde sia davanti che di fianco, e
puo modificare la forma del sensore in funzione degli ostacoli
(=pareti) che incontra.</span><br style="font-family: courier;">
      <span style="font-family: courier;">ne ho realizzato 2 esemplari
in meccano: uno con pezzi in nickel (erano in voga tra il 1915 e il
1925 circa) e uno in pezzi rossi e verdi (in voga negli anni 30 e poi
dagli anni 50 agli anni 60, credo). in realt&agrave; si puo realizzare
in qualunque modo: per esempio usando la base robotica che ho descritto
per i robot cacciatori, e copiando lo stile dei sensori tattili con la
lamiera millefori e usando corde di chitarra per le antenne.</span><br
 style="font-family: courier;">
      </div>
      <span style="font-family: courier;">&nbsp;<br>
      <br>
      </span></td>
    </tr>
    <tr align="center">
      <td style="vertical-align: top;"><a
 href="sections/none_Luciano/wall-follower/wall_follower-schema-FF.jpg"><img alt=""
 src="sections/none_Luciano/wall-follower/wall_follower-schema-FF_640.jpg"
 style="border: 0px solid ; width: 640px; height: 869px;"></a><br>
      </td>
    </tr>

    <tr align="center">
      <td style="vertical-align: top;"><img alt=""
 src="sections/none_Luciano/wall-follower/freeforming-r-640.jpg" style="width: 640px; height: 480px;"><br>
      </td>
    </tr>


    <tr align="center">
      <td style="vertical-align: top;"><img alt=""
 src="sections/none_Luciano/wall-follower/aperto_lat-rosso_v-r-640.jpg" style="width: 640px; height: 480px;"><br>
      </td>
    </tr>


    <tr align="center">
      <td style="vertical-align: top;"><img alt=""
 src="sections/none_Luciano/wall-follower/aperto-rosso_v-r-640.jpg" style="width: 640px; height: 480px;"><br>
      </td>
    </tr>

    <tr align="center">
      <td style="vertical-align: top;"><img alt=""
 src="sections/none_Luciano/wall-follower/antenna-nikel-r_640.jpg" style="width: 640px; height: 480px;"><br>
      </td>
    </tr>

    <tr align="center">
      <td style="vertical-align: top;"><img alt=""
 src="sections/none_Luciano/wall-follower/insieme-dei-2-r-640.jpg" style="width: 640px; height: 480px;"><br>
      </td>
    </tr>

    <tr align="center">
      <td style="vertical-align: top;"><img alt=""
 src="sections/none_Luciano/wall-follower/insieme2-nikel-r-640.jpg" style="width: 640px; height: 480px;"><br>
      </td>
    </tr>

<tr align="center">
      <td style="vertical-align: top;"><img alt=""
 src="sections/none_Luciano/wall-follower/insieme-rosso_v-r-640.jpg" style="width: 640px; height: 480px;"><br>
      </td>
    </tr>

<tr align="center">
      <td style="vertical-align: top;"><img alt=""
 src="sections/none_Luciano/wall-follower/tel-nik640.jpg" style="width: 640px; height: 480px;"><br>
      </td>
    </tr>

  </tbody>
</table>
<br>
</body>
</html>
</font></td></tr></table><br /><br /><small>Articolo tratto da: <b>BeamItaly</b> - <a href="http://beamitaly.solarbotics.net/">http://beamitaly.solarbotics.net/</a><br />URL di riferimento: <a href="http://beamitaly.solarbotics.net/index.php?mod=none_Luciano/wall-follower">http://beamitaly.solarbotics.net/index.php?mod=none_Luciano/wall-follower</a></small></div>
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
