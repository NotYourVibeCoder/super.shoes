<?php
include '../connect.php';
$deleteId = $_GET['deleteId'];
$sql = "DELETE FROM `about` WHERE id=$deleteId";
$result = mysqli_query($con, $sql);
header('location:about.php');
?>