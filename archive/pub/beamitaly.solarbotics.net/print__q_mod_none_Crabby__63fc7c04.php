<html>
<head>
<title>BeamItaly</title>
</head>
<body>

<div align="center"><h3>none_Crabby/</h3><br>
	<table width="800"><tr><td><font size="3">
<!DOCTYPE doctype PUBLIC "-//w3c//dtd html 4.0 transitional//en">
<html>




<head>
  <meta http-equiv="Content-Type"
 content="text/html; charset=iso-8859-1">
  <meta name="GENERATOR"
 content="Mozilla/4.72 [en] (Win98; I) [Netscape]">
  <title>beamers</title>
</head>

<body background="sections/none_Images/block-appunti.gif">

<blockquote>
      <center><u><font color="#3333ff"><font size="+4">Crabby</font></font></u>
      </center>
      <br>
      <center><b><font color="#ffcc00"><font size="-2">(nato il 2.11.2001
- Scorpione)</font></font></b>
      <p><b>ovvero...</b> </p>
      <p><b><font face="Short Hand"><font color="#ff0000"><font
 size="+2">Il mio primo (quasi) photovore</font></font></font></b> </p>
      </center>
      <br>
      <center>
      <p>&nbsp; </p>
      </center>
      <div align="justify">
      <p><font face="Trebuchet MS"><font color="#000000">Questa pagina vede
la descrizione del mio primo Photovore, o quasi. Dico "quasi" poich&egrave;
la parola photovore sta ad indicare che il robot si "nutre" di energia solare,
mentre il mio funziona a batterie perch&egrave; non ho ancora trovato un
pannellino solare adatto alle mie esigenze.</font></font> </p>
      </div>
      <center>
      <p><a href="sections/none_Crabby/big_crabby.jpg"><img src="sections/none_Crabby/Crabby.jpg" height="200"
 width="320">
      </a> </p>
      </center>
      <p><font face="Trebuchet MS"><font color="#000000">Si chiama Crabby
(crab=granchio) per l&#8217;aspetto e perch&egrave; cammina in modo divertente</font></font>
      </p>
      <p><font face="Trebuchet MS"><font color="#000000">(l&#8217;idea &egrave;
stata di mio figlio :-).</font></font> </p>
      <p><font face="Trebuchet MS"><font color="#000000">E' progettato tutto
a transistor perch&egrave; cos&igrave; &egrave; pi&ugrave; facile realizzarne
il prototipo su bread-board.</font></font> </p>
      <p><font face="Trebuchet MS"><font color="#000000">Il funzionamento
si basa su di un multivibratore astabile controllato in frequenza da due
fotoresistenze che ne variano anche il duty cycle. Ogni ramo comanda poi
il motore corrispondente tramite uno stadio di potenza (&egrave; quasi uno
stadio Darlington).</font></font> </p>
      <p><font face="Trebuchet MS"><font color="#000000">I motori sono stati
presi da due lettori cdrom di vecchio tipo ed assorbono ognuno 30mA circa,
alternativamente. Gli occhi sono due fotoresistenze da 1Mohm (900 ohm in piena
luce).</font></font> </p>
      <p><font face="Trebuchet MS"><font color="#000000">Purtroppo non potendo
trovare un pannello solare sono costretto a farlo funzionare a batterie.</font></font>
      </p>
      <br>
      <br>
      <p align="center"><font face="Trebuchet MS"><font color="#000000"><font
 size="+1"><b>Il principio di funzionamento &egrave; il seguente:</b></font></font></font></p>
      <p align="justify"><font face="Trebuchet MS"><font color="#000000">In
condizioni normali Crabby cammina linearmente oscillando a destra e sinistra
perch&egrave; i motori sono comandati alternativamente; in questo modo l'angolo
di visuale &egrave; pi&ugrave; ampio (quasi 180&deg;). In realt&agrave; la
direzione non &egrave; perfettamente lineare ma forma un circolo pi&ugrave;
o meno grande a seconda della simmetricit&agrave; dell'oscillazione e dell'attrito
che ogni motore riesce ad avere con il pavimento. Questa per&ograve; non &egrave;
una limitazione perch&egrave; gli permette di esplorare l' ambiente per 360&deg;.</font></font>
      <br>
      <font face="Trebuchet MS"><font color="#000000">Non appena una fotocellula
viene colpita dalla luce (la fotocellula di destra &egrave; l'occhio di sinistra
e viceversa) questa provoca una variazione del duty-cycle imponendo ad un
motore di girare per meno tempo. In questo modo il motore che ruota per pi&ugrave;
tempo provocher&agrave; il cambio di direzione verso la fonte luminosa.</font></font>
      <br>
      <font face="Trebuchet MS"><font color="#000000">Nel momento in cui le
due fotocellule sono allineate verso la fonte luminosa, questo provocer&agrave;
il raddoppio della frequenza di oscillazione. Crabby si diriger&agrave; in
questo modo verso la luce con minore oscillazione destra-sinistra ed a velocit&agrave;
maggiore, quasi fosse impaziente di raggiungerla.</font></font> <br>
      <font face="Trebuchet MS"><font color="#000000">Ovviamente non essendo
