<?php
include '../connect.php';
$title = "Displaying Vehicle Data";
include 'header.php';
$query = "SELECT * FROM vehicle";
$run = mysqli_query($con, $query);
$sr = 0;
?>


<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Tables</h1>
    <p class="mb-4">DataTables is a third party plugin that is used to generate the demo table below.
        For more information about DataTables, please visit the <a target="_blank" href="#">official DataTables
            documentation</a>.</p>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">DataTables Example</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>SR NO</th>
                            <th>Image</th>
                            <th>Company</th>
                            <th>Name</th>
                            <th>Model</th>
                            <th>Wheeler</th>
                            <th>AC Type</th>
                            <th>Seats</th>
                            <th>Gear Type</th>
                            <th>Luggage Capacity</th>
                            <th>Avail From</th>
                            <th>Avail Till</th>
                            <th>With AC (&#x20B9;)</th>
                            <th>Without AC (&#x20B9;)</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>SR NO</th>
                            <th>Image</th>
                            <th>Company</th>
                            <th>Name</th>
                            <th>Model</th>
                            <th>Wheeler</th>
                            <th>AC Type</th>
                            <th>Seats</th>
                            <th>Gear Type</th>
                            <th>Luggage Capacity</th>
                            <th>Avail From</th>
                            <th>Avail Till</th>
                            <th>With AC (&#x20B9;)</th>
                            <th>Without AC (&#x20B9;)</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        <?php
                        while ($data = mysqli_fetch_assoc($run)) {
                            $sr++;
                            ?>
                            <tr>
                                <td>
                                    <?php echo $sr; ?>
                                </td>
                                <td>
                                    <?php
                                    $image = explode(',', $data['image']);
                                    echo '<img src="../upload-file/' . $image[0] . '"width="100"/>' ?>
                                </td>
                                <td>
                                    <?php echo $data['company']; ?>
                                </td>
                                <td>
                                    <?php echo $data['name']; ?>
                                </td>
                                <td>
                                    <?php echo $data['model']; ?>
                                </td>
                                <td>
                                    <?php echo $data['wheeler']; ?>
                                </td>
                                <td>
                                    <?php echo $data['ac_type']; ?>
                                </td>
                                <td>
                                    <?php echo $data['seater']; ?>
                                </td>
                                <td>
                                    <?php echo $data['gear_type']; ?>
                                </td>
                                <td>
                                    <?php echo $data['luggage_capacity']; ?>
                                </td>
                                <td>
                                    <?php echo $data['avail_from']; ?>
                                </td>
                                <td>
                                    <?php echo $data['avail_to']; ?>
                                </td>
                                <td>
                                    <?php echo $data['with_ac']; ?>
                                </td>
                                <td>
                                    <?php echo $data['without_ac']; ?>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->


<?php
include 'footer.php'
    ?>