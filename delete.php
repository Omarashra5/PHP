<?php 
include "./includes/header.php";
$id=$_GET['id'];
$quary="DELETE FROM `products` WHERE id=$id";
mysqli_query($conn , $quary);
header("location:index.php");
?>