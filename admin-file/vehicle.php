<?php
include '../connect.php';

session_start();

ob_start(); // Start output buffering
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

$title = "Vehicle - Admin Panel";
include 'header.php';

$sql = "SELECT v.*, vd.* FROM vehicle v LEFT JOIN vehicle_details vd ON v.id = vd.vehicle_id";
$result = mysqli_query($con, $sql);
$sr = 0;
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Vehicle Page</h1>

    <div class="d-flex justify-content-end">
        <!-- Button - Insert a New Vehicle-->
        <div class="">
            <a href="insert-vehicle.php" class="btn btn-primary ">
                <span class="text-gray-300 fw-bolder"><i class="fas fa-car"></i> Add a Vehicle</span>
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
                            <th>Rent(INR &#x20B9;)</th>
                            <th>Description</th>
                            <th>Mileage (km/Litre)</th>
                            <th>Fuel Type</th>
                            <th>Internal Feature</th>
                            <th>External Feature</th>
                            <th>Rating</th>
                            <th>Operations</th>
                        </tr>
                    </thead>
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
                                    <?php $image = explode(',', $data['image']);
                                    echo '<img src="../upload-file/' . $image[0] . '" width="100"/>' ?>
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
                                    <?php echo $data['rent']; ?>
                                </td>
                                <td>
                                    <?php
                                    $description = $data['description'];
                                    $truncated_description = strlen($description) > 40 ? substr($description, 0, 40) . "..." : $description;
                                    ?>
                                    <span class="full-description" style="display:none;">
                                        <?php echo $description; ?>
                                    </span>
                                    <span class="truncated-description">
                                        <?php echo $truncated_description; ?>
                                    </span>
                                    <?php if (strlen($description) > 50): ?>
                                        <button class="btn btn-link btn-sm toggle-description">More</button>
                                    <?php endif; ?>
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
                                <td>
                                    <div class="row justify-content-center align-items-center">
                                        <div class="py-2">
                                            <a class="btn btn-primary w-100"
                                                href="update-vehicle.php?updateId=<?php echo $data['vehicle_id'] ?>"
                                                role="button">Update</a>
                                        </div>
                                        <div class="py-1">
                                            <a class="btn btn-danger w-100"
                                                href="delete-vehicle.php?deleteId=<?php echo $data['vehicle_id'] ?>"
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
</div>
<!-- End Data Content -->

<script>
    // JavaScript to toggle description visibility
    document.querySelectorAll('.toggle-description').forEach(button => {
        button.addEventListener('click', function () {
            const truncatedDescription = this.parentNode.querySelector('.truncated-description');
            const fullDescription = this.parentNode.querySelector('.full-description');
            if (truncatedDescription.style.display === 'none') {
                truncatedDescription.style.display = 'inline';
                fullDescription.style.display = 'none';
                this.textContent = 'More';
            } else {
                truncatedDescription.style.display = 'none';
                fullDescription.style.display = 'inline';
                this.textContent = 'Less';
            }
        });
    });
</script>


<?php
include 'footer.php';
?>