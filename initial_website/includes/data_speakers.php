<?php
/**
 * IFC 2026 - Speaker Data Provider
 * Fetches the apostolic roster from the 'speakers' table.
 */

require_once "dbconfig.php";

$speakers = [];

// Query to get all authorized speakers ordered by position
$sql = "SELECT id, name, title as ministry, image_path as image, description as bio, orderposition 
        FROM `speakers` 
        WHERE `status` = 1 
        ORDER BY `orderposition` ASC, `name` ASC";
        
$result = mysqli_query($con, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $speakers[] = $row;
    }
}

// Fallback logic to ensure the page never breaks during database maintenance
if (empty($speakers)) {
    $speakers = [
        [
            "name" => "Pastor Korede Komaiya",
            "ministry" => "The Master's Place Int'l Church",
            "image" => "assets/img/speakers/1.png",
            "bio" => "The visionary Convener of IFC and a global voice for transformation. Pst. KK is an apostolic arrowhead dedicated to helping founders build systems and structures for global ministry impact."
        ],
        [
            "name" => "Pastor Esther Komaiya",
            "ministry" => "The Master's Place Int'l Church",
            "image" => "assets/img/speakers/2.png",
            "bio" => "A pillar of wisdom and co-convener of IFC. Pst. Esther provides strategic direction and spiritual oversight, specializing in holistic leadership health and the nurturing of prophetic mandates."
        ]
    ];
}
?>
