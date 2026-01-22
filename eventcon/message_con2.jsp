<%@page import="java.sql.*"%>
<%@include file="dbcon.jsp"%>

<%
String mfrom,mto,message;

mfrom=request.getParameter("t3");
mto=request.getParameter("t6");
message=request.getParameter("t5");

int k=stmt.executeUpdate("insert into message values('"+mfrom+"','"+mto+"','"+message+"',curdate(),curtime())");
out.println("one record inserted");
%>
<script>
alert("message has sent successfully");
document.location="../eventcon/message_s.jsp";
</script>