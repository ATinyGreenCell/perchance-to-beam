<!-- START: MAIN -->
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html lang='en' dir='ltr'>
<head>

<title>MercuryBoard - Registering</title>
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
    <td bgcolor='#FFFFFF' width='70%'> <b>&raquo;</b> <a href='/mercuryboard/index.php'>MercuryBoard</a> <b>&raquo;</b> Registering</td>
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




<!-- START: REGISTER_MAIN -->
<table width='50%' align='center' bgcolor='#000000' border='0' cellpadding='0' cellspacing='0'>
<tr>
<td>
<table width='100%' cellpadding='5' cellspacing='1' border='0'>
<form action='/mercuryboard/index.php?a=register' method='post'>
  <tr>
    <td colspan='2' class='header'>Registering</td>
  </tr>
  <tr>
   <td width='30%' class='tablelight'>Desired User Name</td>
   <td width='70%' class='tablelight'><input class='input' type='text' name='desuser' size='50'></td>
  </tr>
  <tr>
   <td class='tabledark'>Email Address</td>
   <td class='tabledark'><input class='input' type='text' name='email' size='50'></td>
  </tr>
  <tr>
   <td class='tablelight'>Password</td>
   <td class='tablelight'><input class='input' type='password' name='passA' size='50'></td>
  </tr>
  <tr>
   <td class='tabledark'>Confirm Password</td>
   <td class='tabledark'><input class='input' type='password' name='passB' size='50'></td>
  </tr>
  <tr>
   <td colspan='2' align='center' class='footer'>
     <input type='submit' name='submit' value='Register'> 
   </td>
  </tr>
</form>
</table>
</td>
</tr>
</table>
<!-- END: REGISTER_MAIN -->
<!-- START: MAIN_COPYRIGHT -->
<p class='copyright'>
  Powered by <a href='http://www.mercuryboard.com' class='small'><b>MercuryBoard</b></a> [v1.0.0]<br>
  &copy; 2001-2003 The Mercury Development Team
</p>
<!-- END: MAIN_COPYRIGHT -->


<p class='adminstat'>
  <b>0.1886</b> seconds - 
  <b>4</b> queries - 
  <b>0.23</b> load
  [<a href='/mercuryboard/index.php?a=register&amp;amp&amp;debug=1' class='small'>Full</a>]
</p><br>

</body>
</html>
<!-- END: MAIN -->
