<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>BBClone Timezone Hack Stats v0.33.6pre - Timezone Hack</title>
<link rel="shortcut icon" href="images/favicon.ico">
<meta http-equiv="pragma" content="no-cache">
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-15">
<style type="text/css">
  body {margin: 0px}
  a:hover {text-decoration: none; color: #43A246}
  a {text-decoration: underline}
  a.navbar {font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 9pt; text-decoration: underline; color: #838ba0}
  a.navbar:hover  {font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 9pt; text-decoration: none; color: #43A246}
  p.navbar {font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 9pt; color: #98a3d1; font-weight: bold; margin: 0px; padding: 0px}
  p.titlebar {color: #707a9e; font-weight: bold; font-size: 12pt}
  p {font-family: Verdana, Arial, Helvetica, sans-serif; color: #000000; font-size: 8pt}
  td {font-family: Verdana, Arial, Helvetica, sans-serif; color: #000000; font-size: 8pt}
  .graph {font-family: Verdana, Arial, Helvetica, sans-serif; color: #000000; font-size: 7pt; vertical-align: top}
  .capt {font-family: Verdana, Arial, Helvetica, sans-serif; color: #000000; font-size: 8pt}
</style>
</head>

<body bgcolor="#ffffff" link="#ff0000" vlink="#ff0000">
<!-- ############################################# -->
<!-- #                                           # -->
<!-- #             BBClone v 0.33.6pre - Timezone Hack          # -->
<!-- #            http://bbclone.de/             # -->
<!-- #        Licensed under the GNU/GPL         # -->
<!-- #      (c)2001-2004 The BBClone team        # -->
<!-- #                                           # -->
<!-- ############################################# -->

<form method="post" action="/bbclone/show_config.php">
<table border="0" cellspacing="1" cellpadding="2" width="100%" bgcolor="#d1daf4">
<tr align="center">
<td height="26" width="100%" valign="middle">
<p class="navbar">
<a class="navbar" href="show_config.php?lng=en">Configuration</a>&nbsp;|
<a class="navbar" href="show_global.php?lng=en">Global Stats</a>&nbsp;|
<a class="navbar" href="show_detailed.php?lng=en">Detailed Stats</a>&nbsp;|
<a class="navbar" href="show_time.php?lng=en">Time Stats</a>&nbsp;|&nbsp;
<select name="lng" onchange="if (this.selectedIndex>0){location.href='/bbclone/show_config.php?lng=' + this.options[this.selectedIndex].value;}">
<option value="">Language</option>
<option value="bg">Bulgarian</option>
<option value="ca">Catalan</option>
<option value="cs">Czech</option>
<option value="zh-cn">Chinese (Simp.)</option>
<option value="zh-tw">Chinese (Trad.)</option>
<option value="da">Danish</option>
<option value="nl">Dutch</option>
<option value="en" selected>English</option>
<option value="fi">Finnish</option>
<option value="fr">French</option>
<option value="de">German</option>
<option value="it">Italian</option>
<option value="ja">Japanese</option>
<option value="lt">Lithuanian</option>
<option value="pl">Polish</option>
<option value="pt-br">Portuguese (Br.)</option>
<option value="ro">Romanian</option>
<option value="ru">Russian</option>
<option value="es">Spanish</option>
<option value="se">Swedish</option>
<option value="tr">Turkish</option>
<option value="uk">Ukrainian</option>
</select>
&nbsp;<input type="submit" value="Go!">
</p>
</td>
</tr>
</table>
<table border="0" cellspacing="1" cellpadding="2" width="100%" bgcolor="#e8edf9">
<tr>
<td width="100%" align="center">
<p class="titlebar">
Statistics for beamagination.solarbotics.net generated the 2006/04/20
</p>
</td>
</tr>
</table>
</form>
<br />
<div align="center">
<table border="0" cellpadding="4" cellspacing="1" width="760">
<tr bgcolor="#d1daf4">
<td valign="top" width="20%">
<b>Variable's name</b>
</td>
<td valign="top" width="60%">
<b>Explanation</b>
</td>
<td valign="top" width="20%">
<b>Variable's value</b>
</td>
</tr>
<tr bgcolor="#e8edf9">
<td valign="top">
$BBC_MAINSITE
</td>
<td valign="top">
The URL of your website.<br>
If empty, this URL doesn't appear in the navigation bar of all BBClone pages.<br>
<br>
<i>Example:</i><br>
$BBC_MAINSITE = "http://www.mywebhost.com/somewhere/".
</td>
<td valign="top">
no
</td>
</tr>
<tr bgcolor="#e8edf9">
<td valign="top">
$BBC_SHOW_CONFIG
</td>
<td valign="top">
Determines whether the data of show_config.php should be displayed or not
</td>
<td valign="top">
yes
</td>
</tr>
<tr bgcolor="#e8edf9">
<td valign="top">
$BBC_TITLEBAR
</td>
<td valign="top">
The title being displayed in the navigation bar of all BBClone pages.<br>
The following macros are recognized:<br>
<ul>
<li>%SERVER: server name,
<li>%DATE: the current date.
</ul>
HTML tags are allowed, too.
</td>
<td valign="top">
"Statistics for %SERVER generated the %DATE"<br />-&gt;<br /> "Statistics for beamagination.solarbotics.net generated the 2006/04/20"
</td>
</tr>
<tr bgcolor="#e8edf9">
<td valign="top">
$BBC_LANGUAGE
</td>
<td valign="top">
The language you want to use. The default is english.<br>
To learn about available languages, you may take a look at the 
<a href="http://bbclone.de">download section</a> of the BBClone 
website.
</td>
<td valign="top">
"en"
</td>
</tr>
<tr bgcolor="#e8edf9">
<td valign="top">
$BBC_MAXTIME
</td>
<td valign="top">
Period of time (in seconds) between 2 different visits from the same IP/AGENT combination.<br>
The default is the emerging standard: 1800 s
</td>
<td valign="top">
1800
</td>
</tr>
<tr bgcolor="#e8edf9">
<td valign="top">
$BBC_MAXVISIBLE
</td>
<td valign="top">
How many entries do you want to see in the detailed stats?<br>
Default is 100 do not set it higher than 500 (which is useless, anyway)
</td>
<td valign="top">
100
</td>
</tr>
<tr bgcolor="#e8edf9">
<td valign="top">
$BBC_MAXOS
</td>
<td valign="top">
How many OS do you want to see specified in the global stats?
</td>
<td valign="top">
10
</td>
</tr>
<tr bgcolor="#e8edf9">
<td valign="top">
$BBC_MAXBROWSER
</td>
<td valign="top">
How many browsers do you want to see specified in the global stats?
</td>
<td valign="top">
10
</td>
</tr>
<tr bgcolor="#e8edf9">
<td valign="top">
$BBC_MAXEXTENSION
</td>
<td valign="top">
How many extensions do you want to see specified in the global stats?
</td>
<td valign="top">
10
</td>
</tr>
<tr bgcolor="#e8edf9">
<td valign="top">
$BBC_MAXROBOT
</td>
<td valign="top">
How many robots do you want to see specified in the global stats?
</td>
<td valign="top">
10
</td>
</tr>
<tr bgcolor="#e8edf9">
<td valign="top">
$BBC_MAXPAGE
</td>
<td valign="top">
How many pages do you want to see specified in the global stats?
</td>
<td valign="top">
10
</td>
</tr>
<tr bgcolor="#e8edf9">
<td valign="top">
$BBC_MAXORIGIN
</td>
<td valign="top">
How many origins do you want to see specified in the global stats?
</td>
<td valign="top">
10
</td>
</tr>
<tr bgcolor="#e8edf9">
<td valign="top">
$BBC_IGNOREIP
</td>
<td valign="top">
Which IP adress (or subnet) do you want to ignore?<br>
<i>Format:</i> &lt;IP adress or subnet&gt;, &lt;another IP adress or subnet&gt;<br>
Insert a comma "," between each IP. Default is most "local" IP.
</td>
<td valign="top">
"80.179.207.39, 80.178.114.238"
</td>
</tr>
<tr bgcolor="#e8edf9">
<td valign="top">
$BBC_IGNORE_REFER
</td>
<td valign="top">
If you run a couple of sites and don't want them to be listed in your top 
referrer list, you can add the hostnames here. The referrer will be treated 
as "not specified" and no hits are lost. Use the following format:<br />
$BBC_IGNORE_REFER = "www.host1.org, another.host2.org, yetanother.host3.org";<br />
and so on.
</td>
<td valign="top">
no
</td>
</tr>
<tr bgcolor="#e8edf9">
<td valign="top">
$BBC_OWN_REFER
</td>
<td valign="top">
If this flag is set, all referrers originating from the server on which 
bbclone is running are displayed as http://www.myserver.com/ (placeholder for your 
server name) in the referrer ranking. This is useful if you don't want 
bbclone to list paths to administrative pages, protected directories or other 
stuff you want to keep for yourself
</td>
<td valign="top">
yes
</td>
</tr>
<tr bgcolor="#e8edf9">
<td valign="top">
$BBC_NO_STRING
</td>
<td valign="top">
BBClone writes a comment to the html source as indicator of its 
current state. However this output, though convenient, may interfere with some forums 
or content management systems. If you're confronted with a blank page or a couple of "header 
already sent by" messages you need to uncomment this flag to make your scripts work again.
</td>
<td valign="top">
no
</td>
</tr>
<tr bgcolor="#e8edf9">
<td valign="top">
$BBC_DETAILED_STAT_FIELDS
</td>
<td valign="top">
The variable $BBC_DETAILED_STAT_FIELDS determines the columns to display in 
show_detailed.php.<br>
Possible column names are:<br>
"id", "time", "visits", "dns" (hostname), "referer", "os", "browser", "ext" (extension)<br>
The order of the column names is important.<br>
Non-existing columns will be missing on the stats page.<br>
<br>
<i>Examples:</i><br>
$BBC_DETAILED_STAT_FIELDS = "id, time, visits, ext, os, browser"<br>
$BBC_DETAILED_STAT_FIELDS = "date, browser, os, dns"<br>
</td>
<td valign="top">
"id, time, visits, ext, dns, referer, os, browser"
</td>
</tr>
<tr bgcolor="#e8edf9">
<td valign="top">
$BBC_GENERAL_ALIGN_STYLE
</td>
<td valign="top">
Here you can set the main stats page's align style. 
Possible values are "left", "right", "center"
</td>
<td valign="top">
"center"
</td>
</tr>
<tr bgcolor="#e8edf9">
<td valign="top">
$BBC_TITLE_SIZE
</td>
<td valign="top">
The titles' size between 0 (smallest) and 6 (largest)
</td>
<td valign="top">
4
</td>
</tr>
<tr bgcolor="#e8edf9">
<td valign="top">
$BBC_SUBTITLE_SIZE
</td>
<td valign="top">
The subtitles' size between 0 (smallest) and 6 (largest)
</td>
<td valign="top">
2
</td>
</tr>
<tr bgcolor="#e8edf9">
<td valign="top">
$BBC_TEXT_SIZE
</td>
<td valign="top">
The simple text's size between 0 (smallest) and 6 (largest)
</td>
<td valign="top">
1
</td>
</tr>
</table>
</div>
<p align="center"><a href="http://bbclone.de">BBClone v0.33.6pre - Timezone Hack</a> &copy; The BBClone team - Licensed under the <a href="http://www.gnu.org/copyleft/gpl.html">GPL</a>. 
 <a href="http://validator.w3.org/check/referer"><img src="images/valid-html401.png" height="15" width="80" border="0" alt="Valid HTML4.01!" title="Valid HTML4.01!" align="middle"></a>
 <a href="http://jigsaw.w3.org/css-validator/check/referer"><img src="images/vcss.png" height="15" width="80" border="0" alt="Valid CSS!" title="Valid CSS!" align="middle"></a></p>
<br />
<table border="0" cellspacing="1" cellpadding="2" width="100%" bgcolor="#d1daf4">
<tr align="center">
<td height="26" width="100%" valign="middle">
<p class="navbar">
<a class="navbar" href="show_config.php?lng=en">Configuration</a>&nbsp;|
<a class="navbar" href="show_global.php?lng=en">Global Stats</a>&nbsp;|
<a class="navbar" href="show_detailed.php?lng=en">Detailed Stats</a>&nbsp;|
<a class="navbar" href="show_time.php?lng=en">Time Stats</a></p>
</td>
</tr>
</table>
</body>
</html>
