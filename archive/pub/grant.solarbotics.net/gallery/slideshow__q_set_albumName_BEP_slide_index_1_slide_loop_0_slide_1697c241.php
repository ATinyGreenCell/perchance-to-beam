<br />
<b>Warning</b>:  fopen(/data/ftp/sb.net.users/grant/albums/BEP/album.dat) [<a href='function.fopen'>function.fopen</a>]: failed to open stream: Permission denied in <b>/data/ftp/sb.net.users/grant/gallery/platform/fs_unix.php</b> on line <b>55</b><br />
<br />
<b>Warning</b>:  fopen(/data/ftp/sb.net.users/grant/albums/BEP/album.dat) [<a href='function.fopen'>function.fopen</a>]: failed to open stream: Permission denied in <b>/data/ftp/sb.net.users/grant/gallery/platform/fs_unix.php</b> on line <b>55</b><br />
<br />
<b>Warning</b>:  fopen(/data/ftp/sb.net.users/grant/albums/BEP/photos.dat) [<a href='function.fopen'>function.fopen</a>]: failed to open stream: Permission denied in <b>/data/ftp/sb.net.users/grant/gallery/platform/fs_unix.php</b> on line <b>55</b><br />
<br />
<b>Warning</b>:  fopen(/data/ftp/sb.net.users/grant/albums/BEP/photos.dat) [<a href='function.fopen'>function.fopen</a>]: failed to open stream: Permission denied in <b>/data/ftp/sb.net.users/grant/gallery/platform/fs_unix.php</b> on line <b>55</b><br />
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">

<html>
<head>
  <title>Slide Show for album :: Christmas light BEP App</title>
<meta http-equiv="content-style-type" content="text/css">
  <meta http-equiv="content-type" content="Mime-Type; charset=ISO-8859-1">
  <meta name="content-language" content="en-US">

  <link rel="stylesheet" type="text/css" href="http://grant.solarbotics.net/gallery/skins/bubbles/css/embedded_style.css">
  <link rel="stylesheet" type="text/css" href="http://grant.solarbotics.net/gallery/skins/bubbles/css/standalone_style.css">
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
			<td nowrap class="head" align="left">&nbsp;Slide Show for album :: Christmas light BEP App&nbsp;</td>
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

<script language="JavaScript" SRC="http://grant.solarbotics.net/gallery/js/client_sniff.js"></script>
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
var full = 0;
var direction = -1;
photo_urls[1] = "http://grant.solarbotics.net/albums/BEP/IMG_3788.sized.jpg";
photo_captions[1] = "The parts";
photo_urls[2] = "http://grant.solarbotics.net/albums/BEP/IMG_3790.sized.jpg";
photo_captions[2] = "Top side soldering";
photo_urls[3] = "http://grant.solarbotics.net/albums/BEP/IMG_3792.sized.jpg";
photo_captions[3] = "Bottom side showing the 74HCT240 chip, 0.01uF caps and 470K enable tie down resistor.";
photo_urls[4] = "http://grant.solarbotics.net/albums/BEP/IMG_3798.jpg";
photo_captions[4] = "Cut the trace that shunts the tie down resistor, else it will never shut off.";
photo_urls[5] = "http://grant.solarbotics.net/albums/BEP/IMG_3821.sized.jpg";
photo_captions[5] = "Series transistors run off the same bicore output.";
photo_urls[6] = "http://grant.solarbotics.net/albums/BEP/IMG_3825.sized.jpg";
photo_captions[6] = "A closeup of the same.";
photo_urls[7] = "http://grant.solarbotics.net/albums/BEP/IMG_3829.sized.jpg";
photo_captions[7] = "Coil connection between Vdd and the collector of the transistor.";
photo_urls[8] = "http://grant.solarbotics.net/albums/BEP/IMG_3814.sized.jpg";
photo_captions[8] = "The photodiode.";
photo_urls[9] = "http://grant.solarbotics.net/albums/BEP/IMG_3818.sized.jpg";
photo_captions[9] = "The suspended bicore resistor, tuned for about 18khz.";
photo_urls[10] = "http://grant.solarbotics.net/albums/BEP/IMG_3832.sized.jpg";
photo_captions[10] = "The string of LED's all in series. The last LED is white.";
photo_urls[11] = "http://grant.solarbotics.net/albums/BEP/IMG_4231.sized.jpg";
photo_captions[11] = "And there it is.";
photo_urls[12] = "http://grant.solarbotics.net/albums/BEP/IMG_4236.sized.jpg";
photo_captions[12] = "A top View.";
photo_urls[13] = "http://grant.solarbotics.net/albums/BEP/IMG_4228.sized.jpg";
photo_captions[13] = "The white LED pointed at the camera.";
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

    var slideShowUrl = "http://grant.solarbotics.net/gallery/slideshow.php?set_albumName=BEP&amp;mode=low";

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


