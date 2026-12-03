<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>
<title>Mohit's Guest Book</title>
<meta content="text/html; charset=windows-1250">
<link href="style.css" type="text/css" rel="stylesheet">
</head>
<body>
<h2 align="center">Mohit's Guest Book</h2>
<p align="center"><a href="http://mobots.solarbotics.net/">Back to Mobots</a>
| <a href="gbook.php">View guestbook</a>
| <a href="gbook.php?a=sign">Sign guestbook</a></p>
<div align="center">
<center>
<h3 align="center">Sign guestbook</h3>
<p>Required fields are <b>bold</b>.
<script language="Javascript" type="text/javascript"><!--
function openSmiley() {
w=window.open("smileys.htm", "smileys", "fullscreen=no,toolbar=no,status=no,menubar=no,scrollbars=yes,resizable=yes,directories=no,location=no,width=300,height=300");
  if(!w.opener)
  {
  w.opener=self;
  }
}
//-->
</script>
</p>
<form action="gbook.php" method="POST" name="form"><input type="hidden" name="a" value="add">
<table class="entries" cellspacing="0" cellpadding="4" border="0">
<tr>
<td>

<table cellspacing="0" cellpadding="3" border="0">
<tr>
<td><b>Your name:</b></td>
<td><input type="text" name="name" size="30" maxlength="30"></td>
</tr>
<tr>
<td>Where are you from?</td>
<td><input type="text" name="from" size="30" maxlength="30"></td>
</tr>
<tr>
<td>Your e-mail:</td>
<td><input type="text" name="email" size="30" maxlength="50"></td>
</tr>
<tr>
<td>Your website:</td>
<td><input type="text" name="url" value="http://" size="40" maxlength="80"></td>
</tr>
</table>
<p align="center"><b>Comments:</b><br>
<textarea name="comments" rows="9" cols="50"></textarea></p>
<p align="center"><input type="checkbox" name="private" value="Y">Make this post private</p>
<p align="center"><input type="submit" value=" Add my comments "></p>
</td>
</tr>
</table>
</form>
<hr width="95%">
<!--
Changing the "Powered by" credit sentence without purchasing a licence is illegal!
Please visit http://www.phpjunkyard.com/copyright-removal.php for more information.
-->
<p align="center"><font class="smaller">Powered by <a href="http://www.phpjunkyard.com/php-guestbook-script.php" class="smaller" target="_blank">PHP guestbook</a> 1.35 from
<a href="http://www.phpjunkyard.com/" target="_blank" class="smaller">PHPJunkyard - Free PHP scripts</a></font></p></center>
</div></body>
</html>