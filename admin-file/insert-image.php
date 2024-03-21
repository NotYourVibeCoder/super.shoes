<?php
ob_start(); // Start output buffering
include '../connect.php';

session_start();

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

$title = "Add a Image - Admin Panel";
include 'header.php';
?>

<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Add Image to Gallery Page</h1>

    <form method="post" enctype="multipart/form-data">
        <div class="row mb-4">
            <div class="mb-3 col-6">
                <label for="" class="form-label">Vehicle Name</label>
                <input type="text" class="form-control" name="vehicle_name" id=""
                    placeholder="Write a name for the vehicle image..." required>
            </div>

            <div class="mb-3 col-6">
                <label for="" class="form-label">Wheeler</label>
                <select class="form-select" name="wheeler" id="" required>
                    <option selected disabled>How many wheeler Vehicles?</option>
                    <option value="four">four</option>
                    <option value="two">two</option>
                    <option value="luxuries">luxuries
                    </option>
                </select>
            </div>

            <div class="mb-3 col-12">
                <div class="card mb-3" style="max-width: 100;">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="../images/image_placeholder.webp" class="img-fluid rounded-start"
                                alt="Image Place">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body">
                                <h5 class="card-title">Vehicle Image</h5>
                                <p class="card-text">
                                    <label for="vehicle_image" class="form-label">Upload New Image</label>
                                    <input type="file" class="form-control" name="vehicle_image" id="vehicle_image"
                                        autocomplete="off" required>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>


        <div class="mb-3">
            <button type="submit" name="add" class="btn btn-primary w-100">Add</button>
        </div>
    </form>
</div>
</div>



<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset ($_POST['add'])) {

    // Sanitize input
    $vehicle_name = mysqli_real_escape_string($con, $_POST['vehicle_name']);
    $wheeler = mysqli_real_escape_string($con, $_POST['wheeler']);

    // Check if a new image is uploaded
    if (isset ($_FILES['vehicle_image']) && $_FILES['vehicle_image']['error'] === UPLOAD_ERR_OK) {
        $img_loc = $_FILES['vehicle_image']['tmp_name'];
        $img_name = mysqli_real_escape_string($con, $_FILES['vehicle_image']['name']);
        move_uploaded_file($img_loc, '../images/' . $img_name);
        $vehicle_image = $img_name;
    } else {
        $vehicle_image = $current_vehicle_image; // Use current image if no new image is uploaded
    }

    // Add Image to gallery
    $sql_gallery = "INSERT INTO `gallery` (`name`, `image`, `wheeler`) VALUES ('$vehicle_name', '$vehicle_image', '$wheeler');";
    $result_gallery = mysqli_query($con, $sql_gallery);

    if ($result_gallery) {
        header('location:gallery.php'); // Redirect on success
        ob_end_flush();
    } else {
        die ('SQL Error: ' . mysqli_error($con)); // Display SQL error if insert fails
    }
}
?>