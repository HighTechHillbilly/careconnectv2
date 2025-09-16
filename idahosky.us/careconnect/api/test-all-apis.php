<?php
/*
    Document: test-all-apis.php
    Purpose: Comprehensive test of all CareConnect APIs
    Created: 2025-09-12
    Description: Tests database connections and API endpoints
*/

header('Content-Type: text/html');
require_once '../config/database.php';

echo "<h1>CareConnect API Test Suite</h1>\n";
echo "<p>Testing all APIs and database connections...</p>\n";

$tests = [];

// Test 1: Database Connection
try {
    $testStmt = $pdo->query("SELECT 1");
    $tests[] = ['test' => 'Database Connection', 'status' => 'PASS', 'message' => 'Connected successfully'];
} catch (Exception $e) {
    $tests[] = ['test' => 'Database Connection', 'status' => 'FAIL', 'message' => $e->getMessage()];
}

// Test 2: Check table structure
$requiredTables = [
    'clients', 'caregivers', 'appointments', 'medications', 
    'payer_types', 'service_types', 'invoices', 'users'
];

foreach ($requiredTables as $table) {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            $tests[] = ['test' => "Table: $table", 'status' => 'PASS', 'message' => 'Exists'];
        } else {
            $tests[] = ['test' => "Table: $table", 'status' => 'FAIL', 'message' => 'Missing'];
        }
    } catch (Exception $e) {
        $tests[] = ['test' => "Table: $table", 'status' => 'FAIL', 'message' => $e->getMessage()];
    }
}

// Test 3: Check data counts
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM clients");
    $clientCount = $stmt->fetchColumn();
    $tests[] = ['test' => 'Client Count', 'status' => 'PASS', 'message' => "$clientCount clients found"];
} catch (Exception $e) {
    $tests[] = ['test' => 'Client Count', 'status' => 'FAIL', 'message' => $e->getMessage()];
}

try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM caregivers");
    $caregiverCount = $stmt->fetchColumn();
    $tests[] = ['test' => 'Caregiver Count', 'status' => 'PASS', 'message' => "$caregiverCount caregivers found"];
} catch (Exception $e) {
    $tests[] = ['test' => 'Caregiver Count', 'status' => 'FAIL', 'message' => $e->getMessage()];
}

// Test 4: Dashboard data
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM clients WHERE status = 'active'");
    $stmt->execute();
    $activeClients = $stmt->fetchColumn();
    
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM caregivers WHERE status = 'active'");
    $stmt->execute();
    $activeCaregivers = $stmt->fetchColumn();
    
    $today = date('Y-m-d');
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM appointments WHERE scheduled_date = ?");
    $stmt->execute([$today]);
    $todayAppointments = $stmt->fetchColumn();
    
    $tests[] = ['test' => 'Dashboard Stats', 'status' => 'PASS', 'message' => "Active Clients: $activeClients, Active Caregivers: $activeCaregivers, Today's Appointments: $todayAppointments"];
} catch (Exception $e) {
    $tests[] = ['test' => 'Dashboard Stats', 'status' => 'FAIL', 'message' => $e->getMessage()];
}

// Test 5: Check medications table structure
try {
    $stmt = $pdo->query("DESCRIBE medications");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    $hasRequiredColumns = in_array('client_id', $columns) && in_array('medication_name', $columns) && in_array('is_active', $columns);
    
    if ($hasRequiredColumns) {
        $tests[] = ['test' => 'Medications Table Structure', 'status' => 'PASS', 'message' => 'All required columns present'];
    } else {
        $tests[] = ['test' => 'Medications Table Structure', 'status' => 'FAIL', 'message' => 'Missing required columns'];
    }
} catch (Exception $e) {
    $tests[] = ['test' => 'Medications Table Structure', 'status' => 'FAIL', 'message' => $e->getMessage()];
}

// Display results
echo "<table border='1' style='border-collapse: collapse; width: 100%;'>\n";
echo "<tr><th>Test</th><th>Status</th><th>Message</th></tr>\n";

$passCount = 0;
$failCount = 0;

foreach ($tests as $test) {
    $color = $test['status'] === 'PASS' ? 'green' : 'red';
    echo "<tr style='color: $color;'><td>{$test['test']}</td><td>{$test['status']}</td><td>{$test['message']}</td></tr>\n";
    
    if ($test['status'] === 'PASS') {
        $passCount++;
    } else {
        $failCount++;
    }
}

echo "</table>\n";
echo "<h2>Summary: $passCount PASSED, $failCount FAILED</h2>\n";

// API endpoint tests
echo "<h2>API Endpoint Tests</h2>\n";
echo "<ul>\n";
echo "<li><a href='dashboard.php' target='_blank'>Test Dashboard API</a></li>\n";
echo "<li><a href='clients.php' target='_blank'>Test Clients API</a></li>\n";
echo "<li><a href='medications.php' target='_blank'>Test Medications API</a></li>\n";
echo "<li><a href='caregivers.php' target='_blank'>Test Caregivers API</a></li>\n";
echo "<li><a href='appointments.php' target='_blank'>Test Appointments API</a></li>\n";
echo "</ul>\n";

echo "<h2>Your Current Data</h2>\n";
echo "<h3>Clients:</h3>\n";
try {
    $stmt = $pdo->query("SELECT id, first_name, last_name, status FROM clients ORDER BY id");
    $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<ul>\n";
    foreach ($clients as $client) {
        echo "<li>ID: {$client['id']} - {$client['first_name']} {$client['last_name']} (Status: {$client['status']})</li>\n";
    }
    echo "</ul>\n";
} catch (Exception $e) {
    echo "<p style='color: red;'>Error loading clients: " . $e->getMessage() . "</p>\n";
}

echo "<h3>Caregivers:</h3>\n";
try {
    $stmt = $pdo->query("SELECT id, first_name, last_name, status FROM caregivers ORDER BY id");
    $caregivers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<ul>\n";
    foreach ($caregivers as $caregiver) {
        echo "<li>ID: {$caregiver['id']} - {$caregiver['first_name']} {$caregiver['last_name']} (Status: {$caregiver['status']})</li>\n";
    }
    echo "</ul>\n";
} catch (Exception $e) {
    echo "<p style='color: red;'>Error loading caregivers: " . $e->getMessage() . "</p>\n";
}

echo "<p><strong>Test completed at:</strong> " . date('Y-m-d H:i:s') . "</p>\n";
?>
