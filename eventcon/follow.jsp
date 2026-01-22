<%@page import="java.sql.*"%>
<%@include file="dbcon.jsp"%>
<%
String u,category,fuser,loc;
u=request.getParameter("u");
category=request.getParameter("category");
fuser=request.getParameter("fuser");
loc=request.getParameter("loc");

int s=stmt.executeUpdate("insert into following values('"+u+"','"+fuser+"','"+category+"')");
out.println("one record inserted");
%>
<script>
document.location="talent_search.jsp" cat="category"loc="loc";
</script>