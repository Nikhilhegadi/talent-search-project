<?php
require_once('dbcon.php');
$u=$_GET['u'];
$category=$_GET['category'];
$fuser=$_GET['fuser'];
$loc=$_GET['loc'];

$s="insert into following values('$u','$fuser','$category')";
mysql_query($s);
?>
<script>
document.location="talent_search.php?cat=<?php echo $category?>&loc=<?php echo $loc?>";
</script>