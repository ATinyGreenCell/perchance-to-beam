<html>
<head>
  <title>Add Comment</title>
  <link rel="stylesheet" type="text/css" href="http://www.solarbotics.net/gallery/skins/bgreen/css/embedded_style.css">
<link rel="stylesheet" type="text/css" href="http://www.solarbotics.net/gallery/skins/bgreen/css/standalone_style.css"></head>
<body dir="ltr">

<center>
<span class="popuphead">
Enter your comment for this picture in the text box below.<br><br>
</span>
<img src="http://www.solarbotics.net/albums/Wowwee-Robosapien/comdex_demo_of_robosapien.thumb.jpg" width="115" height="150"  border="0" alt="" title="" /><br><br>
<span class="error"></span>
<br><br>

<form action="http://www.solarbotics.net/gallery/add_comment.php"  name="theform" method="POST">
<input type="hidden" name="id" value="comdex_demo_of_robosapien">
<table border=0 cellpadding=5>
<tr>
   <td class="popup">Name or email:</td>
   <td>
<input name="commenter_name" value="" size="30">  </td>
</tr>
<tr>
  <td colspan=2><textarea name="comment_text" rows="5" cols="40"></textarea></td>
</tr>
</table>
<br>
<input type="submit" name="save" value="Save">
<input type="button" value="Cancel" onclick='parent.close()'>

</form>

<script language="javascript1.2" type="text/JavaScript">
<!--   
// position cursor in top form field
document.theform.commenter_name.focus();
//-->
</script>

</body>
</html>
