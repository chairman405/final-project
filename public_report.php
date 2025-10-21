<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Submit Anonymous GBV Report</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <style>
    body {
      background: #f4f6f9;
      font-family: 'Poppins', sans-serif;
      padding-top: 40px;
    }
    .report-box {
      background: white;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      padding: 30px;
      max-width: 800px;
      margin: auto;
    }
    h2 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 30px;
    }
    #map {
      height: 300px;
      border-radius: 12px;
      margin-top: 10px;
    }
    .form-check-label {
      font-weight: 500;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="report-box">
    <h2>📝 Submit an Anonymous Report</h2>
    <p class="text-muted text-center">
      Your identity will remain completely confidential. Please provide as much detail as possible.
    </p>

    <form action="report_submit.php" method="POST">
      <!-- Category -->
      <div class="mb-3">
        <label class="form-label">Type of Incident</label>
        <select name="category" class="form-select" required>
          <option value="">-- Select --</option>
          <option>Physical Assault</option>
          <option>Sexual Harassment</option>
          <option>Domestic Violence</option>
          <option>Emotional Abuse</option>
          <option>Other</option>
        </select>
      </div>

      <!-- Description -->
      <div class="mb-3">
        <label class="form-label">Incident Description</label>
        <textarea name="description" class="form-control" rows="4" placeholder="Describe what happened..." required></textarea>
      </div>

      <!-- Map for Location -->
      <div class="mb-3">
        <label class="form-label">Incident Location (optional)</label>
        <div id="map"></div>
        <input type="hidden" id="latitude" name="latitude">
        <input type="hidden" id="longitude" name="longitude">
      </div>

      <!-- Contact Info -->
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Contact Number (optional)</label>
          <input type="text" name="contact_number" class="form-control" placeholder="e.g. +254712345678">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Preferred Contact Method</label>
          <select name="preferred_contact_method" class="form-select">
            <option value="None">None</option>
            <option value="Call">Call</option>
            <option value="SMS">SMS</option>
            <option value="WhatsApp">WhatsApp</option>
          </select>
        </div>
      </div>

      <!-- Emergency Help -->
      <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" value="1" id="need_help" name="need_emergency_help">
        <label class="form-check-label" for="need_help">
          🚨 I need immediate help — contact emergency responders.
        </label>
      </div>

      <!-- Submit -->
      <div class="text-center">
        <button type="submit" class="btn btn-primary px-5 py-2">Submit Report</button>
        <a href="index.php" class="btn btn-outline-secondary px-4 py-2">Cancel</a>
      </div>
    </form>
  </div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  // Initialize map
  const map = L.map('map').setView([0.0236, 37.9062], 6); // Default: Kenya

  // Add OpenStreetMap tiles
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 18,
    attribution: '&copy; OpenStreetMap contributors'
  }).addTo(map);

  let marker;

  // Try to get user's current location
  map.locate({ setView: true, maxZoom: 13 });

  map.on('locationfound', function(e) {
    if (!marker) {
      marker = L.marker(e.latlng).addTo(map)
        .bindPopup("📍 Your Current Location").openPopup();
    }
    document.getElementById('latitude').value = e.latitude;
    document.getElementById('longitude').value = e.longitude;
  });

  map.on('click', function(e) {
    if (marker) map.removeLayer(marker);
    marker = L.marker(e.latlng).addTo(map)
      .bindPopup("Incident Location Selected").openPopup();

    document.getElementById('latitude').value = e.latlng.lat;
    document.getElementById('longitude').value = e.latlng.lng;
  });
</script>

</body>
</html>
