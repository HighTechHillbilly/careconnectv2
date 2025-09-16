<?php
/*
    Document: clients.php
    Path: /public_html/careconnect/api/clients.php
    Purpose: RESTful API endpoint for CareConnect v2 clients management
    Created: 2025-09-12
    Description: Handles CRUD operations for clients table
    Database: e054cb5_careconnect_db.clients
    Methods: GET, POST, PUT, DELETE
    Dependencies: PDO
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
                // Get single client
                $stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
                $stmt->execute([$id]);
                $client = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($client) {
                    echo json_encode(['success' => true, 'data' => $client]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Client not found']);
                }
            } else {
                // Get all clients
                $stmt = $pdo->query("SELECT * FROM clients ORDER BY first_name, last_name");
                $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode([
                    'success' => true, 
                    'data' => $clients, 
                    'count' => count($clients),
                    'timestamp' => date('Y-m-d H:i:s')
                ]);
            }
            break;

        case 'POST':
            // Add new client
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['first_name']) || !isset($input['last_name'])) {
                echo json_encode(['success' => false, 'message' => 'Missing required fields: first_name and last_name']);
                break;
            }

            $stmt = $pdo->prepare("
                INSERT INTO clients (
                    first_name, last_name, phone, email, address_line1, 
                    city, state, zip_code, emergency_contact_name, emergency_contact_phone,
                    date_of_birth, medical_conditions, status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $input['first_name'],
                $input['last_name'],
                $input['phone'] ?? null,
                $input['email'] ?? null,
                $input['address_line1'] ?? null,
                $input['city'] ?? null,
                $input['state'] ?? null,
                $input['zip_code'] ?? null,
                $input['emergency_contact_name'] ?? null,
                $input['emergency_contact_phone'] ?? null,
                $input['date_of_birth'] ?? null,
                $input['medical_conditions'] ?? null,
                isset($input['status']) ? $input['status'] : 'active'
            ]);
            
            $newId = $pdo->lastInsertId();
            echo json_encode([
                'success' => true, 
                'message' => 'Client added successfully', 
                'id' => $newId
            ]);
            break;

        case 'PUT':
            // Update client
            if (!$id) {
                echo json_encode(['success' => false, 'message' => 'Client ID is required']);
                break;
            }

            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                echo json_encode(['success' => false, 'message' => 'Invalid JSON data']);
                break;
            }

            // Check if client exists
            $stmt = $pdo->prepare("SELECT id FROM clients WHERE id = ?");
            $stmt->execute([$id]);
            if (!$stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Client not found']);
                break;
            }

            $stmt = $pdo->prepare("
                UPDATE clients SET 
                    first_name = ?, last_name = ?, phone = ?, email = ?, 
                    address_line1 = ?, city = ?, state = ?, zip_code = ?,
                    emergency_contact_name = ?, emergency_contact_phone = ?, date_of_birth = ?,
                    medical_conditions = ?, status = ?
                WHERE id = ?
            ");
            
            $stmt->execute([
                $input['first_name'] ?? '',
                $input['last_name'] ?? '',
                $input['phone'] ?? null,
                $input['email'] ?? null,
                $input['address_line1'] ?? null,
                $input['city'] ?? null,
                $input['state'] ?? null,
                $input['zip_code'] ?? null,
                $input['emergency_contact_name'] ?? null,
                $input['emergency_contact_phone'] ?? null,
                $input['date_of_birth'] ?? null,
                $input['medical_conditions'] ?? null,
                isset($input['status']) ? $input['status'] : 'active',
                $id
            ]);
            
            echo json_encode(['success' => true, 'message' => 'Client updated successfully']);
            break;

        case 'DELETE':
            // Delete client
            if (!$id) {
                echo json_encode(['success' => false, 'message' => 'Client ID is required']);
                break;
            }

            // Check if client exists
            $stmt = $pdo->prepare("SELECT first_name, last_name FROM clients WHERE id = ?");
            $stmt->execute([$id]);
            $client = $stmt->fetch();
            
            if (!$client) {
                echo json_encode(['success' => false, 'message' => 'Client not found']);
                break;
            }

            // Check if client has medications (optional)
            $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM medications WHERE client_id = ?");
            $stmt->execute([$id]);
            $medicationCount = $stmt->fetch()['count'] ?? 0;
            
            if ($medicationCount > 0) {
                echo json_encode([
                    'success' => false, 
                    'message' => 'Cannot delete client: ' . $medicationCount . ' medications are associated with this client. Please delete medications first or deactivate the client instead.'
                ]);
                break;
            }

            $stmt = $pdo->prepare("DELETE FROM clients WHERE id = ?");
            $stmt->execute([$id]);
            
            echo json_encode([
                'success' => true, 
                'message' => 'Client "' . $client['first_name'] . ' ' . $client['last_name'] . '" deleted successfully'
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