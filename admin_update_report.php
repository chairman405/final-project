<?php
require 'db_connect.php';

$id = $_GET['id'] ?? null;
if (!$id) die("Invalid ID");

$stmt = $pdo->prepare("SELECT * FROM reports WHERE id = ?");
$stmt->execute([$id]);
$report = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['update'])) {
    $status = $_POST['status'];
    $update = $pdo->prepare("UPDATE reports SET status=? WHERE id=?");
    $update->execute([$status, $id]);
    header("Location: admin_dashboard.php");
    exit;
  } elseif (isset($_POST['delete'])) {
    $pdo->prepare("DELETE FROM reports WHERE id=?")->execute([$id]);
    header("Location: admin_dashboard.php");
    exit;
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Report</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <nav class="navbar px-4">
  <span class="navbar-brand">📍 GBV Reports Management (Admin)</span>
  <a href="admin_dashboard.php" class="btn btn-back">⬅ Back to Dashboard</a>
</nav>
  <div class="container">
    <div class="card p-4">
      <h3>Manage Report #<?= $report['id'] ?></h3>
      <p><strong>Category:</strong> <?= htmlspecialchars($report['category']) ?></p>
      <p><strong>Description:</strong> <?= htmlspecialchars($report['description']) ?></p>
      <p><strong>Status:</strong> <?= htmlspecialchars($report['status']) ?></p>
      <p><strong>Emergency:</strong> <?= $report['need_emergency_help'] ? '🚨 Yes' : 'No' ?></p>
      <p><strong>Contact:</strong> <?= $report['contact_number'] ?: 'Anonymous' ?></p>

      <form method="POST">
        <div class="mb-3">
          <label for="status" class="form-label">Update Status</label>
          <select name="status" id="status" class="form-select">
            <option <?= $report['status']=='Pending' ? 'selected' : '' ?>>Pending</option>
            <option <?= $report['status']=='In Progress' ? 'selected' : '' ?>>In Progress</option>
            <option <?= $report['status']=='Resolved' ? 'selected' : '' ?>>Resolved</option>
          </select>
        </div>
        <button type="submit" name="update" class="btn btn-success">Update</button>
        <button type="submit" name="delete" class="btn btn-danger" onclick="return confirm('Delete this report?')">Delete</button>
        <a href="admin_dashboard.php" class="btn btn-secondary">Cancel</a>
      </form>
    </div>
  </div>
</body>
</html>
