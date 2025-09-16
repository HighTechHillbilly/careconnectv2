<?php
// PATH: C:\Dropbox\Shared Files\Idaho Sky - In-Home Care\careconnect\careconnect files for claude\idahosky.us\careconnect\api\sms\sms_status.php

require_once __DIR__ . '/../../config/database.php';

$sid    = $_POST['MessageSid']    ?? '';
$status = $_POST['MessageStatus'] ?? '';
$error  = $_POST['ErrorCode']     ?? null;

if ($sid) {
    $pdo = db();
    $upd = $pdo->prepare("UPDATE sms_messages SET status=?, error_code=? WHERE provider_sid=?");
    $upd->execute([$status, $error, $sid]);
}

http_response_code(204);
