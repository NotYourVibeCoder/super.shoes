<?php
include 'connect.php';

session_start();

$title = "Bookings";
include 'header.php';

$user_id = $_SESSION['user_id'];

// SQL query to fetch user's bookings
$sql = "SELECT b.id, b.pickup_date, b.return_date, b.price, b.pickup_location,
               v.company, v.name, v.model, v.wheeler, v.ac_type, v.seater, v.gear_type, v.luggage_capacity, v.avail_from, v.avail_to, v.rent, v.image
        FROM booking b
        JOIN vehicle v ON b.vehicle_id = v.id
        WHERE b.user_id = '$user_id'";



$result = mysqli_query($con, $sql);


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

            <!-- Booking data START -->
            <div class="row justify-content-center">

                <!--booking first side START-->
                <div class="col-md-8 col-12 ps-lg-5 ps-2">
                    <div class="row mt-3">
                        <!-- booking data-1 START -->
                        <?php
                        if ($result) {
                            while ($booking = mysqli_fetch_assoc($result)) {
                                $image = explode(',', $booking['image']);
                                ?>
                                <div class="col-lg-12 ">
                                    <div class="card border-0 mb-4 shadow">
                                        <div class="row">
                                            <img src="upload-file/<?php echo $image[0]; ?>" class="col-lg-5 col-12">
                                            <div class="card-body col-lg-7 col-12 p-4">
                                                <p class="h3 text-secondary">
                                                    <?php echo $booking['name'] . ' ' . $booking['model']; ?>
                                                </p>
                                                <div class="d-flex justify-content-between">
                                                    <p class="text-secondary">
                                                        <?php echo $booking['company']; ?>
                                                    </p>
                                                    <p class="text-secondary fw-bolder">INR
                                                        <?php echo $booking['price']; ?>
                                                    </p>
                                                </div>

                                                <div class="row">
                                                    <p class="col-6 text-secondary fs-5"><i
                                                            class="fa-solid fa-car-side theme-color"></i>&nbsp&nbsp
                                                        <?php echo $booking['seater']; ?> Seats
                                                    </p>
                                                    <p class="col-6 text-secondary fs-5"><i
                                                            class="fa-solid fa-fan theme-color"></i>&nbsp&nbsp
                                                        <?php echo $booking['ac_type']; ?>
                                                    </p>
                                                    <p class="col-6 text-secondary fs-5"><i
                                                            class="fa-solid fa-gear theme-color"></i>&nbsp&nbsp
                                                        <?php echo $booking['gear_type']; ?>
                                                    </p>
                                                    <p class="col-6 text-secondary fs-5"><i
                                                            class="fa-solid fa-suitcase-rolling theme-color"></i>&nbsp&nbsp
                                                        <?php echo $booking['luggage_capacity']; ?> Luggage
                                                    </p>
                                                </div>
                                                <a href="cancel_booking.php?booking_id=<?php echo $booking['id']; ?>"
                                                    class="btn btn-danger col-12"><i class="fas fa-book"></i> Cancel</a>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <?php
                            }
                            ?>

                            <!-- booking data-1 END -->
                        </div>
                    </div>
                    <!--booking first side START-->

                    <!--booking second side START-->
                    <div class="col-lg-4 col-md-4 col-12 px-2 ps-lg-5 pe-lg-5 sticky-lg-top"
                        style="top:3px;height: 100vh; overflow:auto;">

                        <div class="card border-0 w-100 mt-3">
                            <div class="card-body">
                                <p class="text-secondary fw-bolder">Total Price</p>
                                <hr>
                                <?php

                                // Reset the pointer to the beginning of the result set
                                mysqli_data_seek($result, 0);

                                $total_price = 0;
                                while ($booking = mysqli_fetch_assoc($result)) { ?>
                                    <div class="d-flex justify-content-between">
                                        <p>
                                            <?php
                                            echo $booking['name'] . ' ' . $booking['model'];

                                            $rent = $booking['rent'];
                                            $pickup_date = $booking['pickup_date'];
                                            $return_date = $booking['return_date'];

                                            $date1 = new DateTime($pickup_date);
                                            $date2 = new DateTime($return_date);

                                            $interval = $date1->diff($date2);
                                            $days = $interval->days; // get the number of days
                                    
                                            $e = floatval($rent);
                                            $price = $days * $e; // calculate the price for the current booking
                                    
                                            // Add the price of the current booking to the total price
                                            $total_price += $price;
                                            ?>
                                        </p>
                                        <p class="text-secondary">
                                            <?php echo $rent . ' &times; ' . $days . ' &equals; ' . $price; ?>

                                        </p>

                                    </div>
                                    <?php
                                }
                        } else {
                            // Handle the error if the query fails
                            echo "Error: " . mysqli_error($con);
                        }
                        ?>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <p class="fw-bolder">Total</p>
                                <p class="text-secondary">INR
                                    <?php echo number_format($total_price, 2); ?>
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
                <!--booking second side END-->

            </div>
            <!-- Booking data END -->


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