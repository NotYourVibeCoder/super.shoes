<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SEARCH FOR VEHICLES</title>
    <!-- Bootstrap v5.3 -->
    <link rel="shortcut icon" href="images/ghumi.png" type="image/x-icon">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="custom/every-pg-custom.css" />
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="swiper/swiper-bundle.min.css">
    <!-- fontawesome -->
    <script src="https://kit.fontawesome.com/33b91abd2b.js" crossorigin="anonymous"></script>
</head>


<body>
<!-- modal and navbar START -->
<?php
include 'header.php';
?>
<!-- modal and navbar END -->

    <main>
        <!-- search form START -->
        <div class="theme-bg py-4">
            <h3 class="text-white fw-bold text-center">Search From Here </h3>
            <div class="container">
                <form action="">
                    <!-- theme-bg rounded -->
                    <div class="row p-3 ">
                        <!-- pickup-location START -->
                        <div class="col-12  mt-2 col-lg-4">
                            <i class="fa-solid fa-magnifying-glass position-absolute"
                                style="margin-top: 30px;margin-left: 15px;"></i>
                            <select class="form-select col-12 ps-5 py-4" name="pickup-location" id="pickup-location"
                                aria-label="pickup-location">
                                <option selected>&nbsp&nbsp&nbspPick-up location</option>
                                <option value="Vapi">&nbsp&nbsp&nbspVapi</option>
                                <option value="Silvassa">&nbsp&nbsp&nbspSilvassa</option>
                                <option value="Bhilad">&nbsp&nbsp&nbspBhilad</option>
                            </select>
                        </div>
                        <!-- pickup-location END -->
                        <!-- pickup-date START -->
                        <div class="col-6 mt-2 col-lg-3  text-center">
                            <input type="date" class="form-control col-12 ps-5 py-4" name="pickup-date"
                                placeholder="Pick-up Date" id="pickup-date"/>
                            <small class="text-light">Pick-up Date</small>
                        </div>
    
                        <!-- pickup-location END -->
                        <!-- dropoff-date START -->
                        <div class="col-6 mt-2 col-lg-3  text-center">
                            <input type="date" class="form-control col-12 ps-5 py-4" name="dropoff-date"
                                placeholder="Drop Date" id="dropoff-date" />
                            <small class="text-light">Drop-off Date</small>
                        </div>
                        <!-- dropoff-date location END -->
                        <div class="col-lg-2 col-12">
                            <button class="btn btn-dark mt-2 w-100" style="height:74px" type="submit">Search</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- search form END -->

        <div class="my-5">
            <h3 class="section-title">Best Vehicles</h3>
            <section class="slide-container swiper">
                <div class="slide-content slide-content-md">
                    <div class="card-wrapper swiper-wrapper">

                        <div class="card-slide swiper-slide shadow">
                            <div class="image-slide-content">
                                <!-- <span class="overlay"></span> -->
                                <img src="images/audi-vehicle.png" alt="ridera" class="overlay">
                                <!-- <div class="card-slide-image"><img src="images/ridera.jpg" alt="ridera"
                                            class="card-slide-img"></div> -->
                            </div>
                            <div class="row m-3">
                                <div class="col-6"><b>Model</b>: Audi Q3</div>
                                <div class="col-6"><b>Price</b>: $22/Per Day</div>
                            </div>
                            <div class="card-slide-content py-3">
                                <!-- <h2 class="name">Abhishek</h2> -->
                                <p class="description">Lorem ipsum dolor sit amet consectetur adipisicing elit. Animi
                                    consequuntur nobis quod repellendus sint corrupti quia. Ullam cumque voluptatem quos
                                    quod! Totam ullam eos culpa ducimus libero laudantium qui beatae.</p>
                                <button class="btn btn-theme">View more</button>
                            </div>
                        </div>

                        <div class="card-slide swiper-slide shadow">
                            <div class="image-slide-content">
                                <!-- <span class="overlay"></span> -->
                                <img src="images/fortuner-vehicle.png" alt="ridera" class="overlay">
                                <!-- <div class="card-slide-image"><img src="images/ridera.jpg" alt="ridera"
                                            class="card-slide-img"></div> -->
                            </div>
                            <div class="row m-3">
                                <div class="col-6"><b>Model</b>: Audi Q3</div>
                                <div class="col-6"><b>Price</b>: $22/Per Day</div>
                            </div>
                            <div class="card-slide-content py-3">
                                <!-- <h2 class="name">Abhishek</h2> -->
                                <p class="description">Lorem ipsum dolor sit amet consectetur adipisicing elit. Animi
                                    consequuntur nobis quod repellendus sint corrupti quia. Ullam cumque voluptatem quos
                                    quod! Totam ullam eos culpa ducimus libero laudantium qui beatae.</p>
                                <button class="btn btn-theme">View more</button>
                            </div>
                        </div>

                        <div class="card-slide swiper-slide shadow">
                            <div class="image-slide-content">
                                <!-- <span class="overlay"></span> -->
                                <img src="images/force-vehicle.png" alt="ridera" class="overlay">
                                <!-- <div class="card-slide-image"><img src="images/ridera.jpg" alt="ridera"
                                            class="card-slide-img"></div> -->
                            </div>
                            <div class="row m-3">
                                <div class="col-6"><b>Model</b>: Audi Q3</div>
                                <div class="col-6"><b>Price</b>: $22/Per Day</div>
                            </div>
                            <div class="card-slide-content py-3">
                                <!-- <h2 class="name">Abhishek</h2> -->
                                <p class="description">Lorem ipsum dolor sit amet consectetur adipisicing elit. Animi
                                    consequuntur nobis quod repellendus sint corrupti quia. Ullam cumque voluptatem quos
                                    quod! Totam ullam eos culpa ducimus libero laudantium qui beatae.</p>
                                <button class="btn btn-theme">View more</button>
                            </div>
                        </div>

                        <div class="card-slide swiper-slide shadow">
                            <div class="image-slide-content">
                                <!-- <span class="overlay"></span> -->
                                <img src="images/ferari-vehicle.png" alt="ridera" class="overlay">
                                <!-- <div class="card-slide-image"><img src="images/ridera.jpg" alt="ridera" -->
                                <!-- class="card-slide-img"></div> -->
                            </div>
                            <div class="row m-3">
                                <div class="col-6"><b>Model</b>: Audi Q3</div>
                                <div class="col-6"><b>Price</b>: $22/Per Day</div>
                            </div>
                            <div class="card-slide-content py-3">
                                <!-- <h2 class="name">Abhishek</h2> -->
                                <p class="description">Lorem ipsum dolor sit amet consectetur adipisicing elit. Animi
                                    consequuntur nobis quod repellendus sint corrupti quia. Ullam cumque voluptatem quos
                                    quod! Totam ullam eos culpa ducimus libero laudantium qui beatae.</p>
                                <button class="btn btn-theme">View more</button>
                            </div>
                        </div>
                        <div class="card-slide swiper-slide shadow">
                            <div class="image-slide-content">
                                <!-- <span class="overlay"></span> -->
                                <img src="images/audi-vehicle.png" alt="ridera" class="overlay">
                                <!-- <div class="card-slide-image"><img src="images/ridera.jpg" alt="ridera" -->
                                <!-- class="card-slide-img"></div> -->
                            </div>
                            <div class="row m-3">
                                <div class="col-6"><b>Model</b>: Audi Q3</div>
                                <div class="col-6"><b>Price</b>: $22/Per Day</div>
                            </div>
                            <div class="card-slide-content py-3">
                                <!-- <h2 class="name">Abhishek</h2> -->
                                <p class="description">Lorem ipsum dolor sit amet consectetur adipisicing elit. Animi
                                    consequuntur nobis quod repellendus sint corrupti quia. Ullam cumque voluptatem quos
                                    quod! Totam ullam eos culpa ducimus libero laudantium qui beatae.</p>
                                <button class="btn btn-theme">View more</button>
                            </div>
                        </div>
                        <div class="card-slide swiper-slide shadow">
                            <div class="image-slide-content">
                                <!-- <span class="overlay"></span> -->
                                <img src="images/audi-vehicle.png" alt="ridera" class="overlay">
                                <!-- <div class="card-slide-image"><img src="images/ridera.jpg" alt="ridera" -->
                                <!-- class="card-slide-img"></div> -->
                            </div>
                            <div class="row m-3">
                                <div class="col-6"><b>Model</b>: Audi Q3</div>
                                <div class="col-6"><b>Price</b>: $22/Per Day</div>
                            </div>
                            <div class="card-slide-content py-3">
                                <!-- <h2 class="name">Abhishek</h2> -->
                                <p class="description">Lorem ipsum dolor sit amet consectetur adipisicing elit. Animi
                                    consequuntur nobis quod repellendus sint corrupti quia. Ullam cumque voluptatem quos
                                    quod! Totam ullam eos culpa ducimus libero laudantium qui beatae.</p>
                                <button class="btn btn-theme">View more</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-button-next swiper-navBtn "></div>
                <div class="swiper-button-prev swiper-navBtn "></div>
                <div class="swiper-pagination"></div>
            </section>

        </div>


    </main>

     <!-- footer START -->
     <?php
    include 'footer.php';
    ?>
    <!-- footer END -->
</body>
<!-- Jquery File -->
<script src="jquery/jquery-3.6.3.min.js"></script>
<!-- Bootstrap v5.3 -->
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="custom/every-pg-custom.js"></script>
 
<!-- Swiper JS -->
<script src="swiper/swiper-bundle.min.js"></script>
<script>
    /*==================================================
          [ Swiper JS slider ]
          ==================================================*/
    var swiper = new Swiper(".slide-content", {
        slidesPerView: 3,
        spaceBetween: 25,
        // slidesPerGroup: 3,
        loop: true,
        // loopFillGroupWithBlank: true,
        centerSlide: 'true',
        gragCursor: 'true',
        fade: 'true',
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
            dynamicBullets: true,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        breakpoints: {
            0: {
                slidesPerView: 1,
            },
            520: {
                slidesPerView: 2,
            },
            950: {
                slidesPerView: 3,
            },
        },
    });
</script>

</html>