<%
Set FileObject = Server.CreateObject("Scripting.FileSystemObject")
'Set File = FileObject.OpenTextFile(Server.MapPath ("D:/Inetpub/kenzky/") + "nav.txt", 1, False, False) '1 = read only, 2 = write
'1 = read only, 2 = write
Set File = FileObject.OpenTextFile(Server.MapPath ("nav.txt"))
response.write("<!-- DOCTYPE HTML PUBLIC '-//W3C//DTD HTML 3.2 Final//EN'-->")
response.write("<html>")
response.write("<head><title>Website Navigation Page</title>")
response.write("</head>")
response.write("<body>")
response.write("<font face='verdana,arial,helvetica' size='2'><table border=0 cellpadding=6>")
Do While not File.AtEndOfStream
  Response.write(file.ReadLine + "<br>")
Loop
response.write("</table></body>")
response.write("</html>")
file.Close( )

Set FileObject = nothing
Set File = nothing
%>