<?php
require 'db_connect.php';

// Filters
$statusFilter = $_GET['status'] ?? '';
$categoryFilter = $_GET['category'] ?? '';

// Base query
$query = "SELECT * FROM reports WHERE 1";
$params = [];

if ($statusFilter) {
  $query .= " AND status = ?";
  $params[] = $statusFilter;
}
if ($categoryFilter) {
  $query .= " AND category = ?";
  $params[] = $categoryFilter;
}

$query .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch unique categories for the filter dropdown
$categories = $pdo->query("SELECT DISTINCT category FROM reports")->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Reports | Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <style>
    body {
      background-color: #f4f6f9;
      font-family: 'Poppins', sans-serif;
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
      background: white;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .table {
      margin-top: 15px;
    }
    .status-badge {
      border-radius: 20px;
      padding: 5px 10px;
      font-size: 0.8rem;
      color: #fff;
    }
    .status-Pending { background: orange; }
    .status-InProgress { background: #3498db; }
    .status-Resolved { background: #2ecc71; }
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
  <a href="admin_reports.php" class="bg-success"><i class="bi bi-journal-text"></i> Reports</a>
  <a href="admin_logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main">
  <h2 class="mb-4">📁 Manage Reports</h2>

  <!-- Filters -->
  <div class="card p-4 mb-4">
    <form method="GET" class="row g-3">
      <div class="col-md-4">
        <label class="form-label">Filter by Status</label>
        <select name="status" class="form-select">
          <option value="">All</option>
          <option value="Pending" <?= $statusFilter == 'Pending' ? 'selected' : '' ?>>Pending</option>
          <option value="In Progress" <?= $statusFilter == 'In Progress' ? 'selected' : '' ?>>In Progress</option>
          <option value="Resolved" <?= $statusFilter == 'Resolved' ? 'selected' : '' ?>>Resolved</option>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">Filter by Category</label>
        <select name="category" class="form-select">
          <option value="">All</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= htmlspecialchars($c) ?>" <?= $categoryFilter == $c ? 'selected' : '' ?>><?= htmlspecialchars($c) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-4 align-self-end">
        <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
      </div>
    </form>
  </div>

  <!-- Reports Table -->
  <div class="card p-3">
    <h4>All Reports (<?= count($reports) ?>)</h4>
    <table class="table table-striped align-middle">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Category</th>
          <th>Description</th>
          <th>Status</th>
          <th>Emergency</th>
          <th>Contact</th>
          <th>Date</th>
          <th>Location</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($reports as $r): ?>
          <tr>
            <td><?= $r['id'] ?></td>
            <td><?= htmlspecialchars($r['category']) ?></td>
            <td><?= substr($r['description'], 0, 50) ?>...</td>
            <td>
              <span class="status-badge status-<?= str_replace(' ', '', $r['status']) ?>">
                <?= htmlspecialchars($r['status']) ?>
              </span>
            </td>
            <td><?= $r['need_emergency_help'] ? '🚨 Yes' : 'No' ?></td>
            <td><?= $r['contact_number'] ?: 'Anonymous' ?></td>
            <td><?= $r['created_at'] ?></td>
            <td>
              <?php if ($r['latitude'] && $r['longitude']): ?>
                <a href="https://www.google.com/maps?q=<?= $r['latitude'] ?>,<?= $r['longitude'] ?>" target="_blank">View</a>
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
