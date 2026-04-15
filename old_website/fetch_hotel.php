<?php
include "dbconfig.php";

if (isset($_POST['hotel_id'])) {
    $hotel_id = mysqli_real_escape_string($con, $_POST['hotel_id']);

    $sql = "SELECT * FROM `hotel_bookings` WHERE `hotel_id` = '$hotel_id'";
    $result = mysqli_query($con, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $hotel = mysqli_fetch_assoc($result);

        echo json_encode([
            'hotel_name' => $hotel['hotel_name'],
            'hotel_image' => $hotel['hotel_image'],
            'hotel_website' => $hotel['hotel_website'],
            'hotel_phone' => $hotel['hotel_phone'],
            'hotel_address' => $hotel['hotel_address'],
        ]);
    } else {
        echo json_encode(['error' => 'No hotel found.']);
    }
} else {
    echo json_encode(['error' => 'Missing hotel_id.']);
}
