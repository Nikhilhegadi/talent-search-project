<%@page import="java.sql.*"%>
<%@include file="dbcon.jsp"%>
<%
String u,category,fuser;
u=request.getParameter("u");
category=request.getParameter("category");
fuser=request.getParameter("fuser");

int s=stmt.executeUpdate("insert into following values('"+u+"','"+fuser+"','"+category+"')");
out.println("one record inserted");
%>
<script>
document.location="studio_home.jsp";
</script>