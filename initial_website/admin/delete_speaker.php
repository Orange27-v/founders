<?php
require_once "includes/auth_check.php";
require_once "../dbconfig.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Optionally remove image file from disk if desired
    /*
    $res = mysqli_query($con, "SELECT image_path FROM speakers WHERE id = $id");
    if($row = mysqli_fetch_assoc($res)) {
       @unlink("../" . $row['image_path']);
    }
    */
    
    $query = "DELETE FROM speakers WHERE id = $id";
    if (mysqli_query($con, $query)) {
        header("Location: speakers.php?deleted=1");
    } else {
        header("Location: speakers.php?error=1");
    }
} else {
    header("Location: speakers.php");
}
exit();
?>
