<?php
include '../connect.php';
ob_start(); // Start output buffering
session_start();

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

$title = "Insert Vehicle - Admin Panel";
include 'header.php';

/* +++++++++++++++++++++++++++++
Vehicle Overview START
+++++++++++++++++++++++++++++++*/
$sql = "SELECT  count(*) as count FROM vehicle";
$result = mysqli_query($con, $sql);
$data = mysqli_fetch_assoc($result);
$vehicle_id = $data['count'];
$vehicle_id++;

$sql = "SELECT id FROM vehicle WHERE id=$vehicle_id";
$result = mysqli_query($con, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    if ($row['id'] === $vehicle_id) {
        $vehicle_id++;
    } else {
        break;
    }
}

// echo $vehicle_id;
// die();

if (isset ($_POST['submit'])) {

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
    $rent = $_POST['rent'];

    /*++++++++++++++++++++++++++++++++++ 
    Multiple Image START
    ++++++++++++++++++++++++++++++++++++*/
    $image_names = '';
    foreach ($_FILES['vehicle_image']['name'] as $key => $value) {
        if ($_FILES['vehicle_image']['type'][$key] === 'image/pdf') {
            break;
        }
        move_uploaded_file($_FILES['vehicle_image']['tmp_name'][$key], "../upload-file/" . $value);
        $image_names .= $value . ',';
    }

    // Remove the last comma from the image names list
    $image_names = rtrim($image_names, ',');

    // Insert vehicle information and image names into vehicle table
    $sql = "insert into `vehicle`(id,company,name,model,wheeler,ac_type,seater,gear_type,luggage_capacity,avail_from,avail_to,rent,image) 
       values('$vehicle_id','$company_name','$vehicle_name','$model_name','$wheeler','$ac_type','$seater','$gear_type','$luggage_capacity','$avail_from','$avail_to','$rent', '$image_names')";
    $result = mysqli_query($con, $sql);

    /*++++++++++++++++++++++++++++++++++ 
    Multiple Image END
    ++++++++++++++++++++++++++++++++++++*/
    /* +++++++++++++++++++++++++++++
    Vehicle Overview END
    +++++++++++++++++++++++++++++++*/


    /* +++++++++++++++++++++++++++++
    Vehicle Details START
    +++++++++++++++++++++++++++++++*/
    $description = $_POST['description'];
    $mileage = $_POST['mileage'];
    $fuel = $_POST['fuel'];
    $internal_feature = implode(',', $_POST['internal_feature']);
    $external_feature = implode(',', $_POST['external_feature']);
    $rating = $_POST['rating'];


    $sql = "insert into `vehicle_details`(description,mileage,fuel,internal_feature,external_feature,rating,vehicle_id)
    values('$description','$mileage','$fuel','$internal_feature','$external_feature','$rating','$vehicle_id')";
    $result = mysqli_query($con, $sql);

    header('location:vehicle.php');
    ob_end_flush(); // Send the buffered output to the client

    /* +++++++++++++++++++++++++++++
    Vehicle Details END
    +++++++++++++++++++++++++++++++*/
}
?>
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Insert Page</h1>

    <!-- <div class="container-fluid"> -->
    <form method="post" enctype="multipart/form-data">
        <div class="row">
            <!--+++++++++++++++++++++++++++++
            Vehicle Overview START
            +++++++++++++++++++++++++++++++ -->
            <div class="mb-3 col-6">
                <label for="" class="form-label">Company Name</label>
                <input type="text" class="form-control" name="company_name" id="" placeholder="Company Name"
                    autocomplete="off" required>
            </div>
            <div class="mb-3 col-6">
                <label for="" class="form-label">Vehicle Name</label>
                <input type="text" class="form-control" name="vehicle_name" id="" placeholder="Vehicle Name"
                    autocomplete="off" required>
            </div>


            <div class="mb-3 col-6">
                <label for="" class="form-label">Model Name</label>
                <input type="text" class="form-control" name="model_name" id="" placeholder="Model Name"
                    autocomplete="off" required>
            </div>
            <div class="mb-3 col-6">
                <label for="" class="form-label">AC Type</label>
                <select class="form-select" name="ac_type" id="" required>
                    <option selected disabled>Ac Type?</option>
                    <option value="AC">AC</option>
                    <option value="NON-AC">NON-AC</option>
                </select>
            </div>

            <div class="mb-3 col-6">
                <label for="" class="form-label">Wheeler</label>
                <select class="form-select" name="wheeler" id="" required>
                    <option selected disabled>How many wheeler Vehicles?</option>
                    <option value="Four Wheeler">Four Wheeler</option>
                    <option value="Luxury">Luxury</option>
                    <option value="Two Wheeler">Two Wheeler</option>
                </select>
            </div>

            <div class="mb-3 col-6">
                <label for="" class="form-label">Seats</label>
                <input type="text" class="form-control" name="seater" id="" placeholder="How Many Seaters"
                    autocomplete="off" required>
            </div>
            <div class="mb-3 col-6">
                <label for="" class="form-label">Gear</label>
                <select class="form-select" name="gear_type" id="" required>
                    <option selected disabled>Gear Type</option>
                    <option value="Auto">Auto</option>
                    <option value="Manual">Manual</option>
                </select>
            </div>


            <div class="mb-3 col-6">
                <label for="" class="form-label">Luggage capactiy</label>
                <input type="text" class="form-control" name="luggage_capacity" id="" placeholder="How much can carry"
                    autocomplete="off">
            </div>
            <div class="mb-3 col-6">
                <label for="vehicle_image" class="form-label">Image</label>
                <input type="file" class="form-control" name="vehicle_image[]" id="vehicle_image" autocomplete="off"
                    multiple required onchange="checkFileCount(this)" />
                <small id="fileHelp" class="form-text text-muted">You can select only 3 images.</small>
            </div>


            <div class="mb-3 col-6">
                <label for="" class="form-label">Avail From</label>
                <select class="form-select" name="avail_from" id="" required>
                    <option selected disabled>Available From</option>
                    <option value="Bhilad">Bhilad</option>
                    <option value="Umargam">Umargam</option>
                    <option value="Vapi">Vapi</option>
                </select>
            </div>
            <div class="mb-3 col-6">
                <label for="" class="form-label">Avail To</label>
                <select class="form-select" name="avail_to" id="" required>
                    <option selected disabled>Available Till</option>
                    <option value="Daman">Daman</option>
                    <option value="Surat">Surat</option>
                    <option value="Ahmedabad">Ahmedabad</option>
                </select>
            </div>

            <div class="mb-3 col-6">
                <label for="" class="form-label">Rent (Per day in INR)</label>
                <input type="text" class="form-control" name="rent" id="" placeholder="Ex. 2000" autocomplete="off"
                    required>
            </div>
            <!--+++++++++++++++++++++++++++++
            Vehicle Overview END
            +++++++++++++++++++++++++++++++ -->


            <!-- +++++++++++++++++++++++++++++
            Vehicle Details START
            +++++++++++++++++++++++++++++++ -->

            <div class="mb-3">
                <label for="" class="form-label">Description</label>
                <textarea class="form-control" name="description" id="" rows="3"></textarea>
            </div>

            <div class="col-6 mb-3">
                <label for="" class="form-label">Mileage</label>
                <input type="text" class="form-control" name="mileage" id="" placeholder="">
            </div>

            <div class="col-6 mb-3">
                <label for="" class="form-label">Fuel</label>
                <select class="form-select" name="fuel" id="">
                    <option disabled selected>Select one</option>
                    <option value="Petrol">Petrol</option>
                    <option value="Diesel">Diesel</option>
                    <option value="CNG">CNG</option>
                    <option value="EV">EV</option>
                </select>
            </div>


            <div class="col-6 mb-3">
                <label for="" class="form-label">
                    Internal features
                </label>
                <select name="internal_feature[]" multiple class="form-select w-100">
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

            <div class="col-6 mb-3">
                <label for="" class="form-label">
                    External features
                </label>
                <select name="external_feature[]" multiple class="select2 h-100 w-100">
                    <option value="4 Doors">4 Doors</option>
                    <option value="2 Outlooking Glass">2 Outlooking Glass</option>
                    <option value="Awesome Balance System">Awesome Balance System</option>
                    <option value="Powerful Head Light">Powerful Head Light</option>
                    <option value="Backup Fuel">Backup Fuel</option>
                    <option value="Emergency Break">Emergency Break</option>
                    <option value="Emergency Safety Tools">Emergency Safety Tools</option>
                </select>
            </div>

            <div class="mb-3">
                <div class="row">
                    <label class=" col-12" for="">Rating</label>
                    <div class="d-flex gap-4">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" value="1" name="rating" id="1">
                            <label class="form-check-label" for="1">
                                1
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" value="2" name="rating" id="2">
                            <label class="form-check-label" for="2">
                                2
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" value="3" name="rating" id="3">
                            <label class="form-check-label" for="3">
                                3
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" value="4" name="rating" id="4">
                            <label class="form-check-label" for="4">
                                4
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" value="5" name="rating" id="5">
                            <label class="form-check-label" for="5">
                                5
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- +++++++++++++++++++++++++++++
            Vehicle Details END
            +++++++++++++++++++++++++++++++ -->

            <div class="col-12 mb-3">
                <button type="submit" name="submit" class="btn btn-primary w-100">Insert</button>
            </div>


        </div>

    </form>
</div>
<!-- /.container-fluid -->

<script>
    function checkFileCount(input) {
        if (input.files.length > 3) {
            alert('You can only select up to 3 images.');
            input.value = ''; // Clear the selected files
        }
    }
</script>

<?php
include 'footer.php';
?>