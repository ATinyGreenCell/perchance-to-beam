<br />
<b>Warning</b>:  fopen(/data/ftp/sb.net.users/grant/albums/RoboGames2005/album.dat) [<a href='function.fopen'>function.fopen</a>]: failed to open stream: Permission denied in <b>/data/ftp/sb.net.users/grant/gallery/platform/fs_unix.php</b> on line <b>55</b><br />
<br />
<b>Warning</b>:  fopen(/data/ftp/sb.net.users/grant/albums/RoboGames2005/album.dat) [<a href='function.fopen'>function.fopen</a>]: failed to open stream: Permission denied in <b>/data/ftp/sb.net.users/grant/gallery/platform/fs_unix.php</b> on line <b>55</b><br />
<br />
<b>Warning</b>:  fopen(/data/ftp/sb.net.users/grant/albums/RoboGames2005/photos.dat) [<a href='function.fopen'>function.fopen</a>]: failed to open stream: Permission denied in <b>/data/ftp/sb.net.users/grant/gallery/platform/fs_unix.php</b> on line <b>55</b><br />
<br />
<b>Warning</b>:  fopen(/data/ftp/sb.net.users/grant/albums/RoboGames2005/photos.dat) [<a href='function.fopen'>function.fopen</a>]: failed to open stream: Permission denied in <b>/data/ftp/sb.net.users/grant/gallery/platform/fs_unix.php</b> on line <b>55</b><br />
<br />
<b>Warning</b>:  Cannot modify header information - headers already sent by (output started at /data/ftp/sb.net.users/grant/gallery/platform/fs_unix.php:55) in <b>/data/ftp/sb.net.users/grant/gallery/slideshow.php</b> on line <b>30</b><br />
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">

