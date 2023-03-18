<?php
include 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>four-traveller</title>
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
    include 'header.php';
    ?>
    <!-- modal and navbar END -->
    <main>
        <div class="d-flex">

            <div class="col-2 sticky-top" id="resize-categories"
                style="border-right:.2px solid rgb(209, 207, 207) ;height: 100vh; overflow:auto;">
                <a class="filter-service ps-3 py-3 w-100 fs-5 text-decoration-none" type="button"
                    data-bs-toggle="collapse" data-bs-target="#collapseExample" aria-expanded="false"
                    aria-controls="collapseExample">
                    <i class="fa-solid fa-filter"></i> Filter
                </a>
                <div class="collapse" id="collapseExample">
                    <!-- Four Wheeler START -->
                    <div class="mt-3 ps-3">
                        <input type="checkbox" name="classic" id="classic" checked>
                        <label for=""><strong>Four Wheeler</strong></label>
                    </div>
                    <hr>
                    <div class="ps-3">
                        <input type="checkbox" name="classic" id="classic" checked>
                        <label for="traveller">Classic</label>
                    </div>
                    <div class="ps-3">
                        <input type="checkbox" name="traveller" id="traveller" checked>
                        <label for="traveller">Traveller</label>
                    </div>
                    <!-- Four Wheeler END -->

                    <!-- Two Wheeler START -->
                    <div class="mt-5 ps-3">
                        <input type="checkbox" name="classic" id="classic">
                        <label for=""><strong>Two Wheeler</strong>
                    </div>
                    <hr>
                    <div class="ps-3">
                        <input type="checkbox" name="classic" id="classic">
                        <label for="traveller">Classic</label>
                    </div>
                    <div class="ps-3">
                        <input type="checkbox" name="traveller" id="traveller">
                        <label for="traveller">Traveller</label>
                    </div>
                    <!-- Two Wheeler END -->

                    <!-- Luxuries START -->
                    <div class="mt-5 ps-3">
                        <input type="checkbox" name="classic" id="classic">
                        <label for=""><strong>Luxuries</strong></label>
                    </div>
                    <hr>
                    <div class="ps-3">
                        <input type="checkbox" name="classic" id="classic">
                        <label for="traveller">Classic</label>
                    </div>
                </div>
                <!-- Luxuries END -->
            </div>

            <div class="col-10 py-4">
                <div class="d-flex px-1 flex-wrap gap-4">

                    <!-- SELECT Query START -->
                    <?php
                    $sql = "select * from `vehicle`";
                    $result = mysqli_query($con, $sql);
                    if ($result) {

                        while ($data_vehicle = mysqli_fetch_assoc($result)) {

                            $company = $data_vehicle['company'];
                            $name = $data_vehicle['name'];
                            $model = $data_vehicle['model'];
                            $class = $data_vehicle['class'];
                            $ac_type = $data_vehicle['ac_type'];
                            $image = $data_vehicle['image'];
                            $seater = $data_vehicle['seater'];
                            $gear_type = $data_vehicle['gear_type'];
                            $luggage_capacity = $data_vehicle['luggage_capacity'];
                            $avail_from = $data_vehicle['avail_from'];
                            $avail_to = $data_vehicle['avail_to'];
                            $with_ac = $data_vehicle['with_ac'];
                            $without_ac = $data_vehicle['without_ac'];

                            if ($ac_type === "AC" || $ac_type === "ac" || $ac_type === "Ac" || $ac_type === "aC") {
                                $rent = $with_ac;
                            } else {
                                $rent = $without_ac;
                            }

                            ?>
                            <!-- SELECT Query END -->

                            <div class="col-md-3 col-12 card shadow border-none width-vehicle-card">
                                <img src="upload-file/<?php echo $image; ?>" class="card-img-top" alt="vehicle image">
                                <div class="card-body">
                                    <span class="text-secondary">
                                        <?php echo $company; ?>
                                    </span>
                                    <p class="h3 text-secondary">
                                        <?php echo $name; ?>
                                        <?php echo $model; ?>
                                    </p>
                                    <div class="d-flex justify-content-between">
                                        <p class="text-secondary">CLASS:
                                            <?php echo $class; ?>
                                        </p>
                                        <p class="text-secondary fw-bolder">INR
                                            <?php echo $rent; ?>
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
                                    <a href="view-vehicle.php" class="btn btn-theme w-100">Checkout</a>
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
            </div>
        </div>












    </main>
    <footer id="pq-footer">
        <!-- ghumi pavilionz start -->
        <div class="repeat-image">
            <!-- footer home image are repeated in responsive way -->
        </div>
        <div class="vehicle-section-divider">
            <div class="section-divider-content bg-dark">
                <div class="vehicle-border">
                    <img src="images/pept.png" alt="car-item" width="70" />
                </div>
                <!-- /.car-border -->
            </div>
            <!-- /.section-divider-content -->
            <!-- /.row -->
        </div>
        <!-- ghumi pavilionz end -->
        <div class="pq-footer-style-1 bg-dark">
            <div class="pq-footer-top">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-3 col-md-6 col-sm-6">
                            <div class="widget">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <img src="images/ghumi2.png" class="pq-footer-logo" alt="gym-footer-logo" />
                                        <p>
                                            Our motive is to provide the rides and tours in a
                                            flexible price because living the life without
                                            exploring other stuffs like an dumb is such ridiclous
                                            thing you can do </p>
                                        <div class="pq-footer-items">
                                            <i class="fa fa-phone-alt"></i>
                                            <div class="pq-footer-items-info">
                                                <a href="tel:+91-000000000000">
                                                    <span>+91000-000-0000</span>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="pq-footer-items">
                                            <i class="fa fa-envelope"></i>
                                            <div class="pq-footer-items-info">
                                                <a href="ohyeah@yahoo.com">
                                                    <span>ohyeah@yahoo.com</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 col-sm-6">
                            <div class="widget">
                                <h1 class="footer-title">Our Services</h1>
                                <div class="menu-our-services-container">
                                    <ul id="menu-our-services" class="menu">
                                        <li class="menu-item">
                                            <a href="two-wheeler.php">Two Wheelers</a>
                                        </li>
                                        <li class="menu-item">
                                            <a href="four-wheeler.php">Four Wheelers</a>
                                        </li>
                                        <li class="menu-item">
                                            <a href="luxuries.php">Luxuries</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 col-sm-6">
                            <div class="widget">
                                <h1 class="footer-title">Contact Us</h1>
                                <div class="menu-usefull-link-container">
                                    <ul id="menu-usefull-link" class="menu">
                                        <li class="menu-item">
                                            <a href="about.php">About Us</a>
                                        </li>
                                        <li class="menu-item">
                                            <a href="gallery.php">Gallery</a>
                                        </li>
                                        <li class="menu-item">
                                            <a href="contact-us.php">24/7 Hour Support</a>
                                        </li>
                                        <li class="menu-item">
                                            <a href="faqs.php">Faqs</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 col-sm-6">
                            <div class="widget">
                                <div class="pq-subscribe-content">
                                    <h4 class="footer-title text-center">Newsletter</h4>
                                    <p class="text-center">
                                        Sign up to get exclusive offers from our favorite Vehicles
                                    </p>
                                    <form novalidate>
                                        <div class="row text-center">
                                            <div class="col-lg-12">
                                                <input type="email" name="EMAIL" class="form-control"
                                                    placeholder="Your email address" />
                                            </div>
                                            <div class="col-lg-12">
                                                <input type="submit" class="w-100 btn btn-theme" value="Subscribe" />
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pq-copyright-footer">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 align-self-center">
                            <div class="col-md-12 align-self-center">
                                <span class="pq-copyright">
                                    COPYRIGHT 2022 GHUMI-GHUMI&#174;CRAZYBOI_14DZ
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!--Footer End-->

    <!--Back To Top Start-->
    <div id="back-to-top">
        <a class="top" id="top" href="#top">&uarr;</a>
    </div>
    <!--Back To Top End-->
</body>
<!-- bootstrap js -->
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- jquery js -->
<script src="jquery/jquery-3.6.3.min.js"></script>
<!-- custom js -->
<script src="custom/every-pg-custom.js"></script>
<!-- services js -->
<script src="custom/services.js"></script>


</html>