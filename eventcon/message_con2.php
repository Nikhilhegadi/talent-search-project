<?php
require_once('dbcon.php');

$mfrom=$_POST['t3'];
$mto=$_POST['t6'];
$message=$_POST['t5'];

$ss="insert into message values('$mfrom','$mto','$message',curdate(),curtime())";
mysql_query($ss);

?>
<script>
alert("message has sent successfully");
document.location="../eventcon/message_s.php";
</script>