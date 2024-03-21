<?php
include '../connect.php';
$deleteId = $_GET['deleteId'];
$sql = "DELETE FROM `faq` WHERE id=$deleteId";
$result = mysqli_query($con, $sql);
header('location:faqs.php');
?>