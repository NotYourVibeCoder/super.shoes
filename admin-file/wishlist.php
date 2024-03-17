<?php
include '../connect.php';

session_start();
$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
    header('location:login.php');
}

if (isset($_POST['logout'])) {
    session_destroy();
    header('location:login.php');
}

$title = "Wishlist";
include 'header.php';
?>

<?php
include 'footer.php';
?>