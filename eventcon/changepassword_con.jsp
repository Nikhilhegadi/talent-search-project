<%@page import="java.sql.*"%>
<%@include file="dbcon.jsp"%>
<%
String username=request.getParameter("t1");

String password=request.getParameter("t2");

String new1=request.getParameter("t3");

String confirm=request.getParameter("t4");

String login="false";


ResultSet rs=stmt.executeQuery("select * from login where username='"+username+"'");

%>
<script>
alert("your username is <%=username %> and password is <%=password %>");
document.location="change_pass_con.jsp";
</script>