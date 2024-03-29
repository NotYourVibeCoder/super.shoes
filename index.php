<!-- modal and navbar START -->
<?php
include 'connect.php';
session_start();

$title = "Home";
include 'header.php';

$sql_faqs = "SELECT * FROM `faq`";

$result_faqs = mysqli_query($con, $sql_faqs);

?>


<!-- modal and navbar END -->
<subhead>

    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"
                aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"
                aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="images/ST_LT_BG_3_3.png" class="d-block w-100" />
                <div class="carousel-caption d-md-block">
                    <img src="images/people-traveling-quotes.png" class="" style="width:100%;" />
                </div>
            </div>
            <div class="carousel-item">
                <img src="images/ST_LT_BG_1_1.png" class="d-block w-100" />
                <div class="carousel-caption d-md-block">
                    <img src="images/ST_Desktop_1_FG.png" class="" style="width:65%;" />
                </div>
            </div>
            <div class="carousel-item">
                <img src="images/ST_LT_BG_2_2.png" class="d-block w-100" />
                <div class="carousel-caption d-md-block">
                    <img src="images/cycle-quotes.png" class="" style="width:100%;" />
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</subhead>

<main>

    <!-- Featured START -->
    <div class="container-lg mb-5">
        <h3 class="mt-5 section-title">Featured</h3>
        <section class="slide-container swiper">
            <div class="slide-content slide-content-md">
                <div class="card-wrapper swiper-wrapper">

                    <!-- card-1 -->
                    <div class="card-slide swiper-slide shadow" data-swiper-autoplay="100" style="width:380px;">
                        <div class="row align-items-center">
                            <img class="col-6" src="images/car-rent-removebg-preview.png" />
                            <div class="col-6 pt-2">
                                <p class="h4 fw-bolder text-uppercase">Easy Booking Process</p>
                                <p class="text-secondary">
                                    With our user-friendly platform, booking your dream vehicle is a breeze. Simply
                                    choose your dates, select a car, and you're ready to go!
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- card-2 -->
                    <div class="card-slide swiper-slide shadow" style="width:380px;">
                        <div class="row align-items-center">
                            <img class="col-6" src="images/car-wash-removebg-preview.png" />
                            <div class="col-6 pt-2">
                                <p class="h4 fw-bolder text-uppercase">Washed Vehicles Only</p>
                                <p class="text-secondary">
                                    Say goodbye to dirty cars and hello to convenience! We give wash to every vehicle
                                    after each service done by our customer.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- card-3 -->
                    <div class="card-slide swiper-slide shadow" style="width:380px;">
                        <div class="row align-items-center">
                            <img class="col-6" src="images/trusted-by-thousands.png" />
                            <div class="col-6 pt-2">
                                <p class="h4 fw-bolder text-uppercase">Trusted by Thousands</p>
                                <p class="text-secondary">
                                    Join the ranks of satisfied customers who trust us for their vehicle rental needs.
                                    Our commitment to excellence ensures the experience everytime.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- card-4 -->
                    <div class="card-slide swiper-slide shadow" style="width:380px;">
                        <div class="row align-items-center">
                            <img class="col-6" src="images/24_seven.png" />
                            <div class="col-6 pt-2">
                                <p class="h4 fw-bolder text-uppercase">24/7 Customer Support</p>
                                <p class="text-secondary">
                                    Our dedicated customer support team is available around the clock to assist you
                                    with any inquiries or concerns.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- card-5 -->
                    <div class="card-slide swiper-slide shadow" style="width:380px;">
                        <div class="row align-items-center">
                            <img class="col-6" src="images/convenient_locations.png" />
                            <div class="col-6 pt-2">
                                <p class="h4 fw-bolder text-uppercase">Convenient Locations</p>
                                <p class="text-secondary">
                                    With multiple pick-up and drop-off locations nationwide, renting a vehicle with
                                    us is convenient no matter where your journey takes you.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- card-6 -->
                    <div class="card-slide swiper-slide shadow" style="width:380px;">
                        <div class="row align-items-center">
                            <img class="col-6" src="images/safety_first.png" />
                            <div class="col-6 pt-2">
                                <p class="h4 fw-bolder text-uppercase">Safety First is Priority</p>
                                <p class="text-secondary">
                                    We prioritize your safety by regularly maintaining and inspecting our fleet to
                                    ensure each vehicle meets the highest standards of reliability and security.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="swiper-button-next swiper-navBtn d-none d-lg-block"></div>
            <div class="swiper-button-prev swiper-navBtn d-none d-lg-block"></div>
        </section>

        <!-- Featured END-->

        <!-- Offers START-->
        <h3 class="my-3 section-title">Offers</h3>
        <section class="slide-container swiper">
            <div class="slide-content slide-content-md">
                <div class="card-wrapper swiper-wrapper">
                    <!--card-1  -->
                    <div class="card-slide swiper-slide shadow" style="width:380px;">
                        <div class="row align-items-center">
                            <img class="col-6" src="images/50_percent_offer.jpg" />
                            <div class="col-6 pt-2">
                                <p class="h4 fw-bolder text-uppercase">50% Less to Pay</p>
                                <p class="text-secondary">
                                    Enjoy exclusive discounts with our special offer for only first time! Rent a vehicle
                                    today and get 50% Off on your total rental cost.
                                </p>
                            </div>
                        </div>
                    </div>
                    <!--card-1  -->
                    <!--card-2  -->
                    <div class="card-slide swiper-slide shadow" style="width:380px;">
                        <div class="row align-items-center">
                            <img class="col-6" src="images/30_percent_offer_resize.png" />
                            <div class="col-6 pt-2">
                                <p class="h4 fw-bolder text-uppercase">30% Off on Referral</p>
                                <p class="text-secondary">
                                    If you are referral person you will get upto 30% Off on luxury vehicles. And 30
                                    percent four wheeler service for 3 times.
                                </p>
                            </div>
                        </div>
                    </div>
                    <!--card-2  -->
                    <!--card-3  -->
                    <div class="card-slide swiper-slide shadow" style="width:380px;">
                        <div class="row align-items-center">
                            <img class="col-6" src="images/20_percent_offer.png" />
                            <div class="col-6 pt-2">
                                <p class="h4 fw-bolder text-uppercase">20% Off your liked ones</p>
                                <p class="text-secondary">
                                    You get 20% Off on your favourite vehicles that you wish to rent on your trip or
                                    special day and book it.
                                </p>
                            </div>
                        </div>
                    </div>
                    <!--card-3  -->
                    <!--card-4  -->
                    <div class="card-slide swiper-slide shadow" style="width:380px;">
                        <div class="row align-items-center">
                            <img class="col-6" src="images/10_percent_offer_resize.png" />
                            <div class="col-6 pt-2">
                                <p class="h4 fw-bolder text-uppercase">10% Off on Every Booking</p>
                                <p class="text-secondary">
                                    If you register yourself right now on our platform then book your every renting with
                                    10% Off it will be our secret. </p>
                            </div>
                        </div>
                    </div>
                    <!--card-4  -->
                </div>
            </div>
            <div class="swiper-button-next swiper-navBtn d-none d-lg-block"></div>
            <div class="swiper-button-prev swiper-navBtn d-none d-lg-block"></div>
        </section>

        <!--Offers END-->

        <!-- Why Choose Ghumi Ghumi START  -->
        <h3 class="my-5 section-title">Why Choose Ghumi Ghumi</h3>
        <div class="row">
            <div class="col-lg-4 col-md-12">
                <div class="card bg-white p-2 my-2 shadow" style="border:0;">
                    <div class="row align-items-center">
                        <img class="col-6" src="images/scooters.png" />
                        <div class="col-6 pt-2">
                            <p class="h4 fw-bolder text-uppercase">Two Wheeler</p>
                            <p class="text-secondary">
                                Our Services are for you as scooty and bikes with every category of charging and fuel
                                ones. We know what you want that is our goal.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12 rounded">
                <div class="card bg-white p-2 my-2 shadow" style="border:0;">
                    <div class="row align-items-center">
                        <img class="col-6" src="images/Rent-A-Car.png" />
                        <div class="col-6 pt-2">
                            <p class="h4 fw-bolder text-uppercase">Four Wheeler</p>
                            <p class="text-secondary">
                                Also provide you with traveller, cars and other type of vehicle to carry on your
                                exploration or specail occasion.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12">
                <div class="card bg-white p-2 my-2 shadow" style="border:0;">
                    <div class="row align-items-center">
                        <img class="col-6" src="images/Mercedes_Benz_nobg.png" />
                        <div class="col-6 pt-2">
                            <p class="h4 fw-bolder text-uppercase">Luxuries</p>
                            <p class="text-secondary">
                                Luxury vehicles like mercedes to lamborghini in range of places where it can be driven
                                properly withour any concern we provide best gurlz or boiz. </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--Why Choose Ghumi Ghumi END-->


        <!-- faqs START -->
        <h3 class="my-5 section-title">FAQs</h3>
        <div class="accordion mb-4" id="accordionExample">
            <?php
            if ($result_faqs) {
                $counter = 0; // Initialize counter
                $limit = 5; // Set the limit to the number of FAQs you want to display
                while ($data = mysqli_fetch_assoc($result_faqs)) {
                    if ($counter >= $limit) {
                        break; // Break the loop if the limit is reached
                    }
                    // Unique IDs for each accordion item
                    $headingId = "heading" . $data['id'];
                    $collapseId = "collapse" . $data['id'];
                    ?>
                    <!-- Question START -->
                    <div class="accordion-item border-0 rounded-0 mb-1">
                        <h2 class="accordion-header" id="<?php echo $headingId; ?>">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#<?php echo $collapseId; ?>" aria-expanded="false"
                                aria-controls="<?php echo $collapseId; ?>">
                                <?php echo $data['question']; ?>
                            </button>
                        </h2>
                        <div id="<?php echo $collapseId; ?>" class="accordion-collapse collapse rounded-0"
                            aria-labelledby="<?php echo $headingId; ?>" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <p>
                                    <?php echo $data['answer']; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- Question END -->
                    <?php
                    $counter++; // Increment counter
                }
            } else {
                // Handle the error if the query fails
                echo "Error: " . mysqli_error($con);
            }
            ?>
        </div>
        <!-- faqs END -->

        <div class="text-center d-flex align-items-center mb-5 justify-content-center">
            <p class="text-secondary px-2">Can't find your answers? Go to <a href="faqs.php"
                    class="text-decoration-none theme-color">FAQs</a> page.</p>

        </div>
    </div>

