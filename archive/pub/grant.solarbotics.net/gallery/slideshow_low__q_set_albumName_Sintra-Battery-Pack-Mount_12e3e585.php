<html> 
<head>
  <title>Slide Show for album :: Sintra battery pack mount</title>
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
                  &nbsp;Sintra battery pack mount&nbsp;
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
photo_urls[1] = "http://grant.solarbotics.net/albums/Sintra-Battery-Pack-Mount/IMG_3673.sized.jpg";
photo_captions[1] = "Cut a 6mm thick piece of sintra 1  wide by 1and 5/8 long. ";
photo_urls[2] = "http://grant.solarbotics.net/albums/Sintra-Battery-Pack-Mount/IMG_3677.sized.jpg";
photo_captions[2] = "Cut out two notches to make room for the zip ties.";
photo_urls[3] = "http://grant.solarbotics.net/albums/Sintra-Battery-Pack-Mount/IMG_3679.sized.jpg";
photo_captions[3] = "Take the wheels and battery pack off the Sumovore. ";
photo_urls[4] = "http://grant.solarbotics.net/albums/Sintra-Battery-Pack-Mount/IMG_3684.sized.jpg";
photo_captions[4] = "Place the Sintra piece between the motors like so.";
photo_urls[5] = "http://grant.solarbotics.net/albums/Sintra-Battery-Pack-Mount/IMG_3687.sized.jpg";
photo_captions[5] = "Two #4 screws that are 1  long fit well into the sides. You may want to drill the mounting holes in the motors a bit larger so that the screws don't thread into the motor.";
photo_urls[6] = "http://grant.solarbotics.net/albums/Sintra-Battery-Pack-Mount/IMG_3688.sized.jpg";
photo_captions[6] = "Drill the screws in.";
photo_urls[7] = "http://grant.solarbotics.net/albums/Sintra-Battery-Pack-Mount/IMG_3692.sized.jpg";
photo_captions[7] = "The battery pack will need to have another pair of holes drilled.";
photo_urls[8] = "http://grant.solarbotics.net/albums/Sintra-Battery-Pack-Mount/IMG_3695.sized.jpg";
photo_captions[8] = "The holes are drilled 1/8th  slightly behind center and off to either side of the battery so that the screw heads will not interfere with the batteries.";
photo_urls[9] = "http://grant.solarbotics.net/albums/Sintra-Battery-Pack-Mount/IMG_3698.sized.jpg";
photo_captions[9] = "The back side of the battery pack with the holes drilled.";
photo_urls[10] = "http://grant.solarbotics.net/albums/Sintra-Battery-Pack-Mount/IMG_3699.sized.jpg";
photo_captions[10] = "Mounting the battery pack to the sintra with 1/4  screws.";
photo_urls[11] = "http://grant.solarbotics.net/albums/Sintra-Battery-Pack-Mount/IMG_3703.sized.jpg";
photo_captions[11] = "Don't forget to re-attach the battery pack.";
photo_urls[12] = "http://grant.solarbotics.net/albums/Sintra-Battery-Pack-Mount/IMG_3710.sized.jpg";
photo_captions[12] = "Add the wheels and the batteries and your done!";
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

    var slideShowUrl = "http://grant.solarbotics.net/gallery/slideshow_low.php?set_albumName=Sintra-Battery-Pack-Mount";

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
&nbsp;Gallery: <a href="http://grant.solarbotics.net/gallery/albums.php">Grant's Online Album</a>&nbsp;<img src="http://grant.solarbotics.net/gallery/images/nav_home.gif" width="13" height="11" alt="navigate UP" title="navigate UP">&nbsp;Album: <a href="http://grant.solarbotics.net/gallery/Sumovore">Sumovore Mods</a>&nbsp;<img src="http://grant.solarbotics.net/gallery/images/nav_home.gif" width="13" height="11" alt="navigate UP" title="navigate UP">&nbsp;Album: <a href="http://grant.solarbotics.net/gallery/Sintra-Battery-Pack-Mount">Sintra battery pack mount</a>&nbsp;      <img src="http://grant.solarbotics.net/gallery/images/nav_home.gif" width="13" height="11" alt="navigate UP" title="navigate UP">&nbsp;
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

<a href="http://grant.solarbotics.net/gallery/slideshow_low.php?set_albumName=Sintra-Battery-Pack-Mount&slide_index=1&slide_loop=0&slide_pause=3&slide_full=1&slide_dir=1">[full size]</a>&nbsp;<a href="http://grant.solarbotics.net/gallery/slideshow_low.php?set_albumName=Sintra-Battery-Pack-Mount&slide_index=1&slide_loop=0&slide_pause=3&slide_full=0&slide_dir=-1">[reverse direction]</a>    &nbsp;&nbsp;||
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
