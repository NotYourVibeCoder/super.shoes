<!DOCTYPE html>
<html lang="en">

<head>
    <title>
        <?php echo $title; ?>
    </title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="images/ghumi.png" type="image/x-icon">
    <!-- Bootstrap v5.3 -->
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="swiper/swiper-bundle.min.css">
    <!-- custom css -->
    <link rel="stylesheet" href="custom/every-pg-custom.css">
    <!-- fontawesome -->
    <script src="https://kit.fontawesome.com/33b91abd2b.js" crossorigin="anonymous"></script>
    <style>
        /* index page carousel custom css START */
        @media(min-width: 0px) {
            .relative {
                position: relative !important;
            }
        }

        @media(min-width: 992px) {
            .position-lg-absolute {
                position: absolute !important;
            }
        }

        /* index page carousel custom css END */
    </style>
</head>

<body>
    <!-- modal for signIn and signUp START -->
    <div class="modal fade" id="exampleModalToggle" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
        tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="d-flex justify-content-end p-3">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="form-box">
                    <div class="toggle-box">
                        <div id="toggle-btn-active"></div>
                        <button class="toggle-btn " type="button" onclick="login()">Sign In</button>
                        <button class="toggle-btn" type="button" onclick="register()">Sign Up</button>
                    </div>
                    <div class="social-icons">
                        <i class="fa-brands fa-google   theme-bg text-light fs-4"></i>
                        <i class="fa-brands fa-facebook theme-bg text-light fs-4"></i>
                        <i class="fa-brands fa-github   theme-bg text-light fs-4"></i>
                        <div class="d-flex justify-content-center align-items-center mt-2 text-secondary">
                            <hr class="w-25">
                            &nbsp;&nbsp;OR&nbsp;&nbsp;
                            <hr class="w-25">
                        </div>
                    </div>
                    <!-- Login Form -->
                    <form id="login" method="post" class="input-group">
                        <input type="text" class="input-field" name="login-email" placeholder="Enter Email Address...">
                        <input type="password" class="input-field" name="login-pwd" placeholder="Password">
                        <button type="submit" class="btn btn-theme w-100 rounded" name="login">Sign In</button>
                        <a href="#" class="text-decoration-none">
                            Forget password?
                        </a>
                        <p class="mt-1">
                            Don&apos;t have an Account?&nbsp;<a class="text-decoration-none" style="cursor:pointer"
                                onclick="register()">Register</a></p>
                    </form>
                    <!-- Registeration Form -->
                    <form id="register" class="input-group" method="post">
                        <input type="text" class="input-field" name="register-fname" placeholder="Full Name">

                        <input type="text" class="input-field" name="register-uname" placeholder="Enter Username...">
                        <input type="email" class="input-field" name="register-email"
                            placeholder="Enter Email Address...">
                        <input type="password" class="input-field" name="register-pwd" placeholder="Password">
                        <div class="agree-field">
                            <input type="checkbox" name="" required>
                            <span>Agree to terms and conditions</span>
                        </div>
                        <button type="submit" name="register" class="btn btn-theme w-100 rounded">Sign Up</button>
                        <p>Already have an Account?&nbsp;</p>
                        <a class="text-decoration-none" style="cursor:pointer" onclick="login()">
                            Log In</a>
                    </form>


                </div>
            </div>

        </div>
    </div>
    <!-- modal for signIn and signUp END -->
    <header>
        <!-- navbar START -->
        <div class="pq-bottom-header bg-white sticky-top shadow">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <nav class="navbar navbar-expand-lg navbar-light">
                            <a class="navbar-brand" href="index.php">
                                <img class="img-fluid logo" src="images/ghumi2.png" alt="GHUMI-GHUMI" />
                            </a>
                            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                <div id="pq-menu-contain" class="pq-menu-contain">
                                    <ul id="pq-main-menu" class="navbar-nav ms-auto">
                                        <li class="menu-item current-menu-item menu-item-has-children">
                                            <a href="index.php" aria-current="page">Home</a>
                                        </li>
                                        <!-- Search -->
                                        <li class="menu-item">
                                            <a href="search.php">Search</a>
                                        </li>
                                        <!-- Search -->
                                        <!-- Services -->
                                        <li class="menu-item">
                                            <a href="services.php">Services</a><i
                                                class="fa fa-chevron-down pq-submenu-icon"></i>
                                            <ul class="sub-menu">
                                                <li class="menu-item menu-item-has-children">
                                                    <a href="four-wheeler.php">Four Wheeler</a>
                                                    <!-- <i class="fa fa-chevron-down pq-submenu-icon"></i>
                                                    <ul class="sub-menu">
                                                        <li class="menu-item">
                                                            <a href="four-classic.php">Classic</a>
                                                        </li>
                                                        <li class="menu-item">
                                                            <a href="four-traveller.php">Traveller</a>
                                                        </li>
                                                    </ul> -->
                                                </li>
                                                <li class="menu-item menu-item-has-children">
                                                    <a href="two-wheeler.php">Two Wheeler</a>
                                                    <!-- <i class="fa fa-chevron-down pq-submenu-icon"></i>
                                                    <ul class="sub-menu">
                                                        <li class="menu-item">
                                                            <a href="two-classic.php">Classic</a>
                                                        </li>
                                                        <li class="menu-item">
                                                            <a href="two-sportz.php">Sportz</a>
                                                        </li>
                                                    </ul> -->
                                                </li>
                                                <li class="menu-item">
                                                    <a href="luxuries.php">Luxuries</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <!-- Services -->
                                        <!-- Booking  -->
                                        <li class="menu-item">
                                            <a href="bookings.php">Bookings</a>
                                        </li>
                                        <!-- Booking  -->
                                        <!--Blog  -->
                                        <li class="menu-item">
                                            <a href="#">Blog</a><i class="fa fa-chevron-down pq-submenu-icon"></i>
                                            <ul class="sub-menu">
                                                <li class="menu-item">
                                                    <a href="about.php">About Us</a>
                                                </li>

                                                <li class="menu-item">
                                                    <a href="gallery.php">Gallery</a>
                                                </li>
                                                <li class="menu-item">
                                                    <a href="faqs.php">Faqs</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <!--  -->
                                        <!-- Contact Us -->
                                        <li class="menu-item me-md-4">
                                            <a href="contact-us.php">Contact Us</a>
                                        </li>
                                        <!--  -->
                                    </ul>
                                </div>
                            </div>

                            <!-- mobile-ui change -->

                            <!-- <div class="pq-menu-search-block me-md-4">
                                <a href="javascript:void(0)" id="pq-seacrh-btn"><i class="fa fa-search"></i></a>
                                <div class="pq-search-form">
                                    <form role="search" method="get" class="search-form" action="#">
                                        <label>
                                            <span class="screen-reader-text">Search for:</span>
                                            <input type="search" class="input-field search-field" placeholder="Search …"
                                                value="" name="s" />
                                        </label>
                                        <button type="submit" class="search-submit">
                                            <span class="screen-reader-text">Search</span>
                                        </button>
                                    </form>
                                </div>
                            </div> -->
                            <?php

                            if (isset($_POST['logout'])) {
                                session_destroy();

                            }

                            if (!isset($_SESSION['user_id'])) {
                                echo '
                                <a data-bs-toggle="modal" href="#exampleModalToggle" role="button"
                                class="pq-button d-md-block d-none">
                                    <div class="pq-button-block">
                                        <span class="pq-button-line-left"></span>
                                        <span class="pq-button-text">Sign In</span>
                                        <span class="pq-button-line-right"></span>
                                        <i class="fa-sharp fa-solid fa-play"></i>
                                    </div>
                                </a>';
                            } else {
                                echo '<ul id="pq-main-menu" class="navbar-nav ms-auto">
                                        <!--User profile Start  -->
                                        <li class="menu-item">
                                            <a href="#">' . 'Welcome, ' . $_SESSION['user-name'] . '</a><i class="fa fa-chevron-down pq-submenu-icon"></i>
                                            <ul class="sub-menu">
                                                <li class="menu-item">
                                                    <a href="#Profile">Edit Profile</a>
                                                </li>
                                                <li class="menu-item">
                                                <form method="post">
                                                    <button type="submit" class="dropdown-item text-danger" name="logout"><i
                                                    class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400" style="color:red;"></i>
                                                    Logout</button>
                                                </form>
                                                </li>
                                            </ul>
                                        </li>
                                        <!--User profile End  -->    
                                        </ul>';
                            }

                            ?>
                            <button class="navbar-toggler ms-3 border-0" type="button" data-bs-toggle="collapse"
                                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                                aria-expanded="false" aria-label="Toggle navigation">
                                <i class="fas fa-bars"></i>
                            </button>

                            <!-- mobile-ui change -->
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <!-- navbar END -->

        <?php
        // Login code
        if (isset($_POST['login'])) {

            $filter_email = filter_var($_POST['login-email'], FILTER_SANITIZE_STRING);
            $email = mysqli_real_escape_string($con, $filter_email);

            $filter_password = filter_var($_POST['login-pwd'], FILTER_SANITIZE_STRING);
            $password = mysqli_real_escape_string($con, $filter_password);

            $select_user = mysqli_query($con, "SELECT * FROM `user` WHERE `email`='$email'") or die("query failed");

            if (mysqli_num_rows($select_user) > 0) {
                $row = mysqli_fetch_assoc($select_user);
                if ($row['account'] == 'user' && $password === $row['password']) {
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['user-fname'] = $row['full_name'];
                    $_SESSION['user-name'] = $row['user_name'];
                    $_SESSION['user_email'] = $row['email'];
                    // header('location:four-wheeler.php');
                } else {
                    $message[] = "incorrect email or password";
                }
            } else {
                $message[] = "Please go and register yourself!";
            }

        }

        // Register code
        if (isset($_POST['register'])) {
            $filter_fname = filter_var($_POST['register-fname'], FILTER_SANITIZE_STRING);
            $fname = mysqli_real_escape_string($con, $filter_fname);

            $filter_uname = filter_var($_POST['register-uname'], FILTER_SANITIZE_STRING);
            $uname = mysqli_real_escape_string($con, $filter_uname);

            $filter_email = filter_var($_POST['register-email'], FILTER_SANITIZE_STRING);
            $email = mysqli_real_escape_string($con, $filter_email);

            $filter_password = filter_var($_POST['register-pwd'], FILTER_SANITIZE_STRING);
            $password = mysqli_real_escape_string($con, $filter_password);


            $select_user = mysqli_query($con, "SELECT * FROM `user` WHERE `email`='$email'") or die("query failed");

            if (mysqli_num_rows($select_user) > 0) {
                $message[] = 'user already exist';
            } else {
                mysqli_query($con, "INSERT INTO `user`(`full_name`,`user_name`,`email`,`password`) VALUES('$fname','$uname','$email','$password')") or die('query failed');
                $message[] = "registered successfully";
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user-fname'] = $row['full_name'];
                $_SESSION['user-name'] = $row['user_name'];
                $_SESSION['user_email'] = $row['email'];
                // header('location:four-wheeler.php');
            }
        }

        ?>
    </header>