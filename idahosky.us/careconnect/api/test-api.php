<?php
// File: api/test-api.php
// API Debug and Verification Tool
// Upload to: /public_html/idahosky.us/careconnect/api/test-api.php
// DELETE THIS FILE after deployment for security

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$response = [
    'status' => 'CareConnect API Test',
    'timestamp' => date('Y-m-d H:i:s'),
    'server_info' => [
        'php_version' => phpversion(),
        'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'
    ],
    'tests' => []
];

// Test 1: Database Connection
$response['tests']['database'] = testDatabase();

// Test 2: Check Tables
$response['tests']['tables'] = checkTables();

// Test 3: Check Data
$response['tests']['data'] = checkData();

// Test 4: Check API Endpoints
$response['tests']['api_endpoints'] = checkAPIEndpoints();

// Test 5: Check File Permissions
$response['tests']['file_permissions'] = checkFilePermissions();

echo json_encode($response, JSON_PRETTY_PRINT);

function testDatabase() {
    try {
        $pdo = new PDO(
            'mysql:host=localhost;dbname=e054cb5_careconnect_db', 
            'e054cb5_careconnect', 
            '1234qwerASDF!@#$',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        
        return [
            'status' => '✅ SUCCESS',
            'message' => 'Database connection successful',
            'connection_info' => [
                'host' => 'localhost',
                'database' => 'e054cb5_careconnect_db',
                'charset' => $pdo->query('SELECT @@character_set_database')->fetchColumn()
            ]
        ];
    } catch (Exception $e) {
        return [
            'status' => '❌ FAILED',
            'message' => 'Database connection failed',
            'error' => $e->getMessage()
        ];
    }
}

function checkTables() {
    try {
        $pdo = new PDO(
            'mysql:host=localhost;dbname=e054cb5_careconnect_db', 
            'e054cb5_careconnect', 
            '1234qwerASDF!@#$',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        $requiredTables = ['clients', 'users', 'payer_types', 'system_settings'];
        $missingTables = array_diff($requiredTables, $tables);
        
        if (empty($missingTables)) {
            return [
                'status' => '✅ SUCCESS',
                'message' => 'All required tables exist',
                'tables_found' => $tables,
                'table_count' => count($tables)
            ];
        } else {
            return [
                'status' => '⚠️  WARNING',
                'message' => 'Some required tables are missing',
                'tables_found' => $tables,
                'missing_tables' => $missingTables
            ];
        }
    } catch (Exception $e) {
        return [
            'status' => '❌ FAILED',
            'message' => 'Cannot check tables',
            'error' => $e->getMessage()
        ];
    }
}

function checkData() {
    try {
        $pdo = new PDO(
            'mysql:host=localhost;dbname=e054cb5_careconnect_db', 
            'e054cb5_careconnect', 
            '1234qwerASDF!@#$',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        
        $data = [];
        
        // Check clients
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM clients");
        $data['clients'] = $stmt->fetch()['count'];
        
        // Check users
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
        $data['users'] = $stmt->fetch()['count'];
        
        // Check payer types
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM payer_types");
        $data['payer_types'] = $stmt->fetch()['count'];
        
        // Get sample payer types
        $stmt = $pdo->query("SELECT payer_name, payer_type FROM payer_types LIMIT 5");
        $data['sample_payers'] = $stmt->fetchAll();
        
        return [
            'status' => '✅ SUCCESS',
            'message' => 'Data check completed',
            'counts' => $data
        ];
    } catch (Exception $e) {
        return [
            'status' => '❌ FAILED',
            'message' => 'Cannot check data',
            'error' => $e->getMessage()
        ];
    }
}

function checkAPIEndpoints() {
    $endpoints = [
        'clients.php' => 'Client management API',
        'users.php' => 'User management API',
        'payers.php' => 'Payer types API'
    ];
    
    $results = [];
    
    foreach ($endpoints as $file => $description) {
        if (file_exists($file)) {
            $results[$file] = [
                'status' => '✅ EXISTS',
                'description' => $description,
                'readable' => is_readable($file) ? 'Yes' : 'No'
            ];
        } else {
            $results[$file] = [
                'status' => '❌ MISSING',
                'description' => $description,
                'readable' => 'No'
            ];
        }
    }
    
    return [
        'status' => '✅ SUCCESS',
        'message' => 'API endpoint check completed',
        'endpoints' => $results
    ];
}

function checkFilePermissions() {
    $files = [
        '../config/database.php' => 'Database configuration',
        '../index.html' => 'Main dashboard',
        '../clients.html' => 'Client management page',
        '../users.html' => 'User management page'
    ];
    
    $results = [];
    
    foreach ($files as $file => $description) {
        if (file_exists($file)) {
            $perms = fileperms($file);
            $results[$file] = [
                'status' => '✅ EXISTS',
                'description' => $description,
                'permissions' => substr(sprintf('%o', $perms), -4),
                'readable' => is_readable($file) ? 'Yes' : 'No'
            ];
        } else {
            $results[$file] = [
                'status' => '❌ MISSING',
                'description' => $description,
                'permissions' => 'N/A',
                'readable' => 'No'
            ];
        }
    }
    
    return [
        'status' => '✅ SUCCESS',
        'message' => 'File permission check completed',
        'files' => $results
    ];
}
?>