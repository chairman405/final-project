<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GBV Anonymous Reporting System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #6a11cb, #2575fc);
      color: white;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    header {
      padding: 20px;
      text-align: center;
      font-weight: 700;
      font-size: 1.8rem;
      letter-spacing: 1px;
    }
    .main-content {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .home-container {
      background: rgba(255,255,255,0.1);
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
      max-width: 700px;
      width: 90%;
      text-align: center;
    }
    .btn-custom {
      border-radius: 30px;
      font-weight: 600;
      padding: 10px 25px;
      margin: 10px;
    }
    .emergency-section {
      background-color: rgba(0, 0, 0, 0.1);
      padding: 30px;
      border-radius: 15px;
      margin-top: 40px;
      color: white;
    }
    .emergency-section h4 {
      font-weight: bold;
    }
    footer {
      text-align: center;
      padding: 15px;
      font-size: 0.9rem;
      color: #ddd;
    }
    .hotline-btn {
      display: inline-block;
      margin: 10px;
      padding: 10px 20px;
      border-radius: 30px;
      color: white;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s ease;
    }
    .hotline-btn:hover {
      opacity: 0.9;
    }
    .btn-police { background: #e53935; }
    .btn-ambulance { background: #43a047; }
    .btn-gbv { background: #1e88e5; }
  </style>
</head>
<body>

<header>
  🛡️ GBV Anonymous Reporting System
</header>

<div class="main-content">
  <div class="home-container">
    <h2 class="mb-3">Report Gender-Based Violence Safely</h2>
    <p class="lead mb-4">
      Empowering survivors and witnesses to report incidents safely, anonymously, and get timely help.
    </p>

    <div>
      <a href="public_report.php" class="btn btn-success btn-custom">📝 Submit a Report</a>
      <a href="track_report.php" class="btn btn-info btn-custom">🔍 Track Report</a>
      <a href="admin_login.php" class="btn btn-light btn-custom">👩‍💼 Admin Login</a>
    </div>

    <!-- Emergency Section -->
    <div class="emergency-section mt-5">
      <h4>🚨 Need Immediate Assistance?</h4>
      <p>If you or someone nearby is in danger, contact emergency services right now.</p>

      <div>
        <a href="tel:999" class="hotline-btn btn-police">🚓 Call Police (999)</a>
        <a href="tel:911" class="hotline-btn btn-ambulance">🚑 Ambulance (911)</a>
        <a href="tel:1195" class="hotline-btn btn-gbv">📞 GBV Helpline (1195)</a>
      </div>

      <p class="mt-3 text-light">
        You can also provide your location in the report form to help responders reach you faster.
      </p>
    </div>
  </div>
</div>

<footer>
  &copy; <?= date('Y'); ?> Safe Voices Initiative — All Rights Reserved.
</footer>

</body>
</html>
