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
<div align='center'><h3>none_Microbrain</h3><br /><table width='90%'><tr><td><font size='3'>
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
</font></td></tr></table><br /><br /><small>Articolo tratto da: <b>BeamItaly</b> - <a href="http://beamitaly.solarbotics.net/">http://beamitaly.solarbotics.net/</a><br />URL di riferimento: <a href="http://beamitaly.solarbotics.net/index.php?mod=none_Microbrain">http://beamitaly.solarbotics.net/index.php?mod=none_Microbrain</a></small></div>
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
