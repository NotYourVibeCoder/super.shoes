<?php
include 'connect.php';

session_start();
$title = "Gallery";
include 'header.php';

?>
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
                    <!-- SELECT Query START -->
                    <?php
                    $sql = "SELECT * FROM `gallery`";
                    $result = mysqli_query($con, $sql);
                    if ($result) {
                        while ($data = mysqli_fetch_assoc($result)) { ?>
                            <div class="my-3 col-4 filter center <?php echo $data['wheeler']; ?>">
                                <img src="images/<?php echo $data['image']; ?>" class="w-100 zoom-image rounded"
                                    alt="<?php echo $data['image']; ?>">
                            </div>
                            <?php
                        }
                    } ?>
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