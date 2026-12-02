<html> 
<head>
  <title>Slide Show for album :: Robolympics 2004</title>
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
                  &nbsp;Robolympics 2004&nbsp;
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
photo_urls[1] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4778.sized.jpg";
photo_captions[1] = "A big dome close to the Exploratorium";
photo_urls[2] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4779.sized.jpg";
photo_captions[2] = "Night shot of big tree's, on my way to the Golden Gate bridge";
photo_urls[3] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4783.sized.jpg";
photo_captions[3] = "The stars were remarkably clear.";
photo_urls[4] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4817.sized.jpg";
photo_captions[4] = "Baby sea lion, cute eh?";
photo_urls[5] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4834.sized.jpg";
photo_captions[5] = "Dinosaur made from chrome bumpers. I would love to mechanize something like this.";
photo_urls[6] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4863.sized.jpg";
photo_captions[6] = "First walk on the Golden Gate.";
photo_urls[7] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4874.sized.jpg";
photo_captions[7] = " The Rock  as seen from the Golden Gate";
photo_urls[8] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4880.sized.jpg";
photo_captions[8] = "Big cable";
photo_urls[9] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4909.sized.jpg";
photo_captions[9] = "Ant weight combat robot";
photo_urls[10] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4910.sized.jpg";
photo_captions[10] = "I love those shirts.";
photo_urls[11] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4919.sized.jpg";
photo_captions[11] = "Micro sumo built by Monty creator of the Megabitty.  link: http://www.bittybot.com/";
photo_urls[12] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4920.sized.jpg";
photo_captions[12] = "A bitty walker built by Monty.";
photo_urls[13] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4933.sized.jpg";
photo_captions[13] = "Lego hexapod";
photo_urls[14] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4941.sized.jpg";
photo_captions[14] = "Micro sumo built with four GM10 motors from Solarbotics";
photo_urls[15] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4953.sized.jpg";
photo_captions[15] = "Simple two legged walkers.";
photo_urls[16] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4955.sized.jpg";
photo_captions[16] = "Impressive robot one competitors.";
photo_urls[17] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4957.sized.jpg";
photo_captions[17] = "Bill Harrison, creator of the minisumo class setting up for sumo registration, lots of no-shows tho.";
photo_urls[18] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4965.sized.jpg";
photo_captions[18] = "A collection of bitty bots";
photo_urls[19] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4970.sized.jpg";
photo_captions[19] = "Angel and devil for your shoulders, built by Nick Donaldson of  got robots   link: http://www.gotrobots.com/";
photo_urls[20] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4974.sized.jpg";
photo_captions[20] = "The wheels drying on my minisumo. Used some gasket compound for slightly better traction.";
photo_urls[21] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4982.sized.jpg";
photo_captions[21] = "Ahhh storm troopers";
photo_urls[22] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4993.sized.jpg";
photo_captions[22] = "The current #1 minisumo.";
photo_urls[23] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4997.sized.jpg";
photo_captions[23] = "The Nightmare.";
photo_urls[24] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_5000.sized.jpg";
photo_captions[24] = "A shot of the combat pit.";
photo_urls[25] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_5146.sized.jpg";
photo_captions[25] = "Dave getting an interview.";
photo_urls[26] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_5148.sized.jpg";
photo_captions[26] = "Storm troopers like to watch the sumo competitions.";
photo_urls[27] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_5161.sized.jpg";
photo_captions[27] = "Don't pic on the little guy!";
photo_urls[28] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_5177.sized.jpg";
photo_captions[28] = "Dave helping with the ribbon climber.";
photo_urls[29] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_5192.sized.jpg";
photo_captions[29] = "Dave running the photovore competition.";
photo_urls[30] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_5195.sized.jpg";
photo_captions[30] = "Some battle damage.";
photo_urls[31] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_5196.sized.jpg";
photo_captions[31] = "Love the shirts.";
photo_urls[32] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_5206.sized.jpg";
photo_captions[32] = "A bizzare robot one competition where they have to pop ballons on each others backs with toothpics.";
photo_urls[33] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_5216.sized.jpg";
photo_captions[33] = "A retrofit of a RM2 inside of a modified GM7";
photo_urls[34] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_5217.sized.jpg";
photo_captions[34] = "Very nice solar speeder, one first place in the competition. Uses Wilfs power smart MSE";
photo_urls[35] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_5219.sized.jpg";
photo_captions[35] = "Robosapien has a buddy.";
photo_urls[36] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_5224.sized.jpg";
photo_captions[36] = "The rocky moutains over the wingtip, on my way back home.";
photo_urls[37] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4552.sized.jpg";
photo_captions[37] = " The Rock ";
photo_urls[38] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4560.sized.jpg";
photo_captions[38] = "Taken while setting the clock on my camera to the local time.";
photo_urls[39] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4561.sized.jpg";
photo_captions[39] = "Bubba gump shrimp?";
photo_urls[40] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4569.sized.jpg";
photo_captions[40] = "Things";
photo_urls[41] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4579.sized.jpg";
photo_captions[41] = "Turbot!";
photo_urls[42] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4586.sized.jpg";
photo_captions[42] = "12:01? they sure do get specific. Wonder what lawsuit led to that?";
photo_urls[43] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4588.sized.jpg";
photo_captions[43] = "It was a sign. I went left.";
photo_urls[44] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4605.sized.jpg";
photo_captions[44] = "IMG_4605.jpg";
photo_urls[45] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4615.sized.jpg";
photo_captions[45] = "The golden gate.";
photo_urls[46] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4645.sized.jpg";
photo_captions[46] = "The scary bush man.";
photo_urls[47] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4646.sized.jpg";
photo_captions[47] = "I regret not picking this up while I had the chance but how the hell would I get it back? Anyway Free 17'' monitor I saw while walking.";
photo_urls[48] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4651.sized.jpg";
photo_captions[48] = "Place just outside of the Exploritorium.";
photo_urls[49] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4657.sized.jpg";
photo_captions[49] = "Walking to the Exploritorium.";
photo_urls[50] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4698.sized.jpg";
photo_captions[50] = "Argon and high voltage, wheee.";
photo_urls[51] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4712.sized.jpg";
photo_captions[51] = "Myself as seen by an IR camera.";
photo_urls[52] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4722.sized.jpg";
photo_captions[52] = "My bubble reflection";
photo_urls[53] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4756.sized.jpg";
photo_captions[53] = "This is where the event was held, Fort Mason.";
photo_urls[54] = "http://grant.solarbotics.net/albums/Robolympics_2004/IMG_4774.sized.jpg";
photo_captions[54] = "The bridge at night.";
var photo_count = 54; 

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

    var slideShowUrl = "http://grant.solarbotics.net/gallery/slideshow_low.php?set_albumName=Robolympics_2004";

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
&nbsp;Gallery: <a href="http://grant.solarbotics.net/gallery/albums.php">Grant's Online Album</a>&nbsp;<img src="http://grant.solarbotics.net/gallery/images/nav_home.gif" width="13" height="11" alt="navigate UP" title="navigate UP">&nbsp;Album: <a href="http://grant.solarbotics.net/gallery/Robolympics_2004">Robolympics 2004</a>&nbsp;      <img src="http://grant.solarbotics.net/gallery/images/nav_home.gif" width="13" height="11" alt="navigate UP" title="navigate UP">&nbsp;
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

<a href="http://grant.solarbotics.net/gallery/slideshow_low.php?set_albumName=Robolympics_2004&slide_index=1&slide_loop=0&slide_pause=3&slide_full=1&slide_dir=-1">[full size]</a>&nbsp;<a href="http://grant.solarbotics.net/gallery/slideshow_low.php?set_albumName=Robolympics_2004&slide_index=1&slide_loop=0&slide_pause=3&slide_full=0&slide_dir=1">[forward direction]</a>    &nbsp;&nbsp;||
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
