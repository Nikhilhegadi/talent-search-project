<?php
require_once('dbcon.php');

$id=$_GET['id'];


$ss="update studio_request set status='Accepted' where id='$id'";
mysql_query($ss);

?>
<script>
alert("Accepted Successfully");
document.location="../eventcon/studio_home.php";
</script>