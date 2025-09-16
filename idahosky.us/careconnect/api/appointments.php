<?php
// Filename: careconnect/api/appointments.php
// Appointments API - FIXED with correct database field mappings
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

$action = $_GET['action'] ?? 'list';

try {
    switch($action) {
        case 'list':
        case 'get_all':
            // Get all appointments with related data
            $stmt = $pdo->query("
                SELECT 
                    a.*,
                    c.first_name as client_first_name,
                    c.last_name as client_last_name,
                    cg.first_name as caregiver_first_name,
                    cg.last_name as caregiver_last_name,
                    st.name as service_name,
                    st.base_rate as service_rate
                FROM appointments a
                LEFT JOIN clients c ON a.client_id = c.id
                LEFT JOIN caregivers cg ON a.caregiver_id = cg.id
                LEFT JOIN service_types st ON a.service_type_id = st.id
                ORDER BY a.scheduled_date DESC, a.scheduled_start_time DESC
            ");
            $appointments = $stmt->fetchAll();
            
            echo json_encode([
                'success' => true,
                'data' => $appointments
            ]);
            break;
            
        case 'create':
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Calculate duration in minutes
            $start = new DateTime($data['scheduled_date'] . ' ' . $data['scheduled_start_time']);
            $end = new DateTime($data['scheduled_date'] . ' ' . $data['scheduled_end_time']);
            $duration = $start->diff($end);
            $duration_minutes = ($duration->h * 60) + $duration->i;
            
            $stmt = $pdo->prepare("
                INSERT INTO appointments (
                    client_id, caregiver_id, service_type_id,
                    scheduled_date, scheduled_start_time, scheduled_end_time,
                    scheduled_duration_minutes, status, visit_notes,
                    created_at, updated_at
                ) VALUES (
                    :client_id, :caregiver_id, :service_type_id,
                    :scheduled_date, :start_time, :end_time,
                    :duration, 'scheduled', :notes,
                    NOW(), NOW()
                )
            ");
            
            $stmt->execute([
                'client_id' => $data['client_id'],
                'caregiver_id' => $data['caregiver_id'],
                'service_type_id' => $data['service_type_id'],
                'scheduled_date' => $data['scheduled_date'],
                'start_time' => $data['scheduled_start_time'],
                'end_time' => $data['scheduled_end_time'],
                'duration' => $duration_minutes,
                'notes' => $data['visit_notes'] ?? ''
            ]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Appointment created successfully',
                'id' => $pdo->lastInsertId()
            ]);
            break;
            
        case 'update':
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $_GET['id'] ?? $data['id'];
            
            // Calculate duration
            $start = new DateTime($data['scheduled_date'] . ' ' . $data['scheduled_start_time']);
            $end = new DateTime($data['scheduled_date'] . ' ' . $data['scheduled_end_time']);
            $duration = $start->diff($end);
            $duration_minutes = ($duration->h * 60) + $duration->i;
            
            $stmt = $pdo->prepare("
                UPDATE appointments SET
                    client_id = :client_id,
                    caregiver_id = :caregiver_id,
                    service_type_id = :service_type_id,
                    scheduled_date = :scheduled_date,
                    scheduled_start_time = :start_time,
                    scheduled_end_time = :end_time,
                    scheduled_duration_minutes = :duration,
                    status = :status,
                    visit_notes = :notes,
                    updated_at = NOW()
                WHERE id = :id
            ");
            
            $stmt->execute([
                'id' => $id,
                'client_id' => $data['client_id'],
                'caregiver_id' => $data['caregiver_id'],
                'service_type_id' => $data['service_type_id'],
                'scheduled_date' => $data['scheduled_date'],
                'start_time' => $data['scheduled_start_time'],
                'end_time' => $data['scheduled_end_time'],
                'duration' => $duration_minutes,
                'status' => $data['status'] ?? 'scheduled',
                'notes' => $data['visit_notes'] ?? ''
            ]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Appointment updated successfully'
            ]);
            break;
            
        case 'delete':
            $id = $_GET['id'];
            $stmt = $pdo->prepare("DELETE FROM appointments WHERE id = ?");
            $stmt->execute([$id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Appointment deleted successfully'
            ]);
            break;
            
        case 'get':
            $id = $_GET['id'];
            $stmt = $pdo->prepare("
                SELECT a.*, 
                    c.first_name as client_first_name,
                    c.last_name as client_last_name,
                    cg.first_name as caregiver_first_name,
                    cg.last_name as caregiver_last_name,
                    st.name as service_name
                FROM appointments a
                LEFT JOIN clients c ON a.client_id = c.id
                LEFT JOIN caregivers cg ON a.caregiver_id = cg.id
                LEFT JOIN service_types st ON a.service_type_id = st.id
                WHERE a.id = ?
            ");
            $stmt->execute([$id]);
            $appointment = $stmt->fetch();
            
            echo json_encode([
                'success' => true,
                'data' => $appointment
            ]);
            break;
            
        default:
            echo json_encode([
                'success' => false,
                'message' => 'Invalid action'
            ]);
    }
    
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error',
        'error' => $e->getMessage()
    ]);
}
?>