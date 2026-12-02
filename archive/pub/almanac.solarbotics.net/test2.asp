<%@ Import Namespace="System.IO" %>
<% Language="VB" %>
<% response.buffer = True%>

<% 
dim objfile, navfile, otherfile
set objfile = createobject("Scripting.FileSystemObject") 
if isobject(objfile) then
	set otherfile = Server.MapPath("nav.txt")
	response.write(Server.MapPath)
	set navfile = objfile.opentextfile("D:\Inetpub\solarbotics\kenzky\nav.txt")
else
	response.write("<!-- DOCTYPE HTML PUBLIC '-//W3C//DTD HTML 3.2 Final//EN'-->")
	response.write("<html>")
	response.write("<head><title>Website Navigation Page</title>")
	response.write("</head>")
	response.write("<body>")
	response.write("<font face='verdana,arial,helvetica' size='2'><table border=0 cellpadding=6>")
	repsponse.write("Unable to open nav.txt")
	response.write("</table></body>")
	response.write("</html>") 
	
end if

response.write("<!-- DOCTYPE HTML PUBLIC '-//W3C//DTD HTML 3.2 Final//EN'-->")
response.write("<html>")
response.write("<head><title>Website Navigation Page</title>")
response.write("</head>")
response.write("<body>")
response.write("<font face='verdana,arial,helvetica' size='2'><table border=0 cellpadding=6>")
dim nav
while not navfile.atendofline 
	nav = navfile.readline
	response.write("<tr><td bgcolor=ccffcc><a href=' " & nav & " 'target='main'>" & nav & "</a></td></tr>")
wend 

response.write("</table></body>")
response.write("</html>") 
navfile.close
set objfile = nothing
%>