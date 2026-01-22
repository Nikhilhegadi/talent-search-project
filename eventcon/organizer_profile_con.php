<?php
require_once('dbcon.php');
$photo=$_FILES['file']['name'];
$category=$_POST['t1'];
$name=$_POST['t2'];
$country=$_POST['t3'];
$state=$_POST['t6'];
$district=$_POST['t7'];
$email=$_POST['t4'];
$city=$_POST['t5'];
$about_me=$_POST['a1'];
move_uploaded_file($_FILES["file"]["tmp_name"],	"./upload/" . $_FILES["file"]["name"]);	

$ss="insert into userprofile values('$email','$category','','$country','$state','$district','$city','$email','$about_me','$photo')";
mysql_query($ss);

?>
<script>
alert("Added Successfully");
document.location="../eventcon/organizer_home.php";
</script>