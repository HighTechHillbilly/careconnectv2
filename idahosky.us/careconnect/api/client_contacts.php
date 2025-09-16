<?php
// Filename: careconnect/api/client_contacts.php
// Description: Handles all CRUD operations for client contacts

header('Content-Type: application/json');
require_once '../config/database.php';  // FIXED: Correct path (was ../config/database.php)

// Check authentication
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            $client_id = $_GET['client_id'] ?? null;
            if (!$client_id) {
                echo json_encode(['success' => false, 'message' => 'Client ID is required.']);
                exit;
            }
            $stmt = $pdo->prepare("SELECT * FROM client_contacts WHERE client_id = ? ORDER BY is_emergency_contact DESC, last_name ASC");
            $stmt->execute([$client_id]);
            $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $contacts]);
            break;

        case 'POST':
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($data['client_id']) || !isset($data['first_name']) || !isset($data['last_name'])) {
                echo json_encode(['success' => false, 'message' => 'Required fields missing.']);
                exit;
            }
            
            $sql = "INSERT INTO client_contacts (
                client_id, first_name, last_name, relationship, 
                phone, email, address, is_emergency_contact, 
                is_authorized_contact, can_receive_updates, notes
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $data['client_id'],
                $data['first_name'],
                $data['last_name'],
                $data['relationship'] ?? null,
                $data['phone'] ?? null,
                $data['email'] ?? null,
                $data['address'] ?? null,
                isset($data['is_emergency_contact']) ? 1 : 0,
                isset($data['is_authorized_contact']) ? 1 : 0,
                isset($data['can_receive_updates']) ? 1 : 0,
                $data['notes'] ?? null
            ]);
            
            echo json_encode(['success' => true, 'message' => 'Contact added successfully.', 'id' => $pdo->lastInsertId()]);
            break;
        
        case 'PUT':
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $_GET['id'] ?? $data['id'] ?? null;
            
            if (!$id) {
                echo json_encode(['success' => false, 'message' => 'Contact ID is required.']);
                exit;
            }
            
            $sql = "UPDATE client_contacts SET 
                first_name = ?, last_name = ?, relationship = ?, 
                phone = ?, email = ?, address = ?, 
                is_emergency_contact = ?, is_authorized_contact = ?, 
                can_receive_updates = ?, notes = ?
                WHERE id = ?";
                
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $data['first_name'],
                $data['last_name'],
                $data['relationship'] ?? null,
                $data['phone'] ?? null,
                $data['email'] ?? null,
                $data['address'] ?? null,
                isset($data['is_emergency_contact']) ? 1 : 0,
                isset($data['is_authorized_contact']) ? 1 : 0,
                isset($data['can_receive_updates']) ? 1 : 0,
                $data['notes'] ?? null,
                $id
            ]);
            
            echo json_encode(['success' => true, 'message' => 'Contact updated successfully.']);
            break;
            
        case 'DELETE':
            $id = $_GET['id'] ?? null;
            
            if (!$id) {
                echo json_encode(['success' => false, 'message' => 'Contact ID is required.']);
                exit;
            }
            
            $stmt = $pdo->prepare("DELETE FROM client_contacts WHERE id = ?");
            $stmt->execute([$id]);
            
            echo json_encode(['success' => true, 'message' => 'Contact deleted successfully.']);
            break;

        default:
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    error_log("API Error in client_contacts.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
}
?>