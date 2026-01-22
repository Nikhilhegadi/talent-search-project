<%@page import="java.sql.*"%>
<%@page import="java.io.*"%>
<%@include file="dbcon.jsp"%>
<%
String category,name,country,state,district,email,city,about_me;
category=request.getParameter("t1");
out.println(category);
name=request.getParameter("t2");
country=request.getParameter("t3");
state=request.getParameter("t6");
district=request.getParameter("t7");
email=request.getParameter("t4");
city=request.getParameter("t5");
about_me=request.getParameter("a1");

int k=stmt.executeUpdate("insert into userprofile values('"+email+"','"+category+"','"+country+"','"+state+"','"+district+"','"+city+"','"+email+"','"+about_me+"','NA')");
out.println("one record inserted");
%>
<script>
alert("Added Successfully");
document.location="../eventcon/organizer_home.jsp";
</script>