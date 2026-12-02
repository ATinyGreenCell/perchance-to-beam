<html>
<head>
  <title>Slide Show for album :: Solarbotics goes to San Francisco!</title>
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
                  &nbsp;Slide Show for album :: Solarbotics goes to San Francisco!&nbsp;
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
var full = 0;
var direction = 1;
photo_urls[1] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0836.sized.jpg";
photo_captions[1] = "Dave, on the beach, in the fog!";
photo_urls[2] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0879.sized.jpg";
photo_captions[2] = "Dan Gates";
photo_urls[3] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0881.sized.jpg";
photo_captions[3] = "Dan's sumo";
photo_urls[4] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0884.sized.jpg";
photo_captions[4] = "Dan's stuff!";
photo_urls[5] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0885.sized.jpg";
photo_captions[5] = "Hexapod deluxe!";
photo_urls[6] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0892.sized.jpg";
photo_captions[6] = "IMG_0892.JPG";
photo_urls[7] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0887.sized.jpg";
photo_captions[7] = "Nick & Cheeky";
photo_urls[8] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0894.sized.jpg";
photo_captions[8] = "Fujitsu HOAP biped";
photo_urls[9] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0895.sized.jpg";
photo_captions[9] = "IMG_0895.JPG";
photo_urls[10] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0896.sized.jpg";
photo_captions[10] = "IMG_0896.JPG";
photo_urls[11] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0899.sized.jpg";
photo_captions[11] = "Aibo flyer";
photo_urls[12] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0900.sized.jpg";
photo_captions[12] = "Aibo demo";
photo_urls[13] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0902.sized.jpg";
photo_captions[13] = "IMG_0902.JPG";
photo_urls[14] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0903.sized.jpg";
photo_captions[14] = "IMG_0903.JPG";
photo_urls[15] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0905.sized.jpg";
photo_captions[15] = "Stripped Aibo";
photo_urls[16] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0910.sized.jpg";
photo_captions[16] = "Mini Nightmare Antweight";
photo_urls[17] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0911.sized.jpg";
photo_captions[17] = "More Antweights";
photo_urls[18] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0913.sized.jpg";
photo_captions[18] = "Nanosumo";
photo_urls[19] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0914.sized.jpg";
photo_captions[19] = "Fliptop nanosumo";
photo_urls[20] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0915.sized.jpg";
photo_captions[20] = "IMG_0915.JPG";
photo_urls[21] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0916.sized.jpg";
photo_captions[21] = "IMG_0916.JPG";
photo_urls[22] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0923.sized.jpg";
photo_captions[22] = "Aibo...furless. If it had fur.";
photo_urls[23] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0926.sized.jpg";
photo_captions[23] = "Lotsa minisumos!";
photo_urls[24] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0985.sized.jpg";
photo_captions[24] = "Love that shirt!";
photo_urls[25] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0935.sized.jpg";
photo_captions[25] = "Antweight arena";
photo_urls[26] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_0949.sized.jpg";
photo_captions[26] = "Crowds!";
photo_urls[27] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_1001.sized.jpg";
photo_captions[27] = "Casey Holmes' Mini Hexipods";
photo_urls[28] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_1007.sized.jpg";
photo_captions[28] = "Quick movin' Hexapod!";
photo_urls[29] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_1016.sized.jpg";
photo_captions[29] = "David Caulkins - RSA organizer";
photo_urls[30] = "http://www.solarbotics.net/albums/SanFranciscoRSA/IMG_1017.sized.jpg";
photo_captions[30] = "BEAM in the press!";
var photo_count = 30; 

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

    var slideShowUrl = "http://www.solarbotics.net/gallery/slideshow.php?set_albumName=SanFranciscoRSA&mode=low";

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
    <td class="admin" align="right" valign="middle" width="3000" height="18">&nbsp;<span class="admin">&nbsp;<a class="admin" href="http://www.solarbotics.net/gallery/slideshow.php?mode=applet&set_albumName=SanFranciscoRSA">[Fullscreen applet]</a>&nbsp;<a class="admin" href="http://www.solarbotics.net/gallery/slideshow.php?mode=high&set_albumName=SanFranciscoRSA">[Modern browsers]</a>&nbsp;Compatible but limited</span>&nbsp;</td>
  </tr>
</table>    
    </td>
  </tr>
  <tr>
    <td class="navtableborderend">

<table width="100%" border="0" cellspacing="0" cellpadding="0" class="modnavboxmid">
  <tr> 
    <td align="right" width="3000" height="18" class="bread">
&nbsp;Gallery: <a class="bread" href="http://www.solarbotics.net/gallery/albums.php">Solarbotics.net Digital Gallery</a>&nbsp;&nbsp;Album: <a class="bread" href="http://www.solarbotics.net/gallery/SanFranciscoRSA">Solarbotics goes to San Francisco!</a>&nbsp;    </td> 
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
<a class="admin" href="http://www.solarbotics.net/gallery/slideshow.php?set_albumName=SanFranciscoRSA&slide_index=1&slide_loop=0&slide_pause=3&slide_full=0&slide_dir=-1&mode=low">[reverse direction]</a>
<a class="admin" href="http://www.solarbotics.net/gallery/slideshow.php?set_albumName=SanFranciscoRSA&slide_index=1&slide_loop=0&slide_pause=3&slide_full=1&slide_dir=1&mode=low">[full size]</a>&nbsp;&nbsp;||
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