</main>
<!--Footer Start-->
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
    <!-- subscribe start -->
    <div class="pq-subscribe align-items-center">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-sm-12">
                    <div class="pq-subscribe-location align-items-center text-center">
                        <a href="contact-us.php">
                            <h4 class="pq-subscribe-title">Find Our near Branches</h4>
                        </a>
                        <i class="fas fa-globe-americas"></i>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-12 center">
                    <div class="pq-subscribe-contact">
                        <div>
                            <span>Call US On</span>
                            <a href="tel:+91-9510549799">
                                <span>+91 95105 49799</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-12">
                    <div class="pq-subscribe-time align-items-center">
                        <i class="far fa-clock"></i>
                        <a href="contact-us.php">
                            <h4 class="pq-subscribe-title text-center">
                                24/7 Emergency Services
                            </h4>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--  subscribe end -->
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
                                            <a href="tel:+91-9510549799">
                                                <span>+91 95105 49799</span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="pq-footer-items">
                                        <i class="fa fa-envelope"></i>
                                        <div class="pq-footer-items-info">
                                            <a href="mailto:ghumi@ghumi.com">
                                                <span>ghumi@ghumi.com</span>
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
                                        <a href="two-wheeler.php">Two Wheeler</a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="four-wheeler.php">Four Wheeler</a>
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
                                            <input type="submit" class="w-100 btn btn-primary" value="Subscribe" />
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
                                COPYRIGHT&#174;2024 GHUMI-GHUMI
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
    <a class="top fas fa-angle-up" id="top" href="#top"></a>
</div>
<!--Back To Top End-->

</body>
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- Jquery file -->
<script src="jquery/jquery-3.6.3.min.js"></script>
<!-- Swiper JS -->
<script src="swiper/swiper-bundle.min.js"></script>
<!-- custom js -->
<script src="custom/every-pg-custom.js"></script>

<script>     /*==================================================           [ Swiper JS slider ]           ==================================================*/
    var swiper = new Swiper(".slide-content", {
        slidesPerView: 3,
        spaceBetween: 25,
        // slidesPerGroup: 3,
        loop: true,
        // loopFillGroupWithBlank: true,
        centerSlide: 'true',
        gragCursor: 'true',
        fade: 'true',
        autoplay: true,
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