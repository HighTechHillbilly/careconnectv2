<?php
// PATH: /public_html/careconnect/config/database.php
// Database connection for new host

$host = 'localhost';             // stays the same for most cPanel hosts
$dbname = 'careconnect_db';      // new DB name
$username = 'careconnect';       // new DB user
$password = '123qweASD!@#';      // new DB password
$charset = 'utf8mb4';

try {
    // PDO
    $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, $username, $password, $options);

    // MySQLi (legacy support if needed)
    $conn = new mysqli($host, $username, $password, $dbname);
    if ($conn->connect_error) {
        throw new Exception("MySQLi connection failed: " . $conn->connect_error);
    }
    $conn->set_charset($charset);

} catch (Exception $e) {
    error_log("Database connection error: " . $e->getMessage());
    die("Database connection failed. Please contact administrator.");
}
