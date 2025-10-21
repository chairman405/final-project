<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Track Your GBV Report</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f2f4f8;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .track-box {
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      padding: 30px;
      max-width: 500px;
      width: 100%;
    }
    h2 {
      text-align: center;
      color: #343a40;
    }
  </style>
</head>
<body>

<div class="track-box">
  <h2>🔍 Track Your Report</h2>
  <p class="text-muted text-center mb-4">Enter your tracking code to check your report’s status.</p>

  <form action="check_status.php" method="POST">
    <div class="mb-3">
      <label for="tracking_code" class="form-label">Tracking Code</label>
      <input type="text" name="tracking_code" id="tracking_code" class="form-control" placeholder="e.g. ABX7T2Q9" required>
    </div>
    <div class="text-center">
      <button type="submit" class="btn btn-primary px-4">Check Status</button>
    </div>
  </form>

  <div class="text-center mt-3">
    <a href="public_report.php" class="text-decoration-none">Submit a new report</a>
  </div>
</div>

</body>
</html>
