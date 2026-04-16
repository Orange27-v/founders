<?php
require_once "dbconfig.php";

/**
 * IFC 2026 - Check-in Handler
 * Processes venue admittance and records status.
 */

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request protocol.']);
    exit();
}

$participant_id = sanitize($_POST['participant_id'] ?? '');

if (empty($participant_id)) {
    echo json_encode(['status' => 'error', 'message' => 'No Participant ID provided.']);
    exit();
}

// 1. Check if already checked in
$checkQuery = "SELECT * FROM attendance WHERE participant_id = '$participant_id' LIMIT 1";
$checkResult = mysqli_query($con, $checkQuery);

if (mysqli_num_rows($checkResult) > 0) {
    echo json_encode(['status' => 'already', 'message' => 'Participant is already checked in.']);
    exit();
}

// 2. Fetch from Master Registry (submission_values)
$masterQuery = "SELECT * FROM submission_values WHERE participant_id = '$participant_id' LIMIT 1";
$masterResult = mysqli_query($con, $masterQuery);

if (mysqli_num_rows($masterResult) === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Participant record not found in registry.']);
    exit();
}

$data = mysqli_fetch_assoc($masterResult);

// 3. Insert into Attendance Log
$title = mysqli_real_escape_string($con, $data['title']);
$fname = mysqli_real_escape_string($con, $data['firstname']);
$lname = mysqli_real_escape_string($con, $data['lastname']);
$country = mysqli_real_escape_string($con, $data['country']);
$state = mysqli_real_escape_string($con, $data['state']);
$phone = mysqli_real_escape_string($con, $data['phone_number']);
$email = mysqli_real_escape_string($con, $data['email_address']);
$org = mysqli_real_escape_string($con, $data['organisation']);
$datetime = date("Y-m-d H:i:s");

$insertQuery = "INSERT INTO `attendance` 
    (`participant_id`, `title`, `firstname`, `lastname`, `country`, `state`, `phone_number`, `email_address`, `organisation`, `datetime`, `status`)
    VALUES 
    ('$participant_id', '$title', '$fname', '$lname', '$country', '$state', '$phone', '$email', '$org', '$datetime', '1')";

if (mysqli_query($con, $insertQuery)) {
    echo json_encode([
        'status' => 'success', 
        'message' => 'Check-in successful. Welcome to IFC 2026.',
        'participant' => $fname . ' ' . $lname
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'System error recording admittance.']);
}
?>
