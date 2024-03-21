<?php
include '../connect.php';

session_start();

ob_start(); // Start output buffering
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

$title = "About - Admin Panel";
include 'header.php';

$sql = "SELECT * FROM `about`";

$result = mysqli_query($con, $sql);
?>



<!-- Begin Data Content -->
<div class="container-fluid mt-2">


    <!-- Page Heading -->
    <h1 class="h3 text-gray-800">About Page</h1>

    <div class="d-flex justify-content-end mb-3">
        <!-- Button - Insert a New Image-->
        <div class="">
            <a href="insert-about.php" class="btn btn-primary ">
                <span class="text-gray-300 fw-bolder"><i class="fa fa-pencil-ruler"></i> Add a Content</span>
            </a>
        </div>
    </div>

    <!-- Data of Vehicle -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">List of Contents</h6>
        </div>
        <?php
        if ($result) {
            $sr = 0;

            ?>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>SR NO</th>
                                <th>Image</th>
                                <th>Heading</th>
                                <th>Sub Heading</th>
                                <th>Content</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while ($data = mysqli_fetch_assoc($result)) {
                                $sr++;
                                ?>
                                <tr>
                                    <td>
                                        <?php echo $sr; ?>
                                    </td>
                                    <td>
                                        <?php
                                        echo '<img src="../images/about/' . $data['image'] . '" width="100"/>';
                                        ?>
                                    </td>
                                    <td>
                                        <?php echo $data['heading']; ?>
                                    </td>
                                    <td>
                                        <?php echo $data['sub_heading']; ?>
                                    </td>
                                    <td>
                                        <?php echo $data['content']; ?>
                                    </td>
                                    <td>
                                        <div class="row justify-content-center align-items-center">
                                            <div class="py-2">
                                                <a class="btn btn-primary w-100"
                                                    href="update-about.php?updateId=<?php echo $data['id']; ?>"
                                                    role="button">Update</a>
                                            </div>
                                            <div class="py-1">
                                                <a class="btn btn-danger w-100"
                                                    href="delete-about.php?deleteId=<?php echo $data['id']; ?>"
                                                    role="button">Delete</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php
        } else {
            // Handle the error if the query fails
            echo "Error: " . mysqli_error($con);
        }
        ?>
    </div>
</div>
<!-- End Data Content -->


<?php
include 'footer.php';
?>