<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">

<html>
<head>
<title>Page title</title>
</head>
<body>
<%
' server software
response.Write("Server: " & request.ServerVariables("SERVER_SOFTWARE") & "")
response.Write("<br><br>")
'  MDAC
set cn = server.createObject("ADODB.Connection")
response.Write("MDAC: " & cn.Version & "")
response.Write("<br><br>")
' Scripting Engine
response.Write("Scripting Version:" & ScriptEngine & " " & ScriptEngineMajorVersion & "." & ScriptEngineMinorVersion & "")
%>

</body>
</html>
