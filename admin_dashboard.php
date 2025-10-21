<?php
require 'db_connect.php';

// Fetch reports
$stmt = $pdo->query("SELECT * FROM reports ORDER BY created_at DESC");
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard | GBV Reporting System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6f9;
      overflow-x: hidden;
    }
    .sidebar {
      height: 100vh;
      background: #2c3e50;
      color: white;
      position: fixed;
      top: 0;
      left: 0;
      width: 250px;
      padding-top: 30px;
    }
    .sidebar h3 {
      text-align: center;
      margin-bottom: 30px;
      font-weight: 600;
    }
    .sidebar a {
      color: white;
      display: block;
      padding: 12px 25px;
      text-decoration: none;
      transition: background 0.2s;
    }
    .sidebar a:hover {
      background: #1abc9c;
    }
    .main {
      margin-left: 260px;
      padding: 30px;
    }
    .card {
      border-radius: 12px;
    }
    .table {
      background: white;
      border-radius: 12px;
      overflow: hidden;
    }
    .status-btn {
      border: none;
      border-radius: 20px;
      padding: 5px 12px;
      font-size: 0.85rem;
      color: #fff;
    }
    .status-pending { background: orange; }
    .status-progress { background: #3498db; }
    .status-resolved { background: #2ecc71; }
    .btn-manage {
      background: #1abc9c;
      color: #fff;
      border: none;
    }
    .btn-manage:hover {
      background: #16a085;
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h3>👩‍💼 Admin Panel</h3>
  <a href="admin_dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="admin_map_view.php"><i class="bi bi-geo-alt"></i> Map View</a>
  <a href="admin_reports.php"><i class="bi bi-journal-text"></i> Reports</a>
  <a href="admin_logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main">
  <h2 class="mb-4">📊 Overview</h2>

  <div class="row mb-4">
    <div class="col-md-3">
      <div class="card p-3 text-center">
        <h5>Total Reports</h5>
        <h3><?= count($reports) ?></h3>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 text-center">
        <h5>Pending</h5>
        <h3>
          <?= $pdo->query("SELECT COUNT(*) FROM reports WHERE status='Pending'")->fetchColumn(); ?>
        </h3>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 text-center">
        <h5>Resolved</h5>
        <h3>
          <?= $pdo->query("SELECT COUNT(*) FROM reports WHERE status='Resolved'")->fetchColumn(); ?>
        </h3>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 text-center">
        <h5>Emergency Alerts</h5>
        <h3>
          <?= $pdo->query("SELECT COUNT(*) FROM reports WHERE need_emergency_help=1")->fetchColumn(); ?>
        </h3>
      </div>
    </div>
  </div>

  <div class="card p-3">
    <h4 class="mb-3">Recent Reports</h4>
    <table class="table table-striped align-middle">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Category</th>
          <th>Description</th>
          <th>Status</th>
          <th>Emergency</th>
          <th>Contact</th>
          <th>Location</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($reports as $r): ?>
        <tr>
          <td><?= $r['id'] ?></td>
          <td><?= htmlspecialchars($r['category']) ?></td>
          <td><?= substr($r['description'], 0, 50) ?>...</td>
          <td>
            <span class="status-btn 
              <?= $r['status']=='Pending' ? 'status-pending' : ($r['status']=='In Progress' ? 'status-progress' : 'status-resolved') ?>">
              <?= $r['status'] ?>
            </span>
          </td>
          <td><?= $r['need_emergency_help'] ? '🚨 Yes' : 'No' ?></td>
          <td><?= $r['contact_number'] ?: 'Anonymous' ?></td>
          <td>
            <?php if ($r['latitude'] && $r['longitude']): ?>
              <a href="https://www.google.com/maps?q=<?= $r['latitude'] ?>,<?= $r['longitude'] ?>" target="_blank">
                View Map
              </a>
            <?php else: ?>N/A<?php endif; ?>
          </td>
          <td>
            <a href="admin_update_report.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-manage">
              <i class="bi bi-pencil"></i> Manage
            </a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
