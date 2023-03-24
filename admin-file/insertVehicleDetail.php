<?php
include '../connect.php';

$title = "Insert vehicle detail";
include 'header.php';


/* +++++++++++++++++++++++++++++
Vehicle Details START
+++++++++++++++++++++++++++++++*/

if (isset($_POST['submit-vehicle-details'])) {

    $description = $_POST['description'];
    $mileage = $_POST['mileage'];
    $fuel = $_POST['fuel'];
    $internal_feature = implode(',', $_POST['internal_feature']);
    $external_feature = implode(',', $_POST['external_feature']);
    $rating = $_POST['rating'];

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
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Insert Vehicle Detail Page</h1>
    <form action="" method="post">
        <div class="row">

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
                </select>
            </div>


            <div class="col-6 mb-3">
                <label for="" class="form-label">
                    Internal features
                </label>
                <select id="multiselect" name="internal_feature[]" multiple class="form-select w-100">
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
                <select id="multiselect" name="external_feature[]" multiple class="select2 h-100 w-100">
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
            <div class="col-12 mb-3">
                <button type="submit" name="submit-vehicle-details" class="btn btn-primary w-100">Insert</button>
            </div>

        </div>
    </form>

</div>
<!-- /.container-fluid -->

<?php
include 'footer.php';
?>