il circuito perfettamente simmetrico, la collisione con la fonte luminosa&nbsp;
non si avr&agrave; sempre; in questo caso Crabby ricomincer&agrave; la sua
ricerca oscillando con movimenti pi&ugrave; lenti ed ampi come esposto all'inizio
di questa descrizione.</font></font> </p>
      <center>
      <p><a href="sections/none_Crabby/crabby_schematic.JPG"><img src="sections/none_Crabby/crabby_schematic.JPG" height="200" width="320"></a></p>

<br>
<br>
      <center><font face="Verdana"><font size="+4"><font color="#3333ff">C</font><font
 color="#ff0000">r</font><font color="#00cc00">a</font><font
 color="#ffcc00">b</font><font color="#cc33cc">b</font><font
 color="#666666">y</font><font color="#3333ff"> completo</font></font></font> 
      </center>
      <br>
      <font face="Verdana"><font color="#3333ff">-----&lt;&gt;-----</font></font></center>

      <p align="justify"><font face="Courier New,Courier">Questa &egrave; l'ultima implementazione 
di Crabby, prima di passare alla rev.2.</font> <br>

      <font face="Courier New,Courier">Sono stati infatti aggiunte due antenne 
per consentire la virata a destra o sinistra quando viene toccato un ostacolo.</font> 
      <br>

      <font face="Courier New,Courier">Questa modifica non intacca il funzionamento 
di base del robot ma ne evidenzia il suo limite.</font> <br>

      <font face="Courier New,Courier">Torniamo perci&ograve; alla spiegazione 
del nuovo circuito aggiunto:</font> <br>

      <font face="Courier New,Courier">Abbiamo visto nella pagina precedente 
che i motori vengono azionati alternativamente dando al modello un movimento 
lineare ma con andatura oscillante. I motori vengono pilotati da un unico 
transistor Q1 o Q4 che applica o meno la tensione di alimentazione.</font> 

      <br>

      <font face="Courier New,Courier">Quando per&ograve; il modello incontra 
un ostacolo, continua il tentativo di avanzata come se nulla fosse successo, 
rimanendo per&ograve; "impantanato" in quella situazione a meno di un evento 
imprevisto e casuale che gli permetta di disimpegnarsi pi&ugrave; o meno goffamente.</font> 

      <br>

      <font face="Courier New,Courier">E' stato pensato perci&ograve; di aggiungere
due interruttori azionati da relativi "baffi" che permettano al modello di
sentire l'ostacolo in tempo sufficiente ad avere lo spazio necessario per
effettuare la virata che gli eviter&agrave; di colpire l'ostacolo.</font> 

      <br>

      <font face="Courier New,Courier">Il "baffo" toccando l'ostacolo carica 
istantaneamente il condensatore C5 o C6 che poi si scaricher&agrave; tramite 
la serie DIODO-RESISTENZA sul transistor che pilota il corrispettivo motore. 
Questo azioner&agrave; in modo continuo il motore dandogli "pi&ugrave; forza"
rispetto l'altro facendolo cos&igrave; virare.</font> <br>

      <font face="Courier New,Courier">Il problema sorge per&ograve; quando 
l'ostacolo &egrave; frontale. I motori vengono azionati entrambi facendo "accanire"
il modello nella sua marcia "incollandolo" sull'ostacolo.</font> <br>

      <font face="Courier New,Courier">In questo caso infatti il modello dovrebbe
arretrare per poi virare, ma non potendo invertire la polarit&agrave; ai
motori a causa della peculiarit&agrave; del circuito, questo comportamento 
non &egrave; possibile. <b>Questo &egrave; il suo limite.</b></font> </p>

      <font face="Courier New,Courier">Seguono schema elettrico e fotografie.</font>
    <br>
      <center>
            <center><img src="sections/none_Crabby/crabbymodif.jpg" height="342" width="482"></center><br>
            <center><img src="sections/none_Crabby/crabby1.1_up.jpg" height="240" width="320"></center><br>
            <center><img src="sections/none_Crabby/crabby1.1_down.jpg" height="240" width="320"></center><br>
      <br>
      <center> 
      <p><u><font face="Footlight MT Light"><font color="#000000"><a
 href="index.php">homepage</a></font></font></u></p>
</center></a>
</div>
</blockquote>
       
</body>
</html>

</font></td></tr></table><br><br><small>Articolo tratto da: <b>BeamItaly</b> - 
<a href="http://beamitaly.solarbotics.net">http://beamitaly.solarbotics.net</a><br>URL di riferimento: 
<a href="http://beamitaly.solarbotics.net/index.php?mod=none_Crabby/">http://beamitaly.solarbotics.net/index.php?mod=none_Crabby/</a></small></div>
<script type="text/javascript" language="javascript1.2">
<!--
// Do print the page
if (typeof(window.print) != 'undefined') {
    window.print();
    }
    //-->
    </script>

</body></html>
