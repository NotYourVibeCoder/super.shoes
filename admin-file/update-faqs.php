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

$title = "Update FAQs - Admin Panel";
include 'header.php';

$sql = "SELECT * FROM `faq` WHERE `id` = '$updateId'";
$result = mysqli_query($con, $sql);
$data = mysqli_fetch_assoc($result);

?>

<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Update FAQs Page</h1>

    <form method="post" enctype="multipart/form-data">
        <div class="mb-3 ">
            <label for="question" class="form-label">Question</label>
            <input type="text" class="form-control" name="question" id="question"
                placeholder="Write the question from the contact section?" value="<?php echo $data['question']; ?>"
                required>
        </div>
        <div class="mb-3 ">
            <label for="answer" class="form-label">Answer</label>
            <textarea name="answer" id="answer" class="form-control" cols="30" rows="5"
                required><?php echo $data['answer']; ?></textarea>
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
    $question = mysqli_real_escape_string($con, $_POST['question']);
    $answer = mysqli_real_escape_string($con, $_POST['answer']);

    // Update faqs data
    $sql_faqs = "UPDATE `faq` SET `question`='$question', `answer`='$answer' WHERE `id`='$updateId'";
    $result_faqs = mysqli_query($con, $sql_faqs);

    if ($result_faqs) {
        header('location:faqs.php'); // Redirect on success
        ob_end_flush();
    } else {
        die ('SQL Error: ' . mysqli_error($con)); // Display SQL error if update fails
    }
}
?>