<?php
// Filename: careconnect/api/service_types.php
// Service Types API for dropdown population
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

// AUTHENTICATION CHECK TEMPORARILY DISABLED
/* 
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}
*/

try {
    // Get all active service types
    $stmt = $pdo->query("
        SELECT 
            id,
            name,
            description,
            base_rate,
            billing_increment_minutes,
            requires_certification,
            is_active
        FROM service_types
        WHERE is_active = 1
        ORDER BY name ASC
    ");
    
    $serviceTypes = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'data' => $serviceTypes
    ]);
    
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error',
        'error' => $e->getMessage()
    ]);
}
?>