<?php
ob_start(); // Start output buffering
include '../connect.php';

session_start();


$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
    header('location:login.php');
    ob_end_flush(); // Send the buffered output to the client
} 

if (isset($_POST['logout'])) {
    session_destroy();
    header('location:login.php');
    ob_end_flush(); // Send the buffered output to the client
}

$title = "Update Vehicle - Admin Panel";
include 'header.php';

$updateId = $_GET['updateId'];


$sql = "SELECT * FROM vehicle WHERE id = $updateId";
$result = mysqli_query($con, $sql);
$data = mysqli_fetch_assoc($result);

$sql = "SELECT * FROM vehicle_details WHERE vehicle_id = $updateId";
$result = mysqli_query($con, $sql);
$data_details = mysqli_fetch_assoc($result);

?>

<!-- Begin Page Content -->
<div class="container-fluid">
    
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Update Page</h1>
    <!-- <div class="container-fluid"> -->
    <form method="post" enctype="multipart/form-data">
        <div class="row mb-4">
            <!--+++++++++++++++++++++++++++++
            Vehicle Overview START
            +++++++++++++++++++++++++++++++ -->
            <div class="mb-3 col-6">
                <label for="" class="form-label">Company Name</label>
                <input type="text" class="form-control" name="company_name" id="" placeholder="Company Name"
                    value="<?php echo $data['company']; ?>">
            </div>
            <div class="mb-3 col-6">
                <label for="" class="form-label">Vehicle Name</label>
                <input type="text" class="form-control" name="vehicle_name" id="" value="<?php echo $data['name']; ?>"
                    placeholder="Vehicle Name" autocomplete="off">
            </div>


            <div class="mb-3 col-6">
                <label for="" class="form-label">Model Name</label>
                <input type="text" class="form-control" name="model_name" id="" value="<?php echo $data['model']; ?>"
                    placeholder="Model Name" autocomplete="off">
            </div>
            <div class="mb-3 col-6">
                <label for="" class="form-label">AC Type</label>
                <select class="form-select" name="ac_type" id="" value="<?php echo $data['ac_type']; ?>">
                    <option selected disabled>AC/ NON-AC</option>
                    <option <?php
                    if ($data['ac_type'] == 'AC') {
                        echo "selected";
                    }
                    ?> value="AC">AC</option>
                    <option <?php
                    if ($data['ac_type'] == 'NON-AC') {
                        echo "selected";
                    }
                    ?> value="NON-AC">NON-AC</option>
                </select>
            </div>

            <div class="mb-3 col-6">
                <label for="" class="form-label">Wheeler</label>
                <select class="form-select" name="wheeler" id="" value="<?php echo $data['wheeler']; ?>">
                    <option selected disabled>How many wheeler Vehicles?</option>
                    <option  <?php
                    if ($data['wheeler'] == 'Four Wheeler') {
                        echo "selected";
                    }
                    ?>  value="Four Wheeler">Four Wheeler</option>
                    <option <?php
                    if ($data['wheeler'] == 'Two Wheeler') {
                        echo "selected";
                    }
                    ?> value="Two Wheeler">Two Wheeler</option>
                    <option <?php
                    if ($data['wheeler'] == 'Luxury') {
                        echo "selected";
                    }
                    ?> value="Luxury">Luxury</option>
                </select>
            </div>

            <div class="mb-3 col-6">
                <label for="" class="form-label">Seats</label>
                <input type="text" class="form-control" name="seater" id="" placeholder="How Many Seaters"
                    value="<?php echo $data['seater']; ?>" autocomplete="off">
            </div>
            <div class="mb-3 col-6">
                <label for="" class="form-label">Gear</label>
                <select class="form-select" name="gear_type" id="" value="<?php echo $data['gear_type']; ?>">
                    <option selected disabled>Gear Type</option>
                    <option <?php
                    if ($data['gear_type'] == 'Auto') {
                        echo "selected";
                    }
                    ?> value="Auto">Auto</option>

                    <option <?php
                    if ($data['gear_type'] == 'Manual') {
                        echo "selected";
                    }
                    ?> value="Manual">Manual</option>
                </select>
            </div>


            <div class="mb-3 col-6">
                <label for="" class="form-label">Luggage capactiy</label>
                <input type="text" class="form-control" name="luggage_capacity"
                    value="<?php echo $data['luggage_capacity']; ?>" id="" placeholder="How much can carry"
                    autocomplete="off">
            </div>


            <div class="mb-3 col-6">
                <label for="vehicle_image" class="form-label">Image</label>
                <input type="file" class="form-control" name="vehicle_image[]" id="vehicle_image" autocomplete="off" value="<?php echo $data['image']; ?>"
                    multiple onchange="checkFileCount(this)" />
                <small id="fileHelp" class="form-text text-muted">You can select only 3 images.</small>
            </div>


            <div class="mb-3 col-6">
                <label for="" class="form-label">Rent (Per day in INR)</label>
                    <input type="text" class="form-control" name="rent" id="" placeholder="Ex. 2000"
                        value="<?php echo $data['rent']; ?>" autocomplete="off">
            </div>


            <div class="mb-3 col-6">
                <label for="" class="form-label">Avail From</label>
                <select class="form-select" name="avail_from" id="" value="<?php echo $data['avail_from']; ?>">
                    <option selected disabled>Available From</option>
                    <option <?php
                    if ($data['avail_from'] == 'Bhilad') {
                        echo "selected";
                    }
                    ?>  value="Bhilad">Bhilad</option>
                    <option <?php
                    if ($data['avail_from'] == 'Umargam') {
                        echo "selected";
                    }
                    ?> 
                    value="Umargam">Umargam</option>
                    <option <?php
                    if ($data['avail_from'] == 'Vapi') {
                        echo "selected";
                    }
                    ?> 
                     value="Vapi">Vapi</option>
                </select>
            </div>
            <div class="mb-3 col-6">
                <label for="" class="form-label">Avail To</label>
                <select class="form-select" name="avail_to" id="" value="<?php echo $data['avail_to']; ?>">
                    <option selected disabled>Available Till</option>
                    <option <?php
                    if ($data['avail_to'] == 'Daman') {
                        echo "selected";
                    }
                    ?>  value="Daman">Daman</option>
                    <option <?php
                    if ($data['avail_to'] == 'Surat') {
                        echo "selected";
                    }
                    ?>  value="Surat">Surat</option>
                    <option <?php
                    if ($data['avail_to'] == 'Ahmedabad') {
                        echo "selected";
                    }
                    ?>  value="Ahmedabad">Ahmedabad</option>
                </select>
            </div>

            <!--+++++++++++++++++++++++++++++
            Vehicle Overview END
            +++++++++++++++++++++++++++++++ -->
            
            
            <!-- +++++++++++++++++++++++++++++
            Vehicle Details START
            +++++++++++++++++++++++++++++++ -->

            <div class="mb-3">
                <label for="" class="form-label">Description</label>
                <textarea class="form-control" name="description" id="" rows="3"><?php echo $data_details['description']; ?></textarea>
            </div>

            <div class="col-6 mb-3">
                <label for="" class="form-label">Mileage</label>
                <input type="text" class="form-control" name="mileage" value="<?php echo $data_details['mileage']; ?>" id="" placeholder="">
            </div>

            <div class="col-6 mb-3">
                <label for="" class="form-label">Fuel</label>
                <select class="form-select" name="fuel" id="">
                    <option disabled selected>Select one</option>
                    <option
                    <?php
                    if ($data_details['fuel'] == 'Petrol') {
                        echo "selected";
                    }?>
                    value="Petrol">Petrol</option>
                    <option 
                    <?php
                    if ($data_details['fuel'] == 'Diesel') {
                        echo "selected";
                    }?>
                    value="Diesel">Diesel</option>
                    <option <?php
                    if ($data_details['fuel'] == 'CNG') {
                        echo "selected";
                    }?> value="CNG">CNG</option>
                    <option <?php
                    if ($data_details['fuel'] == 'EV') {
                        echo "selected";
                    }?> value="EV">EV</option>
                </select>
            </div>


            <div class="col-6 mb-3">
                <label for="" class="form-label">
                    Internal features
                </label>
                <select name="internal_feature[]" multiple class="form-select w-100">
                    <option
                    <?php
                    $internal_feature = explode(',',$data_details['internal_feature']);
                    if (in_array('A/C fulltime',$internal_feature)){
                        echo "selected";
                    }?>
                    value="A/C fulltime">A/C fulltime</option>
                    <option
                    <?php
                    if (in_array('Audio Music',$internal_feature)){
                        echo "selected";
                    }?>
                     value="Audio Music">Audio Music</option>
                    <option
                    <?php
                    if (in_array('Video Music',$internal_feature)){
                        echo "selected";
                    }?>
                    value="Video Music">Video Music</option>
                    <option
                    <?php
                    if (in_array('Special Set',$internal_feature)){
                        echo "selected";
                    }?>
                    value="Special Set">Special Set</option>
                    <option
                    <?php
                    if (in_array('Fire exit',$internal_feature)){
                        echo "selected";
                    }?>
                    value="Fire exit">Fire exit</option>
                    <option
                    <?php
                    if (in_array('Sound Proof',$internal_feature)){
                        echo "selected";
                    }?>
                    value="Sound Proof">Sound Proof</option>
                    <option
                    <?php
                    if (in_array('Statellite Tracker',$internal_feature)){
                        echo "selected";
                    }?>
                    value="Statellite Tracker">Statellite Tracker</option>
                    <option
                    <?php
                    if (in_array('Car Heater',$internal_feature)){
                        echo "selected";
                    }?>
                    value="Car Heater">Car Heater</option>
                    <option
                    <?php
                    if (in_array('Mineral Water',$internal_feature)){
                        echo "selected";
                    }?>
                    value="Mineral Water">Mineral Water</option>
                    <option
                    <?php
                    if (in_array('Cold Drinks',$internal_feature)){
                        echo "selected";
                    }?>
                    value="Cold Drinks">Cold Drinks</option>
                </select>
            </div>

            <div class="col-6 mb-3">
                <label for="" class="form-label">
                    External features
                </label>
                <select name="external_feature[]" multiple class="select2 h-100 w-100">
                    <option
                    <?php
                    $external_feature = explode(',',$data_details['external_feature']);
                    if (in_array('4 Doors',$external_feature)){
                        echo "selected";
                    }?>
                    value="4 Doors">4 Doors</option>
                    <option
                    <?php
                    if (in_array('2 Outlooking Glass',$external_feature)){
                        echo "selected";
                    }?>
                    value="2 Outlooking Glass">2 Outlooking Glass</option>
                    <option
                    <?php
                    if (in_array('Awesome Balance System',$external_feature)){
                        echo "selected";
                    }?>
                    value="Awesome Balance System">Awesome Balance System</option>
                    <option
                    <?php
                    if (in_array('Powerful Head Light',$external_feature)){
                        echo "selected";
                    }?>
                    value="Powerful Head Light">Powerful Head Light</option>
                    <option
                    <?php
                    if (in_array('Backup Fuel',$external_feature)){
                        echo "selected";
                    }?>
                    value="Backup Fuel">Backup Fuel</option>
                    <option
                    <?php
                    if (in_array('Emergency Break',$external_feature)){
                        echo "selected";
                    }?>
                    value="Emergency Break">Emergency Break</option>
                    <option
                    <?php
                    if (in_array('Emergency Safety Tools',$external_feature)){
                        echo "selected";
                    }?>
                    value="Emergency Safety Tools">Emergency Safety Tools</option>
                </select>
            </div>

            <div class="mb-3">
                <div class="row">
                    <label class=" col-12" for="">Rating</label>
                    <div class="d-flex gap-4">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" value="1" name="rating" id="1" 
                            <?php 
                                if ($data_details['rating']=='1'){
                                echo "checked";
                                }
                            ?>
                            >
                            <label class="form-check-label" for="1">
                                1
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" value="2" name="rating" id="2" 
                            <?php 
                                if ($data_details['rating']=='2'){
                                echo "checked";
                                }
                            ?>
                            >
                            <label class="form-check-label" for="2">
                                2
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" value="3" name="rating" id="3" 
                            <?php 
                                if ($data_details['rating']=='3'){
                                echo "checked";
                                }
                            ?>
                            >
                            <label class="form-check-label" for="3">
                                3
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" value="4" name="rating" id="4" 
                            <?php 
                                if ($data_details['rating']=='4'){
                                echo "checked";
                                }
                            ?>
                            >
                            <label class="form-check-label" for="4">
                                4
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" value="5" name="rating" id="5" 
                            <?php 
                                if ($data_details['rating']=='5'){
                                echo "checked";
                                }
                            ?>
                            >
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
            


            <div class="mb-3">
                <button type="submit" name="update" class="btn btn-primary w-100">Update</button>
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

