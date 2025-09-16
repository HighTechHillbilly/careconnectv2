<?php
/*
    Document: medications.php
    Path: /public_html/careconnect/api/medications.php
    Purpose: RESTful API endpoint for CareConnect v2 medications management
    Created: 2025-09-12
    Description: Handles all CRUD operations for medications table
    Database: e054cb5_careconnect_db.medications
    Methods: GET, POST, PUT, DELETE
    Dependencies: PDO, clients table (for validation)
*/

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Database connection using config file
require_once '../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

try {
    switch($method) {
        case 'GET':
            if ($id) {
                // Get single medication
                $stmt = $pdo->prepare("
                    SELECT m.*, 
                           CONCAT(c.first_name, ' ', c.last_name) as client_name 
                    FROM medications m 
                    LEFT JOIN clients c ON m.client_id = c.id 
                    WHERE m.id = ?
                ");
                $stmt->execute([$id]);
                $medication = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($medication) {
                    echo json_encode(['success' => true, 'data' => $medication]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Medication not found']);
                }
            } else {
                // Get all medications
                $stmt = $pdo->query("
                    SELECT m.id, m.client_id, m.medication_name, m.dosage, m.frequency, 
                           m.route, m.prescribing_doctor, m.start_date, m.end_date, 
                           m.is_active, m.notes, m.pharmacy, m.created_at, m.updated_at,
                           CONCAT(c.first_name, ' ', c.last_name) as client_name 
                    FROM medications m 
                    LEFT JOIN clients c ON m.client_id = c.id 
                    ORDER BY m.medication_name
                ");
                $medications = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode([
                    'success' => true, 
                    'data' => $medications, 
                    'count' => count($medications),
                    'timestamp' => date('Y-m-d H:i:s')
                ]);
            }
            break;

        case 'POST':
            // Add new medication
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['medication_name']) || !isset($input['client_id'])) {
                echo json_encode(['success' => false, 'message' => 'Missing required fields: medication_name and client_id']);
                break;
            }

            // Validate client exists
            $stmt = $pdo->prepare("SELECT id FROM clients WHERE id = ?");
            $stmt->execute([$input['client_id']]);
            if (!$stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Client not found']);
                break;
            }

            $stmt = $pdo->prepare("
                INSERT INTO medications (
                    client_id, medication_name, dosage, frequency, route, 
                    prescribing_doctor, start_date, end_date, is_active, notes, pharmacy
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $input['client_id'],
                $input['medication_name'],
                $input['dosage'] ?? null,
                $input['frequency'] ?? null,
                $input['route'] ?? null,
                $input['prescribing_doctor'] ?? null,
                $input['start_date'] ?? null,
                $input['end_date'] ?? null,
                isset($input['is_active']) ? (int)$input['is_active'] : 1,
                $input['notes'] ?? null,
                $input['pharmacy'] ?? null
            ]);
            
            $newId = $pdo->lastInsertId();
            echo json_encode([
                'success' => true, 
                'message' => 'Medication added successfully', 
                'id' => $newId
            ]);
            break;

        case 'PUT':
            // Update medication
            if (!$id) {
                echo json_encode(['success' => false, 'message' => 'Medication ID is required']);
                break;
            }

            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                echo json_encode(['success' => false, 'message' => 'Invalid JSON data']);
                break;
            }

            // Check if medication exists
            $stmt = $pdo->prepare("SELECT id FROM medications WHERE id = ?");
            $stmt->execute([$id]);
            if (!$stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Medication not found']);
                break;
            }

            // Validate client exists if client_id is being updated
            if (isset($input['client_id'])) {
                $stmt = $pdo->prepare("SELECT id FROM clients WHERE id = ?");
                $stmt->execute([$input['client_id']]);
                if (!$stmt->fetch()) {
                    echo json_encode(['success' => false, 'message' => 'Client not found']);
                    break;
                }
            }

            $stmt = $pdo->prepare("
                UPDATE medications SET 
                    client_id = ?, medication_name = ?, dosage = ?, frequency = ?, 
                    route = ?, prescribing_doctor = ?, start_date = ?, end_date = ?, 
                    is_active = ?, notes = ?, pharmacy = ?
                WHERE id = ?
            ");
            
            $stmt->execute([
                $input['client_id'] ?? null,
                $input['medication_name'] ?? '',
                $input['dosage'] ?? null,
                $input['frequency'] ?? null,
                $input['route'] ?? null,
                $input['prescribing_doctor'] ?? null,
                $input['start_date'] ?? null,
                $input['end_date'] ?? null,
                isset($input['is_active']) ? (int)$input['is_active'] : 1,
                $input['notes'] ?? null,
                $input['pharmacy'] ?? null,
                $id
            ]);
            
            echo json_encode(['success' => true, 'message' => 'Medication updated successfully']);
            break;

        case 'DELETE':
            // Delete medication
            if (!$id) {
                echo json_encode(['success' => false, 'message' => 'Medication ID is required']);
                break;
            }

            // Check if medication exists
            $stmt = $pdo->prepare("SELECT medication_name FROM medications WHERE id = ?");
            $stmt->execute([$id]);
            $medication = $stmt->fetch();
            
            if (!$medication) {
                echo json_encode(['success' => false, 'message' => 'Medication not found']);
                break;
            }

            $stmt = $pdo->prepare("DELETE FROM medications WHERE id = ?");
            $stmt->execute([$id]);
            
            echo json_encode([
                'success' => true, 
                'message' => 'Medication "' . $medication['medication_name'] . '" deleted successfully'
            ]);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            break;
    }

} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
} catch(Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}
?>