<html> 
<head>
  <title>Slide Show for album :: Solar Panel Repair</title>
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
                  &nbsp;Solar Panel Repair&nbsp;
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
photo_urls[1] = "http://grant.solarbotics.net/albums/solarpanelfix/IMG_4405.jpg";
photo_captions[1] = "The top side of a perfectly normal solar panel. Solarbotics part SC2433";
photo_urls[2] = "http://grant.solarbotics.net/albums/solarpanelfix/IMG_4406.jpg";
photo_captions[2] = "The bottom side a perfectly normal SC2433.";
photo_urls[3] = "http://grant.solarbotics.net/albums/solarpanelfix/IMG_4411.jpg";
photo_captions[3] = "Broken SC3766 beside a normal SC3766. If the solar panel is broken like this it will still work but the current output will be decreased by the amount broken off.";
photo_urls[4] = "http://grant.solarbotics.net/albums/solarpanelfix/IMG_4415.jpg";
photo_captions[4] = "Broken SC2433, again this solar panel will still work but at about 1/5 the current output of a normal SC2433.";
photo_urls[5] = "http://grant.solarbotics.net/albums/solarpanelfix/IMG_4416.jpg";
photo_captions[5] = "A common occurance. For some reason you are not able to get solder to stick to the pad. The pads on the panasonic solarcells are copper plated aluminum, quite often the copper plating gets torn off and leaves only the aluminum. Aluminum can be nigh impossible to solder too.";
photo_urls[6] = "http://grant.solarbotics.net/albums/solarpanelfix/IMG_4420.jpg";
photo_captions[6] = "Step 1-  Clean off all the solder flux used while trying to solder to the pad. This can be done with a sharp knife. Be careful not to scrape too hard or you will scratch the pad right off!";
photo_urls[7] = "http://grant.solarbotics.net/albums/solarpanelfix/IMG_4422.jpg";
photo_captions[7] = "Here is a cleaned pad. You can see a bit of copper still so this pad may still be solderable, but lets assume it's not.";
photo_urls[8] = "http://grant.solarbotics.net/albums/solarpanelfix/IMG_4423.jpg";
photo_captions[8] = "A common paperclip will be used for this repair.";
photo_urls[9] = "http://grant.solarbotics.net/albums/solarpanelfix/IMG_4426.jpg";
photo_captions[9] = "Cut a bit off the end of the paper clip.";
photo_urls[10] = "http://grant.solarbotics.net/albums/solarpanelfix/IMG_4429.jpg";
photo_captions[10] = "Bend that end into a  U  shape.";
photo_urls[11] = "http://grant.solarbotics.net/albums/solarpanelfix/IMG_4433.jpg";
photo_captions[11] = "Press the  U  clamp onto the solar panel. This will probably be the most difficult part. You want enough pressure that the paperclip is making an electrical contract but not so much that it scrapes off what remains of the pad.";
photo_urls[12] = "http://grant.solarbotics.net/albums/solarpanelfix/IMG_4439.jpg";
photo_captions[12] = "Top side of the solar panel with the clamp fix. You may want to add a bit of glue to this side. I used thick CA glue.";
photo_urls[13] = "http://grant.solarbotics.net/albums/solarpanelfix/IMG_4444.jpg";
photo_captions[13] = "Solder a wire to the clamp.";
photo_urls[14] = "http://grant.solarbotics.net/albums/solarpanelfix/IMG_4448.jpg";
photo_captions[14] = "The other fix may work if the pad is still mostly intact but what to do if the pad is mostly removed?";
photo_urls[15] = "http://grant.solarbotics.net/albums/solarpanelfix/IMG_4450.jpg";
photo_captions[15] = "Conductive epoxy!";
photo_urls[16] = "http://grant.solarbotics.net/albums/solarpanelfix/IMG_4456.jpg";
photo_captions[16] = "Conductive epoxy out of the box.";
photo_urls[17] = "http://grant.solarbotics.net/albums/solarpanelfix/IMG_4461.jpg";
photo_captions[17] = "Hmmm similar no?";
photo_urls[18] = "http://grant.solarbotics.net/albums/solarpanelfix/IMG_4463.jpg";
photo_captions[18] = "Mix the epoxy and imbed a stranded core wire. Don't forget to put the wire in! unlike the paper clip you can't solder to epoxy!";
photo_urls[19] = "http://grant.solarbotics.net/albums/solarpanelfix/IMG_4469.jpg";
photo_captions[19] = "A different clamp method using a small piece of brass.";
photo_urls[20] = "http://grant.solarbotics.net/albums/solarpanelfix/IMG_4472.jpg";
photo_captions[20] = "A different clamp method using a small piece of brass.";
photo_urls[21] = "http://grant.solarbotics.net/albums/solarpanelfix/IMG_4474.jpg";
photo_captions[21] = "New solarcells. Not bad preformance either.";
photo_urls[22] = "http://grant.solarbotics.net/albums/solarpanelfix/IMG_4475.jpg";
photo_captions[22] = "Soon... Nice thing is that these pads are *much* more durable.";
var photo_count = 22; 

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

    var slideShowUrl = "http://grant.solarbotics.net/gallery/slideshow_low.php?set_albumName=solarpanelfix";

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
&nbsp;Gallery: <a href="http://grant.solarbotics.net/gallery/albums.php">Grant's Online Album</a>&nbsp;<img src="http://grant.solarbotics.net/gallery/images/nav_home.gif" width="13" height="11" alt="navigate UP" title="navigate UP">&nbsp;Album: <a href="http://grant.solarbotics.net/gallery/solarpanelfix">Solar Panel Repair</a>&nbsp;      <img src="http://grant.solarbotics.net/gallery/images/nav_home.gif" width="13" height="11" alt="navigate UP" title="navigate UP">&nbsp;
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

<a href="http://grant.solarbotics.net/gallery/slideshow_low.php?set_albumName=solarpanelfix&slide_index=1&slide_loop=0&slide_pause=3&slide_full=1&slide_dir=1">[full size]</a>&nbsp;<a href="http://grant.solarbotics.net/gallery/slideshow_low.php?set_albumName=solarpanelfix&slide_index=1&slide_loop=0&slide_pause=3&slide_full=0&slide_dir=-1">[reverse direction]</a>    &nbsp;&nbsp;||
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
