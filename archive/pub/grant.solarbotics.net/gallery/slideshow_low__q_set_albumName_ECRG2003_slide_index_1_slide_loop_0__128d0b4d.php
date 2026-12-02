<html> 
<head>
  <title>Slide Show for album :: ECRG 2003</title>
  <link rel="stylesheet" type="text/css" href="http://grant.solarbotics.net/gallery/skins/black/css/embedded_style.css">
<link rel="stylesheet" type="text/css" href="http://grant.solarbotics.net/gallery/skins/black/css/standalone_style.css">  <style type="text/css">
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
                  &nbsp;ECRG 2003&nbsp;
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
photo_urls[1] = "http://grant.solarbotics.net/albums/ECRG2003/IMG_3347.sized.jpg";
photo_captions[1] = "They do?";
photo_urls[2] = "http://grant.solarbotics.net/albums/ECRG2003/IMG_3368.sized.jpg";
photo_captions[2] = "The stage is set.";
photo_urls[3] = "http://grant.solarbotics.net/albums/ECRG2003/IMG_3376.sized.jpg";
photo_captions[3] = "Sit on walker, powered by pneumatics built by Jean Paul.";
photo_urls[4] = "http://grant.solarbotics.net/albums/ECRG2003/IMG_3386.sized.jpg";
photo_captions[4] = "Aerogel, the lightest soild in the world a cubic foot of this would weight less than 0.02 grams!";
photo_urls[5] = "http://grant.solarbotics.net/albums/ECRG2003/IMG_3409.sized.jpg";
photo_captions[5] = "The easiest linefollower track simple  S  shape.";
photo_urls[6] = "http://grant.solarbotics.net/albums/ECRG2003/IMG_3410.sized.jpg";
photo_captions[6] = "The slightly harder linefollower track, tighter turns and longer. ";
photo_urls[7] = "http://grant.solarbotics.net/albums/ECRG2003/IMG_3413.sized.jpg";
photo_captions[7] = "The second most difficult track. Has 90 degree bends and a crossing.";
photo_urls[8] = "http://grant.solarbotics.net/albums/ECRG2003/IMG_3415.sized.jpg";
photo_captions[8] = "The nasty difficult course. Acute angles, crossings and rather large breaks in the track. Dave Hylands did remarkable well, only one pickup near the end. I actually tried to make this course impossible but within reason.";
photo_urls[9] = "http://grant.solarbotics.net/albums/ECRG2003/IMG_3435.sized.jpg";
photo_captions[9] = "Dual Nikon 4500's !! 3D photography.";
photo_urls[10] = "http://grant.solarbotics.net/albums/ECRG2003/IMG_3436.sized.jpg";
photo_captions[10] = "Interesting walker built with GM2's";
photo_urls[11] = "http://grant.solarbotics.net/albums/ECRG2003/IMG_3448.sized.jpg";
photo_captions[11] = "Robotart display. The one on the far right is also a linefollower.";
photo_urls[12] = "http://grant.solarbotics.net/albums/ECRG2003/IMG_3471.sized.jpg";
photo_captions[12] = "Heh. Solarbotics 0wn3z!";
photo_urls[13] = "http://grant.solarbotics.net/albums/ECRG2003/IMG_3475.sized.jpg";
photo_captions[13] = "Mr. Wolf taking a picture of Strongbad!";
photo_urls[14] = "http://grant.solarbotics.net/albums/ECRG2003/IMG_3490.sized.jpg";
photo_captions[14] = "Various Sumovores and a pair of full size sumos.";
photo_urls[15] = "http://grant.solarbotics.net/albums/ECRG2003/IMG_3511.sized.jpg";
photo_captions[15] = "Wolfgangs minisumo. Should have called it white lightening, this thing finished the simple linefollower track in just over 3 seconds!";
photo_urls[16] = "http://grant.solarbotics.net/albums/ECRG2003/IMG_3517.sized.jpg";
photo_captions[16] = "A track the was quickly made to demonstrate linefollower. Dave Hylands minisumo/linefollower Marauder finished it no problem. ";
photo_urls[17] = "http://grant.solarbotics.net/albums/ECRG2003/IMG_3542.sized.jpg";
photo_captions[17] = "Lotsa full size sumos at once. That was fun.";
photo_urls[18] = "http://grant.solarbotics.net/albums/ECRG2003/IMG_3549.sized.jpg";
photo_captions[18] = "Minisumo deathmatch!";
photo_urls[19] = "http://grant.solarbotics.net/albums/ECRG2003/IMG_3636.sized.jpg";
photo_captions[19] = "Downtown Toronto, November, 2003.";
photo_urls[20] = "http://grant.solarbotics.net/albums/ECRG2003/IMG_3650.sized.jpg";
photo_captions[20] = "The tallest free standing structure in the world. The top is up there somewhere.";
var photo_count = 20; 

function stop() {
    onoff = 0;
    status = "The slide show is stopped, Click [play] to resume.";
    clearTimeout(timer);
}

