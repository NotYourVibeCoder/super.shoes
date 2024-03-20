<?php
include 'connect.php';

session_start();
$user_id = $_SESSION['user_id'];

// Include the TCPDF library
include 'tcpdf/tcpdf.php';

// Retrieve the booking ID from the GET request
$booking_id = isset ($_GET['booking_id']) ? $_GET['booking_id'] : die ('No booking ID provided.');

// Fetch the booking details from the database
// You would replace this with your actual database query
$booking_details = getBookingDetails($booking_id, $con);


class MYPDF extends TCPDF
{
    // Page header
    public function Header()
    {
        // Logo
        $image_file = 'images/ghumi2.png';
        $this->Image($image_file, 10, 10, 50, '', 'PNG', '', 'T', false, 300, '', false, false, 0, false, false, false);
        // // Set font
        // $this->SetFont('helvetica', 'B', 20);
        // // Title
        // $this->Cell(0, 15, 'Invoice', 0, false, 'C', 0, '', 0, false, 'M', 'M');
    }
    // Page footer
    public function Footer()
    {
        // Position at 15 mm from bottom
        $this->SetY(-15);
        // Set font
        $this->SetFont('helvetica', 'I', 8);
        // Page number
        $this->Cell(0, 10, 'Page ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
        // Contact details
        $this->SetY(-30); // Position at 30 mm from bottom
        $this->SetFont('helvetica', '', 10);
        $this->Cell(0, 10, 'ghumi@ghumi.com            http://localhost/DynamicWorkOnVehicleRentalManagementSystem/          +91 95105 49799', 0, false, 'C', 0, '', 0, false, 'T', 'M');
        // Line
        $this->Line(10, $this->GetY(), $this->getPageWidth() - 10, $this->GetY());
    }
}


// create new PDF document
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Ghumi Ghumi');
$pdf->SetTitle('Invoice');
$pdf->SetSubject('Booking Invoice');

// Set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// add a page
$pdf->AddPage();

// set font
$pdf->SetFont('helvetica', '', 12);

// Set the Y position to below the header
$pdf->SetY(30); // Adjust the value as needed to push the content down

// Add the content
// You would replace this with the actual content of your invoice
$html = <<<EOD
<h1 style="color:grey;">Your Invoice for the {$booking_details['company']} {$booking_details['vehicle_name']} {$booking_details['model']}</h1>
<h2 style="color:;">Booking Details</h2>
<table cellspacing="0" cellpadding="1" border="1">
    <tr>
        <th>Booking ID</th>
        <td>{$booking_details['booking_id']}</td>
    </tr>
    <tr>
        <th>User Full Name</th>
        <td>{$booking_details['full_name']}</td>
    </tr>
    <tr>
        <th>User Email</th>
        <td>{$booking_details['email']}</td>
    </tr>
    <tr>
        <th>Vehicle Company</th>
        <td>{$booking_details['company']}</td>
    </tr>
    <tr>
        <th>Vehicle Name</th>
        <td>{$booking_details['vehicle_name']}</td>
    </tr>
    <tr>
        <th>Vehicle Model</th>
        <td>{$booking_details['model']}</td>
    </tr>
    <tr>
        <th>Wheeler</th>
        <td>{$booking_details['wheeler']}</td>
    </tr>
    <tr>
        <th>AC Type</th>
        <td>{$booking_details['ac_type']}</td>
    </tr>
    <tr>
        <th>Seater</th>
        <td>{$booking_details['seater']}</td>
    </tr>
    <tr>
        <th>Gear Type</th>
        <td>{$booking_details['gear_type']}</td>
    </tr>
    <tr>
        <th>Luggage Capacity</th>
        <td>{$booking_details['luggage_capacity']}</td>
    </tr>
    <tr>
        <th>Availability</th>
        <td>From {$booking_details['avail_from']} To {$booking_details['avail_to']}</td>
    </tr>
    <tr>
        <th>Rent</th>
        <td>{$booking_details['rent']}</td>
    </tr>
    <tr>
        <th>Pickup Date</th>
        <td>{$booking_details['pickup_date']}</td>
    </tr>
    <tr>
        <th>Return Date</th>
        <td>{$booking_details['return_date']}</td>
    </tr>
    <tr>
        <th>Price</th>
        <td>{$booking_details['price']}</td>
    </tr>
    <tr>
        <th>Pickup Location</th>
        <td>{$booking_details['pickup_location']}</td>
    </tr>
</table>
EOD;


// Print text using writeHTML()
$pdf->writeHTML($html, true, false, true, false, '');

// Close and output PDF document
// This method has several options, check the source code documentation for more information.
// $pdf->Output('invoice.pdf', 'I'); // I - send the file inline to the browser
$pdf->Output($booking_details['full_name'] . '_' . '_invoice_for_' . $booking_details['vehicle_name'] . '_' . $booking_id . '.pdf', 'D'); // D - force download



// Function to fetch booking details (replace with actual database query)
function getBookingDetails($booking_id, $con)
{
    // Your database query here
    // For example:
    $query = "SELECT 
    u.id AS user_id,
    u.full_name,
    u.email,
    v.id AS vehicle_id,
    v.company,
    v.name AS vehicle_name,
    v.model,
    v.wheeler,
    v.ac_type,
    v.seater,
    v.gear_type,
    v.luggage_capacity,
    v.avail_from,
    v.avail_to,
    v.rent,
    b.id AS booking_id,
    b.pickup_date,
    b.return_date,
    b.price,
    b.pickup_location
FROM 
    booking b
INNER JOIN 
    user u ON b.user_id = u.id
INNER JOIN 
    vehicle v ON b.vehicle_id = v.id
WHERE 
    b.id = {$booking_id}";

    $result = mysqli_query($con, $query);
    return mysqli_fetch_assoc($result);
}
?>