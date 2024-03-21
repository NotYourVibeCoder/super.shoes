<?php
include '../connect.php';

session_start();
$admin_id = $_SESSION['admin_id'];

if (!isset ($admin_id)) {
    header('location:login.php');
}

if (isset ($_POST['logout'])) {
    session_destroy();
    header('location:login.php');
}

$title = "Contact - Admin Panel";
include 'header.php';

$sql = "SELECT * FROM `contact`";
$result = mysqli_query($con, $sql);
?>


<!-- Begin Data Content -->
<div class="container-fluid mt-2">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Contact Page</h1>
    <!-- Data of Vehicle -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data of Feedbacks</h6>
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
                                <th>Full Name</th>
                                <th>City</th>
                                <th>State</th>
                                <th>Country</th>
                                <th>Pin Code</th>
                                <th>Mail address</th>
                                <th>Feedback</th>
                                <th>Actions</th>
                                <!-- <th>Actions</th> -->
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
                                        <?php echo $data['first_name'] . ' ' . $data['last_name']; ?>
                                    </td>
                                    <td>
                                        <?php echo $data['city']; ?>
                                    </td>
                                    <td>
                                        <?php echo $data['state']; ?>
                                    </td>
                                    <td>
                                        <?php echo $data['country']; ?>
                                    </td>
                                    <td>
                                        <?php echo $data['pin_code']; ?>
                                    </td>
                                    <td>
                                        <?php echo $data['mail_address']; ?>
                                    </td>
                                    <td>
                                        <?php echo $data['feedback']; ?>
                                    </td>
                                    <td>
                                        <div class="row justify-content-center align-items-center">
                                            <div class="py-2">
                                                <a class="btn btn-primary w-100 d-flex align-items-center"
                                                    href="mailto:<?php echo $data['mail_address']; ?>" role="button"><i
                                                        class="fa fa-envelope pe-2"></i> Contact</a>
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