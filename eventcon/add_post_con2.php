<?php
require_once('dbcon.php');


$username=$_POST['t3'];
$postname=$_POST['t6'];
$url=$_FILES['file']['name'];
move_uploaded_file($_FILES["file"]["tmp_name"],	"./upload/" . $_FILES["file"]["name"]);	

$ss="insert into userpost values('$username','$postname','$url')";
mysql_query($ss);

?>
<script>
alert("Posted Successfully");
document.location="../eventcon/add_post_s.php";
</script>