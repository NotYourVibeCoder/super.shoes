<?php
include '../connect.php';
$deleteId = $_GET['deleteId'];
$query = "DELETE FROM vehicle WHERE id=$deleteId";
$run = mysqli_query($con, $query);
$query="DELETE FROM vehicle_details WHERE vehicle_id=$deleteId";
$run = mysqli_query($con, $query);
header('location:vehicle.php');
// DELETE vehicle.*,vehicle_details.* from vehicle,vehicle_details where vehicle.id=vehicle_details.vehicle_id;
?>