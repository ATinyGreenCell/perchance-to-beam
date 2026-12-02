<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
  <title>Slide Show for album :: podbotics</title>
<meta http-equiv="content-style-type" content="text/css">
  <meta http-equiv="content-type" content="Mime-Type; charset=ISO-8859-1">
  <meta name="content-language" content="en-US">

  <link rel="stylesheet" type="text/css" href="http://www.solarbotics.net/gallery/css/base.css.default">
  <link rel="stylesheet" type="text/css" href="http://www.solarbotics.net/gallery/css/screen.css.default">
  <link rel="shortcut icon" href="http://www.solarbotics.net/gallery/images/favicon.ico">

<style type="text/css">    A:link, A:visited, A:active
      { color: #339966; }
    A:hover
      { color: #ff6600; }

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
			<td nowrap class="head" align="left">&nbsp;Slide Show for album :: podbotics&nbsp;</td>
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
photo_urls[1] = "http://www.solarbotics.net/albums/album02/dscf0233.sized.jpg";
photo_captions[1] = "it is a computer";
photo_urls[2] = "http://www.solarbotics.net/albums/album02/dscf0232.sized.jpg";
photo_captions[2] = "dscf0232";
photo_urls[3] = "http://www.solarbotics.net/albums/album02/dscf0231.sized.jpg";
photo_captions[3] = "dscf0231";
photo_urls[4] = "http://www.solarbotics.net/albums/album02/dscf0224.sized.jpg";
photo_captions[4] = "dscf0224";
photo_urls[5] = "http://www.solarbotics.net/albums/album02/3motor_1.sized.jpg";
photo_captions[5] = "3motor~1";
photo_urls[6] = "http://www.solarbotics.net/albums/album02/5MW1.jpg";
photo_captions[6] = "5MW1";
photo_urls[7] = "http://www.solarbotics.net/albums/album02/5MW2.jpg";
photo_captions[7] = "5MW2";
photo_urls[8] = "http://www.solarbotics.net/albums/album02/5MWB1.jpg";
photo_captions[8] = "5MWB1";
photo_urls[9] = "http://www.solarbotics.net/albums/album02/CRABLEG.jpg";
photo_captions[9] = "CRABLEG";
photo_urls[10] = "http://www.solarbotics.net/albums/album02/CRABTOP.jpg";
photo_captions[10] = "the top of my 8 motor walker";
photo_urls[11] = "http://www.solarbotics.net/albums/album02/SELINOD.jpg";
photo_captions[11] = "SELINOD";
photo_urls[12] = "http://www.solarbotics.net/albums/album02/SPBRAIN.jpg";
photo_captions[12] = "SPBRAIN";
photo_urls[13] = "http://www.solarbotics.net/albums/album02/SPINER.jpg";
photo_captions[13] = "SPINER";
photo_urls[14] = "http://www.solarbotics.net/albums/album02/SUMO.jpg";
photo_captions[14] = "SUMO";
photo_urls[15] = "http://www.solarbotics.net/albums/album02/THEAMIN.jpg";
photo_captions[15] = "THEAMIN";
photo_urls[16] = "http://www.solarbotics.net/albums/album02/TOPCRAB.jpg";
photo_captions[16] = "TOPCRAB";
photo_urls[17] = "http://www.solarbotics.net/albums/album02/UNCRAB.jpg";
photo_captions[17] = "UNCRAB";
photo_urls[18] = "http://www.solarbotics.net/albums/album02/WAKBRAN1.jpg";
photo_captions[18] = "WAKBRAN1";
photo_urls[19] = "http://www.solarbotics.net/albums/album02/WALKMAN.jpg";
photo_captions[19] = "WALKMAN";
photo_urls[20] = "http://www.solarbotics.net/albums/album02/XY.jpg";
photo_captions[20] = "XY";
photo_urls[21] = "http://www.solarbotics.net/albums/album02/babot.sized.jpg";
photo_captions[21] = "babot";
photo_urls[22] = "http://www.solarbotics.net/albums/album02/babot3.sized.jpg";
photo_captions[22] = "babot3";
photo_urls[23] = "http://www.solarbotics.net/albums/album02/balbot_1.sized.jpg";
photo_captions[23] = "balbot~1";
photo_urls[24] = "http://www.solarbotics.net/albums/album02/biped1_1.sized.jpg";
photo_captions[24] = "biped1~1";
photo_urls[25] = "http://www.solarbotics.net/albums/album02/biped2.sized.jpg";
photo_captions[25] = "biped2";
photo_urls[26] = "http://www.solarbotics.net/albums/album02/head.sized.jpg";
photo_captions[26] = "head";
photo_urls[27] = "http://www.solarbotics.net/albums/album02/hilton.sized.jpg";
photo_captions[27] = "hilton";
photo_urls[28] = "http://www.solarbotics.net/albums/album02/hilton_1.sized.jpg";
photo_captions[28] = "hilton~1";
photo_urls[29] = "http://www.solarbotics.net/albums/album02/hiltonuncoverd.sized.jpg";
photo_captions[29] = "hiltonuncoverd";
photo_urls[30] = "http://www.solarbotics.net/albums/album02/inch1.sized.jpg";
photo_captions[30] = "inch1";
photo_urls[31] = "http://www.solarbotics.net/albums/album02/inch1_1.sized.jpg";
photo_captions[31] = "inch1~1";
photo_urls[32] = "http://www.solarbotics.net/albums/album02/inch3_1.sized.jpg";
photo_captions[32] = "inch3~1";
photo_urls[33] = "http://www.solarbotics.net/albums/album02/inch4.sized.jpg";
photo_captions[33] = "inch4";
photo_urls[34] = "http://www.solarbotics.net/albums/album02/inch5.sized.jpg";
photo_captions[34] = "inch5";
photo_urls[35] = "http://www.solarbotics.net/albums/album02/inch6.sized.jpg";
photo_captions[35] = "inch6";
photo_urls[36] = "http://www.solarbotics.net/albums/album02/lizz.sized.jpg";
photo_captions[36] = "lizz";
photo_urls[37] = "http://www.solarbotics.net/albums/album02/lizz1.sized.jpg";
photo_captions[37] = "lizz1";
photo_urls[38] = "http://www.solarbotics.net/albums/album02/lizz2_1.sized.jpg";
photo_captions[38] = "lizz2~1";
photo_urls[39] = "http://www.solarbotics.net/albums/album02/lizz3.sized.jpg";
photo_captions[39] = "lizz3";
photo_urls[40] = "http://www.solarbotics.net/albums/album02/scorpi_1.sized.jpg";
photo_captions[40] = "scorpi~1";
photo_urls[41] = "http://www.solarbotics.net/albums/album02/scottbot.sized.jpg";
photo_captions[41] = "scottbot";
photo_urls[42] = "http://www.solarbotics.net/albums/album02/scotty_1.sized.jpg";
photo_captions[42] = "scotty~1";
photo_urls[43] = "http://www.solarbotics.net/albums/album02/scropi_1.sized.jpg";
photo_captions[43] = "scropi~1";
photo_urls[44] = "http://www.solarbotics.net/albums/album02/scropn.sized.jpg";
photo_captions[44] = "scropn";
photo_urls[45] = "http://www.solarbotics.net/albums/album02/slimyv1.sized.jpg";
photo_captions[45] = "slimyv1";
photo_urls[46] = "http://www.solarbotics.net/albums/album02/slimyv2.sized.jpg";
photo_captions[46] = "slimyv2";
photo_urls[47] = "http://www.solarbotics.net/albums/album02/slimyv3.sized.jpg";
photo_captions[47] = "slimyv3";
photo_urls[48] = "http://www.solarbotics.net/albums/album02/slimyv11.sized.jpg";
photo_captions[48] = "slimyv11";
photo_urls[49] = "http://www.solarbotics.net/albums/album02/slimyv_1.sized.jpg";
photo_captions[49] = "slimyv~1";
photo_urls[50] = "http://www.solarbotics.net/albums/album02/slimyv_2.sized.jpg";
photo_captions[50] = "slimyv~2";
photo_urls[51] = "http://www.solarbotics.net/albums/album02/slimyv_3.sized.jpg";
photo_captions[51] = "slimyv~3";
photo_urls[52] = "http://www.solarbotics.net/albums/album02/snake1.sized.jpg";
photo_captions[52] = "snake1";
photo_urls[53] = "http://www.solarbotics.net/albums/album02/snake_2.sized.jpg";
photo_captions[53] = "snake 2";
var photo_count = 53; 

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

    var slideShowUrl = "http://www.solarbotics.net/gallery/slideshow.php?set_albumName=album02&amp;mode=low";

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
	&nbsp;<a class="admin" href="http://www.solarbotics.net/gallery/slideshow.php?mode=applet&amp;set_albumName=album02">[Fullscreen applet]</a>&nbsp;<a class="admin" href="http://www.solarbotics.net/gallery/slideshow.php?mode=high&amp;set_albumName=album02">[Modern browsers]</a>&nbsp;Compatible but limited	</form>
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
		&nbsp;Album: <a class="bread" href="http://www.solarbotics.net/gallery/Public_Posting">Public BEAM Postings&nbsp;<img src="http://www.solarbotics.net/gallery/images/nav_home.gif" width="13" height="11" alt="navigate UP" title="navigate UP" border="0"></a>&nbsp;
		&nbsp;Album: <a class="bread" href="http://www.solarbotics.net/gallery/album02">podbotics&nbsp;<img src="http://www.solarbotics.net/gallery/images/nav_home.gif" width="13" height="11" alt="navigate UP" title="navigate UP" border="0"></a>&nbsp;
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
	<td><a href="http://www.solarbotics.net/gallery/slideshow.php?set_albumName=album02&amp;slide_index=1&amp;slide_loop=0&amp;slide_pause=3&amp;slide_full=0&amp;slide_dir=1&amp;mode=low">[reverse direction]</a></td>
	<td><a href="http://www.solarbotics.net/gallery/slideshow.php?set_albumName=album02&amp;slide_index=1&amp;slide_loop=0&amp;slide_pause=3&amp;slide_full=1&amp;slide_dir=-1&amp;mode=low">[full size]</a></td>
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
