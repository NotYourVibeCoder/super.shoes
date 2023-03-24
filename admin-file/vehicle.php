<?php
include '../connect.php';

$title = "Vehicle";
include 'header.php';

?>
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Vehicle Page</h1>

    <div class="row g-4">

        <!-- Button - Insert a New Vehicle-->
        <div class="col-6">
            <a href="insert-vehicle.php" class="btn btn-primary w-100 py-5">
                <span class="fa-2x text-gray-300 fw-bolder"><i class="fas fa-car"></i> Insert New Vehicle</span>
            </a>
        </div>

        <!-- Button - Update Vehicle Data -->
        <div class="col-6">
            <a href="update-vehicle.php" class="btn btn-primary w-100 py-5">
                <span class="fa-2x text-gray-300 fw-bolder"><i class="fas fa-wrench"></i> Update Vehicle</span>
            </a>
        </div>

        <!-- Button - Fill-Up Detail Existing Vehicle -->
        <div class="col-12">
            <a href="insertVehicleDetail.php" class="btn btn-primary w-100 py-5">
                <span class="fa-2x text-gray-300 fw-bolder"><i class="fas fa-mail-bulk"></i> Existing Vehicle Fill Up
                    Details</span>
            </a>
        </div>
        
        <!-- Button - View Data Vehicle -->
        <div class="col-12">
            <a href="view-vehicle-table.php" class="btn btn-primary w-100 py-5">
                <span class="fa-2x text-gray-300 fw-bolder"> <i class="fas fa-eye"></i> View Data</span>
            </a>
        </div>
        
    </div>


</div>
<!-- End Page Content -->
<?php
include 'footer.php';
?>