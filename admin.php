<?php
include 'connect.php';
if (isset($_POST['submit'])) {

    $company_name = $_POST['company_name'];
    $vehicle_name = $_POST['vehicle_name'];
    $model_name = $_POST['model_name'];
    $wheeler = $_POST['wheeler'];
    // print_r($class);
    $ac_type = $_POST['ac_type'];
    $seater = $_POST['seater'];
    $gear_type = $_POST['gear_type'];
    $luggage_capacity = $_POST['luggage_capacity'];

    $vehicle_image = $_FILES['vehicle_image']['tmp_name'];
    $image_name = $_FILES['vehicle_image']['name'];
    move_uploaded_file($vehicle_image, "upload-file/" . $image_name);

    $avail_from = $_POST['avail_from'];
    $avail_to = $_POST['avail_to'];
    $with_ac = $_POST['with_ac'];
    $without_ac = $_POST['without_ac'];
    $sql = "insert into `vehicle`(company,name,model,wheeler,ac_type,seater,gear_type,luggage_capacity,avail_from,avail_to,with_ac,without_ac,image) 
    values('$company_name','$vehicle_name','$model_name','$wheeler','$ac_type','$seater','$gear_type','$luggage_capacity','$avail_from','$avail_to','$with_ac','$without_ac','$image_name')";
    $result = mysqli_query($con, $sql);
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin</title>
    <link rel="shortcut icon" href="images/ghumi.png" type="image/x-icon">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="swiper/swiper-bundle.min.css">
    <!-- custom css -->
    <link rel="stylesheet" href="custom/every-pg-custom.css">
    <!-- fontawesome -->
    <script src="https://kit.fontawesome.com/33b91abd2b.js" crossorigin="anonymous"></script>
</head>

<body>
    <div class="theme-bg">
        <h3 class="fw-bolder text-center text-white py-3">Insert data for vehicle card</h3>
    </div>
    <div class="container p-3">
        <form method="post" enctype="multipart/form-data">
            <div class="row">

                <div class="mb-3 col-6">
                    <label for="" class="form-label">Company Name</label>
                    <input type="text" class="form-control col-6" name="company_name" id="" placeholder="Company Name"
                        autocomplete="off">
                </div>
                <div class="mb-3 col-6">
                    <label for="" class="form-label">Vehicle Name</label>
                    <input type="text" class="form-control col-6" name="vehicle_name" id="" placeholder="Vehicle Name"
                        autocomplete="off">
                </div>


                <div class="mb-3 col-6">
                    <label for="" class="form-label">Model Name</label>
                    <input type="text" class="form-control col-6" name="model_name" id="" placeholder="Model Name"
                        autocomplete="off">
                </div>
                <div class="mb-3 col-6">
                    <label for="" class="form-label">AC Type</label>
                    <input type="text" class="form-control col-6" name="ac_type" id="" placeholder="AC Type"
                        autocomplete="off">
                </div>

                <div class="mb-3 col-12">
                    <label for="" class="form-label">Wheeler</label>
                    <select class="form-select" name="wheeler" id="">
                        <option selected disabled>How many wheeler Vehicles?</option>
                        <option value="Four Wheeler">Four Wheeler</option>
                        <option value="Two Wheeler">Two Wheeler</option>
                        <option value="Luxury">Luxury</option>
                    </select>
                </div>
                
                <div class="mb-3 col-6">
                    <label for="" class="form-label">Seats</label>
                    <input type="text" class="form-control col-6" name="seater" id="" placeholder="How Many Seaters"
                        autocomplete="off">
                </div>
                <div class="mb-3 col-6">
                    <label for="" class="form-label">Gear</label>
                    <select class="form-select" name="gear_type" id="">
                        <option selected disabled>Gear Type</option>
                        <option value="Auto">Auto</option>
                        <option value="Manual">Manual</option>
                    </select>
                </div>


                <div class="mb-3 col-6">
                    <label for="" class="form-label">Luggage capactiy</label>
                    <input type="text" class="form-control col-6" name="luggage_capacity" id=""
                        placeholder="How much can carry" autocomplete="off">
                </div>
                <div class="mb-3 col-6">
                    <label for="" class="form-label">Image</label>
                    <input type="file" class="form-control col-6" name="vehicle_image" id="" autocomplete="off">
                </div>


                <div class="mb-3 col-6">
                    <label for="" class="form-label">Avail From</label>
                    <select class="form-select" name="avail_from" id="">
                        <option selected disabled>Available From</option>
                        <option value="Bhilad">Bhilad</option>
                        <option value="Umargam">Umargam</option>
                        <option value="Vapi">Vapi</option>
                    </select>
                </div>
                <div class="mb-3 col-6">
                    <label for="" class="form-label">Avail To</label>
                    <select class="form-select" name="avail_to" id="">
                        <option selected disabled>Available Till</option>
                        <option value="Daman">Daman</option>
                        <option value="Surat">Surat</option>
                        <option value="Ahmedabad">Ahmedabad</option>
                    </select>
                </div>

                <div class="mb-3 col-6">
                    <label for="" class="form-label">With AC</label>
                    <input type="text" class="form-control col-6" name="with_ac" id="" placeholder="With AC Rent"
                        autocomplete="off">
                </div>
                <div class="mb-3 col-6">
                    <label for="" class="form-label">Without AC</label>
                    <input type="text" class="form-control col-6" name="without_ac" id="" placeholder="Without AC Rent"
                        autocomplete="off">
                </div>

                <button type="submit" name="submit" class="btn btn-theme">Insert</button>

            </div>

        </form>
    </div>

    <!--Back To Top Start-->
    <div id="back-to-top">
        <a class="top" id="top" href="#top">&uarr;</a>
    </div>
    <!--Back To Top End-->
</body>
<!-- Jquery file -->
<script src="jquery/jquery-3.6.3.min.js"></script>
<!-- Swiper JS -->
<script src="swiper/swiper-bundle.min.js"></script>
<!-- custom js -->
<script src="custom/every-pg-custom.js"></script>

<script>
    /*==================================================
          [ Swiper JS slider ]
          ==================================================*/
    var swiper = new Swiper(".slide-content", {
        slidesPerView: 3,
        spaceBetween: 25,
        // slidesPerGroup: 3,
        loop: true,
        // loopFillGroupWithBlank: true,
        centerSlide: 'true',
        gragCursor: 'true',
        fade: 'true',
        autoplay: true,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
            dynamicBullets: true,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        breakpoints: {
            0: {
                slidesPerView: 1,
            },
            520: {
                slidesPerView: 2,
            },
            950: {
                slidesPerView: 3,
            },
        },
    });

</script>

</html>