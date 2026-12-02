<html>
<head>
<title>BeamItaly</title>
</head>
<body>

<div align="center"><h3>none_Motordriver/</h3><br>
	<table width="800"><tr><td><font size="3"><!DOCTYPE doctype PUBLIC "-//w3c//dtd html 4.0 transitional//en">
<html>



<head>
    
  <meta http-equiv="Content-Type"
 content="text/html; charset=iso-8859-1">
    
  <meta name="GENERATOR"
 content="Mozilla/4.79 [en] (Win98; U) [Netscape]">
  <title>beamers</title>
</head>
  <body background="../../../_jpg/block-appunti.gif">
  
<blockquote>
<br>
<br>
      <b><center><font color="#3333ff"><font size="+4">DRIVER  PER  MOTORI  A  BASSA  POTENZA  COMANDATO  A  IMPULSI</font></font></center></b>
      <br>
      <center>&nbsp; 
      <p>Questo mio progetto &egrave; l'inizio di un qualcosa che, partendo da basi semplici e rivisitate gi&agrave; in tutte le salse, vuole diventare pi&ugrave; complesso e articolato del semplice stimolo/risposta tipico dei progetti BEAM. Questo senza togliere per&ograve; importanza alla filosofia di cui si fa riferimento sopra. Vuole per&ograve; esserne una estensione che sviluppi la creativit&agrave; di chi si voglia sbizzarrire con questo progetto.</p>
      </center>
      <p>Lo schema elettrico &egrave; molto semplice e parte dal concetto secondo cui il segnale uscente da un neurone possa essere non solo un livello logico di una durata significativa dal punto temporale (un livello logico di decine o centinaia di secondi tale da poter bloccare in altri casi il funzionamento di un circuito), ma anche un semplice impulso di durata molto breve, cos&igrave; da adattarsi nel tempo a soluzioni dinamicamente pi&ugrave; complesse. <br>
Esso &egrave; formato da uno stadio di memoria realizzato con un <b>74LS74N</b> che &egrave; un <u>flip flop di tipo D con preset e clear</u> e comando di clock attivo sul fronte positivo dell'impulso e da uno stadio di potenza realizzato con un <b>74ACT240N</b> o <b>74LS240N</b> che pu&ograve; pilotare motori di potenza limitata, tipicamente <b>60mA max</b> (15 x 4). Per aumentare la potenza disspabile si possono collegare due IC in parallelo saldandoli uno sopra l'altro per arrivare a <b>120mA</b>. <br>
Il 74LS74 &egrave; montato in modalit&agrave; set-reset attivo sul fronte di discesa dell'impulso cos&igrave; da adattarsi all'uscita tipica di un <b>Nv</b>. 
Il primo accende o spegne il motore agendo sull'ingresso di gate del 74LS240, mentre il secondo agisce sugli ingressi degli stessi invertendone la polarit&agrave; 01-10 e permettendo la funzione rotazione oraria/antioraria. In questo modo possiamo accendere o spegnere il motore ed invertirne il senso di rotazione. Se applicato ad una conformazione a due motori, potremo andare avanti, indietro o voltare a destra e a sinistra solamente mandando fronti di discesa o impulsi anche di qualche millisecondo. 
      </p>
      <center> 
      <p><b><u>Il circuito &egrave; stato testato su breadboard ed &egrave; in preparazione il disegno del circuito stampato.</u></b> </p>
      <p><a href="sections/none_Motordriver/motordriver.jpg"><img src="sections/none_Motordriver/motordriver.jpg" border="2" height="288" width="394"></a>
 </p>
      <p><b>Nota:</b> La differenza tra il 240 di tipo ACT e LS &egrave; nella corrente erogabile che &egrave; superiore nel primo. Il primo &egrave; anche in versione AC che funziona con un range di tensione di alimentazione pi&ugrave; ampio, ma non rispetta i valori logici TTL.</p>
      </center>
      <br>
&nbsp; <br>
&nbsp; 
      <center>
      <table border="1" cols="2" width="30%">
 <tbody>
          <tr>
 <td> 
            <center><b>Ingresso</b></center>
 </td>
  <td> 
            <center><b>Funzione</b></center>
 </td>
 </tr>
  <tr>
 <td> 
            <center>4</center>
 </td>
  <td> 
            <center>motore on</center>
 </td>
 </tr>
  <tr>
 <td> 
            <center>3</center>
 </td>
  <td> 
            <center>motore off</center>
 </td>
 </tr>
  <tr>
 <td> 
            <center>2</center>
 </td>
  <td> 
            <center>motore avanti</center>
 </td>
 </tr>
  <tr>
 <td> 
            <center>1</center>
 </td>
  <td> 
            <center>motore indietro</center>
 </td>
 </tr>
 
        </tbody>
      </table>
      </center>
      <center> 
      <p>JP1 = motore in cc da 5V 60/120mA max </p>
      </center>
</blockquote>
      
<center>
<p><u><font face="Footlight MT Light"><font color="#000000"><a
 href="index.php">homepage</a></font></font></u></p>
</center>
 &nbsp; <br>
</body>
</html>
</font></td></tr></table><br><br><small>Articolo tratto da: <b>BeamItaly</b> - 
<a href="http://beamitaly.solarbotics.net">http://beamitaly.solarbotics.net</a><br>URL di riferimento: 
<a href="http://beamitaly.solarbotics.net/index.php?mod=none_Motordriver/">http://beamitaly.solarbotics.net/index.php?mod=none_Motordriver/</a></small></div>
<script type="text/javascript" language="javascript1.2">
<!--
// Do print the page
if (typeof(window.print) != 'undefined') {
    window.print();
    }
    //-->
    </script>

</body></html>
