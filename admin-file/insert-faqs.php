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

$title = "Add a FAQs - Admin Panel";
include 'header.php';
?>

<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Add QnA for FAQs Page</h1>

    <form method="post" enctype="multipart/form-data">
        <div class="mb-3 ">
            <label for="question" class="form-label">Question</label>
            <input type="text" class="form-control" name="question" id="question"
                placeholder="Write the question from the contact section?" required>
        </div>
        <div class="mb-3 ">
            <label for="answer" class="form-label">Answer</label>
            <textarea name="answer" id="answer" class="form-control" cols="30" rows="5" required></textarea>
        </div>
        <div class="mb-3">
            <button type="submit" name="insert" class="btn btn-primary w-100">Add</button>
        </div>
    </form>
</div>
</div>

<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset ($_POST['insert'])) {
    // Sanitize input
    $question = mysqli_real_escape_string($con, $_POST['question']);
    $answer = mysqli_real_escape_string($con, $_POST['answer']);

    // Check if the question already exists
    $check_sql = "SELECT * FROM `faq` WHERE `question` = '$question'";
    $check_result = mysqli_query($con, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>alert('This question has already been answered. Please check the FAQs.');</script>";
    } else {
        // Update faqs data
        $sql_faqs = "INSERT INTO `faq` (`question`, `answer`) VALUES ('$question', '$answer')";
        $result_faqs = mysqli_query($con, $sql_faqs);
        
        if ($result_faqs) {
            header('location:faqs.php'); // Redirect on success
            ob_end_flush();
        } else {
            die ('SQL Error: ' . mysqli_error($con)); // Display SQL error if update fails
        }
    }
}
?>