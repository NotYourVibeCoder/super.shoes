<?php
include 'connect.php';
// Check if the booking_id is set in the query string
if (isset ($_GET['booking_id'])) {
    // Retrieve the booking_id
    $booking_id = $_GET['booking_id'];

    // Start a transaction
    mysqli_begin_transaction($con);

    try {
        // Get the vehicle_id from the booking table
        $vehicle_query = "SELECT vehicle_id FROM booking WHERE id = '$booking_id'";
        $vehicle_result = mysqli_query($con, $vehicle_query);
        $vehicle_data = mysqli_fetch_assoc($vehicle_result);
        $vehicle_id = $vehicle_data['vehicle_id'];

        // Delete the booking from the booking table
        $delete_query = "DELETE FROM booking WHERE id = '$booking_id'";
        mysqli_query($con, $delete_query);

        // Update the booked status of the vehicle in the vehicle table
        $update_query = "UPDATE vehicle SET booked = 0 WHERE id = '$vehicle_id'";
        mysqli_query($con, $update_query);

        // Commit the transaction
        mysqli_commit($con);

        // Redirect or display a success message
        echo '<script>alert("Booking cancelled successfully.");</script>';
        header('Location: bookings.php');
    } catch (Exception $e) {
        // An error occurred, roll back the transaction
        mysqli_rollback($con);

        // Display an error message
        echo '<script>alert("Error cancelling booking.");</script>';
    }
} else {
    // No booking_id provided
    echo '<script>alert("No booking ID provided.");</script>';
}
?>