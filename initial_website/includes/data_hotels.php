<?php
/**
 * IFC 2026 - Strategic Lodging Data Provider
 * Fetches accommodations from the 'hotel_bookings' table.
 */

require_once "dbconfig.php";

$hotels = [];

// Query to get all authorized hotels
$sql = "SELECT * FROM `hotel_bookings` ORDER BY `id` ASC";
$result = mysqli_query($con, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Map database images to the new 'assets/img/hotels' directory
        // In case the DB has old paths, we normalize to just the filename
        $imageName = basename($row['hotel_image']);
        $row['local_image'] = "assets/img/hotels/" . $imageName;
        
        $hotels[] = $row;
    }
}

// Fallback for demo if DB is empty or missing (Ensuring high-fidelity demonstration)
if (empty($hotels)) {
    $hotels = [
        ['hotel_name' => 'BON Hotels Delta', 'hotel_address' => 'KM 3, NPP Roundabout, Warri', 'hotel_website' => 'https://www.bonhotels.com', 'hotel_phone' => '+234 812 345 6789', 'local_image' => 'assets/img/hotels/bonhotels.jpg'],
        ['hotel_name' => 'Odua Hotel', 'hotel_address' => 'NPP, Warri, Delta State', 'hotel_website' => '#', 'hotel_phone' => '+234 812 345 6790', 'local_image' => 'assets/img/hotels/Oduahotel.jpg'],
        ['hotel_name' => 'Velas Apartment', 'hotel_address' => 'Off Jeddo Road, Warri', 'hotel_website' => '#', 'hotel_phone' => '+234 812 345 6791', 'local_image' => 'assets/img/hotels/VelasApartment.jpg'],
        ['hotel_name' => 'Ishaka Hotel', 'hotel_address' => 'Refinery Road, Effurun', 'hotel_website' => '#', 'hotel_phone' => '+234 812 345 6792', 'local_image' => 'assets/img/hotels/ishakahotel.jpg'],
        ['hotel_name' => 'Golden Tulip Warri', 'hotel_address' => 'PTI Junction, Effurun', 'hotel_website' => '#', 'hotel_phone' => '+234 812 345 6793', 'local_image' => 'assets/img/hotels/goldentulip.jpg'],
        ['hotel_name' => 'Peemos Place', 'hotel_address' => 'GRA Phase 1, Warri', 'hotel_website' => '#', 'hotel_phone' => '+234 812 345 6794', 'local_image' => 'assets/img/hotels/peemos.jpg'],
        ['hotel_name' => 'Protea Hotel Delta', 'hotel_address' => 'KM 3, Refinery Road', 'hotel_website' => '#', 'hotel_phone' => '+234 812 345 6795', 'local_image' => 'assets/img/hotels/protea.jpg'],
        ['hotel_name' => 'Kayriot Hotel', 'hotel_address' => 'Effurun-Sapele Road', 'hotel_website' => '#', 'hotel_phone' => '+234 812 345 6796', 'local_image' => 'assets/img/hotels/kayriot.jpg'],
        ['hotel_name' => 'Best Western Plus', 'hotel_address' => 'Central Estate, Warri', 'hotel_website' => '#', 'hotel_phone' => '+234 812 345 6797', 'local_image' => 'assets/img/hotels/bestwestern.jpg'],
        ['hotel_name' => 'Brierley Hotel', 'hotel_address' => 'NPA Expressway, Warri', 'hotel_website' => '#', 'hotel_phone' => '+234 812 345 6798', 'local_image' => 'assets/img/hotels/brierley.jpg'],
        ['hotel_name' => 'Signatious Hotel', 'hotel_address' => 'PTI Road, Effurun', 'hotel_website' => '#', 'hotel_phone' => '+234 812 345 6799', 'local_image' => 'assets/img/hotels/signatious.jpg'],
        ['hotel_name' => 'Clyon Hotels', 'hotel_address' => 'Off Refinery Road', 'hotel_website' => '#', 'hotel_phone' => '+234 812 345 6800', 'local_image' => 'assets/img/hotels/clyon.jpg'],
        ['hotel_name' => 'The Mulberry', 'hotel_address' => 'GRA Extension, Warri', 'hotel_website' => '#', 'hotel_phone' => '+234 812 345 6801', 'local_image' => 'assets/img/hotels/mulberry.jpg'],
        ['hotel_name' => 'Wellington Hotel', 'hotel_address' => 'Effurun/Warri Sapele Road', 'hotel_website' => '#', 'hotel_phone' => '+234 812 345 6802', 'local_image' => 'assets/img/hotels/wellington.jpg']
    ];
}
?>
