<html>
<head>
  <title>Slide Show for album :: Solarbotics at Robolympics 2004</title>
    <link rel="stylesheet" type="text/css" href="http://www.solarbotics.net/gallery/skins/bgreen/css/embedded_style.css">
  <link rel="stylesheet" type="text/css" href="http://www.solarbotics.net/gallery/skins/bgreen/css/standalone_style.css">  <style type="text/css">
  </style>

</head>

<body dir="ltr">


<table width="100%" border=0>
  <tr>
    <td>
      <table cellpadding="0" cellspacing="0" width="100%" border="0" align="center" class="mod_headliner">
        <tr valign="middle">
          <td class="leftspacer">
          <td>
            <table cellspacing="0" cellpadding="0" class="mod_toplight_bg">
              <tr>
                <td class="mod_toplight_left" align="right"></td>
                <td nowrap class="head" align="left">
                  &nbsp;Slide Show for album :: Solarbotics at Robolympics 2004&nbsp;
                </td>
                <td class="mod_toplight_right" align="left"></td>
              </tr>
            </table>
          </td>
        </tr>
      </table>
      <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
          <td class="mod_under_hl"></td>
        </tr>
      </table>
    </td>
  </tr>
  <tr>
    <td  align="center" valign="top">

<script language="JavaScript" SRC="http://www.solarbotics.net/gallery/js/client_sniff.js"></script>
<script language="JavaScript">
</script>

<script language="JavaScript">
var timer; 
var current_location = 1;
var next_location = 1; 
var pics_loaded = 0;
var onoff = 0;
var timeout_value;
var images = new Array;
var photo_urls = new Array;
var photo_captions = new Array;
var loop = 0;
var full = 1;
var direction = -1;
photo_urls[1] = "http://www.solarbotics.net/albums/SolarboticsreturnstoSanFrancisco/IMG_1802_SF_crazy_street.jpg";
photo_captions[1] = "My hotel was just a few blocks from the twistiest street in SF!";
photo_urls[2] = "http://www.solarbotics.net/albums/SolarboticsreturnstoSanFrancisco/IMG_1865_Dave_Roger_Dan.jpg";
photo_captions[2] = "It's the Dave Hrynkiw, Roger Gilbertson, and Dan Danknick show!";
photo_urls[3] = "http://www.solarbotics.net/albums/SolarboticsreturnstoSanFrancisco/IMG_0031_Dave_and_Nick.jpg";
photo_captions[3] = "Nick Donaldson and I watch my Servocore walker go up against stuff waaay to big for it!";
photo_urls[4] = "http://www.solarbotics.net/albums/SolarboticsreturnstoSanFrancisco/IMG_0117A_Dave_at_walker.jpg";
photo_captions[4] = "Dave watching Nick's walker traverse the terrain";
photo_urls[5] = "http://www.solarbotics.net/albums/SolarboticsreturnstoSanFrancisco/IMG_1988_rope_climber.jpg";
photo_captions[5] = "Ribbon climber - guess who was roped into manning the top of the ribbon?";
photo_urls[6] = "http://www.solarbotics.net/albums/SolarboticsreturnstoSanFrancisco/IMG_1991_solar_climber.jpg";
photo_captions[6] = "Solar power garnered bonus points. This one didn't work tho...";
photo_urls[7] = "http://www.solarbotics.net/albums/SolarboticsreturnstoSanFrancisco/IMG_0105_MiroSOT.jpg";
photo_captions[7] = "Team playing soccer. It's hard enough to build ONE robot, let alone a team!";
photo_urls[8] = "http://www.solarbotics.net/albums/SolarboticsreturnstoSanFrancisco/IMG_1814_badass_RoboOne.jpg";
photo_captions[8] = " I'm a Bad-arse RoboONE  (and what a piece of engineering!)";
photo_urls[9] = "http://www.solarbotics.net/albums/SolarboticsreturnstoSanFrancisco/IMG_0036_antique_sumos.jpg";
photo_captions[9] = "Bill Harrison's  Antique  sumo robots. Indicative of what he thinks they are in comparision to the Japanese? ;>";
photo_urls[10] = "http://www.solarbotics.net/albums/SolarboticsreturnstoSanFrancisco/IMG_1853_beat_up_RC_JSumo.jpg";
photo_captions[10] = "Cripes! Look at the battle damage of the Japanese RC Sumo!";
photo_urls[11] = "http://www.solarbotics.net/albums/SolarboticsreturnstoSanFrancisco/IMG_0027_JS_cribsheet_badass.jpg";
photo_captions[11] = "Tool-steel tips; multiple strategies - what a sumo!";
photo_urls[12] = "http://www.solarbotics.net/albums/SolarboticsreturnstoSanFrancisco/IMG_1878_JS_crib_sumo.jpg";
photo_captions[12] = "Same sumo - different view. Notice the crib sheet for setting start strategy?";
photo_urls[13] = "http://www.solarbotics.net/albums/SolarboticsreturnstoSanFrancisco/IMG_1884_Japanese_sumo_crib_sheet.jpg";
photo_captions[13] = "Here's a closer look at the crib sheet.";
var photo_count = 13; 

