<?php include "header.php";


// Prepare SQL query to count submissions for today
$sql = "SELECT COUNT(*) AS total_count 
        FROM submission_values 
        WHERE DATE(datetime) = CURDATE()";

$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) > 0) {
    // Output the total count
    $row = mysqli_fetch_assoc($result);
    $total_count = $row["total_count"];
}


// Prepare SQL query to get total count of all rows
$sql = "SELECT COUNT(*) AS total_count 
        FROM submission_values";

$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) > 0) {
    // Output the total count
    $row = mysqli_fetch_assoc($result);
    $total_value = $row["total_count"];
    "Total count of all rows: " . $total_value;
} else {
    "No rows found in the table.";
}


// Prepare SQL query to count total grouped country and total submissions
$sql = "SELECT COUNT(DISTINCT country) AS total_countries,
               SUM(country_count) AS total_submissions
        FROM (
            SELECT country, COUNT(*) AS country_count
            FROM submission_values
            GROUP BY country
        ) AS country_counts";

$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) > 0) {
    // Output total grouped country and total submissions
    $row = mysqli_fetch_assoc($result);
    "Total unique countries: " . $row["total_countries"] . "<br>";

    $total_unique_countries = $row["total_countries"];

    "Total submissions across all countries: " . $row["total_submissions"];
} else {
    "No submissions found.";
}







// Query to count rows where options = 1 and not null
$sql = "SELECT COUNT(options) FROM submission_values WHERE options = 1 AND options IS NOT NULL";

$result = mysqli_query($con, $sql);

// Fetch the result
$actual = mysqli_fetch_row($result);

// Print the count
$total_actual =  $actual[0];


// Query to count rows where options = 0 and not null
$sql = "SELECT COUNT(options) FROM submission_values WHERE options = 0 AND options IS NOT NULL";

$result = mysqli_query($con, $sql);

// Fetch the result
$online = mysqli_fetch_row($result);

// Print the count
$total_online =  $online[0];


// Query to count rows where Attendees = 0 and not null
$sql = "SELECT COUNT(participant_id) FROM attendance";

$result = mysqli_query($con, $sql);

// Fetch the result
$total_participants = mysqli_fetch_row($result);

// Print the count
$total_attendees =  $total_participants[0];





// Prepare SQL query to count submissions for today
$sql = "SELECT COUNT(*) AS today_attendance 
        FROM attendance 
        WHERE DATE(datetime) = CURDATE()";

$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) > 0) {
    // Output the total count
    $row = mysqli_fetch_assoc($result);
    $today_attendance = $row["today_attendance"];
}
?>
<style>
    /* body {
    background-image: url("assets/images/bg_1.png");
    background-size: cover;
    background-position: 100% 100%;
    height: 100vh;
  } */


    .navbar {
        background: #0015bb;
    }

    .navbar-light .navbar-nav .nav-link {
        background: transparent;
    }
</style>


<section class="">
    <div class="container ">
        <div class="row mx-auto justify-content-around">
            <!-- about -->
            <div class="col-12 col-lg-12">
                <div class="conference-data-analytics">
                    <h3>CONFERENCE ANALYTICS</h3>
                </div>
            </div>

        </div>

    </div>
    </div>
</section>


<section class="">
    <div class="container ">
        <div class="row mx-auto justify-content-around">
            <!-- about -->
            <div class="col-12 col-lg-4">
                <div class="reg-update">
                    <div class="data-info">
                        <h3>TODAY REGISTRATION</h3>
                        <h4><?php echo $total_count; ?></h4>
                    </div>
                </div>

            </div>
            <div class="col-12 col-lg-4">
                <div class="reg-update">
                    <div class="data-info">
                        <h3>TOTAL REGISTRATION</h3>
                        <h4><?php echo $total_value; ?></h4>
                    </div>
                </div>

            </div>
            <div class="col-12 col-lg-4">
                <div class="reg-update">
                    <div class="data-info">
                        <h3>TOTAL COUNTRIES</h3>
                        <h4><?php echo $total_unique_countries; ?></h4>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

<section>
    <div class="container ">
        <div class="row mx-auto justify-content-around">
            <!-- about -->

            <div class="col-12 col-lg-6">
                <div class="reg-options">
                    <div class="data-info">
                        <h2>ACTUAL PARTICIPANT</h2>
                        <h2><?php echo $total_actual; ?></h2>
                    </div>
                </div>

            </div>
            <div class="col-12 col-lg-6">
                <div class="reg-options">
                    <div class="data-info">
                        <h2>ONLINE PARTICIPANT</h2>
                        <h2><?php echo $total_online; ?></h2>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>
<section>
    <div class="container ">
        <div class="row mx-auto justify-content-around">
            <!-- about -->

            <div class="col-12 col-lg-6">
                <div class="reg-options">
                    <div class="data-info">
                        <h2>TOTAL ATTENDANCES</h2>
                        <h2><?php echo $total_attendees; ?></h2>
                    </div>
                </div>

            </div>
            <div class="col-12 col-lg-6">
                <div class="reg-options">
                    <div class="data-info">
                        <h2>TODAY ATTENDANCES</h2>
                        <h2><?php echo  $today_attendance; ?></h2>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

<section class="">
    <div class="container ">
        <div class="row  justify-content-around">
            <!-- about -->
            <div class="col-12 col-lg-12">
                <div class="mb-5">
                    <?php
                    // Prepare SQL query to group countries and count occurrences
                    $sql = "SELECT country, COUNT(*) AS country_count
                                FROM submission_values
                                GROUP BY country";

                    $result = mysqli_query($con, $sql);

                    // Output each country and its count within an HTML list

                    if (mysqli_num_rows($result) > 0) {
                        // Output each country and its count within a Bootstrap-styled list
                        echo '<ul class="list-group conference-data-analytics">';
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<li class="list-group-item justify-content-around ">' . $row["country"] . ' - Total: ' . $row["country_count"] . '</li>';
                        }
                        echo '</ul>';
                    } else {
                        echo "No submissions found.";
                    }

                    ?>
                </div>

                <div class="row justify-content-center align-items-center ">
                    <div class="col-md-4">
                        <div class="mb-5 text-center">
                            <button class="btn btn-primary text-white" id="download">Download CSV</button>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

</section>




<?php include "footer.php"; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script type="text/javascript">
    // Function to reload the page
    function reloadPage() {
        location.reload();
    }

    // Set interval to reload page every 200 seconds
    setInterval(reloadPage, 100 * 200);
</script>


<script>
    $(document).ready(function() {
        $('#download').click(function() {

            // alert('Button currently Disabled for now');
            // return;

            $.post('data_download.php', function(response) {
                // Create a blob object from the response
                var blob = new Blob([response]);

                // Create a link element to trigger the download
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'participant.csv';

                // Append the link to the document and trigger the download
                document.body.appendChild(link);
                link.click();

                // Clean up
                document.body.removeChild(link);
            });
        });
    });
</script>
