<!-- START: MAIN -->
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html lang='en' dir='ltr'>
<head>

<title>MercuryBoard - Search</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"> 

<link rel='stylesheet' type='text/css' href='./skins/default/styles.css'>

<script language='javascript' type='text/javascript'><!--
var images = new Array('./skins/default/images/header.gif','./skins/default/images/headerbw.gif');
for(i=0; i<images.length; i++){
  img = new Image();
  img.src = images[i];
}
//--></script>

</head>
<body bgcolor='#FFFFFF'>

<p align='center'>
  <img src='./skins/default/images/logo.gif' border='0' alt='MercuryBoard'>
</p>

<!-- START: MAIN_HEADER_GUEST -->
<table width='95%' align='center' border='0' cellpadding='5' cellspacing='0'>
  <tr>
    <td bgcolor='#FFFFFF' width='30%' nowrap>
      Welcome! ( <a href='/mercuryboard/index.php?a=login&amp;s=on'>login</a> | <a href='/mercuryboard/index.php?a=register'>register</a> )
    </td>
    <td bgcolor='#FFFFFF' width='70%'> <b>&raquo;</b> <a href='/mercuryboard/index.php'>MercuryBoard</a> <b>&raquo;</b> Search</td>
  </tr>
</table>

<!-- START: MAIN_TABLE -->
<table width='95%' align='center' bgcolor='#454545' cellpadding='0' cellspacing='0' border='0'>
<tr>
<td>
<table width='100%' cellpadding='5' cellspacing='1' border='0'>
<!-- END: MAIN_TABLE -->

  <tr>
    <td width='33%' class='nav' align='center' style='cursor:pointer' onclick="javascript:self.location.href='/mercuryboard/index.php?a=members'" onMouseOver="this.className='navover';" onMouseOut="this.className='nav';"><a href='/mercuryboard/index.php?a=members' class='nav'>members</a></td>
    <td width='33%' class='nav' align='center' style='cursor:pointer' onclick="javascript:self.location.href='/mercuryboard/index.php?a=search'"  onMouseOver="this.className='navover';" onMouseOut="this.className='nav';"><a href='/mercuryboard/index.php?a=search'  class='nav'>search</a></td>
    <td width='33%' class='nav' align='center' style='cursor:pointer' onclick="javascript:self.location.href='/mercuryboard/index.php?a=help'"    onMouseOver="this.className='navover';" onMouseOut="this.className='nav';"><a href='/mercuryboard/index.php?a=help'    class='nav'>help</a></td>
  </tr>
<!-- START: MAIN_ETABLE -->
</table>
</td>
</tr>
</table>
<!-- END: MAIN_ETABLE -->


<br>
<!-- END: MAIN_HEADER_GUEST -->




<!-- START: SEARCH_MAIN -->
<script type='text/javascript'>
<!--
function select_all_forums()
{
  opts = document.forms['search'].elements['forums[]'].options
  for(i=0; i<opts.length; i++)
  {
    opts[i].selected = true;
  }
}
//-->
</script>

<form action='/mercuryboard/index.php?a=search' method='post' name='search'>
<!-- START: MAIN_TABLE -->
<table width='95%' align='center' bgcolor='#454545' cellpadding='0' cellspacing='0' border='0'>
<tr>
<td>
<table width='100%' cellpadding='5' cellspacing='1' border='0'>
<!-- END: MAIN_TABLE -->

  <tr>
    <td colspan='2' class='header'>Search</td>
  </tr>
  <tr>
    <td class='subheader' align='center'>Basic Search</td>
    <td class='subheader' align='center'>Advanced Options</td>
  </tr>
  <tr>
    <td class='tablelight' width='50%'>
      Search For:<br>
      <input class='input' type='text' style='width:100%' name='query'>
      <br><br>

      Search In: <a href='#' onClick='select_all_forums()'>Select All</a><br>
      <select class='input' name='forums[]' size='10' style='width:100%' multiple>
        <option value="2" selected>PCs</option>
