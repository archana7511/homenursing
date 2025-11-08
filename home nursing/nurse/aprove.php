<?php
include ("../db.php");
$id=$_GET["id"];
$sql=mysqli_query($con, "update nurseregister set status='Approve' where id='$id'");
header("location:nurse_work.php");
?>
