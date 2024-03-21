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

$title = "Update the Section - Admin Panel";
include 'header.php';

// Assuming you pass the section ID to update via a GET parameter
$updateId = isset ($_GET['updateId']) ? mysqli_real_escape_string($con, $_GET['updateId']) : null;

// Fetch the existing data to pre-fill the form
if ($updateId) {
    $sql_fetch = "SELECT * FROM `about` WHERE `id` = '$updateId'";
    $result_fetch = mysqli_query($con, $sql_fetch);
    $data = mysqli_fetch_assoc($result_fetch);
}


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
                    placeholder="Write the heading of content..." value="<?php echo $data['heading']; ?>" required />
            </div>

            <div class="mb-3 col-6">
                <label for="" class="form-label">Sub Heading</label>
                <input type="text" class="form-control" name="sub_heading" id=""
                    placeholder="Write the sub heading of content..." value="<?php echo $data['sub_heading']; ?>"
                    required>
            </div>

            <div class="mb-3 ">
                <label for="content" class="form-label">Content</label>
                <textarea name="content" id="content" class="form-control" cols="30" rows="3"
                    required><?php echo $data['content']; ?></textarea>
            </div>

            <div class="mb-3 col-12">
                <div class="card mb-3" style="max-width: 100;">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="../images/about/<?php echo $data['image']; ?>" class="img-fluid rounded-start"
                                alt="<?php echo $data['image']; ?>">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body">
                                <h5 class="card-title">Section Image</h5>
                                <p class="card-text">
                                    <label for="about_image" class="form-label">Upload New image for the Section</label>
                                    <input type="file" class="form-control" name="about_image" id="about_image"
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
    $heading = mysqli_real_escape_string($con, $_POST['heading']);
    $sub_heading = mysqli_real_escape_string($con, $_POST['sub_heading']);
    $content = mysqli_real_escape_string($con, $_POST['content']);


    // Assume current image is empty
    $current_about_image = '';

    // Retrieve current image from the database
    $sql_current = "SELECT `image` FROM `about` WHERE `id`='$updateId'";
    $result_current = mysqli_query($con, $sql_current);
    if ($result_current && mysqli_num_rows($result_current) > 0) {
        $row = mysqli_fetch_assoc($result_current);
        $current_about_image = $row['image'];
    } else {
        die ('No record found with the provided ID.');
    }

    // Check if a new image is uploaded
    if (isset ($_FILES['about_image']) && $_FILES['about_image']['error'] === UPLOAD_ERR_OK) {
        $img_loc = $_FILES['about_image']['tmp_name'];
        $img_name = mysqli_real_escape_string($con, $_FILES['about_image']['name']);
        move_uploaded_file($img_loc, '../images/about/' . $img_name);
        $about_image = $img_name;
    } else {
        $about_image = $current_about_image; // Use current image if no new image is uploaded
    }

    // Update the Section
    $sql_about = "UPDATE `about` SET `heading`='$heading', `sub_heading`='$sub_heading', `content`='$content', `image`='$about_image' WHERE `id`='$updateId'";
    $result_about = mysqli_query($con, $sql_about);

    if ($result_about) {
        header('location:about.php'); // Redirect on success
        ob_end_flush();
    } else {
        die ('SQL Error: ' . mysqli_error($con)); // Display SQL error if insert fails
    }
}
?>