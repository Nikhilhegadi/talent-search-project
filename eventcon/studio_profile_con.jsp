<%@page import="java.sql.*"%>
<%@page import="java.io.*"%>
<%@include file="dbcon.jsp"%>
<%


String photo,category,name,country,state,district,email,city,about_me;

String s8=(String)session.getAttribute("s8");

category=request.getParameter("t1");
name=request.getParameter("t2");
country=request.getParameter("t3");
state=request.getParameter("t6");
district=request.getParameter("t7");
email=request.getParameter("t4");
city=request.getParameter("t5");
about_me=request.getParameter("a1");

int s=stmt.executeUpdate("insert into userprofile values('"+email+"','"+category+"','','"+country+"','"+state+"','"+district+"','"+city+"','"+email+"','"+about_me+"','na')");
out.println("one record inserted");

%>
<script>
alert("Added Successfully");
document.location="../eventcon/studio_home.jsp";
</script>