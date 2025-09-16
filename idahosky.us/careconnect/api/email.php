<?php
/**
 * File: email.php
 * Path: /idahosky.us/careconnect/api/email.php
 * 
 * Email API - Main email handling for CareConnect
 * Handles email sending, queue management, and templates
 */

session_start();
require_once '../config/database.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Check authentication
if (!isset($_SESSION['user_id']) && !isset($_GET['cron_key'])) {
    die(json_encode(['success' => false, 'error' => 'Unauthorized']));
}

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'send':
        sendEmail();
        break;
    case 'queue':
        getEmailQueue();
        break;
    case 'logs':
        getEmailLogs();
        break;
    case 'templates':
        manageTemplates();
        break;
    case 'test':
        testEmail();
        break;
    case 'process_queue':
        processEmailQueue();
        break;
    case 'settings':
        manageSettings();
        break;
    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
}

/**
 * Send email or add to queue
 */
function sendEmail() {
    global $conn;
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    $to_email = $data['to_email'] ?? '';
    $subject = $data['subject'] ?? '';
    $body = $data['body'] ?? '';
    $type = $data['type'] ?? 'custom';
    $related_id = $data['related_id'] ?? null;
    $send_immediately = $data['send_immediately'] ?? false;
    
    if (empty($to_email) || empty($subject) || empty($body)) {
        echo json_encode(['success' => false, 'error' => 'Missing required fields']);
        return;
    }
    
    // Add to queue
    $stmt = $conn->prepare("
        INSERT INTO email_queue (to_email, subject, body, type, related_id, status, created_at)
        VALUES (?, ?, ?, ?, ?, 'pending', NOW())
    ");
    
    $stmt->bind_param("ssssi", $to_email, $subject, $body, $type, $related_id);
    
    if ($stmt->execute()) {
        $queue_id = $conn->insert_id;
        
        if ($send_immediately) {
            // Try to send immediately
            sendQueuedEmail($queue_id);
        }
        
        echo json_encode([
            'success' => true,
            'queue_id' => $queue_id,
            'message' => $send_immediately ? 'Email sent' : 'Email queued'
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to queue email']);
    }
}

/**
 * Send a queued email
 */
function sendQueuedEmail($queue_id) {
    global $conn;
    
    // Get email from queue
    $stmt = $conn->prepare("
        SELECT * FROM email_queue WHERE id = ? AND status = 'pending'
    ");
    $stmt->bind_param("i", $queue_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $email = $result->fetch_assoc();
    
    if (!$email) {
        return false;
    }
    
    // Get SMTP settings
    $settings = getEmailSettings();
    
    // Simple mail sending (you can upgrade to PHPMailer later)
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: " . $settings['from_email'] . "\r\n";
    $headers .= "Reply-To: " . $settings['reply_to_email'] . "\r\n";
    
    $sent = mail($email['to_email'], $email['subject'], $email['body'], $headers);
    
    if ($sent) {
        // Update queue status
        $stmt = $conn->prepare("
            UPDATE email_queue SET status = 'sent', sent_at = NOW() WHERE id = ?
        ");
        $stmt->bind_param("i", $queue_id);
        $stmt->execute();
        
        // Log the email
        $stmt = $conn->prepare("
            INSERT INTO email_logs (to_email, subject, type, status, sent_at, queue_id)
            VALUES (?, ?, ?, 'sent', NOW(), ?)
        ");
        $stmt->bind_param("sssi", $email['to_email'], $email['subject'], $email['type'], $queue_id);
        $stmt->execute();
        
        return true;
    } else {
        // Update retry count
        $stmt = $conn->prepare("
            UPDATE email_queue SET retry_count = retry_count + 1 WHERE id = ?
        ");
        $stmt->bind_param("i", $queue_id);
        $stmt->execute();
        
        return false;
    }
}

/**
 * Process email queue (for cron job)
 */
function processEmailQueue() {
    global $conn;
    
    // Get pending emails
    $result = $conn->query("
        SELECT id FROM email_queue 
        WHERE status = 'pending' AND retry_count < 3
        ORDER BY created_at ASC
        LIMIT 10
    ");
    
    $processed = 0;
    $failed = 0;
    
    while ($row = $result->fetch_assoc()) {
        if (sendQueuedEmail($row['id'])) {
            $processed++;
        } else {
            $failed++;
        }
        
        // Small delay between emails
        usleep(500000); // 0.5 seconds
    }
    
    echo json_encode([
        'success' => true,
        'processed' => $processed,
        'failed' => $failed
    ]);
}

/**
 * Get email queue
 */
function getEmailQueue() {
    global $conn;
    
    $status = $_GET['status'] ?? 'all';
    
    $query = "SELECT * FROM email_queue";
    if ($status !== 'all') {
        $query .= " WHERE status = '" . $conn->real_escape_string($status) . "'";
    }
    $query .= " ORDER BY created_at DESC LIMIT 100";
    
    $result = $conn->query($query);
    $emails = [];
    
    while ($row = $result->fetch_assoc()) {
        $emails[] = $row;
    }
    
    echo json_encode(['success' => true, 'emails' => $emails]);
}

/**
 * Get email logs
 */
function getEmailLogs() {
    global $conn;
    
    $days = $_GET['days'] ?? 30;
    
    $result = $conn->query("
        SELECT * FROM email_logs
        WHERE sent_at >= DATE_SUB(NOW(), INTERVAL $days DAY)
        ORDER BY sent_at DESC
        LIMIT 500
    ");
    
    $logs = [];
    while ($row = $result->fetch_assoc()) {
        $logs[] = $row;
    }
    
    echo json_encode(['success' => true, 'logs' => $logs]);
}

/**
 * Manage email templates
 */
function manageTemplates() {
    global $conn;
    
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        // Get templates
        $result = $conn->query("SELECT * FROM email_templates WHERE active = 1");
        $templates = [];
        
        while ($row = $result->fetch_assoc()) {
            $templates[] = $row;
        }
        
        echo json_encode(['success' => true, 'templates' => $templates]);
    } else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Save template
        $data = json_decode(file_get_contents('php://input'), true);
        
        $stmt = $conn->prepare("
            INSERT INTO email_templates (name, type, subject, body, active)
            VALUES (?, ?, ?, ?, 1)
            ON DUPLICATE KEY UPDATE subject = VALUES(subject), body = VALUES(body)
        ");
        
        $stmt->bind_param("ssss", $data['name'], $data['type'], $data['subject'], $data['body']);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Failed to save template']);
        }
    }
}

/**
 * Test email configuration
 */
function testEmail() {
    global $conn;
    
    $to = $_GET['to'] ?? $_SESSION['email'] ?? '';
    
    if (empty($to)) {
        echo json_encode(['success' => false, 'error' => 'No email address provided']);
        return;
    }
    
    $subject = "CareConnect Email Test";
    $body = "<h2>Test Email</h2><p>This is a test email from CareConnect. If you received this, your email configuration is working correctly!</p>";
    
    // Add to queue and send immediately
    $_POST = ['to_email' => $to, 'subject' => $subject, 'body' => $body, 'send_immediately' => true];
    sendEmail();
}

/**
 * Get email settings
 */
function getEmailSettings() {
    global $conn;
    
    $settings = [
        'from_email' => 'noreply@idahosky.us',
        'from_name' => 'CareConnect',
        'reply_to_email' => 'support@idahosky.us'
    ];
    
    // Try to get from database
    $result = $conn->query("SELECT setting_key, setting_value FROM settings WHERE setting_key LIKE 'email_%'");
    
    while ($row = $result->fetch_assoc()) {
        $key = str_replace('email_', '', $row['setting_key']);
        $settings[$key] = $row['setting_value'];
    }
    
    return $settings;
}

/**
 * Manage email settings
 */
function manageSettings() {
    global $conn;
    
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        echo json_encode(['success' => true, 'settings' => getEmailSettings()]);
    } else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        
        foreach ($data as $key => $value) {
            $setting_key = 'email_' . $key;
            $stmt = $conn->prepare("
                INSERT INTO settings (setting_key, setting_value)
                VALUES (?, ?)
                ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
            ");
            $stmt->bind_param("ss", $setting_key, $value);
            $stmt->execute();
        }
        
        echo json_encode(['success' => true]);
    }
}
?>