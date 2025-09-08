<?php
require 'db.php';

if (!isset($pdo)) {
    die("Database connection failed. Please check db.php.");
}

$stmt = $pdo->prepare("SELECT u.studID, l.latitude, l.longitude, l.updated_at
                        FROM user_locations l
                        JOIN users u ON u.id = l.user_id");

$stmt->execute();

$locations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Map</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body>
<h2>Tracked Users</h2>
<div id="map" style="width:100%;height:500px;"></div>
<script>
const locations = <?php echo json_encode($locations); ?>;

function initMap() {
    const center = locations.length
        ? [parseFloat(locations[0].latitude), parseFloat(locations[0].longitude)]
        : [0, 0];

    const map = L.map('map').setView(center, 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    locations.forEach(loc => {
        const marker = L.marker([parseFloat(loc.latitude), parseFloat(loc.longitude)]).addTo(map);

        marker.bindPopup(`<b>${loc.studID}</b><br>Updated: ${loc.updated_at}`).openPopup();
    });
}

initMap();
</script>
</body>
</html>