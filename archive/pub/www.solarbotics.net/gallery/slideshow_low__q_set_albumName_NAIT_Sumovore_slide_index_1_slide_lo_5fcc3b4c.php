<html> 
<head>
  <title>Slide Show for album :: NAIT Solarbotics Sumovore Workshop</title>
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
                  &nbsp;NAIT Solarbotics Sumovore Workshop&nbsp;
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
var full = 1;
var direction = -1;
photo_urls[1] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35907.jpg";
photo_captions[1] = "The Poster! Welcome to the NAIT Open House and Robot Challenge";
photo_urls[2] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35908.jpg";
photo_captions[2] = "Getting ready for the workshop";
photo_urls[3] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35909.jpg";
photo_captions[3] = "Workshop was well attended! I";
photo_urls[4] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35910.jpg";
photo_captions[4] = "Richard Rusterholz (standing) is the NAIT instructor who spearheaded the robotic challenge.";
photo_urls[5] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35911.jpg";
photo_captions[5] = "Tom Gray, who we'll hear from later";
photo_urls[6] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35912.jpg";
photo_captions[6] = "Testing, testing, testing. It's all about being able to drive.";
photo_urls[7] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35913.jpg";
photo_captions[7] = "He seems pleased!";
photo_urls[8] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35914.jpg";
photo_captions[8] = "Sweating away over the Sumovore. It was surprising that it took between 3 and 6 hours to build one!";
photo_urls[9] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35915.jpg";
photo_captions[9] = "The first completed Sumovore!";
photo_urls[10] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35916.jpg";
photo_captions[10] = "Another finished Sumovore, custom paint job";
photo_urls[11] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35917.jpg";
photo_captions[11] = "...and from another point of view";
photo_urls[12] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35918.jpg";
photo_captions[12] = "If you're a bad boy at NAIT, they make you sort resistors. Lots and lots of resistors...";
photo_urls[13] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35919.jpg";
photo_captions[13] = "Wheee! Sumovores battling it out!";
photo_urls[14] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35920.jpg";
photo_captions[14] = "Done with the workshop, getting ready for the matches";
photo_urls[15] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35921.jpg";
photo_captions[15] = "The Shaw Theatre before the event...";
photo_urls[16] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35922.jpg";
photo_captions[16] = "... and in the thick of it!";
photo_urls[17] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35923.jpg";
photo_captions[17] = "Solarbotics had a busy booth";
photo_urls[18] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35924.jpg";
photo_captions[18] = "Eric of Solarbotics showing off Sherline machines at the Solarbotics booth";
photo_urls[19] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35925.jpg";
photo_captions[19] = "The competition venue";
photo_urls[20] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35926.jpg";
photo_captions[20] = "Wow, nice joint.";
photo_urls[21] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35927.jpg";
photo_captions[21] = "AND yer CHAMPYON IS.... Tom Gray!";
photo_urls[22] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35928.jpg";
photo_captions[22] = "Nice robot customizing, and nice trophy!";
photo_urls[23] = "http://www.solarbotics.net/albums/NAIT_Sumovore/res35929.jpg";
photo_captions[23] = "Dave of Solarbotics couldn't make it, but he sent his proxy.";
var photo_count = 23; 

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

    var slideShowUrl = "http://www.solarbotics.net/gallery/slideshow_low.php?set_albumName=NAIT_Sumovore";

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
&nbsp;Gallery: <a href="http://www.solarbotics.net/gallery/albums.php">Solarbotics.net Digital Gallery</a>&nbsp;<img src="http://www.solarbotics.net/gallery/images/nav_home.gif" width="13" height="11" alt="navigate UP" title="navigate UP">&nbsp;Album: <a href="http://www.solarbotics.net/gallery/NAIT_Sumovore">NAIT Solarbotics Sumovore Workshop</a>&nbsp;      <img src="http://www.solarbotics.net/gallery/images/nav_home.gif" width="13" height="11" alt="navigate UP" title="navigate UP">&nbsp;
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

<a href="http://www.solarbotics.net/gallery/slideshow_low.php?set_albumName=NAIT_Sumovore&slide_index=1&slide_loop=0&slide_pause=3&slide_full=0&slide_dir=-1">[normal size]</a>&nbsp;<a href="http://www.solarbotics.net/gallery/slideshow_low.php?set_albumName=NAIT_Sumovore&slide_index=1&slide_loop=0&slide_pause=3&slide_full=1&slide_dir=1">[forward direction]</a>    &nbsp;&nbsp;||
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
