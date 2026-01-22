<%@page import="java.sql.*"%>
<%@include file="dbcon.jsp"%>
<%
String id=request.getParameter("id");


int s=stmt.executeUpdate("delete from message where date='"+id+"'");
out.println("one record inserted");


%>
<script>
alert("Added Successfully");
document.location="../eventcon/view_messages_s.jsp";
</script>