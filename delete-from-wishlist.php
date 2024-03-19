<?php
include 'connect.php';
// Retrieve the wishlist ID from the URL
$wishlistId = $_GET['wishlistId'];

// SQL to delete the wishlist item
$sql = "DELETE FROM `wishlist` WHERE `id` = '$wishlistId'";

// Execute the query
if (mysqli_query($con, $sql)) {
    echo "<script>alert(Item removed from wishlist.)</script>";
    header('location:wishlist.php');
} else {
    echo "Error removing item: " . mysqli_error($con);
}

?>