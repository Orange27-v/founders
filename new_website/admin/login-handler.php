<?php
session_start();
require_once "../dbconfig.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        header("Location: login?error=Missing Credentials");
        exit();
    }

    // Check credentials in admin table
    // admin_id is treated as username in this schema
    $query = "SELECT * FROM admin WHERE admin_id = '$username' LIMIT 1";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        // Simple plain text comparison as per the existing data pattern
        if ($password === $user['password']) {
            // Success
            $_SESSION['admin_authorized'] = true;
            $_SESSION['admin_user'] = $user['admin_id'];
            $_SESSION['admin_status'] = $user['status'];
            
            header("Location: dashboard");
            exit();
        } else {
            header("Location: login?error=Invalid Password");
            exit();
        }
    } else {
        header("Location: login?error=User Not Found");
        exit();
    }
} else {
    header("Location: login");
    exit();
}
?>
