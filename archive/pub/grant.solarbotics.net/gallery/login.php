
<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
	
<html>
<head>
	<title>Login to Grant's Online Album</title>
  <link rel="stylesheet" type="text/css" href="http://grant.solarbotics.net/gallery/skins/black/css/embedded_style.css">
<link rel="stylesheet" type="text/css" href="http://grant.solarbotics.net/gallery/skins/black/css/standalone_style.css"></head>
<body dir="ltr">

<center>
<span class="popuphead">Login to Grant's Online Album</span>
<br>
<br>
<div class="popup">
<form action="http://grant.solarbotics.net/gallery/login.php"  name="login_form" method="POST">
Logging in gives you greater permission to view, create, modify and delete albums.<p>
<table>

 <tr>
  <td class="popup">
   Username  </td>
  <td>
   <input type=text name="uname" value="">
  </td>
 </tr>


 <tr>
  <td class="popup">
	Password  </td>
  <td>
   <input type=password name="gallerypassword">
  </td>
 </tr>


</table>
<p>
<input type="submit" name="login" value="Login">
<input type="button" name="cancel" value="Cancel" onclick='parent.close()'>
</form>
<br><hr>



<form action="http://grant.solarbotics.net/gallery/login.php"  name="forgot_form" method="POST">
<span class="popuphead">Forgotten your password?</span>
<br>
<br>

<p>
<table>
 <tr>
  <td>
   Username  </td>
  <td>
   <input type="text" name="uname" value="">
  </td>
 </tr>
 </table>
 <p>
<input type="submit" name="forgot" value="Send me my password">
</form

<script language="javascript1.2" type="text/JavaScript">
<!--
// position cursor in top form field
document.login_form.uname.focus();
//--> 
</script>

</div>
</center>
</body>
</html>
