<?php
session_start();
include "dbconfig.php";

if($_SERVER['REQUEST_METHOD']=="POST"){

    $response = array('status' => 'error', 'message' => 'Invalid code');
    
    if (isset($_POST['code'])) {
        $code = mysqli_real_escape_string($con, $_POST['code']);
        $query = "SELECT * FROM `admin` WHERE `password` = '$code'";
        $result = mysqli_query($con, $query);
    
        if (mysqli_num_rows($result) > 0) {
            $response['status'] = 'success';
            $response['message'] = 'Verification successful!';
            $_SESSION['success'] = 202601;
           
        } else {
            $response['message'] = 'Verification failed, code Invalid. Try Again';
            $response['status'] = 'failed';
        }
    }
    
    echo json_encode($response);
    
    }