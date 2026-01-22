<%@page import="java.sql.*"%>
<%@include file="dbcon.jsp"%>
<%
String id;

id=request.getParameter("id");


int k=stmt.executeUpdate("delete from userpost where postname='"+id+"'");
out.println("one record is deleted");
%>
<script>
alert("Added Successfully");
document.location="../eventcon/add_post_view.jsp";
</script>