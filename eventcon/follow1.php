<?php
require_once('dbcon.php');
$u=$_GET['u'];
$category=$_GET['category'];
$fuser=$_GET['fuser'];

$s="insert into following values('$u','$fuser','$category')";
mysql_query($s);
?>
<script>
document.location="studio_home.php";
</script>