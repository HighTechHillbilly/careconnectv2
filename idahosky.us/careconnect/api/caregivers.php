<?php
// Filename: careconnect/api/caregivers.php
// Fixed version - uses correct column names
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
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        if (isset($_GET['id'])) {
            // Get single caregiver with all fields
            $stmt = $pdo->prepare("SELECT * FROM caregivers WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $caregiver = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($caregiver) {
                // Get appointment count
                try {
                    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM appointments WHERE caregiver_id = ?");
                    $stmt->execute([$_GET['id']]);
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    $caregiver['appointment_count'] = $result['count'] ?? 0;
                } catch (Exception $e) {
                    $caregiver['appointment_count'] = 0;
                }
                
                // Get recent appointments with service names
                try {
                    $stmt = $pdo->prepare("
                        SELECT 
                            a.id,
                            a.scheduled_date,
                            a.scheduled_start_time,
                            a.scheduled_end_time,
                            a.status,
                            c.first_name as client_first_name,
                            c.last_name as client_last_name,
                            st.name as service_name
                        FROM appointments a
                        LEFT JOIN clients c ON a.client_id = c.id
                        LEFT JOIN service_types st ON a.service_type_id = st.id
                        WHERE a.caregiver_id = ?
                        ORDER BY a.scheduled_date DESC
                        LIMIT 5
                    ");
                    $stmt->execute([$_GET['id']]);
                    $caregiver['recent_appointments'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
                } catch (Exception $e) {
                    $caregiver['recent_appointments'] = [];
                }
                
                // Get assigned clients
                try {
                    $stmt = $pdo->prepare("
                        SELECT DISTINCT c.id, c.first_name, c.last_name, c.phone
                        FROM clients c
                        INNER JOIN appointments a ON c.id = a.client_id
                        WHERE a.caregiver_id = ?
                        ORDER BY c.last_name, c.first_name
                    ");
                    $stmt->execute([$_GET['id']]);
                    $caregiver['assigned_clients'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
                } catch (Exception $e) {
                    $caregiver['assigned_clients'] = [];
                }
                
                // Get availability if exists
                try {
                    $stmt = $pdo->prepare("
                        SELECT day_of_week, start_time, end_time, is_available
                        FROM caregiver_availability
                        WHERE caregiver_id = ?
                        ORDER BY day_of_week
                    ");
                    $stmt->execute([$_GET['id']]);
                    $caregiver['availability'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
                } catch (Exception $e) {
                    $caregiver['availability'] = [];
                }
                
                echo json_encode(['success' => true, 'data' => $caregiver]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Caregiver not found']);
            }
        } else {
            // Get all caregivers
            $stmt = $pdo->query("SELECT * FROM caregivers ORDER BY last_name, first_name");
            $caregivers = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $caregivers]);
        }
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Create new caregiver
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Generate caregiver ID
        $stmt = $pdo->query("SELECT MAX(id) as max_id FROM caregivers");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $next_id = ($result['max_id'] ?? 0) + 1;
        $caregiver_id = 'CG' . str_pad($next_id, 3, '0', STR_PAD_LEFT);
        
        $sql = "INSERT INTO caregivers (
            caregiver_id, first_name, last_name, date_of_birth, gender, 
            phone, email, address_line1, address_line2, city, state, zip_code,
            hire_date, employment_status, hourly_rate, employment_type,
            certifications, specializations, languages_spoken, 
            background_check_date, drug_test_date, tb_test_date,
            drivers_license_number, drivers_license_expiry,
            status, notes, user_id
        ) VALUES (
            :caregiver_id, :first_name, :last_name, :date_of_birth, :gender,
            :phone, :email, :address_line1, :address_line2, :city, :state, :zip_code,
            :hire_date, :employment_status, :hourly_rate, :employment_type,
            :certifications, :specializations, :languages_spoken,
            :background_check_date, :drug_test_date, :tb_test_date,
            :drivers_license_number, :drivers_license_expiry,
            :status, :notes, 0
        )";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':caregiver_id' => $caregiver_id,
            ':first_name' => $data['first_name'] ?? '',
            ':last_name' => $data['last_name'] ?? '',
            ':date_of_birth' => $data['date_of_birth'] ?? null,
            ':gender' => $data['gender'] ?? null,
            ':phone' => $data['phone'] ?? '',
            ':email' => $data['email'] ?? '',
            ':address_line1' => $data['address_line1'] ?? '',
            ':address_line2' => $data['address_line2'] ?? '',
            ':city' => $data['city'] ?? '',
            ':state' => $data['state'] ?? '',
            ':zip_code' => $data['zip_code'] ?? '',
            ':hire_date' => $data['hire_date'] ?? date('Y-m-d'),
            ':employment_status' => $data['employment_status'] ?? 'full_time',
            ':hourly_rate' => $data['hourly_rate'] ?? null,
            ':employment_type' => $data['employment_type'] ?? 'full-time',
            ':certifications' => $data['certifications'] ?? '',
            ':specializations' => $data['specializations'] ?? '',
            ':languages_spoken' => $data['languages_spoken'] ?? '',
            ':background_check_date' => $data['background_check_date'] ?? null,
            ':drug_test_date' => $data['drug_test_date'] ?? null,
            ':tb_test_date' => $data['tb_test_date'] ?? null,
            ':drivers_license_number' => $data['drivers_license_number'] ?? null,
            ':drivers_license_expiry' => $data['drivers_license_expiry'] ?? null,
            ':status' => $data['status'] ?? 'active',
            ':notes' => $data['notes'] ?? ''
        ]);
        
        echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
    } elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
        // Update caregiver
        $data = json_decode(file_get_contents('php://input'), true);
        $id = $_GET['id'] ?? $data['id'] ?? null;
        
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Caregiver ID required']);
            exit;
        }
        
        $sql = "UPDATE caregivers SET 
            first_name = :first_name,
            last_name = :last_name,
            date_of_birth = :date_of_birth,
            gender = :gender,
            phone = :phone,
            email = :email,
            address_line1 = :address_line1,
            address_line2 = :address_line2,
            city = :city,
            state = :state,
            zip_code = :zip_code,
            hire_date = :hire_date,
            employment_status = :employment_status,
            hourly_rate = :hourly_rate,
            employment_type = :employment_type,
            certifications = :certifications,
            specializations = :specializations,
            languages_spoken = :languages_spoken,
            background_check_date = :background_check_date,
            drug_test_date = :drug_test_date,
            tb_test_date = :tb_test_date,
            drivers_license_number = :drivers_license_number,
            drivers_license_expiry = :drivers_license_expiry,
            status = :status,
            notes = :notes
            WHERE id = :id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':first_name' => $data['first_name'] ?? '',
            ':last_name' => $data['last_name'] ?? '',
            ':date_of_birth' => $data['date_of_birth'] ?? null,
            ':gender' => $data['gender'] ?? null,
            ':phone' => $data['phone'] ?? '',
            ':email' => $data['email'] ?? '',
            ':address_line1' => $data['address_line1'] ?? '',
            ':address_line2' => $data['address_line2'] ?? '',
            ':city' => $data['city'] ?? '',
            ':state' => $data['state'] ?? '',
            ':zip_code' => $data['zip_code'] ?? '',
            ':hire_date' => $data['hire_date'] ?? null,
            ':employment_status' => $data['employment_status'] ?? 'full_time',
            ':hourly_rate' => $data['hourly_rate'] ?? null,
            ':employment_type' => $data['employment_type'] ?? 'full-time',
            ':certifications' => $data['certifications'] ?? '',
            ':specializations' => $data['specializations'] ?? '',
            ':languages_spoken' => $data['languages_spoken'] ?? '',
            ':background_check_date' => $data['background_check_date'] ?? null,
            ':drug_test_date' => $data['drug_test_date'] ?? null,
            ':tb_test_date' => $data['tb_test_date'] ?? null,
            ':drivers_license_number' => $data['drivers_license_number'] ?? null,
            ':drivers_license_expiry' => $data['drivers_license_expiry'] ?? null,
            ':status' => $data['status'] ?? 'active',
            ':notes' => $data['notes'] ?? ''
        ]);
        
        echo json_encode(['success' => true]);
    } elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
        // Delete caregiver
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Caregiver ID required']);
            exit;
        }
        
        $stmt = $pdo->prepare("DELETE FROM caregivers WHERE id = ?");
        $stmt->execute([$id]);
        
        echo json_encode(['success' => true]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>