<?php
require 'db_connect.php';

function generateTrackingCode($length = 8) {
    return strtoupper(substr(bin2hex(random_bytes($length)), 0, $length));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $location = trim($_POST['location']);
    $contact_number = trim($_POST['contact_number']);
    $preferred_contact_method = trim($_POST['preferred_contact_method']);
    $need_emergency_help = isset($_POST['need_emergency_help']) ? 1 : 0;
    $tracking_code = generateTrackingCode();

    if (!empty($category) && !empty($description)) {
        $stmt = $pdo->prepare("INSERT INTO reports 
            (tracking_code, category, description, location, contact_number, preferred_contact_method, need_emergency_help, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')");
        $stmt->execute([
            $tracking_code, $category, $description, $location,
            $contact_number, $preferred_contact_method, $need_emergency_help
        ]);

        echo "<script>alert('✅ Report submitted successfully!\\nYour Tracking Code: $tracking_code'); 
              window.location.href='track_report.php';</script>";
    } else {
        echo "<script>alert('Please fill in required fields.'); window.history.back();</script>";
    }
} else {
    header("Location: public_report.php");
    exit;
}
?>
