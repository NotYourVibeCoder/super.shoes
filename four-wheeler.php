<?php
include 'connect.php';

session_start();

$title = "Four Wheeler";
include 'header.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>four-wheeler</title>
    <!-- Bootstrap v5.3 -->
    <link rel="shortcut icon" href="images/ghumi.png" type="image/x-icon">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="custom/every-pg-custom.css">
    <!-- Services CSS -->
    <link rel="stylesheet" href="custom/services.css">
    <!-- fontawesome -->
    <script src="https://kit.fontawesome.com/33b91abd2b.js" crossorigin="anonymous"></script>
    <style>

    </style>
    <!-- Bootstrap v5.3 -->
</head>

<body>
    <!-- modal and navbar START -->
    <?php

    ?>
    <!-- modal and navbar END -->
    <main>
        <div class="d-flex px-lg-3 flex-wrap py-4">

            <!-- SELECT Query START -->
            <?php
            $sql = "SELECT * FROM `vehicle` WHERE `wheeler`='Four Wheeler'";
            $result = mysqli_query($con, $sql);
            if ($result) {

                while ($data_vehicle = mysqli_fetch_assoc($result)) {

                    $vehicle_id = $data_vehicle['id'];
                    $company = $data_vehicle['company'];
                    $name = $data_vehicle['name'];
                    $model = $data_vehicle['model'];
                    $wheeler = $data_vehicle['wheeler'];
                    $ac_type = $data_vehicle['ac_type'];

                    $image = explode(',', $data_vehicle['image']);

                    $seater = $data_vehicle['seater'];
                    $gear_type = $data_vehicle['gear_type'];
                    $luggage_capacity = $data_vehicle['luggage_capacity'];
                    $avail_from = $data_vehicle['avail_from'];
                    $avail_to = $data_vehicle['avail_to'];

                    $rent = $data_vehicle['rent'];
                    ?>
                    <!-- SELECT Query END -->

                    <div class="col-md-4 px-2 py-2 col-12">

                        <div class="card shadow border-none">
                            <img src="upload-file/<?php echo $image[0]; ?>" class="card-img-top" alt="vehicle image">
                            <div class="card-body">
                                <span class="text-secondary">
                                    <?php echo $company; ?>
                                </span>
                                <p class="h3 text-secondary">
                                    <?php echo $name; ?>
                                    <?php echo $model; ?>
                                </p>
                                <div class="d-flex justify-content-end">
                                    <p class="text-secondary fw-bolder">INR
                                        <?php echo $rent; ?>/ per day
                                    </p>
                                </div>

                                <div class="row">
                                    <p class="col-6 text-secondary fs-5"><i class="fa-solid fa-car-side theme-color"></i>
                                        <?php echo $seater; ?>
                                        Seats
                                    </p>
                                    <p class="col-6 text-secondary fs-5"><i class="fa-solid fa-fan theme-color"></i>
                                        <?php echo $ac_type; ?>
                                    </p>
                                    <p class="col-6 text-secondary fs-5"><i class="fa-solid fa-gear theme-color"></i>
                                        <?php echo $gear_type; ?>
                                    </p>
                                    <p class="col-6 text-secondary fs-5"><i
                                            class="fa-solid fa-suitcase-rolling theme-color"></i>
                                        <?php echo $luggage_capacity; ?>
                                    </p>
                                </div>
                                <a href="view-vehicle.php?vehicle_id=<?php echo $vehicle_id; ?>"
                                    class="btn btn-theme w-100">Checkout</a>
                            </div>
                        </div>


                    </div>
                    <?php
                }
            }
            ?>

            <nav aria-label="Page navigation example" class="col-12 d-flex justify-content-center">
                <ul class="pagination">
                    <li class="page-item disabled">
                        <a class="page-link">Previous</a>
                    </li>
                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#">Next</a>
                    </li>
                </ul>
            </nav>
        </div>


    </main>
    <!-- footer START -->
    <?php
    include 'footer.php';
    ?>
    <!-- footer END -->
</body>
<!-- bootstrap js -->
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- jquery js -->
<script src="jquery/jquery-3.6.3.min.js"></script>
<!-- custom js -->
<script src="custom/every-pg-custom.js"></script>
<!-- services js -->
<script src="custom/services.js"></script>

<script>

</script>


</html>