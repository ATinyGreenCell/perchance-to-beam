<html> 
<head>
  <title>Slide Show for album :: GM10 Mod</title>
  <link rel="stylesheet" type="text/css" href="http://grant.solarbotics.net/gallery/skins/black/css/embedded_style.css">
<link rel="stylesheet" type="text/css" href="http://grant.solarbotics.net/gallery/skins/black/css/standalone_style.css">  <style type="text/css">
    A:link, A:visited, A:active
      { color: green; }
    A:hover
      { color: #ff6600; }
BODY { background-color:black; }BODY, TD {color:blue; }.head {color:blue; }.headbox {background-color:black; }  </style>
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
                  &nbsp;GM10 Mod&nbsp;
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
var direction = 1;
photo_urls[1] = "http://grant.solarbotics.net/albums/gm10/IMG_3296.sized.jpg";
photo_captions[1] = "Picture of a stock GM10 motor.";
photo_urls[2] = "http://grant.solarbotics.net/albums/gm10/IMG_3299.sized.jpg";
photo_captions[2] = "Step 1. Remove the mouting horn and spring";
photo_urls[3] = "http://grant.solarbotics.net/albums/gm10/IMG_3300.sized.jpg";
photo_captions[3] = "Step 2. Remove the front plate.";
photo_urls[4] = "http://grant.solarbotics.net/albums/gm10/IMG_3329.sized.jpg";
photo_captions[4] = "Step 3. Carefully remove the gears, don't drop any! watch that the steel pinion doesn't fall out. Note: The pinion on the output gear is in fairly tight so it will come out with the gear.";
photo_urls[5] = "http://grant.solarbotics.net/albums/gm10/IMG_3330.sized.jpg";
photo_captions[5] = "Step 4. Put one of the gears back but put it in facing down. This is just to provide a spacer for the next gear.";
photo_urls[6] = "http://grant.solarbotics.net/albums/gm10/IMG_3332.sized.jpg";
photo_captions[6] = "Step 5. Put a second gear on top of the first gear, this time facing upwards.";
photo_urls[7] = "http://grant.solarbotics.net/albums/gm10/IMG_3308.sized.jpg";
photo_captions[7] = "Step 6. Add the output shaft.";
photo_urls[8] = "http://grant.solarbotics.net/albums/gm10/IMG_3335.sized.jpg";
photo_captions[8] = "Step 7. Put the front plate back on so the gears don't fall out. Here you may notice that the motor gear does not mesh with the rest of the gears.";
photo_urls[9] = "http://grant.solarbotics.net/albums/gm10/IMG_3312.sized.jpg";
photo_captions[9] = "Step 8. Take out the motor.";
photo_urls[10] = "http://grant.solarbotics.net/albums/gm10/IMG_3317.sized.jpg";
photo_captions[10] = "Step 9. Move the gear up on the motor shaft with a knife or small flat head screwdriver. ";
photo_urls[11] = "http://grant.solarbotics.net/albums/gm10/IMG_3344.sized.jpg";
photo_captions[11] = "Step 10. Put the motor back in. Notice how the motor gear now meshes with the other gears.";
photo_urls[12] = "http://grant.solarbotics.net/albums/gm10/IMG_3324.sized.jpg";
photo_captions[12] = "Step 11. You can cut off the plastic stops with a pair of side cutters to allow the motor to spin 360 degrees. You will be left with one extra gear so keep it or feed it to your fish, whatever works for you.";
var photo_count = 12; 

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

    var slideShowUrl = "http://grant.solarbotics.net/gallery/slideshow_low.php?set_albumName=gm10";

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
&nbsp;Gallery: <a href="http://grant.solarbotics.net/gallery/albums.php">Grant's Online Album</a>&nbsp;<img src="http://grant.solarbotics.net/gallery/images/nav_home.gif" width="13" height="11" alt="navigate UP" title="navigate UP">&nbsp;Album: <a href="http://grant.solarbotics.net/gallery/gm10">GM10 Mod</a>&nbsp;      <img src="http://grant.solarbotics.net/gallery/images/nav_home.gif" width="13" height="11" alt="navigate UP" title="navigate UP">&nbsp;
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

<a href="http://grant.solarbotics.net/gallery/slideshow_low.php?set_albumName=gm10&slide_index=1&slide_loop=0&slide_pause=3&slide_full=1&slide_dir=1">[full size]</a>&nbsp;<a href="http://grant.solarbotics.net/gallery/slideshow_low.php?set_albumName=gm10&slide_index=1&slide_loop=0&slide_pause=3&slide_full=0&slide_dir=-1">[reverse direction]</a>    &nbsp;&nbsp;||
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
