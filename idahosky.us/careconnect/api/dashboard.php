<?php
// PATH: /public_html/idahosky.us/careconnect/api/dashboard.php
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';

$response = [
    'clients' => 0,
    'caregivers' => 0,
    'appointments_today' => 0
];

try {
    // Count active clients
    $stmt = $pdo->query("SELECT COUNT(*) FROM clients WHERE status = 'active'");
    $response['clients'] = (int) $stmt->fetchColumn();

    // Count active caregivers
    $stmt = $pdo->query("SELECT COUNT(*) FROM caregivers WHERE status = 'active'");
    $response['caregivers'] = (int) $stmt->fetchColumn();

    // Count today's appointments (using scheduled_date)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE scheduled_date = CURDATE()");
    $stmt->execute();
    $response['appointments_today'] = (int) $stmt->fetchColumn();

    echo json_encode($response);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
