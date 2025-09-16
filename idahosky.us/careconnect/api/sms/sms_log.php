<?php
// Admin > SMS > Log
// Path: /public_html/idahosky.us/careconnect/admin/sms/sms_log.php

session_start();

// Protect admin pages
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit;
}

// Include config & functions
require_once __DIR__ . "/../../config.php";
require_once __DIR__ . "/../../includes/admin_header.php";
require_once __DIR__ . "/../../includes/admin_sidebar.php";

// Load SMS log functions from API
require_once __DIR__ . "/../../api/sms/sms_functions.php";
$logs = get_sms_logs(); // assuming this function exists in sms_functions.php
?>

<div class="admin-content">
    <h1>SMS Log</h1>
    <p>Below is a record of all SMS messages sent through the system.</p>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Recipient</th>
                <th>Message</th>
                <th>Status</th>
                <th>Sent At</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($logs)): ?>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($log['id']); ?></td>
                        <td><?php echo htmlspecialchars($log['recipient']); ?></td>
                        <td><?php echo htmlspecialchars($log['message']); ?></td>
                        <td><?php echo htmlspecialchars($log['status']); ?></td>
                        <td><?php echo htmlspecialchars($log['sent_at']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5">No SMS logs found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
require_once __DIR__ . "/../../includes/admin_footer.php";
