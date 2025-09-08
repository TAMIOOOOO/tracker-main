<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tracker</title>
</head>
<body>
<h2>GPS Tracker</h2>
<p id="status">Waiting for location...</p>
<script>
const updateUrl = 'update_location.php';

function updateLocation(lat, lon) {
    fetch(updateUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `latitude=${lat}&longitude=${lon}`
    }).then(r => r.text())
      .then(txt => console.log(txt))
      .catch(err => console.error(err));
}

function success(pos) {
    const lat = pos.coords.latitude.toFixed(10);
    const lon = pos.coords.longitude.toFixed(10);
    document.getElementById('status').innerText = `Lat: ${lat}, Lon: ${lon}`;
    updateLocation(lat, lon);
}

function error(err) {
    document.getElementById('status').innerText = `Error: ${err.message}`;
}

// Start watching
if ('geolocation' in navigator) {
    navigator.geolocation.watchPosition(success, error, { enableHighAccuracy: true, maximumAge: 0 });
} else {
    document.getElementById('status').innerText = 'Geolocation not supported.';
}
</script>
</body>
</html>