if (isset($_POST['update'])) {
    $company_name = $_POST['company_name'];
    $vehicle_name = $_POST['vehicle_name'];
    $model_name = $_POST['model_name'];
    $wheeler = $_POST['wheeler'];
    $ac_type = $_POST['ac_type'];
    $seater = $_POST['seater'];
    $gear_type = $_POST['gear_type'];
    $luggage_capacity = $_POST['luggage_capacity'];
    $avail_from = $_POST['avail_from'];
    $avail_to = $_POST['avail_to'];
    $rent = $_POST['rent'];
    $description = $_POST['description'];
    $mileage = $_POST['mileage'];
    $fuel = $_POST['fuel'];
    $internal_feature = implode(',', $_POST['internal_feature']);
    $external_feature = implode(',', $_POST['external_feature']);
    $rating = $_POST['rating'];

    // Initialize a variable to determine if new images were uploaded
    $new_images_uploaded = false;

    // Handle the image upload
    $image_names = [];
    foreach ($_FILES['vehicle_image']['name'] as $key => $value) {
        if ($_FILES['vehicle_image']['error'][$key] == 0) {
            $new_images_uploaded = true; // New images have been uploaded
            // Skip file if it's not an image
            if (!in_array($_FILES['vehicle_image']['type'][$key], ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])) {
                continue;
            }
            move_uploaded_file($_FILES['vehicle_image']['tmp_name'][$key], "../upload-file/" . $value);
            $image_names[] = $value;
        }
    }

    // If new images were uploaded, prepare the image list for the database
    if ($new_images_uploaded) {
        $image_list = implode(',', $image_names);
    } else {
        // If no new images were uploaded, retain the existing image list
        $sql_existing_images = "SELECT `image` FROM `vehicle` WHERE `id` = $updateId";
        $result_existing_images = mysqli_query($con, $sql_existing_images);
        if ($result_existing_images) {
            $existing_images_row = mysqli_fetch_assoc($result_existing_images);
            $image_list = $existing_images_row['image'];
        } else {
            die('SQL Error: ' . mysqli_error($con));
        }
    }

    // Update vehicle information
    $sql_vehicle = "UPDATE `vehicle` SET 
                    `company`='$company_name',
                    `name`='$vehicle_name',
                    `model`='$model_name',
                    `wheeler`='$wheeler',
                    `ac_type`='$ac_type',
                    `seater`='$seater',
                    `gear_type`='$gear_type',
                    `luggage_capacity`='$luggage_capacity',
                    `avail_from`='$avail_from',
                    `avail_to`='$avail_to',
                    `rent`='$rent',
                    `image`='$image_list' 
                    WHERE `id`=$updateId";

    // Update vehicle details
    $sql_details = "UPDATE `vehicle_details` SET 
                    `description`='$description',
                    `mileage`='$mileage',
                    `fuel`='$fuel',
                    `internal_feature`='$internal_feature',
                    `external_feature`='$external_feature',
                    `rating`='$rating' 
                    WHERE `vehicle_id`=$updateId";

    // Execute the queries
    $result_vehicle = mysqli_query($con, $sql_vehicle);
    $result_details = mysqli_query($con, $sql_details);

    // Check for errors
    if (!$result_vehicle || !$result_details) {
        die('SQL Error: ' . mysqli_error($con));
    }

    // Redirect after update
    header('location:vehicle.php');
    ob_end_flush(); // Send the buffered output to the client
}
?>