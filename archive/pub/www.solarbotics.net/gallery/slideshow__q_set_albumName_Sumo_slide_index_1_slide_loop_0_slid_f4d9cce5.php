<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
  <title>Slide Show for album :: Sumo at the Robolympics 2004</title>
<meta http-equiv="content-style-type" content="text/css">
  <meta http-equiv="content-type" content="Mime-Type; charset=ISO-8859-1">
  <meta name="content-language" content="en-US">

  <link rel="stylesheet" type="text/css" href="http://www.solarbotics.net/gallery/css/base.css.default">
  <link rel="stylesheet" type="text/css" href="http://www.solarbotics.net/gallery/css/screen.css.default">
  <link rel="shortcut icon" href="http://www.solarbotics.net/gallery/images/favicon.ico">

<style type="text/css">
</style>
</head>

<body dir="ltr">

 
<table width="100%" border="0">
<tr>
	<td>
	<table cellpadding="0" cellspacing="0" width="100%" border="0" align="center" class="mod_headliner">
        <tr valign="middle">
		<td class="leftspacer"></td>
		<td>
		<table cellspacing="0" cellpadding="0" class="mod_toplight_bg">
		<tr>
                	<td class="mod_toplight_left" align="right"></td>
			<td nowrap class="head" align="left">&nbsp;Slide Show for album :: Sumo at the Robolympics 2004&nbsp;</td>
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

<script src="http://www.solarbotics.net/gallery/js/client_sniff.js" type="text/javascript"></script>
<script type="text/javascript">
</script>

<script type="text/javascript">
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
var full = 0;
var direction = -1;
photo_urls[1] = "http://www.solarbotics.net/albums/Sumo/IMG_0068_micros_and_nanos.jpg";
photo_captions[1] = "Micro and Nano sumo were well represented this year";
photo_urls[2] = "http://www.solarbotics.net/albums/Sumo/IMG_0090_2S2B_vs_Rejoiner.jpg";
photo_captions[2] = "StrongBad getting ready to defend his title against what would become the new champ!";
photo_urls[3] = "http://www.solarbotics.net/albums/Sumo/IMG_0104_2S2B_vs_4WD.jpg";
photo_captions[3] = "2Strong2Bad going up against another 4WD mini-sumo";
photo_urls[4] = "http://www.solarbotics.net/albums/Sumo/IMG_0107_Dave_vs_Grant.jpg";
photo_captions[4] = "Dave vs. Grant - round one!";
photo_urls[5] = "http://www.solarbotics.net/albums/Sumo/IMG_0116_Dave_vs_Grant.jpg";
photo_captions[5] = "Dave vs. Grant - round two!";
photo_urls[6] = "http://www.solarbotics.net/albums/Sumo/IMG_0117_Dave_beats_Grant.jpg";
photo_captions[6] = "2Strong2Bad over Grant's Sumovoracious (really  Ender's Wraith , but SOMEBODY forgot to preregister...)";
photo_urls[7] = "http://www.solarbotics.net/albums/Sumo/IMG_0113_Dave_vs_Singapore.jpg";
photo_captions[7] = "2Strong2Bad's first match against Singapore's  Returner ";
photo_urls[8] = "http://www.solarbotics.net/albums/Sumo/IMG_0121_Grant_vs_Rejoiner_3of3.jpg";
photo_captions[8] = "IMG_0121_Grant_vs_Rejoiner_3of3.JPG";
photo_urls[9] = "http://www.solarbotics.net/albums/Sumo/IMG_1843_Dave_Winchell_microSB_3_4_view.jpg";
photo_captions[9] = "Dave Winchell built this cool 4WD MICRO-sumo from 4 Solarbotics GM10 gear motors";
photo_urls[10] = "http://www.solarbotics.net/albums/Sumo/IMG_1845_Dave_Winchell_microSB.jpg";
photo_captions[10] = "The underside of Dave Winchells' micro-sumo";
photo_urls[11] = "http://www.solarbotics.net/albums/Sumo/IMG_1849_hungry_Monty.jpg";
photo_captions[11] = "Monty Goodson is largely responsible for the growth of micro and nano-sumo. Here he is getting ready to devour the competition...";
photo_urls[12] = "http://www.solarbotics.net/albums/Sumo/IMG_0054_Monty_s_head.jpg";
photo_captions[12] = "The back of Monty's head!";
photo_urls[13] = "http://www.solarbotics.net/albums/Sumo/IMG_1854_returner_3_4_view.jpg";
photo_captions[13] = "Returner - the 2004 Mini-Sumo champ";
photo_urls[14] = "http://www.solarbotics.net/albums/Sumo/IMG_1973_returner_close_up_underside.jpg";
photo_captions[14] = "Returner - the 2004 Mini-Sumo champ";
photo_urls[15] = "http://www.solarbotics.net/albums/Sumo/IMG_1974_returner_close_up.jpg";
photo_captions[15] = "Returner - the 2004 Mini-Sumo champ";
photo_urls[16] = "http://www.solarbotics.net/albums/Sumo/IMG_1998_weee_ain_t_the_champions.jpg";
photo_captions[16] = "1st Place - Singapore (sorry, bad at Asian names) / Returner, 2nd - Grant McKee with Sumovoracious / Ender's Wraith, and (sigh) 3rd to Dave Hrynkiw with 2Strong2Bad";
var photo_count = 16; 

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

    var slideShowUrl = "http://www.solarbotics.net/gallery/slideshow.php?set_albumName=Sumo&amp;mode=low";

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

