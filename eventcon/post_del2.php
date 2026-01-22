<?php
require_once('dbcon.php');

$id=$_GET['id'];


$ss="delete from userpost where postname='$id'";
mysql_query($ss);

?>
<script>
alert("Added Successfully");
document.location="../eventcon/add_post_view_s.php";
</script>