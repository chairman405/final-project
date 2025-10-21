<?php
// download_report.php
session_start();
require_once __DIR__ . '/db.php';

if (empty($_SESSION['admin_id'])) {
    http_response_code(403);
    exit('Forbidden');
}

$id = $_GET['id'] ?? '';
if (!$id) { http_response_code(400); exit('Missing id'); }

$stmt = $pdo->prepare("SELECT id, encrypted, data, created_at FROM reports WHERE id = :id LIMIT 1");
$stmt->execute([':id'=>$id]);
$r = $stmt->fetch();
if (!$r) { http_response_code(404); exit('Not found'); }

$fname = 'report-' . preg_replace('/[^A-Za-z0-9_\-]/','_', $r['id']) . '.json';
header('Content-Type: application/json');
header('Content-Disposition: attachment; filename="'.$fname.'"');

$out = [
  'id' => $r['id'],
  'encrypted' => (bool)$r['encrypted'],
  'created_at' => $r['created_at'],
  'data' => json_decode($r['data'], true) ?? $r['data']
];

echo json_encode($out, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES);
