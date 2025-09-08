<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit('Not authorized');
}

require 'db.php'; 

$user_id = $_SESSION['user_id'];
$lat = $_POST['latitude'] ?? null;
$lon = $_POST['longitude'] ?? null;

if ($lat && $lon) {
    $stmt = $conn->prepare("INSERT INTO user_locations (user_id, latitude, longitude)
                             VALUES (?, ?, ?)
                             ON DUPLICATE KEY UPDATE latitude=VALUES(latitude),
                                                     longitude=VALUES(longitude),
                                                     updated_at=CURRENT_TIMESTAMP");
    $stmt->bind_param('idd', $user_id, $lat, $lon);
    $stmt->execute();
    echo "OK";
} else {
    echo "Invalid data";
}
