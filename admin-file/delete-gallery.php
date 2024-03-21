<?php
include '../connect.php';
$deleteId = $_GET['deleteId'];
$sql = "DELETE FROM gallery WHERE id=$deleteId";
$result = mysqli_query($con, $sql);
header('location:gallery.php');
?>