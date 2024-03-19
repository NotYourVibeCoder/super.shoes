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

$title = "Wishlist";
include 'header.php';

$sql = "
SELECT wl.id AS wishlist_id, 
       u.full_name, 
       u.user_name, 
       u.email, 
       v.company, 
       v.name AS vehicle_name, 
       v.model, 
       v.wheeler, 
       v.ac_type, 
       v.seater, 
       v.gear_type, 
       v.luggage_capacity, 
       v.avail_from, 
       v.avail_to, 
       v.rent, 
       v.image,
       v.booked
FROM wishlist wl
JOIN user u ON wl.user_id = u.id
JOIN vehicle v ON wl.vehicle_id = v.id
ORDER BY wl.id;
";

$result = mysqli_query($con, $sql);
?>


<!-- Begin Page Content -->
<!-- <div class="container-fluid"> -->

<!-- Page Heading -->
<!-- <h1 class="h3 mb-4 text-gray-800">Wishlist Page</h1> -->

<!-- <div class="d-flex justify-content-end"> -->
<!-- Button - Insert a New Vehicle-->
<!-- <div class="">
            <a href="insert-vehicle.php" class="btn btn-primary ">
                <span class="text-gray-300 fw-bolder"><i class="fas fa-car"></i> Insert</span>
            </a>
        </div>
    </div> -->
<!-- </div> -->
<!-- End Page Content -->

<!-- Begin Data Content -->
<div class="container-fluid mt-2">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Wishlist Page</h1>
    <!-- Data of Vehicle -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data of Wishlist</h6>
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
                                <th>User Name</th>
                                <th>Company</th>
                                <th>Vehicle Name</th>
                                <th>Model</th>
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
                                        $image = explode(',', $data['image']);
                                        echo '<img src="../upload-file/' . $image[0] . '" width="100"/>';
                                        ?>
                                    </td>
                                    <td>
                                        <?php echo $data['full_name']; ?>
                                    </td>
                                    <td>
                                        <?php echo $data['company']; ?>
                                    </td>
                                    <td>
                                        <?php echo $data['vehicle_name']; ?>
                                    </td>
                                    <td>
                                        <?php echo $data['model']; ?>
                                    </td>
                                    <td>
                                        <?php echo $data['wheeler']; ?>
                                    </td>
                                    <td>
                                        <div class="row justify-content-center align-items-center">
                                            <div class="py-2">
                                                <a class="btn btn-primary w-100"
                                                    href="update-wishlist.php?updateId=<?php echo $data['wishlist_id']; ?>"
                                                    role="button">Update</a>
                                            </div>
                                            <div class="py-1">
                                                <a class="btn btn-danger w-100"
                                                    href="delete-wishlist.php?deleteId=<?php echo $data['wishlist_id']; ?>"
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