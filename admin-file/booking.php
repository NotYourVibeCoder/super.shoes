<?php
include '../connect.php';

session_start();
$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
    header('location:login.php');
}

if (isset($_POST['logout'])) {
    session_destroy();
    header('location:login.php');
}

$title = "Booking - Admin Panel";
include 'header.php';


$sql = "SELECT u.full_name, v.image, v.name, v.company, v.model, v.wheeler, v.luggage_capacity, b.pickup_date, b.return_date, b.price, b.pickup_location 
        FROM booking b 
        INNER JOIN user u ON b.user_id = u.id 
        INNER JOIN vehicle v ON b.vehicle_id = v.id";

$result = mysqli_query($con, $sql);

if (!$result) {
    die ('SQL Error: ' . mysqli_error($con));
}

$sr = 1;

?>



<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Bookings Page</h1>

    <!-- <div class="d-flex justify-content-end"> -->
    <!-- Button - Insert a New Vehicle-->
    <!-- <div class="">
            <a href="insert-vehicle.php" class="btn btn-primary ">
                <span class="text-gray-300 fw-bolder"><i class="fas fa-car"></i> Insert</span>
            </a>
        </div>
    </div> -->
</div>
<!-- End Page Content -->

<!-- Begin Data Content -->
<div class="container-fluid mt-2">
    <!-- Data of Vehicle -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Booked Vehicle</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <?php
                if (mysqli_num_rows($result) > 0) {
                    echo '<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th>SR NO</th>
                    <th>User Name</th>
                    <th>Image</th>
                    <th>Vehicle Name</th>
                    <th>Company</th>
                    <th>Model</th>
                    <th>Wheeler</th>
                    <th>Luggage Capacity</th>
                    <th>Pickup Date</th>
                    <th>Return Date</th>
                    <th>Price</th>
                    <th>Location</th>
                </tr>
            </thead>
            <tbody>';
                    while ($data = mysqli_fetch_assoc($result)) {
                        echo '<tr>
                <td>' . $sr++ . '</td>
                <td>' . $data['full_name'] . '</td>
                <td><img src="../upload-file/' . explode(',', $data['image'])[0] . '" width="100"/></td>
                <td>' . $data['name'] . '</td>
                <td>' . $data['company'] . '</td>
                <td>' . $data['model'] . '</td>
                <td>' . $data['wheeler'] . '</td>
                <td>' . $data['luggage_capacity'] . '</td>
                <td>' . $data['pickup_date'] . '</td>
                <td>' . $data['return_date'] . '</td>
                <td>' . $data['price'] . '</td>
                <td>' . $data['pickup_location'] . '</td>
              </tr>';
                    }
                    echo '</tbody>
        </table>';
                } else {
                    echo '<p>No records found.</p>';
                }
                ?>
            </div>
        </div>
    </div>










    <?php
    include 'footer.php';
    ?>