<?php
require_once "db_connect.php";

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $category = $_POST['category'];
    $description = $_POST['description'];
    $location = $_POST['location'];

    $stmt = $pdo->prepare("INSERT INTO reports (category, description, location) VALUES (?, ?, ?)");
    $stmt->execute([$category, $description, $location]);
    $message = "✅ Report submitted successfully. Thank you for speaking up.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Anonymous GBV Report</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5 col-md-6">
    <div class="card shadow p-4">
      <h3 class="text-center mb-3">Report Gender-Based Violence</h3>
      <?php if ($message): ?>
        <div class="alert alert-success text-center"><?= $message ?></div>
      <?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Category</label>
          <select class="form-select" name="category" required>
            <option value="">Select type</option>
            <option>Physical Abuse</option>
            <option>Sexual Harassment</option>
            <option>Emotional Abuse</option>
            <option>Economic Violence</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea class="form-control" name="description" rows="4" required></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Location</label>
          <input type="text" class="form-control" name="location" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Submit Report</button>
      </form>
    </div>
  </div>
</body>
</html>
