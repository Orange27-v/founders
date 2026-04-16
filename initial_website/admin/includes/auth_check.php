<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if admin is authorized
if (!isset($_SESSION['admin_authorized']) || $_SESSION['admin_authorized'] !== true) {
    // Determine the path to login
    // If we're in a subdirectory of admin, we might need to adjust
    // Redirect to logout to ensure session is completely cleared before landing on login
    header("Location: logout");
    exit();
}
?>
