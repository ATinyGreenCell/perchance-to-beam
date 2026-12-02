<html>
<head>
<title>BeamItaly</title>
</head>
<body>

<div align="center"><h3>none_Robot_CACCIATORI/none_Luciano_2/</h3><br>
	<table width="800"><tr><td><font size="3"><!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
  <meta content="text/html; charset=ISO-8859-1"
 http-equiv="content-type">
  <title>cacciatore-luciano</title>
</head>
<body>
<table style="width: 100%; text-align: left;" border="0" cellpadding="2"
 cellspacing="2">
<br>
  <tbody>
    <tr align="center">
      <td style="vertical-align: top;"><span style="font-weight: bold;">Progetto
e realizzazione di Robot BEAM cacciatore </span><br
 style="font-weight: bold;">
      <span style="font-weight: bold;">Luciano Bernardi </span><br
 style="font-weight: bold;">
      <span style="font-weight: bold;">Torre d&#8217;Isola (PV) 10-1-2005 </span><br
 style="font-weight: bold;">
<br>
      <span style="font-weight: bold;">___________________________________________________________________<br>
      <br>
      </span> </td>
    </tr>
    <tr align="justify">
      <td style="vertical-align: top;"><span style="font-weight: bold;"><br>
Introduzione <br>
      <br>
      </span>Viene descritto un robot di classe BEAM adatto a
partecipare alle gare
dei cacciatori di palline da ping pong. La gara consiste nel mandare il
maggio numero possibile di palline in un settore del campo di gara, in
un tempo prefissato. Il regolamento dettagliato, cosi come una ampia
discussione varie possibilit&agrave; cosruttive per robot adatti a
questo tipo di gare viene descritto nel sito beam italiano
(beamitaly.solarbotics.net)<br>
      <br>
      </td>
    </tr>
    <tr align="center">
      <td style="vertical-align: top;"><img alt=""
 src="/sections/none_Robot_CACCIATORI/none_Luciano_2/cacciatore-luciano-1.png" style="width: 640px; height: 469px;"><br>
      </td>
    </tr>
    <tr>
      <td style="vertical-align: top;"><span style="font-weight: bold;"><br>
Caratteristiche<br>
      <br>
      </span>Telaio in pezzi meccano <br>
2 motoriduttori escap <br>
completamente cieco e privo di orientamento <br>
sensori meccanici: 2 laterali (gira se attivato) e 1 frontale (arretra
e poi gira se attivato) <br>
sensori IR: 2 sotto la parte anteriore (arretra e gira se vede il
colore nero sul pavimento)<br>
      <br>
      </td>
    </tr>
    <tr>
      <td style="vertical-align: top;"><span style="font-weight: bold;">componenti
attivi<br>
      <br>
      </span>integrati: 1 x 74HC540 (8 inverters di cui 7 usati) <br>
transistors: 4 x 2N3904 <br>
sensori: 2 x IS471F<br>
      <br>
      </td>
    </tr>
    <tr align="justify">
      <td style="vertical-align: top;"><span style="font-weight: bold;">Funzionamento<br>
      <br>
      </span>Si tratta di un robot davvero molto semplice: la
particolare
disposizione delle antenne fisse, costruite con fili metallici
elastici, raccoglie le palline e le movimenta, grazie ad un effetto di
frusta. Gli angoli particolari delle antenne sono stati studiati per
raccogliere le palline anche quando si infilano negli angoli. Grazie
alla elevata velocit&agrave; il robot riesce a movimentare tutte le
palline e inevitabilmente queste finiscono prima o poi nel settore di
raccolta.<br>
      <br>
      </td>
    </tr>
    <tr align="center">
      <td style="vertical-align: top;"><img alt=""
 src="/sections/none_Robot_CACCIATORI/none_Luciano_2/cacciatore-luciano-2.png" style="width: 640px; height: 536px;"><br>
      </td>
    </tr>
    <tr align="justify">
      <td style="vertical-align: top;"><span style="font-weight: bold;"><br>
Schema
di partenza <br>
      <br>
      </span>&Egrave; preso da questo schema della lista BEAM
canadese., ed &egrave;
quello che si vede realizzato nella basetta arancione, in posizione
verticale. Per comodit&agrave; le resistenze sono rimouvibili e
sostituibili per tarare separatamente sia il giro (sensori laterali)
che l&#8217; arretramento+ giro (sens.frontale e sensori inferiori).<br>
      <br>
      </td>
    </tr>
    <tr align="center">
      <td style="vertical-align: top;"><img alt=""
 src="/sections/none_Robot_CACCIATORI/none_Luciano_2/schema-luciano-1.png" style="width: 640px; height: 490px;"><br>
      </td>
    </tr>
    <tr align="justify">
      <td style="vertical-align: top;"><br>
