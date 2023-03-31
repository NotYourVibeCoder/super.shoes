<?php
include '../connect.php';
$deleteId = $_GET['deleteId'];
$sql = "DELETE FROM vehicle WHERE id=$deleteId";
$result = mysqli_query($con, $sql);
$sql="DELETE FROM vehicle_details WHERE vehicle_id=$deleteId";
$result = mysqli_query($con, $sql);
header('location:vehicle.php');
// DELETE vehicle.*,vehicle_details.* from vehicle,vehicle_details where vehicle.id=vehicle_details.vehicle_id;
?>