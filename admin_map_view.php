<?php
require 'db_connect.php';

// Fetch all reports
$stmt = $pdo->query("SELECT id, category, description, latitude, longitude, status, contact_number, need_emergency_help, created_at 
                     FROM reports WHERE latitude IS NOT NULL AND longitude IS NOT NULL");
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reports Map View | Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <style>
    body {
      background-color: #f4f6f9;
      font-family: 'Poppins', sans-serif;
    }
    #map {
      height: 90vh;
      width: 100%;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      margin-top: 20px;
    }
    .navbar {
      background: #2c3e50;
    }
    .navbar-brand {
      color: #fff !important;
      font-weight: 600;
      font-size: 1.3rem;
    }
    .btn-back {
      background: #1abc9c;
      border: none;
      color: #fff;
      font-weight: 500;
    }
    .btn-back:hover {
      background: #16a085;
    }
  </style>
</head>
<body>

<nav class="navbar px-4">
  <span class="navbar-brand">📍 GBV Reports Map (Admin)</span>
  <a href="admin_dashboard.php" class="btn btn-back">⬅ Back to Dashboard</a>
</nav>

<div class="container-fluid">
  <div id="map"></div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  const map = L.map('map').setView([0.0236, 37.9062], 6); // Center on Kenya

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 18,
    attribution: '&copy; OpenStreetMap contributors'
  }).addTo(map);

  const reports = <?= json_encode($reports) ?>;

  reports.forEach(r => {
    if (!r.latitude || !r.longitude) return;

    let color = 'blue';
    if (r.status === 'Pending') color = 'orange';
    if (r.status === 'Resolved') color = 'green';
    if (r.need_emergency_help == 1) color = 'red';

    const marker = L.circleMarker([r.latitude, r.longitude], {
      color: color,
      radius: 10,
      fillOpacity: 0.9
    }).addTo(map);

    const popup = `
      <b>${r.category}</b><br>
      ${r.description ? r.description.substring(0, 100) + '...' : 'No details'}<br>
      <b>Status:</b> ${r.status}<br>
      ${r.contact_number ? `<b>Contact:</b> ${r.contact_number}<br>` : ''}
      <b>Emergency Help:</b> ${r.need_emergency_help == 1 ? '🚨 Yes' : 'No'}<br>
      <b>Reported:</b> ${r.created_at}<br>
      <a href="https://www.google.com/maps?q=${r.latitude},${r.longitude}" target="_blank">
        View on Google Maps
      </a>
    `;

    marker.bindPopup(popup);
  });
</script>

</body>
</html>
