<?php
require_once('dbcon.php');

$id=$_GET['id'];


$ss="delete from message where date='$id'";
mysql_query($ss);

?>
<script>
alert("Added Successfully");
document.location="../eventcon/view_messages_s.php";
</script>