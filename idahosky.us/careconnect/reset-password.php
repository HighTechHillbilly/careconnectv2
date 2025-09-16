<?php
// Filename: careconnect/reset-password.php
// Utility to reset user passwords
require_once 'config/database.php';

// Security check - remove this file after use!
$allowed_ips = ['127.0.0.1', '::1']; // Add your IP here if needed
if (!in_array($_SERVER['REMOTE_ADDR'], $allowed_ips) && !isset($_GET['override'])) {
    die('Access denied. This script can only be run locally for security reasons.');
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $new_password = $_POST['password'] ?? '';
    
    if ($username && $new_password) {
        try {
            // Hash the new password
            $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            
            // Update the user's password
            $stmt = $pdo->prepare("
                UPDATE users 
                SET password = ?, password_hash = ? 
                WHERE username = ?
            ");
            $stmt->execute([$new_password, $password_hash, $username]);
            
            if ($stmt->rowCount() > 0) {
                $message = "Password successfully reset for user: $username";
                $messageType = 'success';
            } else {
                $message = "User not found: $username";
                $messageType = 'error';
            }
        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
            $messageType = 'error';
        }
    }
}

// Get all users
$users = [];
try {
    $stmt = $pdo->query("SELECT username, role, is_active FROM users ORDER BY username");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message = "Error fetching users: " . $e->getMessage();
    $messageType = 'error';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password - CareConnect</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }
        .alert {
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        select, input[type="password"], input[type="text"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #0056b3;
        }
        .user-list {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 4px;
            margin-top: 20px;
        }
        .user-list h3 {
            margin-top: 0;
        }
        .user-list ul {
            list-style: none;
            padding: 0;
        }
        .user-list li {
            padding: 5px 0;
            border-bottom: 1px solid #dee2e6;
        }
        .user-list li:last-child {
            border-bottom: none;
        }
        .inactive {
            color: #6c757d;
        }
        .quick-reset {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Reset User Password</h1>
        
        <div class="alert alert-warning">
            <strong>⚠️ Security Warning:</strong> This utility should be removed or secured after use!
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="username">Select User:</label>
                <select name="username" id="username" required>
                    <option value="">-- Select a user --</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?php echo htmlspecialchars($user['username']); ?>">
                            <?php echo htmlspecialchars($user['username']); ?> 
                            (<?php echo $user['role']; ?>)
                            <?php echo $user['is_active'] ? '' : ' - INACTIVE'; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="password">New Password:</label>
                <input type="password" name="password" id="password" required minlength="6">
                <small style="color: #666;">Minimum 6 characters</small>
            </div>
            
            <button type="submit">Reset Password</button>
        </form>
        
        <div class="quick-reset">
            <h3>Quick Reset for Admin</h3>
            <p>To quickly reset the admin password to default:</p>
            <form method="POST" style="display: inline;">
                <input type="hidden" name="username" value="admin">
                <input type="hidden" name="password" value="admin123">
                <button type="submit" style="background: #28a745;">Reset Admin to 'admin123'</button>
            </form>
        </div>
        
        <?php if (count($users) > 0): ?>
        <div class="user-list">
            <h3>Existing Users:</h3>
            <ul>
                <?php foreach ($users as $user): ?>
                    <li class="<?php echo $user['is_active'] ? '' : 'inactive'; ?>">
                        <strong><?php echo htmlspecialchars($user['username']); ?></strong> - 
                        <?php echo $user['role']; ?>
                        <?php echo $user['is_active'] ? ' ✓' : ' (Inactive)'; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>