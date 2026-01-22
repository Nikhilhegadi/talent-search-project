<?php
session_start();
require_once('dbcon.php');
$utype=$_POST['t1'];
$username=$_POST['t2'];
$contact=$_POST['t3'];
$email=$_POST['t4'];
$password=$_POST['t5'];




$s1="insert into userdetails values('$username','$email','$contact','$utype')";
mysql_query($s1);

$ss="insert into login values('$email','$password','$utype','active')";
mysql_query($ss);

if($s1)
{
?>

      <script>
   alert("Thank You for Registration");
   document.location="../Login/index.html";
   </script>
     <?php
	  
 }
 
 else
 {
 
     echo "Not inserted";
  
 }
 
 ?>