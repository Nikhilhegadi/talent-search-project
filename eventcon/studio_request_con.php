<?php
require_once('dbcon.php');

$request_by=$_POST['t1'];
$request_to=$_POST['t2'];
$request_date=$_POST['t3'];
$purpose=$_POST['t4'];
$no_of_days=$_POST['t5'];

$ss="insert into studio_request(request_by,request_to,purpose,no_of_days,status,request_date) values('$request_by','$request_to','$purpose','$no_of_days','pending','$request_date')";
mysql_query($ss);

?>
<script>
alert("request has sent successfully");
document.location="../eventcon/organizer_home.php";
</script>