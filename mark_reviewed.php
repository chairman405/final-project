<?php
// mark_reviewed.php
session_start();
require_once __DIR__ . '/db.php';
header('Content-Type: application/json');

if (empty($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(['error'=>'unauthorized']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!isset($data['id'])) {
    http_response_code(400);
    echo json_encode(['error'=>'missing id']);
    exit;
}
$id = $data['id'];

// Update reviewed flag
$stmt = $pdo->prepare("UPDATE reports SET reviewed = 1, reviewed_at = NOW() WHERE id = :id");
$stmt->execute([':id'=>$id]);
echo json_encode(['ok'=>true]);
