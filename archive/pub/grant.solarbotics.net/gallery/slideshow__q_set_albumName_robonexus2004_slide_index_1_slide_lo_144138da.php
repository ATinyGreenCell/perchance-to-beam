<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">

<html>
<head>
  <title>Slide Show for album :: Robonexus</title>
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
			<td nowrap class="head" align="left">&nbsp;Slide Show for album :: Robonexus&nbsp;</td>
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
photo_urls[1] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3361.sized.jpg";
photo_captions[1] = "The Kawada HRP-2 Lecture, It's too bad I didn't film this one it was one of the better lectures and the guy was hilarious!  IMG_3361.JPG";
photo_urls[2] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3376.sized.jpg";
photo_captions[2] = "IMG_3376.JPG";
photo_urls[3] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3386.sized.jpg";
photo_captions[3] = "IMG_3386.JPG";
photo_urls[4] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3401.sized.jpg";
photo_captions[4] = "Part of the HRP-2 team. The two to the right worked on the head the one on the left got to test the durability of the HRP-2 prototype by kicking it in the stomach!  IMG_3401.JPG";
photo_urls[5] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3412.sized.jpg";
photo_captions[5] = "Setup for the FIRST competition.  IMG_3412.JPG";
photo_urls[6] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3415.sized.jpg";
photo_captions[6] = "The iSwarm a research platform for collective behaviour  IMG_3415.JPG";
photo_urls[7] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3433.sized.jpg";
photo_captions[7] = "Dean Kamen gave his entire lecture from a segway. I met him but forgot to ask for a ride!  IMG_3433.JPG";
photo_urls[8] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3434.sized.jpg";
photo_captions[8] = "IMG_3434.JPG";
photo_urls[9] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3454.sized.jpg";
photo_captions[9] = "IMG_3454.JPG";
photo_urls[10] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3455.sized.jpg";
photo_captions[10] = "IMG_3455.JPG";
photo_urls[11] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3468.sized.jpg";
photo_captions[11] = "The $145,000 packbot, impressivly durable though.  IMG_3468.JPG";
photo_urls[12] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3471.sized.jpg";
photo_captions[12] = "IMG_3471.JPG";
photo_urls[13] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3479.sized.jpg";
photo_captions[13] = "Here is where the event was held. If you look closely you will see a guard walking towards me, apparently you are not allowed to take pictures of buildings anymore!?!  IMG_3479.JPG";
photo_urls[14] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3480.sized.jpg";
photo_captions[14] = "I took this before the guard told me to stop taking pictures.  IMG_3480.JPG";
photo_urls[15] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3483.sized.jpg";
photo_captions[15] = "The HRP-2 You can lease one for five years for $500,000  IMG_3483.JPG";
photo_urls[16] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3491.sized.jpg";
photo_captions[16] = "IMG_3491.JPG";
photo_urls[17] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3493.sized.jpg";
photo_captions[17] = "A few RC 3kG sumos.  IMG_3493.JPG";
photo_urls[18] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3503.sized.jpg";
photo_captions[18] = "IMG_3503.JPG";
photo_urls[19] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3514.sized.jpg";
photo_captions[19] = "A very big potentiometer at Halted specialties, I think it was 500W  IMG_3514.JPG";
photo_urls[20] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3524.sized.jpg";
photo_captions[20] = "IMG_3524.JPG";
photo_urls[21] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3537.sized.jpg";
photo_captions[21] = "IMG_3537.JPG";
photo_urls[22] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3554.sized.jpg";
photo_captions[22] = "IMG_3554.JPG";
photo_urls[23] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3558.sized.jpg";
photo_captions[23] = "Parts made on a rapid prototyping machiene  IMG_3558.JPG";
photo_urls[24] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3582.sized.jpg";
photo_captions[24] = "Robosapien in a lecture  IMG_3582.JPG";
photo_urls[25] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3590.sized.jpg";
photo_captions[25] = "Robosapiens everywhere!  IMG_3590.JPG";
photo_urls[26] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3593.sized.jpg";
photo_captions[26] = "IMG_3593.JPG";
photo_urls[27] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3604.sized.jpg";
photo_captions[27] = "Love the acronyms people.  IMG_3604.JPG";
photo_urls[28] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3607.sized.jpg";
photo_captions[28] = "IMG_3607.JPG";
photo_urls[29] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3609.sized.jpg";
photo_captions[29] = "IMG_3609.JPG";
photo_urls[30] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3620.sized.jpg";
photo_captions[30] = "IMG_3620.JPG";
photo_urls[31] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3631.sized.jpg";
photo_captions[31] = "And on Sunday we went to an amusment park across the road. It was the last day it was open for the year.  IMG_3631.JPG";
photo_urls[32] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3638.sized.jpg";
photo_captions[32] = "IMG_3638.JPG";
photo_urls[33] = "http://grant.solarbotics.net/albums/robonexus2004/IMG_3645.sized.jpg";
photo_captions[33] = "IMG_3645.JPG";
var photo_count = 33; 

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

    var slideShowUrl = "http://grant.solarbotics.net/gallery/slideshow.php?set_albumName=robonexus2004&amp;mode=low";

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
    <td class="admin" align="right" valign="middle" width="3000" height="18">&nbsp;<span class="admin">&nbsp;<a class="admin" href="http://grant.solarbotics.net/gallery/slideshow.php?mode=applet&amp;set_albumName=robonexus2004">[Fullscreen applet]</a>&nbsp;<a class="admin" href="http://grant.solarbotics.net/gallery/slideshow.php?mode=high&amp;set_albumName=robonexus2004">[Modern browsers]</a>&nbsp;Compatible but limited</span>&nbsp;</td>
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
		&nbsp;Album: <a class="bread" href="http://grant.solarbotics.net/gallery/robonexus2004">Robonexus</a>&nbsp;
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
<a class="admin" href="http://grant.solarbotics.net/gallery/slideshow.php?set_albumName=robonexus2004&amp;slide_index=1&amp;slide_loop=0&amp;slide_pause=3&amp;slide_full=0&amp;slide_dir=1&amp;mode=low">[forward direction]</a>
<a class="admin" href="http://grant.solarbotics.net/gallery/slideshow.php?set_albumName=robonexus2004&amp;slide_index=1&amp;slide_loop=0&amp;slide_pause=3&amp;slide_full=1&amp;slide_dir=-1&amp;mode=low">[full size]</a>&nbsp;&nbsp;||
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
