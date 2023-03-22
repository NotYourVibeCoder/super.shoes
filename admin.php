<?php
include 'connect.php';
/* +++++++++++++++++++++++++++++
Vehicle Overview START
+++++++++++++++++++++++++++++++*/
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
    $avail_from = $_POST['avail_from'];
    $avail_to = $_POST['avail_to'];
    $with_ac = $_POST['with_ac'];
    $without_ac = $_POST['without_ac'];

    /*++++++++++++++++++++++++++++++++++ 
    Multiple Image START
    ++++++++++++++++++++++++++++++++++++*/
    $image_names = '';
    foreach ($_FILES['vehicle_image']['name'] as $key => $value) {
        if ($_FILES['vehicle_image']['type'][$key] === 'image/pdf') {
            break;
        }
        move_uploaded_file($_FILES['vehicle_image']['tmp_name'][$key], "upload-file/" . $value);
        $image_names .= $value . ',';
    }

    // Remove the last comma from the image names list
    $image_names = rtrim($image_names, ',');

    // Insert vehicle information and image names into vehicle table
    $sql = "insert into `vehicle`(company,name,model,wheeler,ac_type,seater,gear_type,luggage_capacity,avail_from,avail_to,with_ac,without_ac,image) 
        values('$company_name','$vehicle_name','$model_name','$wheeler','$ac_type','$seater','$gear_type','$luggage_capacity','$avail_from','$avail_to','$with_ac','$without_ac', '$image_names')";
    $result = mysqli_query($con, $sql);

    /*++++++++++++++++++++++++++++++++++ 
    Multiple Image END
    ++++++++++++++++++++++++++++++++++++*/    
}
/* +++++++++++++++++++++++++++++
Vehicle Overview START
+++++++++++++++++++++++++++++++*/

/* +++++++++++++++++++++++++++++
Vehicle Details START
+++++++++++++++++++++++++++++++*/

if (isset($_POST['submit-vehicle-details'])) {

    $description=$_POST['description'];
    $mileage=$_POST['mileage'];
    $fuel=$_POST['fuel'];
    

    $internal_feature=implode(',',$_POST['internal_feature']);

    $external_feature=implode(',',$_POST['external_feature']);

    
    $rating=$_POST['rating'];
    
    // echo $internal_feature;
    // echo "<br>";
    // echo $external_feature;
    // echo $rating;
    // die();
    
    
    $sql = "insert into `vehicle_details`(description,mileage,fuel,internal_feature,external_feature,rating)
    values('$description','$mileage','$fuel','$internal_feature','$external_feature','$rating')";
    $result = mysqli_query($con, $sql);

}
/* +++++++++++++++++++++++++++++
Vehicle Details END
+++++++++++++++++++++++++++++++*/
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin</title>
    <link rel="shortcut icon" href="images/ghumi.png" type="image/x-icon">
    <!-- Bootstrap v5.3 -->
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- custom css -->
    <link rel="stylesheet" href="custom/every-pg-custom.css">
</head>

