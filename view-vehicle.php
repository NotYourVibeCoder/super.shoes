<?php
include 'connect.php';
session_start();

ob_start(); // Start output buffering

// $user_id = $_SESSION['user_id'];

// if (!isset ($_SESSION['user_id'])) {
//     header('location:index.php');
//     ob_end_flush(); // Send the buffered output to the client
// }


$vehicle_id = $_GET['vehicle_id'];

$sql = "SELECT * FROM vehicle WHERE id = $vehicle_id";
$result = mysqli_query($con, $sql);
$data_vehicle = mysqli_fetch_assoc($result);

$title = $data_vehicle['company'] . " " . $data_vehicle['name'] . " " . $data_vehicle['model'];

include 'header.php';

$sql = "SELECT * FROM vehicle_details WHERE vehicle_id = $vehicle_id";
$result = mysqli_query($con, $sql);
$data_vehicle_details = mysqli_fetch_assoc($result);

$company = $data_vehicle['company'];
$name = $data_vehicle['name'];
$model = $data_vehicle['model'];
$wheeler = $data_vehicle['wheeler'];
$ac_type = $data_vehicle['ac_type'];

$image = explode(',', $data_vehicle['image']);

$seater = $data_vehicle['seater'];
$gear_type = $data_vehicle['gear_type'];
$luggage_capacity = $data_vehicle['luggage_capacity'];
$avail_from = $data_vehicle['avail_from'];
$avail_to = $data_vehicle['avail_to'];
$booked = $data_vehicle['booked'];
$rent = $data_vehicle['rent'];

$description = $data_vehicle_details['description'];
$mileage = $data_vehicle_details['mileage'];
$fuel = $data_vehicle_details['fuel'];

$internal_feature = explode(',', $data_vehicle_details['internal_feature']);
$external_feature = explode(',', $data_vehicle_details['external_feature']);

$rating = $data_vehicle_details['rating'];
// echo $data_vehicle['company'];
// print_r($internal_feature);
// die();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- Bootstrap v5.3 -->
    <link rel="shortcut icon" href="images/ghumi.png" type="image/x-icon" width="100">
    <link rel="shortcut icon" href="images/ghumi.png" type="image/x-icon">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="custom/every-pg-custom.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- fontawesome -->
    <script src="https://kit.fontawesome.com/33b91abd2b.js" crossorigin="anonymous"></script>
    <style>


    </style>
    <!-- Bootstrap v5.3 -->
</head>