<option value="3" selected>&nbsp; &nbsp;Computer Modding</option>
<option value="11" selected>&nbsp; &nbsp;Gallery</option>
<option value="12" selected>&nbsp; &nbsp;Articles</option>
<option value="7" selected>Robotics</option>
<option value="8" selected>&nbsp; &nbsp;Ideas</option>
<option value="9" selected>&nbsp; &nbsp;Questions</option>
<option value="10" selected>&nbsp; &nbsp;Gallery</option>
<option value="13" selected>&nbsp; &nbsp;Articles</option>
<option value="4" selected>This Forum</option>
<option value="5" selected>&nbsp; &nbsp;Suggestions</option>
<option value="6" selected>&nbsp; &nbsp;Questions</option>

      </select><br>
    </td>
    <td class='tabledark' valign='top'>
      <table border='0' cellpadding='1' cellspacing='4'>
        <tr>
          <td><input type='radio' name='searchtype' id='type_match' value='match' checked></td>
          <td><label for='type_match'>Search by matching</label></td>
        </tr>
        <tr>
          <td><input type='radio' name='searchtype' id='type_soundex' value='soundex'></td>
          <td><label for='type_soundex'>Search by sound</label></td>
        </tr>
        <tr>
          <td><input type='radio' name='searchtype' id='type_regex' value='regex'></td>
          <td><label for='type_regex'>Search by regular expression</label></td>
        </tr>
        <tr>
          <td colspan='2'><hr noshade></td>
        </tr>
        <tr>
          <td><input type='checkbox' name='member_check' id='member_check'></td>
          <td>
            <label for='member_check'>Only in posts by</label>
            <input class='input' type='text' size='20' name='member_text'>
            <select class='select' name='member_select'>
              <option value='exact' selected>exact name</option>
              <option value='partial'>partial name</option>
            </select>
          </td>
        </tr>
        <tr>
          <td><input type='checkbox' name='showposts_check' id='showposts_check' checked></td>
          <td><label for='showposts_check'>Show matched posts</label></td>
        </tr>
        <tr>
          <td><input type='checkbox' name='limit_check' id='limit_check' checked></td>
          <td><label for='limit_check'>Only display first</label> <input class='input' type='text' size='6' maxlength='6' name='limit_chars' value='400'> <label for='limit_check'>characters of a post</label></td>
        </tr>
        <tr>
          <td><input type='checkbox' name='time_check' id='time_check' checked></td>
          <td>
            <label for='time_check'>Only search in posts</label>
            <select class='select' name='time_way_select'>
              <option value='newer' selected>newer</option>
              <option value='older'>older</option>
            </select>
            <label for='time_check'>than</label>
            <select class='select' name='time_select'>
              <option value='1'>1 day</option>
              <option value='3'>3 days</option>
              <option value='7'>1 week</option>
              <option value='14'>2 weeks</option>
              <option value='31' selected>1 month</option>
              <option value='92'>3 months</option>
              <option value='183'>6 months</option>
              <option value='365'>1 year</option>
            </select>
          </td>
        </tr>
      </table>
    </td>
  </tr>
  <tr>
    <td colspan='2' class='footer' align='center'>
      <input type='submit' name='submit' value='Search'>
    </td>
  </tr>
<!-- START: MAIN_ETABLE -->
</table>
</td>
</tr>
</table>
<!-- END: MAIN_ETABLE -->

</form>
<!-- END: SEARCH_MAIN -->
<!-- START: MAIN_COPYRIGHT -->
<p class='copyright'>
  Powered by <a href='http://www.mercuryboard.com' class='small'><b>MercuryBoard</b></a> [v1.0.0]<br>
  &copy; 2001-2003 The Mercury Development Team
</p>
<!-- END: MAIN_COPYRIGHT -->


<p class='adminstat'>
  <b>0.0709</b> seconds - 
  <b>5</b> queries - 
  <b>0.05</b> load
  [<a href='/mercuryboard/index.php?a=search&amp;amp&amp;debug=1' class='small'>Full</a>]
</p><br>

</body>
</html>
<!-- END: MAIN -->
