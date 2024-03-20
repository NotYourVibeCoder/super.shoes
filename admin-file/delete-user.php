<?php
include '../connect.php';
$deleteId = $_GET['deleteId'];
$sql = "DELETE FROM user WHERE id=$deleteId";
$result = mysqli_query($con, $sql);
$sql="DELETE FROM wishlist WHERE user_id=$deleteId";
$result = mysqli_query($con, $sql);
$sql="DELETE FROM booking WHERE user_id=$deleteId";
$result = mysqli_query($con, $sql);

header('location:user.php');
?>