function stop() {
    onoff = 0;
    status = "The slide show is stopped, Click [play] to resume.";
    clearTimeout(timer);
}

function play() {
    onoff = 1;
    status = "Slide show is running...";
    wait_for_current_photo();
}

function toggleLoop() {
    if (loop) {
        loop = 0;
    } else {
        loop = 1;
    }
}

function reset_timer() {
    clearTimeout(timer);
    if (onoff) {
	timeout_value = document.TopForm.time.options[document.TopForm.time.selectedIndex].value * 1000;
	timer = setTimeout('go_to_next_page()', timeout_value);
    }
}

function wait_for_current_photo() {

    /* Show the current photo */
    if (!show_current_photo()) {

	/*
	 * The current photo isn't loaded yet.  Set a short timer just to wait
	 * until the current photo is loaded.
	 */
	 status = "Picture is loading...(" + current_location + " of " + photo_count +
		 ").  Please Wait..." ;

	clearTimeout(timer);
	timer = setTimeout('wait_for_current_photo()', 500);
	return 0;
    } else {
	preload_next_photo();
	reset_timer();
    }
}

function go_to_next_page() {

    var slideShowUrl = "http://www.solarbotics.net/gallery/slideshow.php?set_albumName=SolarboticsreturnstoSanFrancisco&mode=low";

    document.location = slideShowUrl + "&slide_index=" + next_location + "&slide_full=" + full
	+ "&slide_loop=" + loop + "&slide_pause=" + (timeout_value / 1000) 
	+ "&slide_dir=" + direction;
    return 0;
}

function preload_next_photo() {
    
    /* Calculate the new next location */
    next_location = (parseInt(current_location) + parseInt(direction));
    if (next_location > photo_count) {
	next_location = 1;
	if (!loop) {
	    stop();
	}
    }
    if (next_location < 1) {
	next_location = photo_count;
	if (!loop) {
	    stop();
	}
    }
    
    /* Preload the next photo */
    preload_photo(next_location);
}

function show_current_photo() {

    /*
     * If the current photo is not completely loaded don't display it.
     */
    if (!images[current_location] || !images[current_location].complete) {
	preload_photo(current_location);
	return 0;
    }
    
    return 1;
}

function preload_photo(index) {

    /* Load the next picture */
    if (pics_loaded < photo_count) {

	/* not all the pics are loaded.  Is the next one loaded? */
	if (!images[index]) {
	    images[index] = new Image;
	    images[index].src = photo_urls[index];
	    pics_loaded++;
	}
    } 
}

</Script>


<table border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td class="navtableborderbegin">
<table width="" border="0" cellspacing="0" cellpadding="0" class="modnavboxtop">
  <tr> 
    <td class="admin" align="left" valign="middle" width="4000" height="18">&nbsp;Slide Show</td>
    <td class="admin" align="right" valign="middle" width="3000" height="18">&nbsp;<span class="admin">&nbsp;<a class="admin" href="http://www.solarbotics.net/gallery/slideshow.php?mode=applet&set_albumName=SolarboticsreturnstoSanFrancisco">[Fullscreen applet]</a>&nbsp;<a class="admin" href="http://www.solarbotics.net/gallery/slideshow.php?mode=high&set_albumName=SolarboticsreturnstoSanFrancisco">[Modern browsers]</a>&nbsp;Compatible but limited</span>&nbsp;</td>
  </tr>
</table>    
    </td>
  </tr>
  <tr>
    <td class="navtableborderend">

<table width="100%" border="0" cellspacing="0" cellpadding="0" class="modnavboxmid">
  <tr> 
    <td align="right" width="3000" height="18" class="bread">
