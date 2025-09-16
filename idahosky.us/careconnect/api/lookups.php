<?php
// Filename: careconnect/api/lookups.php
// Description: Provides lists of data for populating dropdown menus.

header('Content-Type: application/json');
require_once '../../config/database.php';

try {
    // For now, this API has one function: get all active payer types.
    // It can be expanded in the future if other lookup lists are needed.
    
    $stmt = $pdo->query("SELECT id, payer_name FROM payer_types WHERE is_active = 1 ORDER BY payer_name");
    $payers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'data' => ['payers' => $payers]]);

} catch (Exception $e) {
    http_response_code(500);
    error_log("API Error in lookups.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while fetching lookup data: ' . $e->getMessage()]);
}

