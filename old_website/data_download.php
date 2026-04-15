<?php 


include "dbconfig.php";

// SQL query to select data from the submission_values table
$sql = "SELECT id, participant_id, participant_qr_image, title, firstname, lastname, country, state, phone_number, email_address, organisation, datetime, status FROM submission_values";

$result = $con->query($sql);

// Check if there are any rows
if ($result->num_rows > 0) {
    // Set headers for CSV file
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="Participants.csv"');
    
    // Open output stream
    $output = fopen('php://output', 'w');

    // Output CSV header row
    fputcsv($output, array('ID', 'Participant ID', 'Participant QR Image', 'Title', 'First Name', 'Last Name', 'Country', 'State', 'Phone Number', 'Email Address', 'Organisation', 'Datetime', 'Status'));

    // Fetch and output rows
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }

    // Close output stream
    fclose($output);
} else {
    echo "No data found in the submission_values table.";
}




?>
