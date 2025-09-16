<?php
// PATH: /public_html/careconnect/dbtest.php
// Simple script to test DB connection with new credentials

$host = 'localhost';
$dbname = 'careconnect_db';
$username = 'careconnect';
$password = '123qweASD!@#';
$charset = 'utf8mb4';

echo "<h2>CareConnect DB Connection Test</h2>";

try {
    // PDO connection
    $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, $username, $password, $options);
    echo "<p style='color:green;'>✅ PDO connection successful</p>";

    // MySQLi connection
    $conn = new mysqli($host, $username, $password, $dbname);
    if ($conn->connect_error) {
        throw new Exception("MySQLi connection failed: " . $conn->connect_error);
    }
    echo "<p style='color:green;'>✅ MySQLi connection successful</p>";

    // Optional: test query
    $result = $conn->query("SHOW TABLES");
    if ($result) {
        echo "<p>Tables in database <b>$dbname</b>:</p><ul>";
        while ($row = $result->fetch_array()) {
            echo "<li>" . htmlspecialchars($row[0]) . "</li>";
        }
        echo "</ul>";
    }

} catch (Exception $e) {
    echo "<p style='color:red;'>❌ Connection error: " . $e->getMessage() . "</p>";
}