&nbsp;Gallery: <a class="bread" href="http://www.solarbotics.net/gallery/albums.php">Solarbotics.net Digital Gallery</a>&nbsp;&nbsp;Album: <a class="bread" href="http://www.solarbotics.net/gallery/SolarboticsreturnstoSanFrancisco">Solarbotics at Robolympics 2004</a>&nbsp;    </td> 
  </tr>
</table>    
    </td>
  </tr>
  <tr>
    <td class="navtableborderend">

<form name="TopForm">
<table width="100%" border="0" cellspacing="0" cellpadding="0" class="modnavboxmid">
  <tr>
    <td colspan="3"><img src="http://www.solarbotics.net/gallery/images/pixel_trans.gif" width="1" height="1" alt=""></td>
  </tr>
  <tr>
    <td height="25" width="1"><img src="http://www.solarbotics.net/gallery/images/pixel_trans.gif" width="1" height="1" alt=""></td>
    <td width="5000" align="left" valign="middle">
    <span class=admin>
    &nbsp;<a class="admin" href="#" onClick='stop(); return false;'>[stop]</a>
    <a class="admin" href="#" onClick='play(); return false;'>[play]</a>
<a class="admin" href="http://www.solarbotics.net/gallery/slideshow.php?set_albumName=SolarboticsreturnstoSanFrancisco&slide_index=1&slide_loop=0&slide_pause=3&slide_full=1&slide_dir=1&mode=low">[forward direction]</a>
<a class="admin" href="http://www.solarbotics.net/gallery/slideshow.php?set_albumName=SolarboticsreturnstoSanFrancisco&slide_index=1&slide_loop=0&slide_pause=3&slide_full=0&slide_dir=-1&mode=low">[normal size]</a>&nbsp;&nbsp;||
    &nbsp;Delay:&nbsp;<select name="time" size=1  onchange="reset_timer()" style="font-size:10px;">
<option value=1 >1 second</option>
<option value=2 >2 seconds</option>
<option value=3 selected>3 seconds</option>
<option value=4 >4 seconds</option>
<option value=5 >5 seconds</option>
<option value=10 >10 seconds</option>
<option value=15 >15 seconds</option>
<option value=30 >30 seconds</option>
<option value=45 >45 seconds</option>
<option value=60 >60 seconds</option>
</select>
        &nbsp;Loop:&nbsp;<input type="checkbox" name="loopCheck"  onclick='toggleLoop();'>
        </span>
    </td>
    <td width="1"><img src="http://www.solarbotics.net/gallery/images/pixel_trans.gif" width="1" height="1" alt=""></td>
  </tr>
  <tr>
    <td colspan="3"><img src="http://www.solarbotics.net/gallery/images/pixel_trans.gif" width="1" height="1" alt=""></td>
  </tr>
</table>
</form>

    </td>
  </tr>
</table>

<br>

<div align="center">


<table width=1% border=0 cellspacing=0 cellpadding=0>
  <tr bgcolor="black">
    <td colspan=3 height=1><img src="http://www.solarbotics.net/gallery/images/pixel_trans.gif" width="1" height="1" alt=""></td>
  </tr>
  <tr>
    <td bgcolor="black" width=1><img src="http://www.solarbotics.net/gallery/images/pixel_trans.gif" width="1" height="1" alt=""></td>
    <script language="JavaScript">
    document.write("<td><img border=0 src="+photo_urls[1]+" name=slide></td>");
    </script>
    <td bgcolor="black" width=1><img src="http://www.solarbotics.net/gallery/images/pixel_trans.gif" width="1" height="1" alt=""></td>
  </tr>
  <tr bgcolor="black">
    <td colspan=3 height=1><img src="http://www.solarbotics.net/gallery/images/pixel_trans.gif" width="1" height="1" alt=""></td>
  </tr>
</table>
<br>

<script language="Javascript">
/* show the caption either in a nice div or an ugly form textarea */
document.write("<div class='modcaption'>" + "[" + current_location + " of " + photo_count + "] " + photo_captions[1] + "</div>");

/* Start the show. */
play();

</script>

 

</div>




    </td>
  </tr>
  <tr>
    <td class="modfooter">
    <!-- The Gallery code version number, linked to the Gallery home page -->
    <table width="100%"><tr><td>
    <span class="fineprint">
    Powered by <a href="http://gallery.sourceforge.net">Gallery</a> v1.4.3-pl2    </span>
    </td>
<td align="right"></td>    </tr>
    </table>
    </td>
  </tr>
</table>


</body>
</html>
