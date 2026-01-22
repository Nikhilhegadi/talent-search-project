<%@page import="java.sql.*"%>
<%@include file="dbcon.jsp"%>

<%
String uname,contact_no;
uname=request.getParameter("t1");
request.getParameter("t1")=uname;
contact_no=request.getParameter("t2");

ResultSet rs=stmt.executeQuery("select * from login where username='"+uname+"'");
rs.next();
%>
<script>
alert("invalid username");
document.location="index.html";
</script>

	
%>
	
	
	