<body>


    <div class="container-fluid">
        <p class="d-flex justify-content-end gap-2 mt-1">
            <!-- Vehicle Overview -->
            <a class="btn btn-primary" data-bs-toggle="collapse" href="#vehicleOverview" role="button"
                aria-expanded="false" aria-controls="vehicleOverview">ADD Vehicle</a>

            <!-- Vehicle Details -->
            <a class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#vehicleDetails"
                aria-expanded="false" aria-controls="vehicleDetails">Vehicle Details</a>
        </p>
        <div class="row">
            <!-- ++++++++++++++++++++++++++++++++
                         Vehicle Overview  START
        +++++++++++++++++++++++++++++++++++++++++++++ -->
            <div class="col">
                <div class="collapse multi-collapse" id="vehicleOverview">
                    <div class="border">
                        <div class="theme-bg">
                            <h3 class="fw-bolder text-center text-white py-3">Insert data for vehicle card</h3>
                        </div>
                        <div class="container p-3">
                            <form method="post" enctype="multipart/form-data">
                                <div class="row">

                                    <div class="mb-3 col-6">
                                        <label for="" class="form-label">Company Name</label>
                                        <input type="text" class="form-control col-6" name="company_name" id=""
                                            placeholder="Company Name" autocomplete="off">
                                    </div>
                                    <div class="mb-3 col-6">
                                        <label for="" class="form-label">Vehicle Name</label>
                                        <input type="text" class="form-control col-6" name="vehicle_name" id=""
                                            placeholder="Vehicle Name" autocomplete="off">
                                    </div>


                                    <div class="mb-3 col-6">
                                        <label for="" class="form-label">Model Name</label>
                                        <input type="text" class="form-control col-6" name="model_name" id=""
                                            placeholder="Model Name" autocomplete="off">
                                    </div>
                                    <div class="mb-3 col-6">
                                        <label for="" class="form-label">AC Type</label>
                                        <input type="text" class="form-control col-6" name="ac_type" id=""
                                            placeholder="AC Type" autocomplete="off">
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
                                        <input type="text" class="form-control col-6" name="seater" id=""
                                            placeholder="How Many Seaters" autocomplete="off">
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
                                        <input type="file" class="form-control col-6" name="vehicle_image[]" id=""
                                            autocomplete="off" multiple />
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
                                        <input type="text" class="form-control col-6" name="with_ac" id=""
                                            placeholder="With AC Rent" autocomplete="off">
                                    </div>
                                    <div class="mb-3 col-6">
                                        <label for="" class="form-label">Without AC</label>
                                        <input type="text" class="form-control col-6" name="without_ac" id=""
                                            placeholder="Without AC Rent" autocomplete="off">
                                    </div>

                                    <button type="submit" name="submit" class="btn btn-theme">Insert</button>

                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ++++++++++++++++++++++++++++++++
                        Vehicle Overview END
        +++++++++++++++++++++++++++++++++++++++++++++ -->

            <!-- ++++++++++++++++++++++++++++++++
                        Vehicle Details START
        +++++++++++++++++++++++++++++++++++++++++++++ -->
            <div class="col">
                <div class="collapse multi-collapse" id="vehicleDetails">
                    <div class="border">

                        <div class="theme-bg">
                            <h3 class="fw-bolder text-center text-white py-3">Insert details for vehicle </h3>
                        </div>
                        <form action="" method="post">
                            <div class="container">

                                <div class="row">

                                    <div class="mb-3">
                                        <label for="" class="form-label">Description</label>
                                        <textarea class="form-control" name="description" id="" rows="3"></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="form-label">Mileage</label>
                                        <input type="text" class="form-control" name="mileage" id="" placeholder="">
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="form-label">Fuel</label>
                                        <select class="form-select form-select-lg" name="fuel" id="">
                                            <option disabled selected>Select one</option>
                                            <option value="">Petrol</option>
                                            <option value="">Diesel</option>
                                        </select>
                                    </div>


                                    <div class="mb-3">
                                        <label for="" class="form-label">
                                            Internal features
                                        </label>
                                        <select id="multiselect" name="internal_feature[]" multiple
                                            class="form-select form-select-lg">
                                            <option value="A/C fulltime">A/C fulltime</option>
                                            <option value="Audio Music">Audio Music</option>
                                            <option value="Video Music">Video Music</option>
                                            <option value="Special Set">Special Set</option>
                                            <option value="Fire exit">Fire exit</option>
                                            <option value="Sound Proof">Sound Proof</option>
                                            <option value="Statellite Tracker">Statellite Tracker</option>
                                            <option value="Car Heater">Car Heater</option>
                                            <option value="Mineral Water">Mineral Water</option>
                                            <option value="Cold Drinks">Cold Drinks</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="form-label">
                                            External features
                                        </label>
                                        <select id="multiselect" name="external_feature[]" multiple
                                            class="form-select form-select-lg">
                                            <option value="4 Doors">4 Doors</option>
                                            <option value="2 Outlooking Glass">2 Outlooking Glass</option>
                                            <option value="Awesome Balance System">Awesome Balance System</option>
                                            <option value="Powerful Head Light">Powerful Head Light</option>
                                            <option value="Backup Fuel">Backup Fuel</option>
                                            <option value="Emergency Break">Emergency Break</option>
                                            <option value="Emergency Safety Tools">Emergency Safety Tools</option>
                                        </select>

                                        <div class="row gap-4 mt-3">
                                            <label class="col-12" for="">Rating</label>
                                            <div class="d-flex gap-4">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" value="1" name="rating"
                                                        id="1">
                                                    <label class="form-check-label" for="1">
                                                        1
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" value="2" name="rating"
                                                        id="2">
                                                    <label class="form-check-label" for="2">
                                                        2
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" value="3" name="rating"
                                                        id="3">
                                                    <label class="form-check-label" for="3">
                                                        3
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" value="4" name="rating"
                                                        id="4">
                                                    <label class="form-check-label" for="4">
                                                        4
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" value="5" name="rating"
                                                        id="5">
                                                    <label class="form-check-label" for="5">
                                                        5
                                                    </label>
                                                </div>
                                            </div>
                                        </div>



                                        <button type="submit" name="submit-vehicle-details"
                                            class="btn btn-theme mt-3 w-100">Insert</button>
                                    </div>

                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- ++++++++++++++++++++++++++++++++
                            Vehicle Details END
            +++++++++++++++++++++++++++++++++++++++++++++ -->
        </div>
    </div>


    <!--Back To Top Start-->
    <div id="back-to-top">
        <a class="top" id="top" href="#top">&uarr;</a>
    </div>
    <!--Back To Top End-->
</body>
<!-- Jquery file -->
<script src="jquery/jquery-3.6.3.min.js"></script>
<!-- custom js -->
<script src="custom/every-pg-custom.js"></script>

</html>