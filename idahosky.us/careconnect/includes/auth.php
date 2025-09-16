<?php
// PATH: /public_html/idahosky.us/careconnect/includes/auth.php
// Purpose: Guard pages (dashboard, admin, etc.) so only logged-in users can access

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// If no active session, send the user to login page
if (empty($_SESSION['user_id'])) {
    header("Location: /login.php");  // ✅ no /careconnect prefix needed
    exit();
}
