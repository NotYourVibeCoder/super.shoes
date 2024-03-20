<?php
include '../connect.php';
$deleteId = $_GET['deleteId'];
$sql = "DELETE FROM vehicle WHERE id=$deleteId";
$result = mysqli_query($con, $sql);
$sql="DELETE FROM vehicle_details WHERE vehicle_id=$deleteId";
$result = mysqli_query($con, $sql);
$sql="DELETE FROM wishlist WHERE vehicle_id=$deleteId";
$result = mysqli_query($con, $sql);
$sql="DELETE FROM booking WHERE vehicle_id=$deleteId";
$result = mysqli_query($con, $sql);

header('location:vehicle.php');
?>