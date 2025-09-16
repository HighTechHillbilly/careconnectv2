<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

try {
    $stmt = $pdo->query("SHOW COLUMNS FROM appointments");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo json_encode(['columns' => $columns]);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
