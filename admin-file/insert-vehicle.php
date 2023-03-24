<?php
include '../connect.php';

$title = "Insert";
include 'header.php';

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
Vehicle Overview END
+++++++++++++++++++++++++++++++*/
?>


<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Insert Page</h1>

    <!-- <div class="container-fluid"> -->
    <form method="post" enctype="multipart/form-data">
        <div class="row">

            <div class="mb-3 col-6">
                <label for="" class="form-label">Company Name</label>
                <input type="text" class="form-control" name="company_name" id="" placeholder="Company Name"
                    autocomplete="off">
            </div>
            <div class="mb-3 col-6">
                <label for="" class="form-label">Vehicle Name</label>
                <input type="text" class="form-control" name="vehicle_name" id="" placeholder="Vehicle Name"
                    autocomplete="off">
            </div>


            <div class="mb-3 col-6">
                <label for="" class="form-label">Model Name</label>
                <input type="text" class="form-control" name="model_name" id="" placeholder="Model Name"
                    autocomplete="off">
            </div>
            <div class="mb-3 col-6">
                <label for="" class="form-label">AC Type</label>
                <select class="form-select" name="ac_type" id="">
                    <option selected disabled>Ac Type?</option>
                    <option value="AC">AC</option>
                    <option value="NON-AC">NON-AC</option>
                </select>
            </div>

            <div class="mb-3 col-6">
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
                <input type="text" class="form-control" name="seater" id="" placeholder="How Many Seaters"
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
                <input type="text" class="form-control" name="luggage_capacity" id="" placeholder="How much can carry"
                    autocomplete="off">
            </div>
            <div class="mb-3 col-6">
                <label for="" class="form-label">Image</label>
                <input type="file" class="form-control" name="vehicle_image[]" id="" autocomplete="off" multiple />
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
                <div class="row">
                    <div class="col-6">
                        <label for="" class="form-label">With AC</label>
                        <input type="text" class="form-control" name="with_ac" id="" placeholder="With AC Rent"
                            autocomplete="off">
                    </div>
                    <div class="col-6">
                        <label for="" class="form-label">Without AC</label>
                        <input type="text" class="form-control" name="without_ac" id="" placeholder="Without AC Rent"
                            autocomplete="off">
                    </div>
                </div>

            </div>
            <div class="col-12 mb-3">
                <button type="submit" name="submit" class="btn btn-primary w-100">Insert</button>
            </div>


        </div>

    </form>
    <!-- </div> -->


</div>
<!-- /.container-fluid -->

<?php
include 'footer.php';
?>