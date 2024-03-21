<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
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
    $title = "Faqs";
    include 'header.php';

    $sql = "SELECT * FROM `faq`";

    $result = mysqli_query($con, $sql);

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
                            <h3 class="fw-bold"><span>Frequently </span> Asked <span class="theme-color">Questions
                                </span></h3>
                            <p>We answer your questions in a blink of eye if you have some questions then send a
                                feedback on our <a href="contact-us.php" class="text-decoration-none theme-color">
                                    Contact us</a> page.</p>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <!-- FAQ Area-->
                    <div class="col-12 col-sm-10 col-lg-8">
                        <div class="accordion" id="accordionExample">
                            <?php
                            if ($result) {
                                while ($data = mysqli_fetch_assoc($result)) {
                                    // Unique IDs for each accordion item
                                    $headingId = "heading" . $data['id'];
                                    $collapseId = "collapse" . $data['id'];
                                    ?>
                                    <!-- Question START -->
                                    <div class="accordion-item border-0 rounded-0 mb-3">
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
                                }
                            } else {
                                // Handle the error if the query fails
                                echo "Error: " . mysqli_error($con);
                            }
                            ?>
                        </div>
                        
                        <div class="text-center d-flex align-items-center my-3 justify-content-center">
                            <p class="mb-0 text-secondary px-2">Can't find your answers?</p>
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