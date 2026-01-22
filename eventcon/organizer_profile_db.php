<?php
require_once('dbcon.php');
session_start();
$u=$_SESSION['t1'];

$name=$_POST['t2'];
$country=$_POST['t3'];
$state=$_POST['t6'];
$district=$_POST['t7'];

$city=$_POST['t5'];
$about_me=$_POST['a1'];

if(!empty($_FILES['file']['name']))
{
$photo=$_FILES['file']['name'];
move_uploaded_file($_FILES["file"]["tmp_name"],	"./upload/" . $_FILES["file"]["name"]);	

$ss="update userprofile set username='$name',countery='$country',state='$state',district='$district',city='$city',aboutme='$about_me',photo='$photo' where emailid='$u'";
mysql_query($ss);

}

else
{
$ss="update userprofile set username='$name',countery='$country',state='$state',district='$district',city='$city',aboutme='$about_me' where emailid='$u'";
mysql_query($ss);
echo $ss;
}
?>

<script>
alert("Updated Successfully");
document.location="../eventcon/organizer_home.php";
</script>