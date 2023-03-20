<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Services</title>
    <!-- Bootstrap v5.3 -->
    <link rel="shortcut icon" href="images/ghumi.png" type="image/x-icon">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="custom/every-pg-custom.css">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="swiper/swiper-bundle.min.css">
    <!-- Services CSS -->
    <link rel="stylesheet" href="custom/services.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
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
    <main class="container my-5">
        <h1 class="section-title my-5">Our Services</h1>

        <section class="row">
            <div class="col-6">
                <div class="card shadow border-0 mb-5">
                    <!-- <div class="card-body theme-bg" style="border-top-right-radius: 12px;
                border-top-left-radius: 12px;">
            </div> -->
                    <img src="images/mercedes-vehicle.png" class="card-img-top" alt="...">

                    <div class="card-body">
                        <h5 class="card-title fw-bold">Four Wheeler</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of
                            the card's content.</p>
                    </div>
                    <a href="four-wheeler.php" class="btn btn-theme"
                        style="border-top-left-radius:0;border-top-right-radius:0;">Check
                        Out</a>
                </div>
            </div>

            <div class="col-6">
                <div class="card shadow border-0 mb-5">
                    <!-- <div class="card-body theme-bg" style="border-top-right-radius: 12px;
                border-top-left-radius: 12px;">
            </div> -->
                    <img src="images/scooty.png" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title  fw-bold">Two Wheeler</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk
                            of
                            the
                            card's content.</p>
                    </div>
                    <a href="two-wheeler.php" class="btn btn-theme"
                        style="border-top-left-radius:0; border-top-right-radius:0;">Check
                        Out</a>
                </div>
            </div>
        </section>

        <h1 class="section-title my-5">Best Vehicles</h1>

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

        <!-- Plans Start-->
        <h1 class="section-title my-5">Our Plans</h1>
        <section class="cards">
            <article class="information card-plan">
                <span class="tag">Feature</span>
                <h2 class="title">Never miss your important meetings</h2>
                <p class="info">GHUMI-GHUMI tracks you for the day as you scheduled and you will never have
                    to worry.</p>
                <button class="button">
                    <span>Learn more</span>
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 0 24 24" width="24px" fill="none">
                        <path d="M0 0h24v24H0V0z" fill="none" />
                        <path d="M16.01 11H4v2h12.01v3L20 12l-3.99-4v3z" fill="currentColor" />
                    </svg>
                </button>
            </article>
            <article class="plan card-plan ">
                <div class="inner">

                    <span class="pricing">
                        <span>
                            $56 <small>/ m</small>
                        </span>
                    </span>
                    <h2 class="title">Rent-for-long</h2>
                    <p class="info">This plan is for those who have a trip plan and running on road.</p>
                    <ul class="features">
                        <li>
                            <span class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                                    <path fill="none" d="M0 0h24v24H0z" />
                                    <path d="M10 15.172l9.192-9.193 1.415 1.414L10 18l-6.364-6.364 1.414-1.414z"
                                        fill="currentColor" />
                                </svg>
                            </span>
                            <span><strong>15%</strong> offer members</span>
                        </li>
                        <li>
                            <span class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                                    <path fill="none" d="M0 0h24v24H0z" />
                                    <path d="M10 15.172l9.192-9.193 1.415 1.414L10 18l-6.364-6.364 1.414-1.414z"
                                        fill="currentColor" />
                                </svg>
                            </span>
                            <span><strong>Free </strong>driver for your drive</span>
                        </li>
                        <li>
                            <span class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                                    <path fill="none" d="M0 0h24v24H0z" />
                                    <path d="M10 15.172l9.192-9.193 1.415 1.414L10 18l-6.364-6.364 1.414-1.414z"
                                        fill="currentColor" />
                                </svg>
                            </span>
                            <span>Post Pay!!!</span>
                        </li>
                    </ul>
                    <button class="button">
                        Book Your Trip
                    </button>
                </div>
            </article>
            <article class="information card-plan">
                <h2 class="title">The only tool you need to schedule your day</h2>
                <p class="info">Always keep updated with this simple tool on the go, when and where ever you need.</p>
                <dl class="details">
                    <div>
                        <dt>Satisfaction</dt>
                        <dd>100%</dd>
                    </div>
                    <div>
                        <dt>Customers</dt>
                        <dd>4.5K</dd>
                    </div>
                </dl>
            </article>
        </section>
        <!-- Plans End -->


    </main>
    <!-- footer START -->
    <?php
    include 'footer.php';
    ?>
    <!-- footer END -->
</body>
<!-- Jquery File -->
<script src="jquery/jquery-3.6.3.min.js"></script>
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