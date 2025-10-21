<?php
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tracking_code = trim($_POST['tracking_code']);

    $stmt = $pdo->prepare("SELECT * FROM reports WHERE tracking_code = ?");
    $stmt->execute([$tracking_code]);
    $report = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($report) {
        echo "
        <html>
        <head>
          <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
          <title>Report Status</title>
          <style>
            body { background-color: #f8f9fa; padding: 40px; }
            .card { max-width: 600px; margin: auto; border-radius: 12px; }
          </style>
        </head>
        <body>
        <div class='card shadow p-4'>
          <h3 class='text-center mb-3'>Report Status</h3>
          <p><strong>Tracking Code:</strong> {$report['tracking_code']}</p>
          <p><strong>Category:</strong> {$report['category']}</p>
          <p><strong>Description:</strong> " . htmlspecialchars($report['description']) . "</p>
          <p><strong>Submitted:</strong> {$report['submitted_at']}</p>
          <p><strong>Status:</strong> 
            <span class='badge " . 
              ($report['status']=='Resolved' ? 'bg-success' : ($report['status']=='Reviewed' ? 'bg-info' : 'bg-warning')) .
            "'>{$report['status']}</span>
          </p>
          <div class='text-center mt-3'>
            <a href='track_report.php' class='btn btn-outline-primary'>Back</a>
          </div>
        </div>
        </body></html>
        ";
    } else {
        echo "<script>alert('❌ Invalid tracking code. Please check and try again.'); 
              window.location.href='track_report.php';</script>";
    }
} else {
    header("Location: track_report.php");
    exit;
}
?>
