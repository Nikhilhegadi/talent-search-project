<?php


?>
<script>
n=confirm("Are you Sure?");

if(n==true)
{
alert("Logged out Successfully");
document.location="../Login/index.html";
}
else
{
 window.history.go(-1);
}
</script>