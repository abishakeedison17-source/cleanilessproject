<?php
// api/get-reports.php

header('Content-Type: application/json');
require_once 'db.php';

try {
    $stmt = $pdo->query("
        SELECT 
            id,
            DATE_FORMAT(check_date, '%Y-%m-%d %H:%i') AS date,
            area,
            checked_by AS `by`,
            status,
            notes,
            created_from
        FROM hygiene_checks
        ORDER BY check_date DESC
        LIMIT 500
    ");

    $records = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'records' => $records,
        'count'   => count($records)
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}