function play() {
    onoff = 1;
    status = "Slide show is running...";
    go_to_next_photo();
}

function toggleLoop() {
    if (loop) {
        loop = 0;
    } else {
        loop = 1;
    }
}

function preload_complete() {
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

    var slideShowUrl = "http://grant.solarbotics.net/gallery/slideshow_low.php?set_albumName=ECRG2003";

    document.location = slideShowUrl + "&slide_index=" + next_location + "&slide_full=" + full
	+ "&slide_loop=" + loop + "&slide_pause=" + (timeout_value / 1000) 
	+ "&slide_dir=" + direction;
    return 0;
}

function go_to_next_photo() {
    /* Go to the next location */
    current_location = next_location;

    /* Show the current photo */
    if (!show_current_photo()) {
	wait_for_current_photo();
	return 0;
    }

    preload_next_photo();
    reset_timer();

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
	    images[index].onLoad = preload_complete();
	    images[index].src = photo_urls[index];
	    pics_loaded++;
	}
    } 
}

</Script>


<form name="TopForm">


<table width="100%" border="0" cellspacing="0" cellpadding="0" class="modnavboxmid">
  <tr> 
    <td align="right" width="3000" height="18" class="bread">
&nbsp;Gallery: <a href="http://grant.solarbotics.net/gallery/albums.php">Grant's Online Album</a>&nbsp;<img src="http://grant.solarbotics.net/gallery/images/nav_home.gif" width="13" height="11" alt="navigate UP" title="navigate UP">&nbsp;Album: <a href="http://grant.solarbotics.net/gallery/ECRG2003">ECRG 2003</a>&nbsp;      <img src="http://grant.solarbotics.net/gallery/images/nav_home.gif" width="13" height="11" alt="navigate UP" title="navigate UP">&nbsp;
    </td> 
  </tr>
</table>    
<table width="100%" border="0" cellspacing="0" cellpadding="0" class="modnavboxtop">
  <tr> 
    <td class="adminbox" align="left" valign="middle" width="4000" height="18">&nbsp;Slide Show</td>
    <td class="adminbox" align="right" valign="middle" width="3000" height="18">&nbsp;&nbsp;</td>
  </tr>
</table>    

<table width="100%" border="0" cellspacing="0" cellpadding="0" class="modnavboxmid">
  <tr>
    <td width="5000" align="left" valign="middle">
    <span class=admin>
    &nbsp;<a href="#" onClick='stop(); return false;'>[stop]</a>
    <a href="#" onClick='play(); return false;'>[play]</a>

<a href="http://grant.solarbotics.net/gallery/slideshow_low.php?set_albumName=ECRG2003&slide_index=1&slide_loop=0&slide_pause=3&slide_full=1&slide_dir=-1">[full size]</a>&nbsp;<a href="http://grant.solarbotics.net/gallery/slideshow_low.php?set_albumName=ECRG2003&slide_index=1&slide_loop=0&slide_pause=3&slide_full=0&slide_dir=1">[forward direction]</a>    &nbsp;&nbsp;||
    &nbsp;Delay:<select name="time" size=1  onchange="reset_timer()" style="font-size=10px;">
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
        &nbsp;Loop:<input type="checkbox" name="loopCheck"  onclick='toggleLoop();'>
        </span>
    </td>
  </tr>
</table>

<br>
<div align="center">


<table width=1% border=0 cellspacing=0 cellpadding=0>
  <tr bgcolor="silver">
    <td colspan=3 height=1><img src="http://grant.solarbotics.net/gallery/images/pixel_trans.gif" width="1" height="1" alt=""></td>
  </tr>
  <tr>
    <td bgcolor="silver" width=1><img src="http://grant.solarbotics.net/gallery/images/pixel_trans.gif" width="1" height="1" alt=""></td>
    <script language="JavaScript">
    document.write("<td><img border=0 src="+photo_urls[1]+" name=slide></td>");
    </script>
    <td bgcolor="silver" width=1><img src="http://grant.solarbotics.net/gallery/images/pixel_trans.gif" width="1" height="1" alt=""></td>
  </tr>
  <tr bgcolor="silver">
    <td colspan=3 height=1><img src="http://grant.solarbotics.net/gallery/images/pixel_trans.gif" width="1" height="1" alt=""></td>
  </tr>
</table>
<br>

<script language="Javascript">
/* show the caption either in a nice div or an ugly form textarea */
document.write("<div class='modcaption'>" + "[" + current_location + " of " + photo_count + "] " + photo_captions[1] + "</div>");

/* Load the first picture */
preload_photo(1);

/* Start the show. */
play();

</script>

 

</div>
</form>




    </td>
  </tr>
  <tr>
    <td class="modfooter">
    <!-- The Gallery code version number, linked to the Gallery home page -->
    <table width="100%"><tr><td>
    <span class="fineprint">
    Powered by <a href="http://gallery.sourceforge.net">Gallery</a> v1.4.1-RC3    </span>
    </td>
    </tr>
    </table>
    </td>
  </tr>
</table>



</body>
</html>
