<?php
// Session debugging script
session_start();

header('Content-Type: application/json');

$response = [
    'session_id' => session_id(),
    'session_status' => session_status(),
    'session_data' => $_SESSION,
    'cookies' => $_COOKIE,
    'php_session_name' => session_name(),
    'session_save_path' => session_save_path(),
    'session_cookie_params' => session_get_cookie_params()
];

echo json_encode($response, JSON_PRETTY_PRINT);
?>