<?php
session_start();
require_once "dbconfig.php";

/**
 * IFC 2026 - Scanner Authorization Portal
 * Synchronized with Legacy Logic v1.2
 */

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $response = ['status' => 'error', 'message' => 'Invalid Access Code'];
    
    if (isset($_POST['code'])) {
        $code = mysqli_real_escape_string($con, $_POST['code']);
        
        // Legacy Parity Auth: Check admin table for password match
        $query = "SELECT * FROM `admin` WHERE `password` = '$code'";
        $result = mysqli_query($con, $query);
    
        if ($result && mysqli_num_rows($result) > 0) {
            // Authorized as Scanner (Synchronized with Legacy Success Key)
            $_SESSION['success'] = 202601;
            $_SESSION['admin_authorized'] = true;
            $_SESSION['scanner_id'] = $code;
            
            $response['status'] = 'success';
            $response['message'] = 'Staff Login Successful. Check-in Mode Active.';
        } else {
            $response['status'] = 'failed';
            $response['message'] = 'Login Failed. Invalid PIN.';
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}
?>
