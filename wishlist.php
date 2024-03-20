<?php
include 'connect.php';

session_start();

$user_id = $_SESSION['user_id'];

ob_start(); // Start output buffering

$title = "Wishlist";
include 'header.php';

if (!isset ($_SESSION['user_id'])) {
    header('location:index.php');
    ob_end_flush(); // Send the buffered output to the client
}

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

            <!-- $sql = "SELECT * FROM `wishlist` WHERE `user_id`='$user_id'"; -->
            <div class="row g-4">
                <!-- SELECT Query START -->
                <?php
                $sql = "SELECT v.*, w.id as wishlist_id, w.user_id FROM `vehicle` v
                        JOIN `wishlist` w ON v.id = w.vehicle_id
                        WHERE w.user_id='$user_id'";

                $result = mysqli_query($con, $sql);
                if ($result) {
                    while ($data = mysqli_fetch_assoc($result)) {
                        $company = $data['company'];
                        $vehicle_id = $data['id']; // Assuming 'id' is the correct column name for vehicle_id
                        $name = $data['name'];
                        $model = $data['model'];
                        $wheeler = $data['wheeler'];
                        $rent = $data['rent'];

                        $image = explode(',', $data['image'])[0]; // Get the first image
                
                        $wishlist_id = $data['wishlist_id'];

                        ?>
                        <!-- SELECT Query END -->

                        <div class="col-md-3 col-6">
                            <div class="card">
                                <img class="card-img-top" src="upload-file/<?php echo $image; ?>"
                                    alt="<?php echo $company . ' ' . $name; ?>">
                                <div class="card-body">
                                    <h4 class="card-title">
                                        <?php echo $company . " " . $name . " " . $model; ?>
                                    </h4>
                                    <p class="card-text text-grey">
                                        <?php echo $wheeler; ?>
                                    </p>
                                    <form method="post">
                                        <div class="d-flex gap-2">
                                            <a href="view-vehicle.php?vehicle_id=<?php echo $vehicle_id; ?>"
                                                class="btn btn-theme w-50"><i class="fa-regular fa-eye"></i> View</a>
                                            <!-- Hidden input to pass the ID of the wishlist item -->
                                            <!-- <input type="hidden" name="wishlist_id" value="<?php echo $wishlist_id; ?>">
                                            <button type="submit" class="btn btn-outline-danger w-50" name="remove_wishlist"><i
                                                    class="fa-regular fa-heart"></i> Remove</button> -->
                                            <a class="btn btn-outline-danger w-50"
                                                href="delete-from-wishlist.php?wishlistId=<?php echo $wishlist_id; ?>"
                                                role="button"><i class="fa-regular fa-heart"></i> Remove</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <?php
                    }
                } else {
                    // Handle the error if the query fails
                    echo "Error: " . mysqli_error($con);
                }



                ?>
            </div>


        </div>

    </main>
    <?php
    include 'footer.php'
        ?>

</body>

</html>