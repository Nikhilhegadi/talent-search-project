<%@page import="java.sql.*"%>
<%@include file="dbcon.jsp"%>
<%
String id=request.getParameter("id");
int k=stmt.executeUpdate("update studio_request set status='Accepted' where id='"+id+"'");
out.println("one record updated");
%>
<script>
alert("Accepted Successfully");
document.location="../eventcon/studio_home.jsp";
</script>