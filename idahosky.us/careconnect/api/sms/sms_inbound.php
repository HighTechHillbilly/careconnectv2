<?php
// PATH: careconnect/api/sms/sms_inbound.php
require_once __DIR__ . '/../../config/database.php';
$pdo = db();

// Pull values from Twilio webhook
$from   = $_POST['From'] ?? '';
$to     = $_POST['To'] ?? '';
$body   = $_POST['Body'] ?? '';
$status = 'received';

if (!$from || !$body) {
    http_response_code(400);
    echo "Invalid request";
    exit;
}

// Normalize input
$from = trim($from);
$to   = trim($to);
$bodyClean = strtoupper(trim($body));

// ✅ STOP/Opt-out handling
if (in_array($bodyClean, ['STOP','UNSUBSCRIBE','CANCEL','QUIT'])) {
    $stmt = $pdo->prepare("INSERT INTO sms_opt_outs (phone_e164, reason) 
        VALUES (?, 'User requested opt-out')
        ON DUPLICATE KEY UPDATE reason='User requested opt-out'");
    $stmt->execute([$from]);

    // Log STOP as inbound
    $stmt = $pdo->prepare("INSERT INTO sms_messages 
        (from_number, to_number, direction, body, status) 
        VALUES (?, ?, 'inbound', ?, 'opted_out')");
    $stmt->execute([$from, $to, $body]);

    echo "Opt-out processed";
    exit;
}

// ✅ Check whitelist
$stmt = $pdo->prepare("SELECT id FROM sms_whitelist WHERE phone_e164 = ?");
$stmt->execute([$from]);
$whitelisted = $stmt->fetch();

$linkedId = null;

if ($whitelisted) {
    $linkedId = "WHITELIST-" . $whitelisted['id'];
} else {
    // ✅ Check caregivers
    $stmt = $pdo->prepare("SELECT id FROM caregivers WHERE cell_number = ?");
    $stmt->execute([$from]);
    $caregiver = $stmt->fetch();

    // ✅ Check admins if not caregiver
    $admin = null;
    if (!$caregiver) {
        $stmt = $pdo->prepare("SELECT id FROM admins WHERE cell_number = ?");
        $stmt->execute([$from]);
        $admin = $stmt->fetch();
    }

    if ($caregiver) {
        $linkedId = $caregiver['id'];
    } elseif ($admin) {
        $linkedId = "ADMIN-" . $admin['id'];
    } else {
        // 🚫 Reject unknown numbers
        http_response_code(403);
        error_log("Unauthorized SMS from $from: $body");
        echo "Unauthorized sender";
        exit;
    }
}

// ✅ Log inbound message
$stmt = $pdo->prepare("INSERT INTO sms_messages 
    (caregiver_id, from_number, to_number, direction, body, status) 
    VALUES (?, ?, ?, 'inbound', ?, ?)");
$stmt->execute([$linkedId, $from, $to, $body, $status]);

echo "OK";
