<?php
require_once "includes/auth_check.php";
require_once "../dbconfig.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $query = "DELETE FROM hotel_bookings WHERE id = $id";
    if (mysqli_query($con, $query)) {
        header("Location: lodging.php?deleted=1");
    } else {
        header("Location: lodging.php?error=1");
    }
} else {
    header("Location: lodging.php");
}
exit();
?>
