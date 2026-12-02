<%
Set FileObject = Server.CreateObject("Scripting.FileSystemObject")
'Set File = FileObject.OpenTextFile(Server.MapPath ("D:/Inetpub/kenzky/") + "nav.txt", 1, False, False) '1 = read only, 2 = write
'1 = read only, 2 = write
Set File = FileObject.OpenTextFile(Server.MapPath ("nav.txt"))
response.write("<!DOCTYPE HTML PUBLIC '-//W3C//DTD HTML 4.0 Transitional//EN'>")
response.write("<html>")
response.write("<head><title>B.E.A.M. Almanac</title>")
response.write("</head>")
response.write("<body bgcolor='#F1A021'>")
response.write("<IMG alt='Inspirational Timeline of BEAM Events' src='BeamAlmanacLogo1.png' height='75' width='560' />")
response.write("<br><table width='610' cellspacing='0' cellpadding='0' border='1'>")
response.write("<font face='verdana,arial,helvetica' size='2'>")
Do While not File.AtEndOfStream
  Response.write("<tr>" + file.ReadLine + "</tr>")
Loop
response.write("</table></body>")
response.write("</html>")
file.Close( )

Set FileObject = nothing
Set File = nothing
%>