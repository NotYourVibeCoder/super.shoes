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

$title = "Gallery - Admin Panel";
include 'header.php';

$sql = "SELECT * FROM `gallery`";

$result = mysqli_query($con, $sql);
?>



<!-- Begin Data Content -->
<div class="container-fluid mt-2">


    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Vehicle Page</h1>

    <div class="d-flex justify-content-end mb-4">
        <!-- Button - Insert a New Image-->
        <div class="">
            <a href="insert-image.php" class="btn btn-primary ">
                <span class="text-gray-300 fw-bolder"><i class="fas fa-image"></i> Add a Image</span>
            </a>
        </div>
    </div>

    <!-- Data of Vehicle -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Gallery Images</h6>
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
                                <th>Vehicle Name</th>
                                <th>Wheeler</th>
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
                                        echo '<img src="../images/' . $data['image'] . '" width="100"/>';
                                        ?>
                                    </td>
                                    <td>
                                        <?php echo $data['name']; ?>
                                    </td>
                                    <td>
                                        <?php echo $data['wheeler']; ?>
                                    </td>
                                    <td>
                                        <div class="row justify-content-center align-items-center">
                                            <div class="py-2">
                                                <a class="btn btn-primary w-100"
                                                    href="update-gallery.php?updateId=<?php echo $data['id']; ?>"
                                                    role="button">Update</a>
                                            </div>
                                            <div class="py-1">
                                                <a class="btn btn-danger w-100"
                                                    href="delete-gallery.php?deleteId=<?php echo $data['id']; ?>"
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