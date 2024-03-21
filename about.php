<?php
include 'connect.php';

session_start();
$title = "About Us";
include 'header.php';

$sql = "SELECT * FROM `about`";

$result = mysqli_query($con, $sql);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>About</title>
    <!-- Bootstrap v5.3 -->
    <link rel="shortcut icon" href="images/ghumi.png" type="image/x-icon">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="custom/every-pg-custom.css">
    <link rel="stylesheet" href="custom/about.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- fontawesome -->
    <script src="https://kit.fontawesome.com/33b91abd2b.js" crossorigin="anonymous"></script>
    <style>


    </style>
    <!-- Bootstrap v5.3 -->
</head>

<body>
    <main>
        
        <div class="container my-5">
            <?php
            if ($result) {
                $sr = 1;
                while ($data = mysqli_fetch_assoc($result)) {
                    // Determine position class for the heading based on whether $sr is odd or even
                    $headingPositionClass = ($sr % 2 == 0) ? 'text-lg-end' : 'text-lg-start';
                    ?>
                    <!-- about-<?php echo $sr; ?> -->
                    <div class="mt-5">
                        <p class="text-secondary h1 fw-bold <?php echo $headingPositionClass; ?>">
                            <?php echo $data['heading']; ?>
                        </p>
                        <hr>

                        <div class="row align-items-center">
                            <!-- Image always on the left -->
                            <div class="col-lg-4 col-12">
                                <img src="images/about/<?php echo $data['image']; ?>" alt="" width="100%">
                            </div>
                            <!-- Content always on the right -->
                            <div class="col-lg-8 col-12 p-5">
                                <!-- Sub-heading always aligned to start -->
                                <p class="h2 fw-bolder text-lg-start">
                                    <?php echo $data['sub_heading']; ?>
                                </p>
                                <p class="fs-5 text-secondary">
                                    <?php echo $data['content']; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- about-<?php echo $sr; ?> -->

                    <?php
                    $sr++;
                }
            }
            ?>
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


</body>

</html>