<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
  <title>Create User for Solarbotics.net Digital Gallery.</title>
  <meta http-equiv="content-style-type" content="text/css">
  <meta http-equiv="content-type" content="Mime-Type; charset=ISO-8859-1">
  <meta name="content-language" content="en-US">

  <link rel="stylesheet" type="text/css" href="http://www.solarbotics.net/gallery/css/base.css.default">
  <link rel="stylesheet" type="text/css" href="http://www.solarbotics.net/gallery/css/screen.css.default">
  <link rel="shortcut icon" href="http://www.solarbotics.net/gallery/images/favicon.ico">
</head>
<body dir="ltr" class="popupbody">
<div class="popuphead">Create User for Solarbotics.net Digital Gallery.</div>
<div class="popup" align="center">
<form action="http://www.solarbotics.net/gallery/register.php"  name="usercreate_form" method="POST" onsubmit="usercreate_form.create.disabled = true;">
<p></p>

<table>
<tr>
<td>Username</td>
<td>
<input type="text" name="uname" value=""></td>
</tr>
<tr>
	<td>Full Name</td>
	<td><input name="fullname" type="text" value=""></td>
</tr>
<tr>
	<td>Email Address</td>
	<td><input name="email" type="text" value=""></td>
</tr>
</table>

<input type="hidden" name="defaultLanguage" value="en_US">
<input type="hidden" name="send_email" value="">
<p>
Your account information will be sent to the email address you provide.<br><br>
<input type="hidden" name="formaction" value ="">
<input type="submit" name="create" value="Create" onclick="usercreate_form.formaction.value ='create'">
<input type="submit" name="cancel" value="Cancel" onclick='parent.close()'>
</form>
<script language="javascript1.2" type="text/JavaScript">
<!--
// position cursor in top form field
document.usercreate_form.uname.focus();
//--> 
</script>
</div>


</body>
</html>
