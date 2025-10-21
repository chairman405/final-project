<?php
// view_report.php
session_start();
require_once __DIR__ . '/db.php';
header('Content-Type: application/json');

if (empty($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(['error'=>'unauthorized']);
    exit;
}

$id = $_GET['id'] ?? '';
if (!$id) {
    http_response_code(400);
    echo json_encode(['error'=>'missing id']);
    exit;
}

// fetch report
$stmt = $pdo->prepare("SELECT id, encrypted, data, created_at, reviewed FROM reports WHERE id = :id LIMIT 1");
$stmt->execute([':id'=>$id]);
$r = $stmt->fetch();
if (!$r) {
    http_response_code(404);
    echo json_encode(['error'=>'not found']);
    exit;
}

// Return parsed JSON for convenience. Do NOT expose admin secrets.
$data = $r['data'];
// If encrypted flag set, data is the encrypted object (JSON) — we decode it to return an object
if ($r['encrypted']) {
    $decoded = json_decode($data, true);
    echo json_encode(['id'=>$r['id'],'encrypted'=>true,'data'=>$decoded,'created_at'=>$r['created_at'],'reviewed'=>$r['reviewed']]);
} else {
    // if not encrypted, include parsed JSON if possible
    $parsed = json_decode($data, true);
    echo json_encode(['id'=>$r['id'],'encrypted'=>false,'data'=> $parsed !== null ? $parsed : $data,'created_at'=>$r['created_at'],'reviewed'=>$r['reviewed']]);
}
