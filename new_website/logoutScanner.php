<?php
session_start();
// Specific logout for the scanner session
unset($_SESSION['success']);
unset($_SESSION['admin_authorized']);
unset($_SESSION['scanner_id']);

// Return JSON for AJAX calls
header('Content-Type: application/json');
echo json_encode(['status' => 'success', 'message' => 'Staff Logout Successful']);
?>
