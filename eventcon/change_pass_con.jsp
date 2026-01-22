<%@page import="java.sql.*"%>
<%@include file="dbcon.jsp"%>
<%
String u,p,new1,confirm;
u=request.getParameter("u");
p=request.getParameter("t2");
new1=request.getParameter("t3");
confirm=request.getParameter("t4");

try
{
ResultSet rs=stmt.executeQuery("select * from login where username='"+u+"'");
rs.next();
 if(empty(rs))
 {
   %>
   <script>
   alert("Invalid User");
   document.location="changepass.jsp";
   </script>
   <%
 }
 else
 {
     pass=request.getParameter("password");
     if(p==pass)
	 {
	   if(new1==confirm)
	   {
	      int k=stmt.executeUpdate("update login set password='"+new1+"' where username='"+u+"'");
		out.println("one record inserted");
		 %>
           <script>
   alert("Password Updated Successfully");
   document.location="index.html";
   </script>
          
          <%
	   }
	   else
	   {
	   %>
	     <script>
   alert("New password and confirm password must be same");
   document.location="changepass.jsp";
   </script>
   <%
	   }
	 }
	 else
	 %>
      <script>
   alert("Invalid Password");
   document.location="changepass.jsp";
   </script>
     <%
	  
 }
}

 
	%>