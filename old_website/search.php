<style>
    body {
        overflow-x: hidden;
    }

   
    .btn {
    border: 2px solid #171b31;
    font-size: 10px;
    font-weight: 600;
}
</style>

<?php
// Include your database connection file
include "dbconfig.php";

// Assuming you have a database connection object named $con
// Adjust the query according to your database structure
if (isset($_POST['keyword'])) {
    $keyword = $_POST['keyword'];

    $query = "SELECT `id`, `participant_id`, `participant_qr_image`, `title`, `firstname`, `lastname`, `country`, `state`, `phone_number`, `email_address`, `organisation` FROM `submission_values` WHERE `participant_id` LIKE '%$keyword%' OR `firstname` LIKE '%$keyword%'  OR `phone_number` LIKE '%$keyword%' OR `email_address` LIKE '%$keyword%' OR `lastname` LIKE '%$keyword%' OR `country` LIKE '%$keyword%' OR `state` LIKE '%$keyword%' OR `organisation` LIKE '%$keyword%'    ";



    $result = mysqli_query($con, $query);

    if ($result) {
        echo '<form action="status" method="get">';
        echo '<ul class="list-group">';
        while ($row = mysqli_fetch_assoc($result)) {
            $memberId = $row['participant_id'];
            $full_names = $row['firstname'] . ' ' . $row['lastname'];

            echo '<li class="list-group-item d-flex justify-content-between align-items-center" id="' . $memberId . '">';
            echo $full_names;


            echo '<a href="status/' . $memberId . '" class="btn button-btn button-sm" >Verify Participant</a>';
            // echo '<a href="#" class="btn button-btn button-sm" >Verify Participant</a>';


            echo '</li>';
        }
        echo '</ul>';
        echo '</form>';
    } else {
        echo '<p style="color:#fff;">No results found</p>';
    }

    // Close the result set
    mysqli_free_result($result);
}

// Close the database connection
mysqli_close($con);
