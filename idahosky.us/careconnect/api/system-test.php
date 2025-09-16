<?php
// Filename: careconnect/api/system-test.php
// Comprehensive system test to verify all functionality
header('Content-Type: application/json');
require_once '../config/database.php';

$results = [
    'timestamp' => date('Y-m-d H:i:s'),
    'database' => [],
    'tables' => [],
    'data_counts' => [],
    'api_tests' => [],
    'issues_found' => [],
    'fixes_applied' => []
];

// Test 1: Database Connection
try {
    $results['database']['pdo_connection'] = isset($pdo) ? 'Connected' : 'Failed';
    $results['database']['mysqli_connection'] = isset($conn) ? 'Connected' : 'Failed';
    $results['database']['database_name'] = $dbname;
} catch (Exception $e) {
    $results['database']['error'] = $e->getMessage();
}

// Test 2: Check all required tables
$required_tables = [
    'clients', 'caregivers', 'appointments', 'medications', 'users',
    'service_types', 'payer_types', 'invoices', 'invoice_items',
    'service_authorizations', 'visit_documentation', 'time_clock'
];

foreach ($required_tables as $table) {
    $query = "SHOW TABLES LIKE '$table'";
    $result = $pdo->query($query);
    $results['tables'][$table] = $result->rowCount() > 0 ? 'Exists' : 'Missing';
}

// Test 3: Count records in each table
$count_queries = [
    'clients' => "SELECT COUNT(*) as count, COUNT(CASE WHEN status = 'active' THEN 1 END) as active FROM clients",
    'caregivers' => "SELECT COUNT(*) as count, COUNT(CASE WHEN status = 'active' THEN 1 END) as active FROM caregivers",
    'appointments' => "SELECT COUNT(*) as count FROM appointments WHERE scheduled_date = CURDATE()",
    'users' => "SELECT COUNT(*) as count FROM users WHERE status = 'active'",
    'service_types' => "SELECT COUNT(*) as count FROM service_types WHERE is_active = 1",
    'payer_types' => "SELECT COUNT(*) as count FROM payer_types WHERE is_active = 1"
];

foreach ($count_queries as $table => $query) {
    try {
        $stmt = $pdo->query($query);
        $results['data_counts'][$table] = $stmt->fetch();
    } catch (Exception $e) {
        $results['data_counts'][$table] = ['error' => $e->getMessage()];
    }
}

// Test 4: Check for schema issues mentioned in review
$schema_checks = [
    'clients_status_field' => "SHOW COLUMNS FROM clients LIKE 'status'",
    'caregivers_status_field' => "SHOW COLUMNS FROM caregivers LIKE 'status'",
    'appointments_date_field' => "SHOW COLUMNS FROM appointments LIKE 'scheduled_date'"
];

foreach ($schema_checks as $check => $query) {
    $result = $pdo->query($query);
    $results['schema'][$check] = $result->rowCount() > 0 ? 'Correct' : 'Issue Found';
}

// Test 5: API Endpoint Tests
$api_endpoints = [
    'dashboard' => ['status' => 'needs_test', 'auth_required' => false],
    'clients' => ['status' => 'needs_test', 'auth_required' => false],
    'caregivers' => ['status' => 'needs_test', 'auth_required' => false],
    'appointments' => ['status' => 'needs_test', 'auth_required' => false],
    'medications' => ['status' => 'needs_test', 'auth_required' => false]
];

// Test each API endpoint
foreach ($api_endpoints as $endpoint => $config) {
    try {
        // Test if file exists
        $file_path = "../api/{$endpoint}.php";
        if (file_exists($file_path)) {
            $results['api_tests'][$endpoint]['file_exists'] = true;
            
            // Check if authentication is disabled (temporarily)
            $content = file_get_contents($file_path);
            if (strpos($content, '/* if (!isset($_SESSION[\'user_id\'])') !== false) {
                $results['api_tests'][$endpoint]['auth_disabled'] = true;
            } else {
                $results['api_tests'][$endpoint]['auth_disabled'] = false;
            }
        } else {
            $results['api_tests'][$endpoint]['file_exists'] = false;
        }
    } catch (Exception $e) {
        $results['api_tests'][$endpoint]['error'] = $e->getMessage();
    }
}

// Test 6: Identify Issues from Review Document
$known_issues = [
    'authentication_disabled' => true,
    'invoice_js_missing' => !file_exists('../assets/js/invoices.js'),
    'reports_incomplete' => true,
    'admin_incomplete' => true
];

foreach ($known_issues as $issue => $status) {
    if ($status) {
        $results['issues_found'][] = $issue;
    }
}

// Test 7: Check Session Configuration
$results['session']['status'] = session_status() === PHP_SESSION_ACTIVE ? 'Active' : 'Inactive';
$results['session']['id'] = session_id();

// Output results
echo json_encode($results, JSON_PRETTY_PRINT);
?>