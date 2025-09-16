<?php
// PATH: careconnect/admin/sms/sms_bulk_send.php
require_once __DIR__ . '/../../config/database.php';

// Forward request to sms_send.php
ob_start();
$_POST = $_POST; // pass form fields
include __DIR__ . '/../../api/sms/sms_send.php';
$response = ob_get_clean();

// Decode JSON response
$results = json_decode($response, true);
if (!is_array($results)) {
    die("<p style='color:red;'>Error: SMS send failed.<br>Raw response: " . htmlspecialchars($response) . "</p>");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Bulk SMS Results</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 6px; text-align: left; }
        th { background: #f4f4f4; }
        .success { background: #e7fbe7; }
        .fail { background: #fbe7e7; }
    </style>
</head>
<body>
    <h2>📢 Bulk SMS Results</h2>
    <table>
        <tr>
            <th>Recipient</th>
            <th>Status</th>
            <th>Message</th>
        </tr>
        <?php foreach ($results as $r): ?>
        <tr class="<?php echo $r['success'] ? 'success' : 'fail'; ?>">
            <td><?php echo htmlspecialchars($r['to']); ?></td>
            <td>
                <?php 
                    if ($r['success']) {
                        echo "✅ Sent (SID: " . htmlspecialchars($r['sid']) . ")";
                    } else {
                        echo "❌ " . htmlspecialchars($r['error']);
                    }
                ?>
            </td>
            <td><?php echo htmlspecialchars($_POST['body'] ?? ''); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="sms_bulk.php">⬅ Back to Bulk SMS</a></p>
</body>
</html>
