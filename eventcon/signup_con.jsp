<%@page import="java.sql.*"%>
<%@include file="dbcon.jsp"%>
<%
String utype,username,contact,email,password;
utype=request.getParameter("t1");
username=request.getParameter("t2");
contact=request.getParameter("t3");
email=request.getParameter("t8");
password=request.getParameter("t9");


int s1=stmt.executeUpdate("insert into userdetails values('"+username+"','"+email+"','"+contact+"','"+utype+"')");
out.println("one record inserted");
int s=stmt.executeUpdate("insert into login values('"+email+"','"+password+"','"+utype+"','active')");
out.println("one record inserted");
%>
      <script>
   alert("Thank You for Registration");
   document.location="../Login/index.html";
   </script>
     