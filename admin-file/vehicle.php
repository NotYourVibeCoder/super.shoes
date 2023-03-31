<?php
include '../connect.php';

$title = "Vehicle";
include 'header.php';

$sql = "SELECT * FROM vehicle";
$result = mysqli_query($con, $sql);
$sr = 0;
$sql_2 = "SELECT * FROM vehicle_details";
$result_2 = mysqli_query($con, $sql_2);

?>
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Vehicle Page</h1>

    <div class="d-flex justify-content-end">
        <!-- Button - Insert a New Vehicle-->
        <div class="">
            <a href="insert-vehicle.php" class="btn btn-primary ">
                <span class="text-gray-300 fw-bolder"><i class="fas fa-car"></i> Insert</span>
            </a>
        </div>
    </div>
</div>
<!-- End Page Content -->

<!-- Begin Data Content -->
<div class="container-fluid mt-2">
    <!-- Data of Vehicle -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data of Vehicle</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>SR NO</th>
                            <th>Image</th>
                            <th>Company</th>
                            <th>Name</th>
                            <th>Model</th>
                            <th>Wheeler</th>
                            <th>AC Type</th>
                            <th>Seats</th>
                            <th>Gear Type</th>
                            <th>Luggage Capacity</th>
                            <th>Avail From</th>
                            <th>Avail Till</th>
                            <th>With AC (&#x20B9;)</th>
                            <th>Without AC (&#x20B9;)</th>
                            <th>Operations</th>
                        </tr>
                    </thead>
                    <!-- <tfoot>
                        <tr>
                            <th>SR NO</th>
                            <th>Image</th>
                            <th>Company</th>
                            <th>Name</th>
                            <th>Model</th>
                            <th>Wheeler</th>
                            <th>AC Type</th>
                            <th>Seats</th>
                            <th>Gear Type</th>
                            <th>Luggage Capacity</th>
                            <th>Avail From</th>
                            <th>Avail Till</th>
                            <th>With AC (&#x20B9;)</th>
                            <th>Without AC (&#x20B9;)</th>
                            <th>Operations</th>
                        </tr>
                    </tfoot> -->
                    <tbody>
                        <?php
                        while ($data = mysqli_fetch_assoc($result)) {
                            $sr++;
                            ?>
                            <tr>
                                <td>
                                    <?php echo $sr; ?>
                                </td>
                                <td>
                                    <?php
                                    $image = explode(',', $data['image']);
                                    echo '<img src="../upload-file/' . $image[0] . '"width="100"/>' ?>
                                </td>
                                <td>
                                    <?php echo $data['company']; ?>
                                </td>
                                <td>
                                    <?php echo $data['name']; ?>
                                </td>
                                <td>
                                    <?php echo $data['model']; ?>
                                </td>
                                <td>
                                    <?php echo $data['wheeler']; ?>
                                </td>
                                <td>
                                    <?php echo $data['ac_type']; ?>
                                </td>
                                <td>
                                    <?php echo $data['seater']; ?>
                                </td>
                                <td>
                                    <?php echo $data['gear_type']; ?>
                                </td>
                                <td>
                                    <?php echo $data['luggage_capacity']; ?>
                                </td>
                                <td>
                                    <?php echo $data['avail_from']; ?>
                                </td>
                                <td>
                                    <?php echo $data['avail_to']; ?>
                                </td>
                                <td>
                                    <?php echo $data['with_ac']; ?>
                                </td>
                                <td>
                                    <?php echo $data['without_ac']; ?>
                                </td>
                                <td>
                                    <div class="row justify-content-center align-items-center">
                                        <div class="py-2">
                                            <a class="btn btn-primary w-100"
                                                href="update-vehicle.php?updateId=<?php echo $data['id'] ?>"
                                                role="button">Update</a>
                                        </div>
                                        <div class="py-1">
                                            <a class="btn btn-danger w-100"
                                                href="delete-vehicle.php?deleteId=<?php echo $data['id'] ?>"
                                                role="button">Delete</a>
                                        </div>

                                    </div>
                                </td>

                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ++++++++++++++++++++
    Detail Vehicle data START
    +++++++++++++++++++++++++ -->

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Detail Data of Vehicle</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>SR NO</th>
                            <th>Description</th>
                            <th>Mileage (km/Litre)</th>
                            <th>Fuel Type</th>
                            <th>Internal Feature</th>
                            <th>External Feature</th>
                            <th>Rating</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>SR NO</th>
                            <th>Description</th>
                            <th>Mileage (km/Litre)</th>
                            <th>Fuel Type</th>
                            <th>Internal Feature</th>
                            <th>External Feature</th>
                            <th>Rating</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        <?php
                        while ($data = mysqli_fetch_assoc($result_2)) {
                            $sr = 0;
                            $sr++;
                            ?>
                            <tr>
                                <td>
                                    <?php echo $sr; ?>
                                </td>
                                <td>
                                    <?php echo $data['description']; ?>
                                </td>
                                <td>
                                    <?php echo $data['mileage']; ?>
                                </td>
                                <td>
                                    <?php echo $data['fuel']; ?>
                                </td>
                                <td>
                                    <?php echo $data['internal_feature']; ?>
                                </td>
                                <td>
                                    <?php echo $data['external_feature']; ?>
                                </td>
                                <td>
                                    <?php echo $data['rating']; ?>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- ++++++++++++++++++++
    Detail Vehicle data END
    +++++++++++++++++++++++++ -->



</div>
<!-- End Data Content -->

<?php
include 'footer.php';
?>