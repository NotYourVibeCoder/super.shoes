<?php
include '../connect.php';

session_start();

ob_start(); // Start output buffering

$admin_id = $_SESSION['admin_id'];
$title = "Admin Dashboard";

include 'header.php';


if (!isset ($admin_id)) {
    header('location:login.php');
    ob_end_flush(); // Send the buffered output to the client
}


if (isset ($_POST['logout'])) {
    session_destroy();
    header('location:login.php');
    ob_end_flush(); // Send the buffered output to the client
}

$sql_user = "SELECT COUNT(*) as total_user FROM user WHERE `account`='user'";
$result_user = mysqli_query($con, $sql_user);
$data_user = mysqli_fetch_assoc($result_user);
// Get the total number of users from the 'total_user' column
$total_user = $data_user['total_user'];

$sql_vehicle = "SELECT COUNT(*) as total_vehicle FROM vehicle";
$result_vehicle = mysqli_query($con, $sql_vehicle);
$data_vehicle = mysqli_fetch_assoc($result_vehicle);
// Get the total number of vehicles from the 'total_vehicle' column
$total_vehicle = $data_vehicle['total_vehicle'];

$sql_booking = "SELECT COUNT(*) as total_booking FROM booking";
$result_booking = mysqli_query($con, $sql_booking);
$data_booking = mysqli_fetch_assoc($result_booking);
// Get the total number of booking from the 'total_booking' column
$total_booking = $data_booking['total_booking'];

$sql_contact = "SELECT COUNT(*) as total_contact FROM contact";
$result_contact = mysqli_query($con, $sql_contact);
$data_contact = mysqli_fetch_assoc($result_contact);
// Get the total number of contact from the 'total_contact' column
$total_contact = $data_contact['total_contact'];

$sql_wishlist = "SELECT COUNT(*) as total_wishlist FROM wishlist";
$result_wishlist = mysqli_query($con, $sql_wishlist);
$data_wishlist = mysqli_fetch_assoc($result_wishlist);
// Get the total number of wishlist from the 'total_wishlist' column
$total_wishlist = $data_wishlist['total_wishlist'];

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <link rel="shortcut icon" href="../images/ghumi.png" type="image/x-icon">
    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <!-- Bootstrap v5.3 -->
    <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Custom styles for this template-->
    <link href="css/admin.min.css" rel="stylesheet">
    <!-- Custom styles for this page -->
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <!-- Jquery plugin SELECT2 -->
    <link rel="stylesheet" href="../jquery/select2.min.css">
</head>


<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
    </div>

    <!-- Content Row -->
    <div class="row">

        <!-- User Card  -->
        <div class="col-xl-4 col-md-12 mb-4">
            <a href="user.php" class="text-decoration-none">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Users</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?php echo $total_user; ?>+
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-user fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Vehicle Card  -->
        <div class="col-xl-4 col-md-12 mb-4">
            <a href="vehicle.php" class="text-decoration-none">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Vehicles</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?php echo $total_vehicle; ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-car fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Booking Card  -->
        <div class="col-xl-4 col-md-12 mb-4">
            <a href="booking.php" class="text-decoration-none">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Bookings</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?php echo $total_booking; ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-book fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Wishlist Card  -->
        <div class="col-xl-4 col-md-12 mb-4">
            <a href="booking.php" class="text-decoration-none">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Wishlists</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?php echo $total_wishlist; ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-heart fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Gallery Card  -->
        <div class="col-xl-4 col-md-12 mb-4">
            <a href="booking.php" class="text-decoration-none">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Gallery</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?php echo $total_wishlist; ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-image fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>


        <!-- Aboutus Card  -->
        <div class="col-xl-4 col-md-12 mb-4">
            <a href="booking.php" class="text-decoration-none">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    About Us</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?php echo $total_wishlist; ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-building fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- FAQs Card  -->
        <div class="col-xl-4 col-md-12 mb-4">
            <a href="booking.php" class="text-decoration-none">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    FAQs</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?php echo $total_wishlist; ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-question fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>



        <!-- Contact Card  -->
        <div class="col-xl-4 col-md-12 mb-4">
            <a href="contact.php" class="text-decoration-none">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Contact</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?php echo $total_contact; ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-comments fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

    </div>
    <!-- Content Row -->


    <!-- <div class="row"> -->
    <!--  -->
    <!-- Area Chart -->
    <!-- <div class="col-12"> -->
    <!-- <div class="card shadow mb-4"> -->
    <!-- Card Header - Dropdown -->
    <!-- <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between"> -->
    <!-- <h6 class="m-0 font-weight-bold text-primary">Earnings Overview</h6> -->
    <!-- </div> -->
    <!-- Card Body -->
    <!-- <div class="card-body"> -->
    <!-- <div class="chart-area"> -->
    <!-- <canvas id="myAreaChart"></canvas> -->
    <!-- </div> -->
    <!-- </div> -->
    <!-- </div> -->
    <!-- </div> -->
    <!--  -->
    <!-- </div> -->

</div>
<!-- /.container-fluid -->


<?php
include 'footer.php';
?>