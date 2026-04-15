<?php
include "dbconfig.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    // Generate participant ID and QR code image name
    $post_id = substr(str_shuffle('88464672637736637736272835367276462588777666655123456789'), 0, 6);
    $qrcodeimage = "$post_id.png";

    // Sanitize inputs
    $title = empty($_REQUEST['title']) ? "Guest" : mysqli_real_escape_string($con, $_REQUEST['title']);
    $participant_fname = mysqli_real_escape_string($con, $_REQUEST['fname']);
    $participant_lname = mysqli_real_escape_string($con, $_REQUEST['lname']);
    $participant_country = mysqli_real_escape_string($con, $_REQUEST['country']);
    $participant_state = mysqli_real_escape_string($con, $_REQUEST['state']);
    $participant_phone = mysqli_real_escape_string($con, $_REQUEST['phone']);
    $participant_email = mysqli_real_escape_string($con, $_REQUEST['mail']);
    $participant_type = $_REQUEST['type'];
    $participant_institute = mysqli_real_escape_string($con, $_REQUEST['institute']);
    $datetime = date("Y-m-d H:i:s");

    // Check for existing phone or email
    $checkQuery = "SELECT * FROM submission_values WHERE phone_number = '$participant_phone' OR email_address = '$participant_email'";
    $result = mysqli_query($con, $checkQuery);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            if ($row['phone_number'] == $participant_phone) {
                echo json_encode(['status' => 400, 'message' => 'Phone already exists']);
                exit();
            } elseif ($row['email_address'] == $participant_email) {
                echo json_encode(['status' => 401, 'message' => 'Email already exists']);
                exit();
            }
        }
    } else {
        // Insert new participant
        $insertQuery = "INSERT INTO `submission_values`
(`participant_id`, `participant_qr_image`, `title`, `firstname`, `lastname`, `country`, `state`, `phone_number`, `email_address`, `organisation`, `datetime`, `options`, `status`)
VALUES
('$post_id','$qrcodeimage', '$title', '$participant_fname','$participant_lname','$participant_country','$participant_state','$participant_phone', '$participant_email', '$participant_institute', '$datetime', '$participant_type', '1')";


        if (mysqli_query($con, $insertQuery)) {
            echo json_encode(['status' => 200, 'post_id' => $post_id]);
        } else {
            echo json_encode([
                'status' => 500,
                'message' => 'Database insertion failed',
                'error_type' => 'db_error',
                'mysql_error' => mysqli_error($con)
            ]);
        }
    }
}
