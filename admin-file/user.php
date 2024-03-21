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

$title = "Users - Admin Panel";
include 'header.php';

$sql = "SELECT * FROM user WHERE `account`='user'";
$result = mysqli_query($con, $sql);
?>

<!-- Begin Data Content -->
<div class="container-fluid mt-2">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Users Page</h1>
    <!-- Data of Vehicle -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data of Users</h6>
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
                                <th>User Name</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Password</th>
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
                                        <?php echo $data['user_name']; ?>
                                    </td>
                                    <td>
                                        <?php echo $data['full_name']; ?>
                                    </td>
                                    <td>
                                        <?php echo $data['email']; ?>
                                    </td>
                                    <td>
                                        <?php echo $data['password']; ?>
                                    </td>
                                    <td>
                                        <div class="row justify-content-center align-items-center">
                                            <div class="py-2">
                                                <a class="btn btn-primary w-100"
                                                    href="update-user.php?updateId=<?php echo $data['id']; ?>"
                                                    role="button">Update</a>
                                            </div>
                                            <div class="py-1">
                                                <a class="btn btn-danger w-100"
                                                    href="delete-user.php?deleteId=<?php echo $data['id']; ?>"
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