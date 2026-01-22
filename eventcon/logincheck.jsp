<%@page import="java.sql.*"%>
<%@include file="dbcon.jsp"%>
<%
String uname,upass;
uname=request.getParameter("t1");

upass=request.getParameter("t2");

out.println(uname);

out.println(upass);


ResultSet rs=stmt.executeQuery("select * from login where username='"+uname+"'");
if(rs.next())

{
   String pass=rs.getString(2);
  out.println(pass);
  if(upass.equals(pass))
  {

   String type=rs.getString(3);

  out.println(type);

  if(type.equals("Organizer"))
		{
			%>
			<jsp:forward page="organizer_home.jsp"/>
			<%
		}
	if(type.equals("Studio"))
	{
		%>
		<jsp:forward page="studio_home.jsp"/>
		<%
	}
}
}

else
{
%>



<script>
alert("Invalid Password");
document.location="../Login/index.html";
</script>

	<%

}
%>
	
	
	