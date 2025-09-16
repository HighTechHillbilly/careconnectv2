<?php
// PATH: C:\Dropbox\Shared Files\Idaho Sky - In-Home Care\careconnect\careconnect files for claude\idahosky.us\careconnect\api\sms\twilio-bootstrap.php

// Twilio credentials (⚠️ update Auth Token if you regenerated it in Twilio Console)
define('TWILIO_ACCOUNT_SID', 'AC38f58c23e16a10c19e98d2afe5873618');
define('TWILIO_AUTH_TOKEN',  '43895dee9c36897a94041bc845624e29');
define('TWILIO_NUMBER',      '+18555723497'); // your Twilio number in +E.164 format

// Send SMS using Twilio REST API with cURL
function twilio_send_sms($to, $body, $statusCallback = null) {
    $url = 'https://api.twilio.com/2010-04-01/Accounts/' . TWILIO_ACCOUNT_SID . '/Messages.json';

    $data = [
        'From' => TWILIO_NUMBER,
        'To'   => $to,
        'Body' => $body
    ];

    if ($statusCallback) {
        $data['StatusCallback'] = $statusCallback;
    }

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_USERPWD, TWILIO_ACCOUNT_SID . ':' . TWILIO_AUTH_TOKEN);

    $response = curl_exec($ch);
    if ($response === false) {
        throw new Exception("cURL error: " . curl_error($ch));
    }

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode >= 200 && $httpCode < 300) {
        return json_decode($response, true);
    } else {
        throw new Exception("Twilio API error (HTTP $httpCode): " . $response);
    }
}

// ⚠️ NOTE: no db() function here!
// Your /careconnect/config/database.php already defines db()
// Just make sure you `require_once` that in sms_send.php, sms_inbound.php, etc.