<body>
    <!-- Start -->
    <main class="container mt-5">
        <div class="row">
            <!-- carousel START -->
            <div class="col-12 col-lg-6" style="height: 50%;">
                <div id="carouselExampleDark" class="carousel carousel-dark slide">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="upload-file/<?php echo $image[0]; ?>" class="d-block w-100" alt="...">
                        </div>
                        <div class="carousel-item">
                            <img src="upload-file/<?php echo $image[1]; ?>" class="d-block w-100" alt="...">

                        </div>
                        <div class="carousel-item">
                            <img src="upload-file/<?php echo $image[2]; ?>" class="d-block w-100" alt="...">
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>

                    <div class="carousel-indicators justify-content-start"
                        style="position: relative; margin-right: 0; margin-left: 0;">
                        <img src="upload-file/<?php echo $image[0]; ?>"
                            style="width: 32.5%; height: auto; padding: auto;" data-bs-target="#carouselExampleDark"
                            data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"
                            alt="other_photos">
                        <img src="upload-file/<?php echo $image[1]; ?>"
                            style="width: 32.5%; height: auto; padding: auto;" data-bs-target="#carouselExampleDark"
                            data-bs-slide-to="1" aria-label="Slide 2" alt="other_photos">
                        <img src="upload-file/<?php echo $image[2]; ?>"
                            style="width: 32.5%; height: auto; padding: auto;" data-bs-target="#carouselExampleDark"
                            data-bs-slide-to="2" aria-label="Slide 3" alt="other_photos">
                    </div>
                </div>
            </div>
            <!-- carousel END  -->
            <!-- Vehicle Info START -->
            <div class="col-12 col-lg-6">
                <h3 class="fw-bolder">
                    <?php echo $company;
                    echo " ";
                    echo $name;
                    echo " ";
                    echo $model; ?>
                </h3>
                <div class="d-flex justify-content-between">
                    <p>
                        <!-- ratings -->
                        <?php
                        $stars = ['fa-sharp fa-regular fa-star', 'fa-solid fa-star'];
                        for ($i = 1; $i <= 5; $i++) {
                            $starType = $i <= $rating ? $stars[1] : $stars[0];
                            echo "<i class=\"$starType theme-color\"></i>";
                        }
                        ?>
                    </p>
                    <p class="fw-bolder text-secondary">Rent/Day:
                        <?php echo $rent; ?>
                    </p>
                </div>
                <p class="text-secondary">
                    <?php echo $description; ?>
                </p>
                <?php
                if ($booked == 1) {
                    echo '
                    <p class="text-danger">Not Available. Add it to your wishlist so that you can book it later.</p>
                    ';
                }
                ?>
                <div class="d-flex gap-2">
                    <form method="post">
                        <button type="submit" class="btn btn-outline-theme" name="wishlist"><i
                                class="fa-regular fa-heart"></i> Wish List</button>
                    </form>
                    <?php
                    if ($booked == 0) {
                        echo '
                                            <button class=" btn btn-theme" data-bs-toggle="collapse" data-bs-target="#collapseExample"
                                            aria-expanded="false" aria-controls="collapseExample"><i class="fa-solid fa-car"></i> Book
                                            Now</button>
                                            ';
                    }

                    // if (isset ($_POST['availability'])) {
                    
                    //     if ($booked == 0) {
                    //         echo '
                    //                     <button type="submit" class="col-12 btn btn-theme mt-2" name="pay">
                    //                         <i class="fa-solid fa-book"></i> Pay Now
                    //                     </button>
                    //             ';
                    //     } else {
                    //         echo '
                    //                 <p class="text-danger">Not Available. Add it to your wishlist so that you can book it later.</p>
                    //             ';
                    //     }
                    // }
                    
                    ?>
                </div>
                <!--If Book Now Click START-->
                <div class="collapse my-5" id="collapseExample">
                    <form action="" method="post">
                        <label for="city"><strong>Location</strong></label>
                        <select class="form-select col-12 mb-3" name="pickup_location" id="city"
                            aria-label="Select city" required>
                            <option disabled selected>Select city</option>
                            <option value="<?php echo $avail_from; ?>">
                                <?php echo $avail_from; ?>
                            </option>
                            <option value="<?php echo $avail_to; ?>">
                                <?php echo $avail_to; ?>
                            </option>
                        </select>

                        <label for="pickup_date"><strong>Pick Up Date</strong></label>
                        <input type="date" name="pickup_date" id="pickup_date" class="col-6 form-control mb-3"
                            required />
                        <label for="return_date"><strong>Return Date</strong></label>
                        <input type="date" name="return_date" id="return_date" class="col-6 form-control mb-3"
                            required />

                        <!-- <button type="submit" class="col-12 btn  btn-theme mt-2" name="availability">
                            <i class="fa-solid fa-magnifying-glass"></i>&nbsp;Check Availability
                        </button> -->
                        <button type="submit" class="col-12 btn btn-theme mt-2" name="calculate">
                            <i class="fa fa-money"></i> Click to know the Cost
                        </button>
                        <button type="submit" class="col-12 btn btn-theme mt-2" name="pay">
                            <i class="fa-solid fa-book"></i> Pay Now
                        </button>
                    </form>

                </div>
                <?php

                if (isset($_POST['calculate'])) {
                    $pickup_location = $_POST['pickup_location'];
                    $pickup_date = $_POST['pickup_date'];
                    $return_date = $_POST['return_date'];

                    $date1 = new DateTime($pickup_date);
                    $date2 = new DateTime($return_date);

                    $interval = $date1->diff($date2);
                    $days = $interval->days; // get the number of days
                
                    $e = floatval($rent);
                    $price = $days * $e; // calculate the price
                    echo '<h3 class="fw-bolder">It will cost you: <span class="theme-color">INR' . $price . '</span></h3>';
                }
                if (isset($_POST['pay'])) {
                    if (isset($_SESSION['user_id'])) {
                        $user_id = $_SESSION['user_id'];
                        $pickup_location = $_POST['pickup_location'];
                        $pickup_date = $_POST['pickup_date'];
                        $return_date = $_POST['return_date'];

                        $date1 = new DateTime($pickup_date);
                        $date2 = new DateTime($return_date);

                        $interval = $date1->diff($date2);
                        $days = $interval->days; // get the number of days
                
                        $e = floatval($rent);
                        $price = $days * $e; // calculate the price
                

                        $sql = "INSERT INTO booking (`user_id`,`vehicle_id`,`pickup_date`,`return_date`,`price`,`pickup_location`) VALUES('$user_id','$vehicle_id','$pickup_date','$return_date','$price','$pickup_location')";
                        $result1 = mysqli_query($con, $sql);

                        $sql = "UPDATE `vehicle` SET `booked`=1 WHERE `id`='$vehicle_id'";
                        $result2 = mysqli_query($con, $sql);
                        header("location:bookings.php");
                    } else {
                        echo '<script>alert("First create your account");</script>';
                    }
                }
                ?>


                <!--If Book Now Click END-->
                <!-- Vehicle Overview START-->
                <div class="row mb-5">
                    <h3 class="mt-5 fw-bold">Vehicle Overview:</h3>
                    <div class="row justify-content-between">
                        <div class="col-6">
                            <p class="fw-bolder text-secondary bg-white w-100 p-3 text-center">Class:
                                <?php echo $wheeler; ?>
                            </p>
                        </div>
                        <div class="col-6">
                            <p class="fw-bolder text-secondary bg-white w-100 p-3 text-center">Gear box:
                                <?php echo $gear_type; ?>
                            </p>
                        </div>
                        <div class="col-6">
                            <p class="fw-bolder text-secondary bg-white w-100 p-3 text-center">Mileage:
                                <?php echo $mileage; ?> Km/ Per
                                <?php
                                echo $fuel == "Petrol" || $fuel == "Diesel" ? "Litre" : ($fuel == "CNG" ? "Kg" : ($fuel == "EV" ? "Hour" : "Not Specified"));
                                ?>
                            </p>
                        </div>
                        <div class="col-6">
                            <p class="fw-bolder text-secondary bg-white w-100 p-3 text-center">Max passengers:
                                <?php echo $seater; ?>
                            </p>
                        </div>
                        <div class="col-6">
                            <p class="fw-bolder text-secondary bg-white w-100 p-3 text-center">Fuel:
                                <?php echo $fuel; ?>
                            </p>
                        </div>
                        <div class="col-6">
                            <p class="fw-bolder text-secondary bg-white w-100 p-3 text-center">Max luggage:
                                <?php echo $luggage_capacity; ?>
                            </p>
                        </div>
                    </div>
                </div>
                <!-- Vehicle Overview END-->

                <!-- Vehicle features START -->
                <div class="row mb-5">
                    <div class="col-6">
                        <h3 class="fw-bolder">Internal features:</h3>
                        <?php
                        foreach ($internal_feature as $feature) { ?>
                            <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span>
                                <?php echo $feature; ?>
                            </p>
                            <?php
                        }
                        ?>

                    </div>
                    <div class="col-6">
                        <h3 class="fw-bolder">External features:</h3>
                        <?php
                        foreach ($external_feature as $feature) {
                            ?>
                            <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span>
                                <?php echo $feature; ?>
                            </p>
                            <?php
                        }
                        ?>
                    </div>
                </div>
                <!-- Vehicle features END -->
            </div>
            <!-- Vehicle Info END -->
        </div>

        <!--  Trying out-->
        <!-- Review START -->
        <!-- <div class="position-absolute row mt-5" style="bottom:-303px;"> 
    <div class="col-6">
        <h3 class="fw-bolder">Reviews</h3>
    </div>
