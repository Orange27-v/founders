<?php
session_start();
require_once "dbconfig.php";

/**
 * IFC 2026 - Perimeter Search API
 * Restricted to Authorized Scanners
 */

if (!isset($_SESSION['admin_authorized'])) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized Access']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $keyword = isset($_POST['keyword']) ? mysqli_real_escape_string($con, $_POST['keyword']) : '';
    
    if (strlen($keyword) < 3) {
        echo json_encode(['status' => 'error', 'message' => 'Keyword too short']);
        exit();
    }

    $query = "SELECT participant_id, firstname, lastname, email_address, phone_number, organisation 
              FROM submission_values 
              WHERE (firstname LIKE '%$keyword%' OR lastname LIKE '%$keyword%' OR organisation LIKE '%$keyword%' OR email_address LIKE '%$keyword%' OR phone_number LIKE '%$keyword%')
              LIMIT 15";
    
    $result = mysqli_query($con, $query);
    $results = [];
    
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $results[] = $row;
        }
    }

    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'results' => $results]);
    exit();
}
?>
