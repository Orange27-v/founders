<?php
/*
    IFC 2026 - Central Database Configuration
    Handles connection and global helper utilities.
*/

// Database Credentials
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ifc_database"; // Keeping the same database name for continuity

// Establish Connection
$con = mysqli_connect($servername, $username, $password, $dbname);
mysqli_set_charset($con, "utf8mb4");

if (!$con) {
    die("Kingdom Connection Failed: " . mysqli_connect_error());
}

// Global Configuration
error_reporting(E_ALL); // Enhanced error reporting for development
date_default_timezone_set("Africa/Lagos");

/**
 * Shortens text to a specific word count with ellipsis.
 */
function shortened($text, $words = 15) {
    if (str_word_count($text) > $words) {
        preg_match("/(?:[^\s,\.;\?\!]+(?:[\s,\.;\?\!]+|$)){0,$words}/", $text, $matches);
        $text = trim($matches[0]);
        $text = rtrim($text, ',.');
        $text .= '...';
    }
    return $text;
}

/**
 * Sanitizes input for database safety.
 */
function sanitize($data) {
    global $con;
    return mysqli_real_escape_string($con, trim($data));
}
?>
