<?php
ob_start(); // Start output buffering
include '../connect.php';

session_start();

$updateId = $_GET['updateId'];

$admin_id = $_SESSION['admin_id'];

if (!isset ($admin_id)) {
    header('location:login.php');
    ob_end_flush(); // Send the buffered output to the client
}

if (isset ($_POST['logout'])) {
    session_destroy();
    header('location:login.php');
    ob_end_flush(); // Send the buffered output to the client
}

$title = "Update User - Admin Panel";
include 'header.php';

$sql = "SELECT * FROM user WHERE id = '$updateId'";
$result = mysqli_query($con, $sql);
$data = mysqli_fetch_assoc($result);

?>

<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Update User Information Page</h1>

    <form method="post" enctype="multipart/form-data">
        <div class="row mb-4">
            <div class="mb-3 col-6">
                <label for="" class="form-label">Full Name</label>
                <input type="text" class="form-control" name="fullname" id="" placeholder="Enter your Fullname..."
                    value="<?php echo $data['full_name']; ?>">
            </div>
            <div class="mb-3 col-6">
                <label for="" class="form-label">User Name</label>
                <input type="text" class="form-control" name="username" id="" value="<?php echo $data['user_name']; ?>"
                    placeholder="Enter your Username..." autocomplete="off">
            </div>
            <div class="mb-3 col-6">
                <label for="" class="form-label">Email Address</label>
                <input type="text" class="form-control" name="email" id="" value="<?php echo $data['email']; ?>"
                    placeholder="Enter your Email..." autocomplete="off" required>
            </div>
            <div class="mb-3 col-6">
                <label for="" class="form-label">Password</label>
                <input type="text" class="form-control" name="password" id="" value="<?php echo $data['password']; ?>"
                    placeholder="Enter your Password..." autocomplete="off" required>
            </div>
            <div class="mb-3">
                <button type="submit" name="update" class="btn btn-primary w-100">Update</button>
            </div>
        </div>
    </form>
</div>



<?php
if (isset ($_POST['update'])) {

    $full_name = $_POST['fullname'];
    $user_name = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Update user information
    $sql_user = "UPDATE user SET 
    `full_name`='$full_name',
    `user_name`='$user_name',
    `email`='$email',
    `password`='$password'
    WHERE id='$updateId'";

    // Execute the query
    $result_user = mysqli_query($con, $sql_user);

    if (!$result_user) {
        die ('SQL Error: ' . mysqli_error($con));
    }

    // Redirect after update
    header('location:user.php');
    ob_end_flush(); // Send the buffered output to the client
}
?>