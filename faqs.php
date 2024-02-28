<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Faqs</title>
    <!-- Bootstrap v5.3 -->
    <link rel="shortcut icon" href="images/ghumi.png" type="image/x-icon">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="custom/every-pg-custom.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- fontawesome -->
    <script src="https://kit.fontawesome.com/33b91abd2b.js" crossorigin="anonymous"></script>
    <style>
        #faqs {
            padding-top: 60px;
            padding-bottom: 130px;
        }
    </style>
</head>

<body>
<!-- modal and navbar START -->
<?php
include 'connect.php';

session_start();

include 'header.php';

?>

    <!-- modal and navbar END -->
    <!-- crazyboi_14dz -->
    <main>
        <div id="faqs">
            <div class="container my-5">
                <div class="row justify-content-center">
                    <div class="col-12 col-sm-8 col-lg-6">
                        <!-- Section Heading-->
                        <div class="text-center">
                            <h3><span>Frequently </span> Asked Questions</h3>
                            <p>Appland is completely creative, lightweight, clean &amp; super responsive app landing
                                page.</p>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <!-- FAQ Area-->
                    <div class="col-12 col-sm-10 col-lg-8">
                        <div class="accordion" id="accordionExample">
                            <!-- first Question START -->
                            <div class="accordion-item  border-0 rounded-0 mb-3">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                        How can I Get Membership of GHUMI-GHUMI in Low price
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse rounded-0"
                                    aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Architecto quidem
                                            facere deserunt sint animi sapiente vitae suscipit.</p>
                                        <p>Appland is completely creative, lightweight, clean &amp; super responsive app
                                            landing page.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- first Question END -->
                            <!-- Second Question START -->
                            <div class="accordion-item border-0 rounded-0 mb-3">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        How can I Get Membership of GHUMI-GHUMI in Low price
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse rounded-0"
                                    aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Architecto quidem
                                            facere deserunt sint animi sapiente vitae suscipit.</p>
                                        <p>Appland is completely creative, lightweight, clean &amp; super responsive app
                                            landing page.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Second Question END -->
                            <!-- Third Question START -->
                            <div class="accordion-item border-0 rounded-0 mb-3">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree" aria-expanded="false"
                                        aria-controls="collapseThree">
                                        How can I Get Membership of GHUMI-GHUMI in Low price
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse rounded-0"
                                    aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Architecto quidem
                                            facere deserunt sint animi sapiente vitae suscipit.</p>
                                        <p>Appland is completely creative, lightweight, clean &amp; super responsive app
                                            landing page.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Third Question END -->

                        </div>


                        <div class="text-center d-flex align-items-center my-3 justify-content-center">
                            <p class="mb-0  px-2">Can't find your answers?</p>
                            <a href="contact-us.php" class="text-decoration-none theme-color"> Contact us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>
    <!-- footer START -->
    <?php
    include 'footer.php';
    ?>
    <!-- footer END -->
</body>
<script src="jquery/jquery-3.6.3.min.js"></script>
<script src="custom/every-pg-custom.js"></script>
 

</html>

</body>

</html>