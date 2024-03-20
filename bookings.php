<?php
include 'connect.php';

session_start();

ob_start(); // Start output buffering

$title = "Bookings";
include 'header.php';


$user_id = $_SESSION['user_id'];

if (!isset ($_SESSION['user_id'])) {
    header('location:index.php');
    ob_end_flush(); // Send the buffered output to the client
}

// SQL query to fetch user's bookings
// $sql = "SELECT b.id, b.pickup_date, b.return_date, b.price, b.pickup_location,
//                v.company, v.name, v.model, v.wheeler, v.ac_type, v.seater, v.gear_type, v.luggage_capacity, v.avail_from, v.avail_to, v.rent, v.image
//         FROM booking b
//         JOIN vehicle v ON b.vehicle_id = v.id
//         WHERE b.user_id = '$user_id'";

// SQL query to fetch user's current bookings
$sql_current_bookings = "SELECT b.id, b.pickup_date, b.return_date, b.price, b.pickup_location,
               v.company, v.name, v.model, v.wheeler, v.ac_type, v.seater, v.gear_type, v.luggage_capacity, v.avail_from, v.avail_to, v.rent, v.image, v.booked
        FROM booking b
        JOIN vehicle v ON b.vehicle_id = v.id
        WHERE b.user_id = '$user_id' AND DATE(b.return_date) >= CURDATE()";

$result_current_bookings = mysqli_query($con, $sql_current_bookings);

// SQL query to fetch user's old bookings
$sql_old_bookings = "SELECT b.id, b.pickup_date, b.return_date, b.price, b.pickup_location,
               v.company, v.name, v.model, v.wheeler, v.ac_type, v.seater, v.gear_type, v.luggage_capacity, v.avail_from, v.avail_to, v.rent, v.image, v.booked
        FROM booking b
        JOIN vehicle v ON b.vehicle_id = v.id
        WHERE b.user_id = '$user_id' AND DATE(b.return_date) < CURDATE()";

$result_old_bookings = mysqli_query($con, $sql_old_bookings);


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bookings</title>
    <!-- Bootstrap v5.3 -->
    <link rel="shortcut icon" href="images/ghumi.png" type="image/x-icon">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="custom/every-pg-custom.css">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="swiper/swiper-bundle.min.css">
    <!-- Services CSS -->
    <link rel="stylesheet" href="custom/services.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- fontawesome -->
    <script src="https://kit.fontawesome.com/33b91abd2b.js" crossorigin="anonymous"></script>

    <style>


    </style>
    <!-- Bootstrap v5.3 -->
</head>

