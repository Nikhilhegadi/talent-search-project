<?php
session_start();

$u=$_SESSION['u'];
$p=$_POST['t2'];
$new=$_POST['t3'];
$confirm=$_POST['t4'];

require_once('dbsmrtcon.php');

$s1="select * from login where username='$u'";
$rs=mysql_query($s1);
$row=mysql_fetch_array($rs);

 if(empty($row))
 {
   ?>
   <script>
   alert("Invalid User");
   document.location="changepass.php";
   </script>
   <?php
 }
 else
 {
     $pass=$row['password'];
     if($p==$pass)
	 {
	   if($new==$confirm)
	   {
	      $s1="update login set password='$new' where username='$u'";
		  mysql_query($s1);
		  
		  ?>
           <script>
   alert("Password Updated Successfully");
   document.location="index.html";
   </script>
          
          <?php
	   }
	   else
	   {
	   ?>
	     <script>
   alert("New password and confirm password must be same");
   document.location="changepass.php";
   </script>
   <?php
	   }
	 }
	 else
	 ?>
      <script>
   alert("Invalid Password");
   document.location="changepass.php";
   </script>
     <?php
	  
 }
 
 ?>