</script>

<table border="0" cellspacing="0" cellpadding="0" width="100%">
<tr>
	<td class="navtableborderbegin">
<table width="100%"  cellspacing="0" cellpadding="0" id="adminbox">
  <tr> 
    <td align="left">Slide Show</td>
    <td align="right">
	<form name="admin_options_form" action="view_album.php">
	&nbsp;<a class="admin" href="http://www.solarbotics.net/gallery/slideshow.php?mode=applet&amp;set_albumName=Sumo">[Fullscreen applet]</a>&nbsp;<a class="admin" href="http://www.solarbotics.net/gallery/slideshow.php?mode=high&amp;set_albumName=Sumo">[Modern browsers]</a>&nbsp;Compatible but limited	</form>
    </td>
  </tr>
</table>    
	</td>
</tr>
<tr>
	<td class="navtableborderend">

<table style="" width="100%" border="0" cellspacing="0" cellpadding="0" class="modnavboxmid">
<tr> 
			
	<td class="bread" height="18" align="right">
			&nbsp;Gallery: <a class="bread" href="http://www.solarbotics.net/gallery/albums.php">Solarbotics.net Digital Gallery&nbsp;<img src="http://www.solarbotics.net/gallery/images/nav_home.gif" width="13" height="11" alt="navigate UP" title="navigate UP" border="0"></a>&nbsp;
		&nbsp;Album: <a class="bread" href="http://www.solarbotics.net/gallery/SolarboticsreturnstoSanFrancisco">Solarbotics at Robolympics 2004&nbsp;<img src="http://www.solarbotics.net/gallery/images/nav_home.gif" width="13" height="11" alt="navigate UP" title="navigate UP" border="0"></a>&nbsp;
		&nbsp;Album: <a class="bread" href="http://www.solarbotics.net/gallery/Sumo">Sumo at the Robolympics 2004&nbsp;<img src="http://www.solarbotics.net/gallery/images/nav_home.gif" width="13" height="11" alt="navigate UP" title="navigate UP" border="0"></a>&nbsp;
	</td> 
</tr>
</table>    

  
	</td>
</tr>
<tr>
	<td class="navtableborderend">
<form name="TopForm" style="margin:0px">

<table id="menu" align="right"><tr>
	<td><a href="#" onClick="stop(); return false;">[stop]</a></td>
	<td><a href="#" onClick="play(); return false;">[play]</a></td>
	<td><a href="http://www.solarbotics.net/gallery/slideshow.php?set_albumName=Sumo&amp;slide_index=1&amp;slide_loop=0&amp;slide_pause=3&amp;slide_full=0&amp;slide_dir=1&amp;mode=low">[reverse direction]</a></td>
	<td><a href="http://www.solarbotics.net/gallery/slideshow.php?set_albumName=Sumo&amp;slide_index=1&amp;slide_loop=0&amp;slide_pause=3&amp;slide_full=1&amp;slide_dir=-1&amp;mode=low">[full size]</a></td>
	<td class="noLink">[Delay]:</td>
	<td class="noLink"><select name="time" size=1  onchange="reset_timer()" class="adminform">
<option value=1 >1 second</option>
<option value=2 >2 seconds</option>
<option value=3 selected>3 seconds</option>
<option value=5 >5 seconds</option>
<option value=10 >10 seconds</option>
<option value=15 >15 seconds</option>
<option value=30 >30 seconds</option>
<option value=45 >45 seconds</option>
<option value=60 >1 Minute</option>
</select>
</td>
	<td class="noLink">[Loop]:</td>
	<td class="noLink"><input type="checkbox" name="loopCheck"onclick="toggleLoop();"></td></tr></table></form>
	</td>
</tr>
</table>

<br><div align="center">


<table border="0" cellspacing="0" cellpadding="0">
<tr>
	<td>
	<script type="text/javascript">
	    document.write("<img border==1 bgcolor=black src="+photo_urls[1]+" name=slide>");
	</script>
</tr>
</table>

<br>

<script type="text/javascript">
/* show the caption either in a nice div or an ugly form textarea */
document.write("<div class='pcaption'>" + "[" + current_location + " of " + photo_count + "] " + photo_captions[1] + "</div>");

/* Start the show. */
play();

</script>

 

</div>


  
      <table width="100%" cellspacing="0" cellpadding="0" class="modfooter">
        <tr>
          <td valign="top">
            <!-- The Gallery code version number, linked to the Gallery home page -->
            <span class="fineprint">
	    Powered by <a href="http://gallery.sourceforge.net" target="_blank">Gallery</a> v1<!-- 1.5-RC1 -->            </span>
          </td>
          <td style="text-align:right"><a href="http://www.solarbotics.net/gallery/rss.php" style="background-color:#f60; border:2px outset #ffc8a4; color:white; text-decoration:none; font:bold 10px sans-serif; padding:0px 3px 0px 5px; letter-spacing:1;">RSS</a></td> 
        </tr>
      </table>
    </td>
  </tr>
</table>

</body>
</html>
