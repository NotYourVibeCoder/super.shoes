<?php
include 'connect.php';

session_start();

$title = "Wishlist";
include 'header.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="images/ghumi.png" type="image/x-icon">
    <!-- Bootstrap v5.3 -->
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="swiper/swiper-bundle.min.css">
    <!-- custom css -->
    <link rel="stylesheet" href="custom/every-pg-custom.css">
    <!-- fontawesome -->
    <script src="https://kit.fontawesome.com/33b91abd2b.js" crossorigin="anonymous"></script>
</head>

<body>
    <main>
        <h1 class="section-title my-5">My Wishlist</h1>

        <div class="container my-5">

            <div class="row g-4">

                <div class="col-3">
                    <div class="card">
                        <img class="card-img-top" src="images/cycle.png" alt="Title">
                        <div class="card-body">
                            <h4 class="card-title">Title</h4>
                            <p class="card-text">Text</p>
                        </div>
                    </div>
                </div>

                <div class="col-3">
                    <div class="card">
                        <img class="card-img-top" src="images/cycle.png" alt="Title">
                        <div class="card-body">
                            <h4 class="card-title">Title</h4>
                            <p class="card-text">Text</p>
                        </div>
                    </div>
                </div>

                <div class="col-3">
                    <div class="card">
                        <img class="card-img-top" src="images/cycle.png" alt="Title">
                        <div class="card-body">
                            <h4 class="card-title">Title</h4>
                            <p class="card-text">Text</p>
                        </div>
                    </div>
                </div>

                <div class="col-3">
                    <div class="card">
                        <img class="card-img-top" src="images/cycle.png" alt="Title">
                        <div class="card-body">
                            <h4 class="card-title">Title</h4>
                            <p class="card-text">Text</p>
                        </div>
                    </div>
                </div>

                <div class="col-3">
                    <div class="card">
                        <img class="card-img-top" src="images/cycle.png" alt="Title">
                        <div class="card-body">
                            <h4 class="card-title">Title</h4>
                            <p class="card-text">Text</p>
                        </div>
                    </div>
                </div>

                <div class="col-3">
                    <div class="card">
                        <img class="card-img-top" src="images/cycle.png" alt="Title">
                        <div class="card-body">
                            <h4 class="card-title">Title</h4>
                            <p class="card-text">Text</p>
                        </div>
                    </div>
                </div>

                <div class="col-3">
                    <div class="card">
                        <img class="card-img-top" src="images/cycle.png" alt="Title">
                        <div class="card-body">
                            <h4 class="card-title">Title</h4>
                            <p class="card-text">Text</p>
                        </div>
                    </div>
                </div>

                <div class="col-3">
                    <div class="card">
                        <img class="card-img-top" src="images/cycle.png" alt="Title">
                        <div class="card-body">
                            <h4 class="card-title">Title</h4>
                            <p class="card-text">Text</p>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </main>
    <?php
    include 'footer.php'
        ?>

</body>

</html>