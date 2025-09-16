<?php
// PATH: careconnect/api/sms/sms_send.php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/twilio-bootstrap.php';

$pdo = db();

$to     = $_POST['to'] ?? null;
$body   = $_POST['body'] ?? null;
$from   = getAgencyDefaultNumber($pdo); // You may already have a helper for this
$status = 'queued';

// ✅ Support bulk (multiple recipients)
if (is_array($to)) {
    $recipients = $to;
} else {
    $recipients = [$to];
}

if (!$body || empty($recipients)) {
    echo json_encode(["success" => false, "error" => "Missing \"to\" or \"body\""]);
    exit;
}

$results = [];

foreach ($recipients as $recipient) {
    $recipient = trim($recipient);

    // 🚫 Check opt-outs
    $stmt = $pdo->prepare("SELECT id FROM sms_opt_outs WHERE phone_e164 = ?");
    $stmt->execute([$recipient]);
    if ($stmt->fetch()) {
        $results[] = [
            "to" => $recipient,
            "success" => false,
            "error" => "Recipient has opted out"
        ];

        // Log blocked attempt
        $stmt = $pdo->prepare("INSERT INTO sms_messages 
            (from_number, to_number, direction, body, status, error_code) 
            VALUES (?, ?, 'outbound', ?, 'blocked', 'opt_out')");
        $stmt->execute([$from, $recipient, $body]);

        continue; // Skip sending
    }

    try {
        // ✅ Send via Twilio
        $message = $twilio->messages->create(
            $recipient,
            [
                "from" => $from,
                "body" => $body,
                "statusCallback" => "https://idahosky.us/careconnect/api/sms/sms_status.php"
            ]
        );

        // ✅ Log message
        $stmt = $pdo->prepare("INSERT INTO sms_messages 
            (from_number, to_number, direction, body, provider_sid, status) 
            VALUES (?, ?, 'outbound', ?, ?, ?)");
        $stmt->execute([$from, $recipient, $body, $message->sid, $message->status]);

        $results[] = [
            "to" => $recipient,
            "success" => true,
            "sid" => $message->sid,
            "status" => $message->status
        ];

    } catch (Exception $e) {
        // 🚫 Log error
        $stmt = $pdo->prepare("INSERT INTO sms_messages 
            (from_number, to_number, direction, body, status, error_code) 
            VALUES (?, ?, 'outbound', ?, 'failed', ?)");
        $stmt->execute([$from, $recipient, $body, $e->getCode()]);

        $results[] = [
            "to" => $recipient,
            "success" => false,
            "error" => $e->getMessage()
        ];
    }
}

header('Content-Type: application/json');
echo json_encode($results);
