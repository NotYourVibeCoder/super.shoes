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

$title = "Add a Section - Admin Panel";
include 'header.php';
?>

<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Add a Section to About Us Page</h1>

    <form method="post" enctype="multipart/form-data">
        <div class="row mb-4">
            <div class="mb-3 col-6">
                <label for="" class="form-label">Heading</label>
                <input type="text" class="form-control" name="heading" id=""
                    placeholder="Write the heading of content..." required>
            </div>

            <div class="mb-3 col-6">
                <label for="" class="form-label">Sub Heading</label>
                <input type="text" class="form-control" name="sub_heading" id=""
                    placeholder="Write the sub heading of content..." required>
            </div>

            <div class="mb-3 ">
                <label for="content" class="form-label">Content</label>
                <textarea name="content" id="content" class="form-control" cols="30" rows="3" required></textarea>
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
                                <h5 class="card-title">Section Image</h5>
                                <p class="card-text">
                                    <label for="about_image" class="form-label">Upload Image of the Section</label>
                                    <input type="file" class="form-control" name="about_image" id="about_image"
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
    $heading = mysqli_real_escape_string($con, $_POST['heading']);
    $sub_heading = mysqli_real_escape_string($con, $_POST['sub_heading']);
    $content = mysqli_real_escape_string($con, $_POST['content']);

    // Image is Process
    $img_loc = $_FILES['about_image']['tmp_name'];
    $img_name = mysqli_real_escape_string($con, $_FILES['about_image']['name']);
    move_uploaded_file($img_loc, '../images/about/' . $img_name);
    $about_image = $img_name;

    // Add section to about us
    $sql_about = "INSERT INTO `about` (`heading`, `sub_heading`, `content`, `image`) VALUES ('$heading', '$sub_heading', '$content', '$about_image');";
    $result_about = mysqli_query($con, $sql_about);

    if ($result_about) {
        header('location:about.php'); // Redirect on success
        ob_end_flush();
    } else {
        die ('SQL Error: ' . mysqli_error($con)); // Display SQL error if insert fails
    }
}
?>