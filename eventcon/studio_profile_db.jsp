<%@page import="java.sql"%>
<%@page import="java.io.*"%>
<%@include file="dbcon.jsp"%>
<%
String u,name,country,state,district,city,about_me;
u=request.getParameter("t1");

name=request.getParameter("t2");
country=request.getParameter("t3");
state=request.getParameter("t6");
district=request.getParameter("t7");

city=request.getParameter("t5");
about_me=request.getParameter("a1");


String contentType = request.getContentType();
System.out.println("Content type is :: " +contentType);
if ((contentType != null) && (contentType.indexOf("multipart/form-data") >= 0)) {
DataInputStream in = new DataInputStream(request.getInputStream());
int formDataLength = request.getContentLength();

byte dataBytes[] = new byte[formDataLength];
int byteRead = 0;
int totalBytesRead = 0;
while (totalBytesRead < formDataLength) {
byteRead = in.read(dataBytes, totalBytesRead, formDataLength);
totalBytesRead += byteRead;
}

String file = new String(dataBytes);
String saveFile = file.substring(file.indexOf("filename=\"") + 10);
saveFile = saveFile.substring(0, saveFile.indexOf("\n"));
saveFile = saveFile.substring(saveFile.lastIndexOf("\\") + 1,saveFile.indexOf("\""));

//out.print(dataBytes);

int lastIndex = contentType.lastIndexOf("=");
String boundary = contentType.substring(lastIndex + 1,contentType.length());
//out.println(boundary);
int pos;
pos = file.indexOf("filename=\"");

pos = file.indexOf("\n", pos) + 1;

pos = file.indexOf("\n", pos) + 1;

pos = file.indexOf("\n", pos) + 1;


int boundaryLocation = file.indexOf(boundary, pos) - 4;
int startPos = ((file.substring(0, pos)).getBytes()).length;
int endPos = ((file.substring(0, boundaryLocation)).getBytes()).length;

FileOutputStream fileOut = new FileOutputStream("C:/Program Files/Apache Software Foundation/Tomcat 9.0/webapps/ROOT/Rhythmity_2020/eventcon/upload/"+saveFile);


//fileOut.write(dataBytes);
fileOut.write(dataBytes, startPos, (endPos - startPos));
fileOut.flush();
fileOut.close();

out.println("File saved as " +saveFile);

session.setAttribute("s8",saveFile);

}


String s8=(String)session.getAttribute("s8");








int s=stmt.executeUpdate("update userprofile set username='"+name+"',countery='"+country+"',state='"+state+"',district='"+district+"',city='"+city+"',aboutme='"+about_me+"','"+s8+"' where emailid='"+u+"'");
out.println("one record updated");


int k=stmt.executeUpdate("update userprofile set username='"+name+"',countery='"+country+"',state='"+state+"',district='"+district+"',city='"+city+"',aboutme='"+about_me+"','"+s8+"' where emailid='"+u+"'");
out.println("one rcord Updated");
%>

<script>
alert("Updated Successfully");
document.location="../eventcon/studio_home.jsp";
</script>