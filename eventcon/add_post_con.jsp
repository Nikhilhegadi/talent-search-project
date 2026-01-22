<%@page import="java.sql.*"%>
<%@page import="java.io.*"%>
<%@include file="dbcon.jsp"%>
<%
String username=request.getParameter("t3");
String postname=request.getParameter("t6");
String det=request.getParameter("t5");




int k=stmt.executeUpdate("insert into userpost values('"+username+"','"+postname+"','"+det+"')");
out.println("one record inserted");

%>
<script>
alert("Posted Successfully");
document.location="../eventcon/add_post.jsp";
</script>