</div> -->
        <!-- Review END -->
        <!--  Trying out-->

    </main>
    <!-- End -->


    <!-- footer START -->
    <?php
    include 'footer.php';
    ?>
    <!-- footer END -->
</body>
<?php
// Check if the wishlist button was clicked
if (isset($_POST["wishlist"])) {
    $user_id = $_SESSION['user_id'];
    // Check if the vehicle is already in the wishlist
    $sql_check = "SELECT * FROM wishlist WHERE user_id='$user_id' AND vehicle_id='$vehicle_id'";
    $result_check = mysqli_query($con, $sql_check);

    // If the vehicle is not in the wishlist, add it
    if (isset($_SESSION['user_id'])) {
        if (mysqli_num_rows($result_check) == 0) {
            $sql_wishlist = "INSERT INTO wishlist (`user_id`,`vehicle_id`) VALUES('$user_id','$vehicle_id')";
            $result_wishlist = mysqli_query($con, $sql_wishlist);
            if ($result_wishlist) {
                echo '<script>alert("Added to your wishlist");</script>';
            } else {
                echo '<script>alert("Error adding to wishlist");</script>';
            }
        } else {
            echo '<script>alert("Already in your wishlist");</script>';
        }
    } else {
        echo '<script>alert("First create your account");</script>';
    }
}
?>

<script src="jquery/jquery-3.6.3.min.js"></script>
<script src="custom/every-pg-custom.js"></script>

<script>

    // Set the minimum date to today for both pickup and return date inputs
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('pickup_date').setAttribute('min', today);
    document.getElementById('return_date').setAttribute('min', today);
    event.preventDefault()
    // $(document).ready(function () {
    //     $(".filter-button").click(function () {
    //         var value = $(this).attr('data-filter')
    //         $('.filter-button').removeClass('active-gallery')
    //         $(this).closest('.filter-button').addClass('active-gallery')
    //         if (value == "all") {
    //             $('.filter').show('1000');
    //         } else {
    //             $(".filter").not('.' + value).hide('3000');
    //             $(".filter").filter('.' + value).show('3000');
    //         }
    //     })
    // })

    // trouble making 
    $(document).ready(function () {
        $(".change-image").click(function () {
            // $(this).removeClass('d-none')
            // $('.change').addClass('d-block')
            // $(this).addClass('d-block')
        })
    })

</script>

</html>