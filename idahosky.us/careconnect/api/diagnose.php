<?php
/*
    Document: diagnose.php
    Path: /public_html/api/diagnose.php
    Purpose: Diagnose API issues when files are in correct paths but still 404
    Created: 2025-09-12
    Description: Comprehensive diagnostic tool for CareConnect API issues
*/

header('Content-Type: application/json');

$diagnostics = [];

// Basic PHP info
$diagnostics['php_working'] = true;
$diagnostics['php_version'] = phpversion();
$diagnostics['current_file'] = __FILE__;
$diagnostics['current_dir'] = __DIR__;
$diagnostics['document_root'] = $_SERVER['DOCUMENT_ROOT'] ?? 'unknown';

// Check if files exist
$apiDir = __DIR__;
$files = [
    'clients.php' => file_exists($apiDir . '/clients.php'),
    'medications.php' => file_exists($apiDir . '/medications.php'),
    'test.php' => file_exists($apiDir . '/test.php')
];
$diagnostics['files_exist'] = $files;

// Check file permissions
$permissions = [];
foreach (['clients.php', 'medications.php', 'test.php'] as $file) {
    $filepath = $apiDir . '/' . $file;
    if (file_exists($filepath)) {
        $permissions[$file] = [
            'readable' => is_readable($filepath),
            'permissions' => substr(sprintf('%o', fileperms($filepath)), -4),
            'size' => filesize($filepath)
        ];
    }
}
$diagnostics['file_permissions'] = $permissions;

// Check .htaccess
$htaccessFile = $apiDir . '/.htaccess';
$diagnostics['htaccess_exists'] = file_exists($htaccessFile);
if (file_exists($htaccessFile)) {
    $diagnostics['htaccess_content'] = file_get_contents($htaccessFile);
}

// Check parent .htaccess
$parentHtaccess = dirname($apiDir) . '/.htaccess';
$diagnostics['parent_htaccess_exists'] = file_exists($parentHtaccess);

// Test database connection
try {
    $pdo = new PDO("mysql:host=localhost;dbname=e054cb5_careconnect_db", "your_username", "your_password");
    $diagnostics['database'] = [
        'connection' => 'success',
        'error' => null
    ];
} catch(PDOException $e) {
    $diagnostics['database'] = [
        'connection' => 'failed',
        'error' => $e->getMessage()
    ];
}

// Check server variables
$diagnostics['server_info'] = [
    'request_method' => $_SERVER['REQUEST_METHOD'] ?? 'unknown',
    'request_uri' => $_SERVER['REQUEST_URI'] ?? 'unknown',
    'server_name' => $_SERVER['SERVER_NAME'] ?? 'unknown',
    'http_host' => $_SERVER['HTTP_HOST'] ?? 'unknown'
];

// Check if mod_rewrite is enabled
$diagnostics['mod_rewrite'] = function_exists('apache_get_modules') ? 
    in_array('mod_rewrite', apache_get_modules()) : 'unknown';

echo json_encode($diagnostics, JSON_PRETTY_PRINT);
?>