volendo sfruttare
l&#8217;opportiunit&agrave; del telaio metallico, resa possibile dall&#8217;uso del
meccano, conviene riferire gli switch a massa, anzich&eacute; al
positivo. In questo caso occorre un circuito apposito.<br>
      <br>
      </td>
    </tr>
    <tr align="center">
      <td style="vertical-align: top;"><img alt=""
 src="/sections/none_Robot_CACCIATORI/none_Luciano_2/bumper-luciano.png" style="width: 304px; height: 204px;"><br>
      </td>
    </tr>
    <tr align="justify">
      <td style="vertical-align: top;"><br>
I sensori inferiori sono
costituiti ciascuno da un integrato SHARP IS471F (Robot Italy, catalogo
RS), 1 fotoemettotore IR e 1 resistenza da 560ohm in serie al
fotoemettitore (regolazione intensit&agrave;).<br>
      <br>
      </td>
    </tr>
    <tr align="center">
      <td style="vertical-align: top;"><img alt=""
 src="/sections/none_Robot_CACCIATORI/none_Luciano_2/infrared-luciano.png" style="width: 363px; height: 222px;"><br>
      </td>
    </tr>
    <tr align="justify">
      <td style="vertical-align: top;"><br>
il 74HC540 fornisce tutti gli
inverter necessari per l&#8217;interfacciamento dei sensori al &#8220;cervello&#8221;. Si
puo sostituire con il 74HC240, che per&ograve; non &egrave; pin to pin
compatibile. L&#8217;inverter inutilizzato (ne occorrono infatti solo 7)
viene collegato con l&#8217;ingresso a massa. Nel caso del 540 conviene usare
o il primo o l&#8217;ultimo, in quanto gli ingressi sono attigui a un
collegamento a massa.<br>
      <br>
      </td>
    </tr>
    <tr align="center">
      <td style="vertical-align: top;"><img alt="" src="/sections/none_Robot_CACCIATORI/none_Luciano_2/IC-240.png"
 style="width: 510px; height: 407px;"><br>
      </td>
    </tr>
    <tr align="justify">
      <td style="vertical-align: top;"><span style="font-weight: bold;"><br>
Il
CAMPO di GARA</span> <br>
      <br>
&egrave; costituito da un rettangolo 125 x 85 cm in compensato di
pioppo da 1 cm, su cui ho posto un rettangolo identico da 4mm, da cui
ho ritagliato un settore di 30cm di raggio in un angolo. Un foglio di
cartoncino sottile nero, posto tra i 2 rettangoli a livello del taglio
circolare, delimita il settore di raccolta delle palline. Il campo
&egrave; racchiuso da parti alte 10cm da terra (=8.6mm dal pavimento),
e spesse 1 cm. il tutto &egrave; fissato con colla e viti da legno,
tranne il rettangolo da 4 mm, che originalmente era solo appoggiato. Ho
dovuto per&ograve; fissarlo con viti alla base sottostante da 1 cm di
spessore, in quanto non era perfettamente piano. Infine, ho fissato
anche 2 ostacoli, costituita da parallelepipedi di legno, fissati al
fondo con viti.<br>
      <br>
      </td>
    </tr>
    <tr align="center">
      <td style="vertical-align: top;"><img alt=""
 src="/sections/none_Robot_CACCIATORI/none_Luciano_2/campo-di-gara-luciano.png" style="width: 559px; height: 386px;"><br>
      </td>
    </tr>
    <tr align="center">
      <td style="vertical-align: top;"><br>
<a href="/sections/none_Robot_CACCIATORI/none_Luciano_2/Robot_Cacciatore.pdf">Robot_Cacciatore.pdf</a><br>
      <br>
      </td>
    </tr>
  </tbody>
</table>
<br>
</body>
</html>
</font></td></tr></table><br><br><small>Articolo tratto da: <b>BeamItaly</b> - 
<a href="http://beamitaly.solarbotics.net">http://beamitaly.solarbotics.net</a><br>URL di riferimento: 
<a href="http://beamitaly.solarbotics.net/index.php?mod=none_Robot_CACCIATORI/none_Luciano_2/">http://beamitaly.solarbotics.net/index.php?mod=none_Robot_CACCIATORI/none_Luciano_2/</a></small></div>
<script type="text/javascript" language="javascript1.2">
<!--
// Do print the page
if (typeof(window.print) != 'undefined') {
    window.print();
    }
    //-->
    </script>

</body></html>
