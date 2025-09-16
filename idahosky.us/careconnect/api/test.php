<?php
// File: /public_html/idahosky.us/careconnect/api/test.php
// Simple test file to verify API is working

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Test 1: Basic API response
if (isset($_GET['basic'])) {
    echo json_encode([
        'success' => true,
        'message' => 'API endpoint is working',
        'server_time' => date('Y-m-d H:i:s'),
        'php_version' => phpversion()
    ]);
    exit;
}

// Test 2: Database connection
if (isset($_GET['db'])) {
    try {
        $pdo = new PDO(
            'mysql:host=localhost;dbname=e054cb5_careconnect_db;charset=utf8mb4',
            'e054cb5_careconnect',
            '1234qwerASDF!@#$',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        
        $stmt = $pdo->query("SELECT DATABASE() as db_name, NOW() as db_time");
        $result = $stmt->fetch();
        
        echo json_encode([
            'success' => true,
            'message' => 'Database connection successful',
            'database' => $result['db_name'],
            'server_time' => $result['db_time']
        ]);
        
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'error' => 'Database connection failed: ' . $e->getMessage()
        ]);
    }
    exit;
}

// Test 3: Show tables
if (isset($_GET['tables'])) {
    try {
        $pdo = new PDO(
            'mysql:host=localhost;dbname=e054cb5_careconnect_db;charset=utf8mb4',
            'e054cb5_careconnect',
            '1234qwerASDF!@#$',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        echo json_encode([
            'success' => true,
            'message' => 'Tables retrieved successfully',
            'tables' => $tables,
            'count' => count($tables)
        ]);
        
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'error' => 'Failed to get tables: ' . $e->getMessage()
        ]);
    }
    exit;
}

// Default: Show available tests
echo json_encode([
    'success' => true,
    'message' => 'API test endpoint',
    'available_tests' => [
        'basic' => 'test.php?basic=1',
        'database' => 'test.php?db=1', 
        'tables' => 'test.php?tables=1'
    ]
]);
?>