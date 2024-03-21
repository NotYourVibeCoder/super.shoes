<?php
ob_start(); // Start output buffering
include '../connect.php';

session_start();

$updateId = mysqli_real_escape_string($con, $_GET['updateId']);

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

$title = "Update gallery - Admin Panel";
include 'header.php';

$sql = "SELECT * FROM gallery WHERE id = '$updateId'";
$result = mysqli_query($con, $sql);
$data = mysqli_fetch_assoc($result);

?>

<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Update Gallery Page</h1>

    <form method="post" enctype="multipart/form-data">
        <div class="row mb-4">
            <div class="mb-3 col-6">
                <label for="" class="form-label">Vehicle Name</label>
                <input type="text" class="form-control" name="vehicle_name" id=""
                    placeholder="Write a name for the vehicle image..." value="<?php echo $data['name']; ?>" required>
            </div>

            <div class="mb-3 col-6">
                <label for="" class="form-label">Wheeler</label>
                <select class="form-select" name="wheeler" id="" value="<?php echo $data['wheeler']; ?>">
                    <option selected disabled>How many wheeler Vehicles?</option>
                    <option <?php
                    if ($data['wheeler'] == 'four') {
                        echo "selected";
                    }
                    ?> value="four">four</option>
                    <option <?php
                    if ($data['wheeler'] == 'two') {
                        echo "selected";
                    }
                    ?> value="two">two</option>
                    <option <?php
                    if ($data['wheeler'] == 'luxuries') {
                        echo "selected";
                    }
                    ?> value="luxuries">luxuries
                    </option>
                </select>
            </div>

            <div class="mb-3 col-12">
                <div class="card mb-3" style="max-width: 100;">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="../images/<?php echo $data['image']; ?>" class="img-fluid rounded-start"
                                alt="<?php echo $data['image']; ?>">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body">
                                <h5 class="card-title">Vehicle Image</h5>
                                <p class="card-text">
                                    <label for="vehicle_image" class="form-label">Upload New Image</label>
                                    <input type="file" class="form-control" name="vehicle_image" id="vehicle_image"
                                        autocomplete="off">
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>


        <div class="mb-3">
            <button type="submit" name="update" class="btn btn-primary w-100">Update</button>
        </div>
    </form>
</div>
</div>



<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset ($_POST['update'])) {

    // Sanitize input
    $vehicle_name = mysqli_real_escape_string($con, $_POST['vehicle_name']);
    $wheeler = mysqli_real_escape_string($con, $_POST['wheeler']);

    // Assume current image is empty
    $current_vehicle_image = '';

    // Retrieve current image from the database
    $sql_current = "SELECT `image` FROM `gallery` WHERE `id`='$updateId'";
    $result_current = mysqli_query($con, $sql_current);
    if ($result_current && mysqli_num_rows($result_current) > 0) {
        $row = mysqli_fetch_assoc($result_current);
        $current_vehicle_image = $row['image'];
    } else {
        die ('No record found with the provided ID.');
    }

    // Check if a new image is uploaded
    if (isset ($_FILES['vehicle_image']) && $_FILES['vehicle_image']['error'] === UPLOAD_ERR_OK) {
        $img_loc = $_FILES['vehicle_image']['tmp_name'];
        $img_name = mysqli_real_escape_string($con, $_FILES['vehicle_image']['name']);
        move_uploaded_file($img_loc, '../images/' . $img_name);
        $vehicle_image = $img_name;
    } else {
        $vehicle_image = $current_vehicle_image; // Use current image if no new image is uploaded
    }

    // Update gallery data
    $sql_gallery = "UPDATE `gallery` SET `name`='$vehicle_name', `image`='$vehicle_image', `wheeler`='$wheeler' WHERE `id`='$updateId'";
    $result_gallery = mysqli_query($con, $sql_gallery);

    if ($result_gallery) {
        header('location:gallery.php'); // Redirect on success
        ob_end_flush();
    } else {
        die ('SQL Error: ' . mysqli_error($con)); // Display SQL error if update fails
    }
}
?>