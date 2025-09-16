<?php
// File: api/clients-debug.php
// Upload to: /api/clients-debug.php
// This will diagnose exactly what's wrong with the clients query

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=e054cb5_careconnect_db',
        'e054cb5_careconnect',
        '1234qwerASDF!@#$',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    $diagnostics = [];
    
    // Test 1: Check if clients table exists
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE 'clients'");
        if ($stmt->rowCount() > 0) {
            $diagnostics['table_exists'] = 'YES';
        } else {
            $diagnostics['table_exists'] = 'NO - Table missing!';
        }
    } catch (Exception $e) {
        $diagnostics['table_exists'] = 'ERROR: ' . $e->getMessage();
    }
    
    // Test 2: Check table structure
    try {
        $stmt = $pdo->query("DESCRIBE clients");
        $columns = $stmt->fetchAll();
        $diagnostics['column_count'] = count($columns);
        $diagnostics['columns'] = array_column($columns, 'Field');
    } catch (Exception $e) {
        $diagnostics['table_structure'] = 'ERROR: ' . $e->getMessage();
    }
    
    // Test 3: Check if table has data
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM clients");
        $count = $stmt->fetch();
        $diagnostics['row_count'] = $count['total'];
    } catch (Exception $e) {
        $diagnostics['row_count'] = 'ERROR: ' . $e->getMessage();
    }
    
    // Test 4: Try simple SELECT
    try {
        $stmt = $pdo->query("SELECT * FROM clients LIMIT 1");
        $sample = $stmt->fetch();
        if ($sample) {
            $diagnostics['sample_data'] = 'SUCCESS - Found sample record';
            $diagnostics['sample_columns'] = array_keys($sample);
        } else {
            $diagnostics['sample_data'] = 'No records found';
        }
    } catch (Exception $e) {
        $diagnostics['sample_data'] = 'ERROR: ' . $e->getMessage();
    }
    
    // Test 5: Try the exact query that's failing
    try {
        $stmt = $pdo->prepare("SELECT * FROM clients ORDER BY created_at DESC");
        $stmt->execute();
        $clients = $stmt->fetchAll();
        $diagnostics['full_query'] = 'SUCCESS - Retrieved ' . count($clients) . ' records';
        
        // If successful, return the actual data
        if (count($clients) > 0) {
            echo json_encode([
                'success' => true, 
                'data' => $clients,
                'diagnostics' => $diagnostics
            ]);
        } else {
            echo json_encode([
                'success' => true, 
                'data' => [],
                'message' => 'Table exists but no records found',
                'diagnostics' => $diagnostics
            ]);
        }
        
    } catch (Exception $e) {
        $diagnostics['full_query'] = 'ERROR: ' . $e->getMessage();
        
        // Return diagnostic info
        echo json_encode([
            'success' => false,
            'error' => 'Query failed: ' . $e->getMessage(),
            'diagnostics' => $diagnostics
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Database connection failed: ' . $e->getMessage()
    ]);
}
?>