<table border="0" cellspacing="0" cellpadding="0" width="100%">
<tr>
	<td class="navtableborderbegin">
<table border="0" cellspacing="0" cellpadding="0" class="modnavboxtop">
  <tr> 
    <td class="admin" align="left" valign="middle" width="4000" height="18">&nbsp;Slide Show</td>
    <td class="admin" align="right" valign="middle" width="3000" height="18">&nbsp;<span class="admin">&nbsp;<a class="admin" href="http://grant.solarbotics.net/gallery/slideshow.php?mode=applet&amp;set_albumName=BEP">[Fullscreen applet]</a>&nbsp;<a class="admin" href="http://grant.solarbotics.net/gallery/slideshow.php?mode=high&amp;set_albumName=BEP">[Modern browsers]</a>&nbsp;Compatible but limited</span>&nbsp;</td>
  </tr>
</table>    
	</td>
</tr>
<tr>
	<td class="navtableborderend">
<table style="" width="100%" border="0" cellspacing="0" cellpadding="0" class="modnavboxmid">
<tr> 
	
	<td class="bread" height="18" align="right">
		&nbsp;Gallery: <a class="bread" href="http://grant.solarbotics.net/gallery/albums.php">Grant's Gallery</a>&nbsp;
		&nbsp;Album: <a class="bread" href="http://grant.solarbotics.net/gallery/BEP">Christmas light BEP App</a>&nbsp;
	</td> 
</tr>
</table>    
	</td>
</tr>
<tr>
	<td class="navtableborderend">

<form name="TopForm">
<table width="100%" border="0" cellspacing="0" cellpadding="0" class="modnavboxmid">
  <tr>
    <td colspan="3"><img src="http://grant.solarbotics.net/gallery/images/pixel_trans.gif" width="1" height="1" alt=""></td>
  </tr>
  <tr>
    <td height="25" width="1"><img src="http://grant.solarbotics.net/gallery/images/pixel_trans.gif" width="1" height="1" alt=""></td>
    <td width="5000" align="left" valign="middle">
    <span class=admin>
    &nbsp;<a class="admin" href="#" onClick='stop(); return false;'>[stop]</a>
    <a class="admin" href="#" onClick='play(); return false;'>[play]</a>
<a class="admin" href="http://grant.solarbotics.net/gallery/slideshow.php?set_albumName=BEP&amp;slide_index=1&amp;slide_loop=0&amp;slide_pause=3&amp;slide_full=0&amp;slide_dir=1&amp;mode=low">[forward direction]</a>
<a class="admin" href="http://grant.solarbotics.net/gallery/slideshow.php?set_albumName=BEP&amp;slide_index=1&amp;slide_loop=0&amp;slide_pause=3&amp;slide_full=1&amp;slide_dir=-1&amp;mode=low">[full size]</a>&nbsp;&nbsp;||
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
    <td width="1"><img src="http://grant.solarbotics.net/gallery/images/pixel_trans.gif" width="1" height="1" alt=""></td>
  </tr>
  <tr>
    <td colspan="3"><img src="http://grant.solarbotics.net/gallery/images/pixel_trans.gif" width="1" height="1" alt=""></td>
  </tr>
</table>
</form>

	</td>
</tr>
</table>

<br>

<div align="center">


<table border="0" cellspacing="0" cellpadding="0">
<tr>
	<td>
	<script language="JavaScript">
	    document.write("<img border==1 bgcolor=silver src="+photo_urls[1]+" name=slide>");
	</script>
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



  

      <table width="100%" cellspacing="0" cellpadding="0" class="modfooter">
        <tr>
          <td valign=top>
            <!-- The Gallery code version number, linked to the Gallery home page -->
            <span class="fineprint">
	    Powered by <a href="http://gallery.sourceforge.net">Gallery</a> v1.4.4-pl6            </span>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>


</body>
</html>