<body>
    <main>
        <div class="container-fluid">
            <!-- Booking Heading START -->
            <h3 class="section-title my-5">Bookings</h3>
            <!-- Booking Heading END-->

            <!-- Current Booking data START -->
            <div class="row justify-content-center">
                <h5 class="text-dark fw-bold text-uppercase mt-3">Current Bookings</h5>
                <!--Current booking first side START-->
                <?php
                if ($result_current_bookings && mysqli_num_rows($result_current_bookings) > 0) {

                    // Current booking first side START
                    echo '<div class="col-md-8 col-12 ps-2">';
                    // echo '';
                    echo '<div class="row mt-3">';
                    while ($current_bookings = mysqli_fetch_assoc($result_current_bookings)) {
                        $image = explode(',', $current_bookings['image']);
                        echo '<div class="col-lg-12 ">';
                        echo '<div class="card border-0 mb-4 shadow">';
                        echo '<div class="row">';
                        echo '<img src="upload-file/' . $image[0] . '" class="col-lg-5 col-12">';
                        echo '<div class="card-body col-lg-7 col-12 p-4">';
                        echo '<p class="h3 text-secondary">';
                        echo $current_bookings['name'] . ' ' . $current_bookings['model'];
                        echo '</p>';
                        echo '<div class="d-flex justify-content-between">';
                        echo '<p class="text-secondary">';
                        echo $current_bookings['company'];
                        echo '</p>';
                        echo '<p class="text-secondary fw-bolder">INR ';
                        echo $current_bookings['price'];
                        echo '</p>';
                        echo '</div>';
                        echo '<div class="row">';
                        echo '<p class="col-6 text-secondary fs-5"><i class="fa-solid fa-car-side theme-color"></i>&nbsp&nbsp';
                        echo $current_bookings['seater'] . ' Seats';
                        echo '</p>';
                        echo '<p class="col-6 text-secondary fs-5"><i class="fa-solid fa-fan theme-color"></i>&nbsp&nbsp';
                        echo $current_bookings['ac_type'];
                        echo '</p>';
                        echo '<p class="col-6 text-secondary fs-5"><i class="fa-solid fa-gear theme-color"></i>&nbsp&nbsp';
                        echo $current_bookings['gear_type'];
                        echo '</p>';
                        echo '<p class="col-6 text-secondary fs-5"><i class="fa-solid fa-suitcase-rolling theme-color"></i>&nbsp&nbsp';
                        echo $current_bookings['luggage_capacity'] . ' Luggage';
                        echo '</p>';
                        echo '<p class="col-6 text-secondary fs-5"><i class="fa fa-calendar theme-color" aria-hidden="true"></i>&nbsp;&nbsp;';
                        echo date('d M Y', strtotime($current_bookings['pickup_date'])) . ' - ' . date('d M Y', strtotime($current_bookings['return_date']));
                        echo '</p>';
                        echo '<p class="col-6 text-secondary fs-5"><i class="fa fa-location theme-color" aria-hidden="true"></i>&nbsp;&nbsp;';
                        echo $current_bookings['pickup_location'];
                        echo '</p>';
                        echo '</div>';
                        echo '<a href="cancel_booking.php?booking_id=' . $current_bookings['id'] . '" class="btn btn-danger col-12"><i class="fas fa-book"></i> Cancel</a>';
                        echo '</div>';
                        echo '</div>';
                        echo '</div>';
                        echo '</div>';
                    }
                    echo '</div>';
                    echo '</div>';
                    // Current booking first side End
                
                    // Current booking second side START
                    echo '<div class="col-lg-4 col-md-4 col-12 px-2 ps-lg-5 pe-lg-5 sticky-lg-top" style="top:3px; overflow:auto;">';
                    echo '<div class="card border-0 w-100 mt-3">';
                    echo '<div class="card-body">';
                    echo '<p class="text-secondary fw-bolder">Total Price</p>';
                    echo '<hr>';

                    // Reset the pointer to the beginning of the result_current_bookings set
                    mysqli_data_seek($result_current_bookings, 0);

                    $total_price = 0;
                    while ($current_bookings = mysqli_fetch_assoc($result_current_bookings)) {
                        echo '<div class="d-flex justify-content-between">';
                        echo '<p>';
                        $name_model = $current_bookings['name'] . ' ' . $current_bookings['model'];
                        echo $name_model;

                        $rent = $current_bookings['rent'];
                        $pickup_date = $current_bookings['pickup_date'];
                        $return_date = $current_bookings['return_date'];

                        $date1 = new DateTime($pickup_date);
                        $date2 = new DateTime($return_date);

                        $interval = $date1->diff($date2);
                        $days = $interval->days; // get the number of days
                
                        $e = floatval($rent);
                        $price = $days * $e; // calculate the price for the current booking
                
                        // Add the price of the current booking to the total price
                        $total_price += $price;

                        echo '</p>';
                        echo '<p class="text-secondary">';
                        echo $rent . ' × ' . $days . ' = ' . $price;
                        echo '</p>';
                        echo '</div>';
                    }

                    echo '<hr>';
                    echo '<div class="d-flex justify-content-between">';
                    echo '<p class="fw-bolder">Total</p>';
                    echo '<p class="text-secondary">INR ';
                    echo number_format($total_price, 2);
                    echo '</p>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                    // Current booking second side END
                } else {
                    echo '<p class="text-secondary mb-5">No current bookings available.</p>';
                    // Handle the error if the query fails
                    // echo "Error: " . mysqli_error($con);
                }
                ?>
            </div>
            <!-- Current Booking data END -->

            <!-- Old bookings data Start-->
            <?php
            if ($result_old_bookings && mysqli_num_rows($result_old_bookings) > 0) {
                echo '<div class="row justify-content-center my-5">';
                echo '<div class="col-12 ps-2">';
                echo '<h4 class="text-dark fw-bold text-uppercase">Old Bookings</h4>';
                echo '<div class="row mt-3">';
                while ($old_bookings = mysqli_fetch_assoc($result_old_bookings)) {
                    $image = explode(',', $old_bookings['image']);
                    echo '<div class="col-md-6 col-12">';
                    echo '<div class="card border-0 mb-4 shadow">';
                    echo '<div class="row">';
                    echo '<img src="upload-file/' . $image[0] . '" class="col-md-4 col-12">';
                    echo '<div class="card-body col-lg-7 col-12 p-4">';
                    echo '<p class="h3 text-secondary">';
                    echo $old_bookings['name'] . ' ' . $old_bookings['model'];
                    echo '</p>';
                    echo '<div class="d-flex justify-content-between">';
                    echo '<p class="text-secondary">';
                    echo $old_bookings['company'];
                    echo '</p>';
                    echo '<p class="text-secondary fw-bolder">INR ';
                    echo $old_bookings['price'];
                    echo '</p>';
                    echo '</div>';
                    echo '<div class="row">';
                    echo '<p class="col-6 text-secondary fs-5"><i class="fa-solid fa-car-side theme-color"></i>&nbsp;&nbsp;';
                    echo $old_bookings['seater'] . ' Seats';
                    echo '</p>';
                    echo '<p class="col-6 text-secondary fs-5"><i class="fa-solid fa-fan theme-color"></i>&nbsp;&nbsp;';
                    echo $old_bookings['ac_type'];
                    echo '</p>';
                    echo '<p class="col-6 text-secondary fs-5"><i class="fa-solid fa-gear theme-color"></i>&nbsp;&nbsp;';
                    echo $old_bookings['gear_type'];
                    echo '</p>';
                    echo '<p class="col-6 text-secondary fs-5"><i class="fa-solid fa-suitcase-rolling theme-color"></i>&nbsp;&nbsp;';
                    echo $old_bookings['luggage_capacity'] . ' Luggage';
                    echo '</p>';
                    echo '<p class="col-12 text-secondary fs-5"><i class="fa fa-calendar theme-color" aria-hidden="true"></i>&nbsp;&nbsp;';
                    echo date('d M Y', strtotime($old_bookings['pickup_date'])) . ' - ' . date('d M Y', strtotime($old_bookings['return_date']));
                    echo '</p>';
                    echo '<p class="col-6 text-secondary fs-5"><i class="fa fa-location theme-color" aria-hidden="true"></i>&nbsp;&nbsp;';
                    echo $old_bookings['pickup_location'];
                    echo '</p>';
                    echo '</div>';
                    echo '<a href="generate_invoice.php?booking_id=' . $old_bookings['id'] . '" class="btn btn-theme col-12"><i class="fa fa-file"></i> Generate</a>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
                echo '</div>';
                echo '</div>';
                echo '</div>';
            } else {
                echo '<div class="row justify-content-center my-5">';
                echo '<div class="col-12 ps-2">';
                echo '<h4 class="text-dark fw-bold text-uppercase">Old Bookings</h4>';
                echo '<p class="text-secondary mb-5">No old bookings available.</p>';
                echo '</div>';
                echo '</div>';
            }
            ?>

            <!--Old booking data End-->
        </div>
    </main>
    <!-- footer START -->
    <?php
    include 'footer.php';
    ?>
    <!-- footer END -->
</body>
<!-- Jquery File -->
<script src="jquery/jquery-3.6.3.min.js"></script>
<!-- Custom JS -->
<script src="custom/every-pg-custom.js"></script>


</html>