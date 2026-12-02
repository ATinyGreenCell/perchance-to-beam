<!-- This is part of CGI:IRC 0.5
  == http://cgiirc.sourceforge.net/
  == Copyright (C) 2000-2002 David Leadbeater <cgiirc@&#8230;>
  == Released under the GNU GPL
  -->

<html>
<head>
<link rel="SHORTCUT ICON" href="images/favicon.ico">
<script language="JavaScript"><!--
function setjs() {
 if(navigator.product == 'Gecko' || (window.opera && document.childNodes)) {
   document.loginform["interface"].value = 'mozilla';
 }else if(window.opera && document.childNodes) {
   document.loginform["interface"].value = 'opera7';
 }else if(navigator.appName == 'Microsoft Internet Explorer' &&
    navigator.userAgent.indexOf("Mac_PowerPC") > 0) {
    document.loginform["interface"].value = 'konqueror';
 }else if(navigator.appName == 'Microsoft Internet Explorer' &&
 document.getElementById && document.getElementById('ietest').innerHTML) {
   document.loginform["interface"].value = 'ie';
 }else if(navigator.appName == 'Konqueror') {
    document.loginform["interface"].value = 'konqueror';
 }else if(window.opera) {
   document.loginform["interface"].value = 'opera';
 }
}
function nickvalid() {
   var nick = document.loginform.Nickname.value;
   if(nick.match(/^[A-Za-z0-9\[\]\{\}^\\\|\_\-`]{1,32}$/))
      return true;
   alert('Please enter a valid nickname');
   document.loginform.Nickname.value = nick.replace(/[^A-Za-z0-9\[\]\{\}^\\\|\_\-`]/g, '');
   return false;
}
//-->
</script>
<title>CGI:IRC Login</title>
</head>
<body bgcolor="#ffffff" text="#000000">
<form method="post" action="irc.cgi" name="loginform" onsubmit="setjs();return nickvalid()">
<input type="hidden" name="interface" value="nonjs">
<table border="0" cellpadding="5" cellspacing="0">
<tr><td colspan="2" align="center" bgcolor="#c0c0dd"><b>CGI:IRC
Login</b></td></tr>
<tr><td align="right" bgcolor="#f1f1f1">Nickname</td><td align="left"
bgcolor="#f1f1f1"><input type="text" name="Nickname" value="SB-753"></td></tr>
<tr><td align="right" bgcolor="#f1f1f1">Realname</td><td align="left"
bgcolor="#f1f1f1"><input type="text" name="Realname" value="Solarbotics.net IRCer"></td></tr>
<tr><td align="right" bgcolor="#f1f1f1">Channel</td><td align="left"
bgcolor="#f1f1f1"><input type="text" name="Channel" value="#beam" disabled="1"></td></tr>
<tr><td align="right" bgcolor="#f1f1f1">Server</td><td align="left"
bgcolor="#f1f1f1"><input type="text" name="Server" value="irc.solarbotics.net" disabled="1"></td></tr>
<tr><td align="right" bgcolor="#f1f1f1">Password</td><td align="left"
bgcolor="#f1f1f1"><input type="password" name="Password" value=""></td></tr>
<tr><td align="right" bgcolor="#f1f1f1">Format</td><td align="left"
bgcolor="#f1f1f1"><select name="Format" style="width: 100%"><option>mirc</option><option>dark</option><option>default</option><option>gothic</option><option>russian</option></select></td></tr>
<tr><td align="left" bgcolor="#d9d9d9">
</td><td align="right" bgcolor="#d9d9d9">
<input type="submit" value="Login" style="background-color: #d9d9d9">
</td></tr></table></form>

<small id="ietest"><a href="http://cgiirc.sourceforge.net/">CGI:IRC</a> 0.5.3 (2003/10/29)<br />
</small>
</body></html>

<!-- Perchance To BEAM, 2026-12-02: in this copy each email address is shortened to the name before the @. Otherwise it is the page exactly as the Wayback Machine captured it. -->
