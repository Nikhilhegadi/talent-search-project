<%@page import="java.sql.*"%>
<%@include file="dbcon.jsp"%>
<%
String request_by,request_to,request_date,purpose,no_of_days;

request_by=request.getParameter("t1");
request_to=request.getParameter("t2");
request_date=request.getParameter("t3");
purpose=request.getParameter("t4");
no_of_days=request.getParameter("t5");

int k=stmt.executeUpdate("insert into studio_request(request_by,request_to,purpose,no_of_days,status,request_date) values('"+request_by+"','"+request_to+"','"+purpose+"','"+no_of_days+"','pending','"+request_date+"')");
out.println("one record inserted");
%>
<script>
alert("request has sent successfully");
document.location="../eventcon/organizer_home.jsp";
</script>