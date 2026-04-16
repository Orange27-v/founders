<?php
require_once "includes/auth_check.php";
require_once "../dbconfig.php";

/**
 * IFC 2026 - Data Export Engine
 * Generates a clean CSV manifest of all participants.
 */

// 1. Fetch Data
$query = "SELECT participant_id, title, firstname, lastname, email_address, phone_number, organisation, country, state, options, datetime 
          FROM submission_values 
          ORDER BY datetime DESC";
$result = mysqli_query($con, $query);

if (!$result) {
    die("Export failed: " . mysqli_error($con));
}

// 2. Set Headers for Download
$filename = "IFC_2026_Manifest_" . date('Y-m-d') . ".csv";
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

// 3. Generate CSV
$output = fopen('php://output', 'w');

// Header Row
fputcsv($output, ['Participant ID', 'Title', 'First Name', 'Last Name', 'Email', 'Phone', 'Organisation', 'Country', 'State', 'Type', 'Date Registered']);

// Data Rows
while ($row = mysqli_fetch_assoc($result)) {
    // Convert Option ID to Simple English
    $row['options'] = ($row['options'] == 1) ? 'In-Person' : 'Online';
    fputcsv($output, $row);
}

fclose($output);
exit();
?>
