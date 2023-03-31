<?php

include '../connect.php';
$title = "Update Vehicle";
include 'header.php';
$updateId = $_GET['updateId'];
// Vehicle Table 
// $sql = "SELECT vehicle.*,vehicle_details.* FROM vehicle,vehicle_details WHERE vehicle.id=$updateId=vehicle_details.vehicle_id=$updateId";
// $result = mysqli_query($con, $sql);
// $data = mysqli_fetch_assoc($result);

$sql = "SELECT * FROM vehicle WHERE id = $updateId";
$result = mysqli_query($con, $sql);
$data = mysqli_fetch_assoc($result);

$sql = "SELECT * FROM vehicle_details WHERE vehicle_id = $updateId";
$result = mysqli_query($con, $sql);
$data_details = mysqli_fetch_assoc($result);

/* +++++++++++++++++++++++++++++
Vehicle Overview START
+++++++++++++++++++++++++++++++*/
if (isset($_POST['update'])) {
    
    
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
    
    
    $image = $_FILES['vehicle_image']['name'][0];
    // print_r($_FILES['vehicle_image']['name'][0] != '');
    
    if ($image == "") {
        $sql = "UPDATE `vehicle` SET `company`='$company_name',`name`='$vehicle_name',`model`='$model_name',`wheeler`='$wheeler',`ac_type`='$ac_type',`seater`='$seater',`gear_type`='$gear_type',`luggage_capacity`='$luggage_capacity',`avail_from`='$avail_from',`avail_to`='$avail_to',`with_ac`='$with_ac',`without_ac`='$without_ac' WHERE `id`=$updateId";
    }else {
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
        
        /*++++++++++++++++++++++++++++++++++ 
        Multiple Image END
        ++++++++++++++++++++++++++++++++++++*/
        $sql = "UPDATE `vehicle` SET `company`='$company_name',`name`='$vehicle_name',`model`='$model_name',`wheeler`='$wheeler',`ac_type`='$ac_type',`seater`='$seater',`gear_type`='$gear_type',`luggage_capacity`='$luggage_capacity',`avail_from`='$avail_from',`avail_to`='$avail_to',`with_ac`='$with_ac',`without_ac`='$without_ac',`image`='$image_names' WHERE `id`=$updateId";
    }
    
    
    // Insert vehicle information and image names into vehicle table
    // $result = mysqli_query($con, $sql);
    // die();
    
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


$sql = "UPDATE `vehicle_details` SET `description`='$description',`mileage`='$mileage',`fuel`='$fuel',`internal_feature`='$internal_feature',`external_feature`='$external_feature',`rating`='$rating' WHERE `id`=$updateId";
// $result = mysqli_query($con, $sql);

/* +++++++++++++++++++++++++++++
Vehicle Details END
+++++++++++++++++++++++++++++++*/
// header('location:vehicle.php');
}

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
                <label for="" class="form-label">Image</label>
                <input type="file" class="form-control" name="vehicle_image[]" id="" autocomplete="off"
                    value="<?php echo $data['image']; ?>" multiple />
            </div>

            <div class="mb-3 col-6">
                <div class="row">
                    <div class="col-6">
                        <label for="" class="form-label">With AC</label>
                        <input type="text" class="form-control" name="with_ac" id="" placeholder="With AC Rent"
                            value="<?php echo $data['with_ac']; ?>" autocomplete="off">
                    </div>
                    <div class="col-6">
                        <label for="" class="form-label">Without AC</label>
                        <input type="text" class="form-control" name="without_ac" id="" placeholder="Without AC Rent"
                            value="<?php echo $data['without_ac']; ?>" autocomplete="off">
                    </div>
                </div>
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

<?php
include 'footer.php'
    ?>