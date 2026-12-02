<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">

<html>
<head>
  <title>Login to Solarbotics.net Digital Gallery</title>
  <meta http-equiv="content-style-type" content="text/css">
  <meta http-equiv="content-type" content="Mime-Type; charset=ISO-8859-1">
  <meta name="content-language" content="en-US">

  <link rel="stylesheet" type="text/css" href="http://www.solarbotics.net/gallery/css/base.css.default">
  <link rel="stylesheet" type="text/css" href="http://www.solarbotics.net/gallery/css/screen.css.default">
  <link rel="shortcut icon" href="http://www.solarbotics.net/gallery/images/favicon.ico">
</head>
<body dir="ltr" class="popupbody">
<div class="popuphead">Login to Solarbotics.net Digital Gallery</div>
<div class="popup" align="center">
<form action="http://www.solarbotics.net/gallery/login.php"  name="login_form" method="POST">
Logging in gives you greater permission to view, create, modify and delete albums.<p>
<table align="center">

<tr>
	<td>Username</td>
	<td><input type="text" name="username"  class="popupform" value=""></td>
</tr>
<tr>
	<td>Password</td>
	<td><input type="password" name="gallerypassword" class="popupform"></td>
</tr>
</table>

<p>
<div align="center">
	<input type="submit" name="login" value="Login">
	<input type="button" name="cancel" value="Cancel" onclick='parent.close()'>
</div>
</p>
</form>
</div>
<div class="popuphead">Forgotten your password?</div>
<div class="popup" align="center">
<form action="http://www.solarbotics.net/gallery/login.php"  name="forgot_form" method="POST">

<p>
<table align="center">
<tr>
	<td>Username</td>
	<td><input type="text" name="username"  class="popupform" value=""></td>
</tr>
</table>
</p>

<p>
<div align="center"><input type="submit" name="forgot" value="Send me my password"></div>
</form>

</div>

<script language="javascript1.2" type="text/JavaScript">
<!--
// position cursor in top form field
document.login_form.username.focus();
//--> 
</script>



</body>
</html>

