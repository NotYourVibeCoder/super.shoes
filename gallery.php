<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>gallery</title>
    <!-- Bootstrap v5.3 -->
    <link rel="shortcut icon" href="images/ghumi.png" type="image/x-icon">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="custom/every-pg-custom.css">
    <!-- gallery css -->
    <link rel="stylesheet" href="custom/gallery.css">


    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- fontawesome crazyboi_14dz -->
    <script src="https://kit.fontawesome.com/33b91abd2b.js" crossorigin="anonymous"></script>
    <style>

    </style>
    <!-- Bootstrap v5.3 -->
</head>

<style>
    .section-head {
        text-align: center;
    }

    .section-head::after {
        content: "";
        position: absolute;
        background-color: var(--c-primary);
        width: 100px;
        height: 3px;
        top: 195px;
        left: 50%;
        transform: translateX(-50%);
        animation: section-head 4s linear infinite;
    }

    @keyframes section-head {
        0% {
            width: 100px;
        }

        50% {
            width: 200px;
        }

        100% {
            width: 100px;
        }
    }
</style>

<body>
 <!-- modal and navbar START -->
<?php
include 'header.php';
?>
    <!-- modal and navbar END -->
    <main>
        <section id="vehicle-port">
            <div class="container">
                <div class="gallery col-lg-12 mx-auto">
                    <h1 class="section-head mb-5">Our Vehicle Gallery</h1>
                </div>
                <div class="d-flex mb-3 bg-white shadow">
                    <button class="px-5 py-3 filter-button active-gallery" data-filter="all">All Vehicles</button>
                    <button class="px-5 py-3 filter-button" data-filter="two">Two Wheeler</button>
                    <button class="px-5 py-3 filter-button" data-filter="four">Four Wheeler</button>
                    <button class="px-5 py-3 filter-button" data-filter="luxuries">Luxuries</button>
                </div>
                <div class="row">

                    <!-- <div class="my-3 col-4 flip-box center two">
                        <div class="flip-box-inner">
                            <div class="flip-box-front">
                                <img src="images/sports1.png" class="w-100 zoom-image rounded" alt="two">
                            </div>
                            <div class="flip-box-back">
                                <img src="images/sports1.png" style="filter: brightness(50%);"
                                    class="w-100 zoom-image rounded" alt="two">
                                <div class="position-absolute fs-5 top-0 text-center" style="left:5%">
                                    <p class="text-light fw-bolder fs-3 mt-3">BMW G 310 R</p>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Saepe alias optio unde, </p>
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button class="btn btn-light">View More</button>
                                        <button class="btn btn-theme">View More</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>  -->


                    <!-- <div class="my-3 col-4 flip-box center two"> 
                        <div class="flip-box-inner">
                            <div class="flip-box-front">
                                <img src="images/sosty2.png" class="w-100 zoom-image rounded" alt="two">
                            </div>
                            <div class="flip-box-back">
                                <img src="images/sosty2.png" style="filter: brightness(50%);"
                                    class="w-100 zoom-image rounded" alt="two">
                                <div class="position-absolute fs-5 top-0 text-center" style="left:5%">
                                    <p class="text-light">
                                        Model:~ BMW G 310 R
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div> -->


                    <div class="my-3 col-4 filter center two">
                        <img src="images/sports1.png" class="w-100 zoom-image rounded" alt="two">
                    </div>
                    <div class="my-3 col-4 filter center two">
                        <img src="images/sosty2.png" class="w-100 zoom-image rounded" alt="two">
                    </div>
                    <div class="my-3 col-4 filter center four">
                        <img src="images/fourw1.png" class="w-100 zoom-image rounded" alt="four">
                    </div>
                    <div class="my-3 col-4 filter center luxuries">
                        <img src="images/lux1.png" class="w-100 zoom-image rounded" alt="luxuries">
                    </div>
                    <div class="my-3 col-4 filter center four">
                        <img src="images/traveller3.png" class="w-100 zoom-image rounded" alt="traveller">
                    </div>
                    <div class="my-3 col-4 filter center two">
                        <img src="images/sosty1.png" class="w-100 zoom-image rounded" alt="two">
                    </div>
                    <div class="my-3 col-4 filter center two">
                        <img src="images/sports2.png" class="w-100 zoom-image rounded" alt="two">
                    </div>
                    <div class="my-3 col-4 filter center four">
                        <img src="images/fourw2.png" class="w-100 zoom-image rounded" alt="four">
                    </div>
                    <div class="my-3 col-4 filter center luxuries">
                        <img src="images/lux2.png" class="w-100 zoom-image rounded" alt="luxuries">
                    </div>
                    <div class="my-3 col-4 filter center four">
                        <img src="images/traveller4.png" class="w-100 zoom-image rounded" alt="traveller">
                    </div>
                    <div class="my-3 col-4 filter center two">
                        <img src="images/sports3.png" class="w-100 zoom-image rounded" alt="two">
                    </div>
                    <div class="my-3 col-4 filter center four">
                        <img src="images/fourw3.png" class="w-100 zoom-image rounded" alt="four">
                    </div>
                    <div class="my-3 col-4 filter center luxuries">
                        <img src="images/lux3.png" class="w-100 zoom-image rounded" alt="luxuries">
                    </div>
                    <div class="my-3 col-4 filter center two">
                        <img src="images/cycle1.png" class="w-100 zoom-image rounded" alt="cycle">
                    </div>
                    <div class="my-3 col-4 filter center luxuries">
                        <img src="images/lux4.png" class="w-100 zoom-image rounded" alt="luxuries">
                    </div>
                    <div class="my-3 col-4 filter center four">
                        <img src="images/fourw4.png" class="w-100 zoom-image rounded" alt="four">
                    </div>
                    <div class="my-3 col-4 filter center four">
                        <img src="images/traveller1.png" class="w-100 zoom-image rounded" alt="traveller">
                    </div>
                    <div class="my-3 col-4 filter center two">
                        <img src="images/cycle2.png" class="w-100 zoom-image rounded" alt="cycle">
                    </div>
                    <div class="my-3 col-4 filter center luxuries">
                        <img src="images/lux5.png" class="w-100 zoom-image rounded" alt="luxuries">
                    </div>
                    <div class="my-3 col-4 filter center four">
                        <img src="images/traveller2.png" class="w-100 zoom-image rounded" alt="traveller">
                    </div>

                </div>
            </div>
        </section>

    </main>
    <!-- footer START -->
    <?php
    include 'footer.php';
    ?>
    <!-- footer END -->
</body>
<script src="jquery/jquery-3.6.3.min.js"></script>
<script src="custom/every-pg-custom.js"></script>
 
<script>
    $(document).ready(function () {

        $(".filter-button").click(function () {
            var value = $(this).attr('data-filter')

            $('.filter-button').removeClass('active-gallery')
            $(this).closest('.filter-button').addClass('active-gallery')
            if (value == "all") {
                $('.filter').show('1000');
            } else {
                $(".filter").not('.' + value).hide('3000');
                $(".filter").filter('.' + value).show('3000');
            }
        })
    })
</script>

</html>