<html>
<head>
  <title>Slide Show for album :: RoboGames 2005</title>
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
			<td nowrap class="head" align="left">&nbsp;Slide Show for album :: RoboGames 2005&nbsp;</td>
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
var direction = 1;
photo_urls[1] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4411.jpg";
photo_captions[1] = "The plane ride over the Rocky Mountains to Vancouver.  IMG_4411.JPG";
photo_urls[2] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4419.jpg";
photo_captions[2] = "IMG_4419.JPG";
photo_urls[3] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4546.jpg";
photo_captions[3] = "The beach on the west side of the peninsula.  IMG_4546.JPG";
photo_urls[4] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4560.jpg";
photo_captions[4] = "It looks nice but I'm actually stuck on the wrong side of Lake Merced, looong walk. IMG_4560.JPG";
photo_urls[5] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4566.jpg";
photo_captions[5] = "Sunset through the trees.   IMG_4566.JPG";
photo_urls[6] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4456.jpg";
photo_captions[6] = "San Francisco State University Gymnasium the combat robots did their thing.  IMG_4456.JPG";
photo_urls[7] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4455.jpg";
photo_captions[7] = "Setting up inside the gym.  IMG_4455.JPG";
photo_urls[8] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4576.jpg";
photo_captions[8] = "IMG_4576.JPG";
photo_urls[9] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4577.jpg";
photo_captions[9] = "IMG_4577.JPG";
photo_urls[10] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4578.jpg";
photo_captions[10] = "IMG_4578.JPG";
photo_urls[11] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4461.jpg";
photo_captions[11] = "IMG_4461.JPG";
photo_urls[12] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4495.jpg";
photo_captions[12] = "IMG_4495.JPG";
photo_urls[13] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4511.jpg";
photo_captions[13] = "IMG_4511.JPG";
photo_urls[14] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4535.jpg";
photo_captions[14] = "IMG_4535.JPG";
photo_urls[15] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4590.jpg";
photo_captions[15] = "IMG_4590.JPG";
photo_urls[16] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4603.jpg";
photo_captions[16] = "IMG_4603.JPG";
photo_urls[17] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4613.jpg";
photo_captions[17] = "IMG_4613.JPG";
photo_urls[18] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4621.jpg";
photo_captions[18] = "IMG_4621.JPG";
photo_urls[19] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4646.jpg";
photo_captions[19] = "IMG_4646.JPG";
photo_urls[20] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4669.jpg";
photo_captions[20] = "IMG_4669.JPG";
photo_urls[21] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4697.jpg";
photo_captions[21] = "IMG_4697.JPG";
photo_urls[22] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4701.jpg";
photo_captions[22] = "IMG_4701.JPG";
photo_urls[23] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4707.jpg";
photo_captions[23] = "IMG_4707.JPG";
photo_urls[24] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4733.jpg";
photo_captions[24] = "IMG_4733.JPG";
photo_urls[25] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4735.jpg";
photo_captions[25] = "IMG_4735.JPG";
photo_urls[26] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4739.jpg";
photo_captions[26] = "IMG_4739.JPG";
photo_urls[27] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4746.jpg";
photo_captions[27] = "IMG_4746.JPG";
photo_urls[28] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4751.jpg";
photo_captions[28] = "IMG_4751.JPG";
photo_urls[29] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4763.jpg";
photo_captions[29] = "IMG_4763.JPG";
photo_urls[30] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4767.jpg";
photo_captions[30] = "IMG_4767.JPG";
photo_urls[31] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4778.jpg";
photo_captions[31] = "IMG_4778.JPG";
photo_urls[32] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4784.jpg";
photo_captions[32] = "IMG_4784.JPG";
photo_urls[33] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4799.jpg";
photo_captions[33] = "IMG_4799.JPG";
photo_urls[34] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4803.jpg";
photo_captions[34] = "IMG_4803.JPG";
photo_urls[35] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4809.jpg";
photo_captions[35] = "IMG_4809.JPG";
photo_urls[36] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4818.jpg";
photo_captions[36] = "IMG_4818.JPG";
photo_urls[37] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4831.jpg";
photo_captions[37] = "IMG_4831.JPG";
photo_urls[38] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4837.jpg";
photo_captions[38] = "IMG_4837.JPG";
photo_urls[39] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4840.jpg";
photo_captions[39] = "IMG_4840.JPG";
photo_urls[40] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4841.jpg";
photo_captions[40] = "IMG_4841.JPG";
photo_urls[41] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4842.jpg";
photo_captions[41] = "IMG_4842.JPG";
photo_urls[42] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4843.jpg";
photo_captions[42] = "IMG_4843.JPG";
photo_urls[43] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4844.jpg";
photo_captions[43] = "IMG_4844.JPG";
photo_urls[44] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4845.jpg";
photo_captions[44] = "IMG_4845.JPG";
photo_urls[45] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4846.jpg";
photo_captions[45] = "IMG_4846.JPG";
photo_urls[46] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4847.jpg";
photo_captions[46] = "IMG_4847.JPG";
photo_urls[47] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4848.jpg";
photo_captions[47] = "IMG_4848.JPG";
photo_urls[48] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4849.jpg";
photo_captions[48] = "IMG_4849.JPG";
photo_urls[49] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4850.jpg";
photo_captions[49] = "IMG_4850.JPG";
photo_urls[50] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4851.jpg";
photo_captions[50] = "IMG_4851.JPG";
photo_urls[51] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4852.jpg";
photo_captions[51] = "IMG_4852.JPG";
photo_urls[52] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4856.jpg";
photo_captions[52] = "IMG_4856.JPG";
photo_urls[53] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4868.jpg";
photo_captions[53] = "IMG_4868.JPG";
photo_urls[54] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4871.jpg";
photo_captions[54] = "IMG_4871.JPG";
photo_urls[55] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4885.jpg";
photo_captions[55] = "IMG_4885.JPG";
photo_urls[56] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4887.jpg";
photo_captions[56] = "IMG_4887.JPG";
photo_urls[57] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4889.jpg";
photo_captions[57] = "IMG_4889.JPG";
photo_urls[58] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4891.jpg";
photo_captions[58] = "IMG_4891.JPG";
photo_urls[59] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4895.jpg";
photo_captions[59] = "IMG_4895.JPG";
photo_urls[60] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4898.jpg";
photo_captions[60] = "IMG_4898.JPG";
photo_urls[61] = "http://grant.solarbotics.net/albums/RoboGames2005/IMG_4444.jpg";
photo_captions[61] = "IMG_4444.JPG";
var photo_count = 61; 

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

    var slideShowUrl = "http://grant.solarbotics.net/gallery/slideshow.php?set_albumName=RoboGames2005&amp;mode=low";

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
    <td class="admin" align="right" valign="middle" width="3000" height="18">&nbsp;<span class="admin">&nbsp;<a class="admin" href="http://grant.solarbotics.net/gallery/slideshow.php?mode=applet&amp;set_albumName=RoboGames2005">[Fullscreen applet]</a>&nbsp;<a class="admin" href="http://grant.solarbotics.net/gallery/slideshow.php?mode=high&amp;set_albumName=RoboGames2005">[Modern browsers]</a>&nbsp;Compatible but limited</span>&nbsp;</td>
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
		&nbsp;Album: <a class="bread" href="http://grant.solarbotics.net/gallery/RoboGames2005">RoboGames 2005</a>&nbsp;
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
<a class="admin" href="http://grant.solarbotics.net/gallery/slideshow.php?set_albumName=RoboGames2005&amp;slide_index=1&amp;slide_loop=0&amp;slide_pause=3&amp;slide_full=0&amp;slide_dir=-1&amp;mode=low">[reverse direction]</a>
<a class="admin" href="http://grant.solarbotics.net/gallery/slideshow.php?set_albumName=RoboGames2005&amp;slide_index=1&amp;slide_loop=0&amp;slide_pause=3&amp;slide_full=1&amp;slide_dir=1&amp;mode=low">[full size]</a>&nbsp;&nbsp;||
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
	    document.write("<img border==1 bgcolor=black src="+photo_urls[1]+" name=slide>");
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
