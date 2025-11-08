<?php
ob_start();
include '../db.php'; 
$id=$_GET['id'];
$sql=mysqli_query($con, "delete from nurseregister where id='$id'");
header("location:addemployee.php");
?>