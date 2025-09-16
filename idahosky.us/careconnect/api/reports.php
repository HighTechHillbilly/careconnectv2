<?php
// Filename: careconnect/api/reports.php
// Handles fetching data for all system reports - AUTH TEMPORARILY DISABLED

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

$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'get_client_roster':
            $stmt = $pdo->query("
                SELECT first_name, last_name, phone, address_line1, city, state, zip_code, status 
                FROM clients 
                ORDER BY last_name, first_name
            ");
            $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $clients]);
            break;

        case 'get_caregiver_roster':
            $stmt = $pdo->query("
                SELECT first_name, last_name, phone, email, hire_date, status 
                FROM caregivers 
                ORDER BY last_name, first_name
            ");
            $caregivers = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $caregivers]);
            break;
            
        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid report action specified.']);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    error_log("API Error in reports.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while generating the report: ' . $e->getMessage()]);
}
?>