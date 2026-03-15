<?php
// api/save-check.php

header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON']);
    exit;
}

// Minimal validation
$area   = trim($data['area']   ?? '');
$by     = trim($data['by']     ?? '');
$status = $data['status']      ?? '';
$notes  = trim($data['notes']  ?? '');
$source = $data['source']      ?? 'admin';   // admin / staff / public / qr

if (empty($area) || empty($by) || empty($status)) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields']);
    exit;
}

$allowed_status = ['Compliant', 'Warning', 'Non-Compliant'];
if (!in_array($status, $allowed_status, true)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid status value']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO hygiene_checks 
        (area, checked_by, status, notes, created_from, ip_address)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $area,
        $by,
        $status,
        $notes ?: null,
        $source,
        $_SERVER['REMOTE_ADDR'] ?? null
    ]);

    echo json_encode([
        'success' => true,
        'id'      => $pdo->lastInsertId(),
        'message' => 'Check saved successfully'
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'error'   => 'Database error',
        'message' => $e->getMessage()
    ]);
}