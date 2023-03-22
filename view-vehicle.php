<?php
include 'connect.php';
$vehicle_id = $_GET['vehicle_id'];
$sql = "select * from vehicle where id=$vehicle_id";
$result = mysqli_query($con, $sql);
$data_vehicle = mysqli_fetch_assoc($result);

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
$with_ac = $data_vehicle['with_ac'];
$without_ac = $data_vehicle['without_ac'];

$rent = ($ac_type === "AC" || $ac_type === "ac" || $ac_type === "Ac" || $ac_type === "aC") ? $rent = $with_ac : $rent = $without_ac;

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>viewing car</title>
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
    <!-- modal and navbar START -->
    <?php
    include 'header.php';
    ?>
    <!-- modal and navbar END -->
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
                        <img src="upload-file/<?php echo $image[0]; ?>" style="width: 32.5%; height: auto; padding: auto;"
                            data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active"
                            aria-current="true" aria-label="Slide 1" alt="other_photos">
                        <img src="upload-file/<?php echo $image[1]; ?>" style="width: 32.5%; height: auto; padding: auto;"
                            data-bs-target="#carouselExampleDark" data-bs-slide-to="1" aria-label="Slide 2"
                            alt="other_photos">
                        <img src="upload-file/<?php echo $image[2]; ?>" style="width: 32.5%; height: auto; padding: auto;"
                            data-bs-target="#carouselExampleDark" data-bs-slide-to="2" aria-label="Slide 3"
                            alt="other_photos">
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
                    <p><i class="fa-solid fa-star theme-color"></i><i class="fa-solid fa-star theme-color"></i><i
                            class="fa-solid fa-star theme-color"></i><i
                            class="fa-solid fa-star-half-stroke theme-color"></i><i
                            class="fa-sharp fa-regular fa-star theme-color"></i></p>
                    <p class="fw-bolder text-secondary">Rent/Day:
                        <?php echo $rent; ?>
                    </p>
                </div>
                <p class="text-secondary">Lorem ipsum dolor sit amet consectetur adipisicing elit. At numquam animi
                    dolore ipsa, illo quisquam deleniti quidem nam ex tempora repellendus. Delectus doloribus nostrum
                    libero voluptates, dolores distinctio excepturi quis.</p>

                <div class="d-flex gap-2">
                    <button class=" btn btn-outline-theme"><i class="fa-regular fa-heart"></i> Wish List</button>
                    <button class=" btn btn-theme" data-bs-toggle="collapse" data-bs-target="#collapseExample"
                        aria-expanded="false" aria-controls="collapseExample"><i class="fa-solid fa-car"></i> Book
                        Now</button>
                </div>
                <!--If Book Now Click START-->
                <div class="collapse my-5" id="collapseExample">
                    <form action="">
                        <label for="city"><strong>Location</strong></label>
                        <select class="form-select col-12 mb-3" name="city" id="city" aria-label="Select city">
                            <option disabled selected>Select city</option>
                            <option value="Surat">Surat</option>
                            <option value="Umargam">Umargam</option>
                            <option value="Daman">Daman</option>
                        </select>

                        <label for="pickup_date"><strong>Pick Up Date</strong></label>
                        <input type="date" name="pickup_date" id="pickup_date" class="col-6 form-control mb-3" />
                        <label for="return_date"><strong>Return Date</strong></label>
                        <input type="date" name="return_date" id="return_date" class="col-6 form-control mb-3" />

                        <button type="button" class="col-12 btn  btn-theme mt-2">
                            <i class="fa-solid fa-magnifying-glass"></i>&nbsp;Check Availability
                        </button>
                    </form>
                </div>
                <!--If Book Now Click END-->
                <!-- Vehicle Overview START-->
                <div class="row mb-5">
                    <h3 class="mt-5 fw-bold">Vehicle Overview:</h3>
                    <div class="row justify-content-between">
                        <div class="col-6">
                            <p class="fw-bolder text-secondary bg-white w-100 p-3 text-center">Class: Compact</p>
                        </div>
                        <div class="col-6">
                            <p class="fw-bolder text-secondary bg-white w-100 p-3 text-center">Price from: 8.26 USD /
                                day</p>
                        </div>
                        <div class="col-6">
                            <p class="fw-bolder text-secondary bg-white w-100 p-3 text-center">Gear box: Manual</p>
                        </div>
                        <div class="col-6">
                            <p class="fw-bolder text-secondary bg-white w-100 p-3 text-center">Mileage: 60km/ hour</p>
                        </div>
                        <div class="col-6">
                            <p class="fw-bolder text-secondary bg-white w-100 p-3 text-center">Max passengers: 1</p>
                        </div>
                        <div class="col-6">
                            <p class="fw-bolder text-secondary bg-white w-100 p-3 text-center">Fuel:
                                Octen/Petrol</p>
                        </div>
                        <div class="col-6">
                            <p class="fw-bolder text-secondary bg-white w-100 p-3 text-center">Max luggage: 1</p>
                        </div>
                        <div class="col-6">
                            <p class="fw-bolder text-secondary bg-white w-100 p-3 text-center">Fuel usage: 5-6/100km</p>
                        </div>
                        <div class="col-6">
                            <p class="fw-bolder text-secondary bg-white w-100 p-3 text-center">Engine capacity: 1400 ccm
                            </p>
                        </div>
                    </div>
                </div>
                <!-- Vehicle Overview END-->

                <!-- Vehicle features START -->
                <div class="row mb-5">
                    <div class="col-6">
                        <h3 class="fw-bolder">Internal features:</h3>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> A/C full-time</p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> Audio Music</p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> Video Music</p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> Special Set</p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> Fire exit</p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> Sound Proof</p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> Satellite Tracker
                        </p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> Car Heater</p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> Mineral Water</p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> Cold Drinks</p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> External features:
                        </p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> 4 Doors</p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> 2 Outlooking Glass
                        </p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> Awesome Balance
                            System</p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> Powerful Head Light
                        </p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> Backup Fuel</p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> Emergency Break</p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> Emergency Safety
                            Tools</p>
                    </div>
                    <div class="col-6">
                        <h3 class="fw-bolder">External features:</h3>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> 4 Doors</p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> 2 Outlooking Glass
                        </p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> Awesome Balance
                            System</p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> Powerful Head Light
                        </p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> Backup Fuel</p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> Emergency Break</p>
                        <p class="text-secondary fw-bolder"><span class="fw-bolder fs-3">-- </span> Emergency Safety
                            Tools</p>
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
<script src="jquery/jquery-3.6.3.min.js"></script>
<script src="custom/every-pg-custom.js"></script>

<script>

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