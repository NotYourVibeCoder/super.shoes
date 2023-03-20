<?php
include 'connect.php';

if (isset($_POST['submit'])) {
    $first_name = $_POST['first-name-contact'];
    $last_name = $_POST['last-name-contact'];
    $pin_code = $_POST['pincode-contact'];
    $mail_address = $_POST['mail-contact'];
    $feedback = $_POST['feedback-contact'];
    $sql = "insert into `contact`(first_name,last_name,pin_code,mail_address,feedback) values('$first_name','$last_name','$pin_code','$mail_address','$feedback')";
    $result = mysqli_query($con, $sql);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact Us</title>
    <!-- Bootstrap v5.3 -->
    <link rel="shortcut icon" href="images/ghumi.png" type="image/x-icon">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="custom/every-pg-custom.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- fontawesome -->
    <script src="https://kit.fontawesome.com/33b91abd2b.js" crossorigin="anonymous"></script>
    <style>


    </style>
    <!-- Bootstrap v5.3 -->
</head>

<body>
    <header>
        <!-- modal and navbar START -->
        <?php
        include 'header.php';
        ?>
        <!-- modal and navbar END -->
    </header>
    <main>
        <div class="container my-5">
            <div class="my-5">
                <h3 class="section-title">Get in touch</h3>
                <p class="text-center text-secondary">Lorem ipsum dolor sit amet consectetur adipisicing elit. Similique
                    ab aliquid in! Repellat sit
                    laudantium facilis vero culpa error incidunt sunt, sed quod possimus aliquam. Suscipit officia minus
                    possimus asperiores.</p>
            </div>

            <div class="row">
                <!-- Contact Us form START -->
                <div class="col-12 col-lg-6 my-5">
                    <div class="card shadow">
                        <div class="card-body">
                            <form method="post">
                                <h3 class="text-center py-3 theme-color">Contact Us</h3>
                                <div class="row">
                                    <div class="mb-3 col-6">
                                        <label for="first-name-contact" class="form-label">First Name</label>
                                        <input type="text" class="form-control" id="first-name-contact"
                                            name="first-name-contact" placeholder="Enter Your First Name">
                                    </div>
                                    <div class="mb-3 col-6">
                                        <label for="last-name-contact" class="form-label">Last Name</label>
                                        <input type="text" class="form-control" id="last-name-contact"
                                            name="last-name-contact" placeholder="Enter Your Last Name">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="pincode-contact" class="form-label">Pin Code</label>
                                    <input type="tel" class="form-control" id="pincode-contact" placeholder="Pin Code"
                                        name="pincode-contact">
                                </div>
                                <div class="mb-3">
                                    <label for="mail-contact" class="form-label">Mail address</label>
                                    <input type="email" class="form-control" id="mail-contact" name="mail-contact"
                                        placeholder="name@example.com" required>
                                </div>
                                <div class="mb-3">
                                    <label for="feedback-contact" class="form-label">Feedback</label>
                                    <textarea class="form-control" id="feedback-contact" name="feedback-contact"
                                        rows="3"></textarea>
                                </div>
                                <button class="btn btn-theme w-100" name="submit" type="submit">Send Message</button>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- Contact Us form END -->
                <!-- Map START -->
                <div class="col-12 col-lg-6 my-5">
                    <div class="d-flex justify-content-center align-items-center w-100 h-100    ">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d235014.257920238!2d72.43965638232845!3d23.020181763437073!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e848aba5bd449%3A0x4fcedd11614f6516!2sAhmedabad%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1678345309868!5m2!1sen!2sin"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                <!-- Map END -->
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