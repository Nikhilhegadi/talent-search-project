<?php
require_once('dbcon.php');
session_start();
$uname=$_POST['t1'];
$_SESSION['t1']=$uname;
$upass=$_POST['t2'];

$order_no=rand();
$_SESSION['order_no']=$order_no;

$ss="select * from login where username='$uname'";
$res=mysql_query($ss);
$row=mysql_fetch_array($res);
$utype=$_POST['utype'];

if(empty($row))
{
?>
<script>
alert("invalid username");
document.location="../Login/index.html";
</script>
<?php
}
else
{
	$pass=$row['password'];
	$type=$row['type'];
	if($pass==$upass)
	{
if($utype==$type)
{
  $msg="Organizer";
  $_SESSION['msg']=$msg;
  
?>
<script>
alert("you have logged in as Organizer");
document.location="../eventcon/organizer_home.php";
</script>
<?php
}
else
{
	?>
<script>
alert("You are trying to login as organizer please check your category.");
document.location="../Login/index.html";
</script>
<?php

}
// if($type=='Studio')
// {
// ?>	
// <script>
// alert("you have logged in as Studio Owner");
// document.location="../eventcon/studio_home.php";
// </script>
// <?php
// }


}
else
{

?>
<script>
alert("Invalid Password");
document.location="../Login/index.html";
</script>
<?php
}
}
?>

	
	
	
	