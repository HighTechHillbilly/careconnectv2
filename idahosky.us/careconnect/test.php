<?php
require_once 'config/database.php';
$stmt = $pdo->query("SELECT * FROM users WHERE username = 'admin'");
$user = $stmt->fetch();
echo "<pre>";
print_r($user);
echo "</pre>";
echo "Password field value: " . $user['password'];
?>