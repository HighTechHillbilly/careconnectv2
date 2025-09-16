<?php
/**
 * File: email_processor.php
 * Path: /idahosky.us/careconnect/cron/email_processor.php
 * 
 * Email Cron Processor
 * Handles automated email sending for CareConnect
 * Run this via cron job to process queues and send automatic reminders
 */

// Set up environment
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Include database configuration
require_once dirname(__FILE__) . '/../config/database.php';

// Get command line argument
$task = $argv[1] ?? 'queue';

// Log function
function logMessage($message) {
    $logFile = dirname(__FILE__) . '/email_cron.log';
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND);
}

// Main execution
logMessage("Starting email cron task: $task");

switch($task) {
    case 'queue':
        processEmailQueue();
        break;
    case 'reminders':
        sendAppointmentReminders();
        break;
    case 'invoices':
        sendInvoiceReminders();
        break;
    case 'all':
        processEmailQueue();
        sendAppointmentReminders();
        sendInvoiceReminders();
        break;
    default:
        logMessage("Unknown task: $task");
}

logMessage("Completed email cron task: $task");

/**
 * Process pending emails in queue
 */
function processEmailQueue() {
    global $conn;
    
    logMessage("Processing email queue...");
    
    // Get pending emails (max 20 at a time)
    $result = $conn->query("
        SELECT * FROM email_queue 
        WHERE status = 'pending' 
        AND retry_count < 3
        ORDER BY created_at ASC
        LIMIT 20
    ");
    
    $processed = 0;
    $failed = 0;
    
    while ($email = $result->fetch_assoc()) {
        if (sendEmail($email)) {
            // Mark as sent
            $stmt = $conn->prepare("
                UPDATE email_queue 
                SET status = 'sent', sent_at = NOW() 
                WHERE id = ?
            ");
            $stmt->bind_param("i", $email['id']);
            $stmt->execute();
            
            // Log success
            logEmailSent($email);
            $processed++;
            
            logMessage("Sent email to: " . $email['to_email']);
        } else {
            // Increment retry count
            $stmt = $conn->prepare("
                UPDATE email_queue 
                SET retry_count = retry_count + 1 
                WHERE id = ?
            ");
            $stmt->bind_param("i", $email['id']);
            $stmt->execute();
            
            $failed++;
            logMessage("Failed to send email to: " . $email['to_email']);
        }
        
        // Small delay between emails
        usleep(500000); // 0.5 seconds
    }
    
    logMessage("Queue processed - Sent: $processed, Failed: $failed");
}

/**
 * Send appointment reminders (24 hours before)
 */
function sendAppointmentReminders() {
    global $conn;
    
    logMessage("Checking for appointment reminders...");
    
    // Get appointments for tomorrow that haven't been reminded
    $tomorrow = date('Y-m-d', strtotime('+1 day'));
    
    $query = "
        SELECT 
            a.*,
            c.first_name AS client_name,
            c.email AS client_email,
            cg.first_name AS caregiver_name,
            cg.email AS caregiver_email
        FROM appointments a
        JOIN clients c ON a.client_id = c.id
        LEFT JOIN caregivers cg ON a.caregiver_id = cg.id
        WHERE DATE(a.appointment_date) = ?
        AND a.status = 'scheduled'
        AND a.id NOT IN (
            SELECT related_id 
            FROM email_logs 
            WHERE type = 'appointment_reminder'
            AND DATE(sent_at) = CURDATE()
        )
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $tomorrow);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $reminders_sent = 0;
    
    while ($appointment = $result->fetch_assoc()) {
        // Send reminder to client
        if ($appointment['client_email']) {
            $subject = "Appointment Reminder - Tomorrow at " . date('g:i A', strtotime($appointment['appointment_time']));
            $body = buildAppointmentReminderEmail($appointment, 'client');
            
            queueEmail($appointment['client_email'], $subject, $body, 'appointment_reminder', $appointment['id']);
            $reminders_sent++;
        }
        
        // Send reminder to caregiver
        if ($appointment['caregiver_email']) {
            $subject = "Work Schedule - Tomorrow at " . date('g:i A', strtotime($appointment['appointment_time']));
            $body = buildAppointmentReminderEmail($appointment, 'caregiver');
            
            queueEmail($appointment['caregiver_email'], $subject, $body, 'appointment_reminder', $appointment['id']);
            $reminders_sent++;
        }
    }
    
    logMessage("Sent $reminders_sent appointment reminders");
}

/**
 * Send invoice reminders
 */
function sendInvoiceReminders() {
    global $conn;
    
    logMessage("Checking for invoice reminders...");
    
    // Get unpaid invoices due in 3 days
    $three_days = date('Y-m-d', strtotime('+3 days'));
    
    $query = "
        SELECT 
            i.*,
            c.first_name AS client_name,
            c.email AS client_email
        FROM invoices i
        JOIN clients c ON i.client_id = c.id
        WHERE i.due_date = ?
        AND i.status = 'pending'
        AND i.id NOT IN (
            SELECT related_id 
            FROM email_logs 
            WHERE type = 'invoice_reminder'
            AND DATE(sent_at) >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        )
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $three_days);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $reminders_sent = 0;
    
    while ($invoice = $result->fetch_assoc()) {
        if ($invoice['client_email']) {
            $subject = "Payment Reminder - Invoice #" . $invoice['invoice_number'];
            $body = buildInvoiceReminderEmail($invoice);
            
            queueEmail($invoice['client_email'], $subject, $body, 'invoice_reminder', $invoice['id']);
            $reminders_sent++;
        }
    }
    
    // Check for overdue invoices
    $query = "
        SELECT 
            i.*,
            c.first_name AS client_name,
            c.email AS client_email
        FROM invoices i
        JOIN clients c ON i.client_id = c.id
        WHERE i.due_date < CURDATE()
        AND i.status = 'pending'
        AND i.id NOT IN (
            SELECT related_id 
            FROM email_logs 
            WHERE type = 'invoice_overdue'
            AND DATE(sent_at) >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        )
    ";
    
    $result = $conn->query($query);
    $overdue_sent = 0;
    
    while ($invoice = $result->fetch_assoc()) {
        if ($invoice['client_email']) {
            $subject = "Overdue Notice - Invoice #" . $invoice['invoice_number'];
            $body = buildInvoiceOverdueEmail($invoice);
            
            queueEmail($invoice['client_email'], $subject, $body, 'invoice_overdue', $invoice['id']);
            $overdue_sent++;
        }
    }
    
    logMessage("Sent $reminders_sent invoice reminders and $overdue_sent overdue notices");
}

/**
 * Queue an email
 */
function queueEmail($to, $subject, $body, $type, $related_id = null) {
    global $conn;
    
    $stmt = $conn->prepare("
        INSERT INTO email_queue (to_email, subject, body, type, related_id, status, created_at)
        VALUES (?, ?, ?, ?, ?, 'pending', NOW())
    ");
    
    $stmt->bind_param("ssssi", $to, $subject, $body, $type, $related_id);
    $stmt->execute();
    
    return $conn->insert_id;
}

/**
 * Send email
 */
function sendEmail($email) {
    // Get email settings
    $settings = getEmailSettings();
    
    // Prepare headers
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: " . $settings['from_name'] . " <" . $settings['from_email'] . ">\r\n";
    $headers .= "Reply-To: " . $settings['reply_to_email'] . "\r\n";
    
    // Send email
    return mail($email['to_email'], $email['subject'], $email['body'], $headers);
}

/**
 * Get email settings
 */
function getEmailSettings() {
    global $conn;
    
    $settings = [
        'from_email' => 'noreply@idahosky.us',
        'from_name' => 'Idaho Sky In-Home Care',
        'reply_to_email' => 'support@idahosky.us'
    ];
    
    $result = $conn->query("SELECT setting_key, setting_value FROM settings WHERE setting_key LIKE 'email_%'");
    
    while ($row = $result->fetch_assoc()) {
        $key = str_replace('email_', '', $row['setting_key']);
        $settings[$key] = $row['setting_value'];
    }
    
    return $settings;
}

/**
 * Log email sent
 */
function logEmailSent($email) {
    global $conn;
    
    $stmt = $conn->prepare("
        INSERT INTO email_logs (to_email, subject, type, status, sent_at, queue_id)
        VALUES (?, ?, ?, 'sent', NOW(), ?)
    ");
    
    $stmt->bind_param("sssi", $email['to_email'], $email['subject'], $email['type'], $email['id']);
    $stmt->execute();
}

/**
 * Build appointment reminder email
 */
function buildAppointmentReminderEmail($appointment, $recipient_type) {
    $time = date('g:i A', strtotime($appointment['appointment_time']));
    $date = date('l, F j, Y', strtotime($appointment['appointment_date']));
    
    if ($recipient_type == 'client') {
        $html = "
            <h2>Appointment Reminder</h2>
            <p>Dear {$appointment['client_name']},</p>
            <p>This is a reminder about your upcoming appointment:</p>
            <hr>
            <p><strong>Date:</strong> $date</p>
            <p><strong>Time:</strong> $time</p>
            <p><strong>Caregiver:</strong> {$appointment['caregiver_name']}</p>
            <p><strong>Service:</strong> {$appointment['service_type']}</p>
            <hr>
            <p>If you need to reschedule, please contact us as soon as possible.</p>
            <p>Thank you,<br>Idaho Sky In-Home Care</p>
        ";
    } else {
        $html = "
            <h2>Work Schedule Reminder</h2>
            <p>Dear {$appointment['caregiver_name']},</p>
            <p>You have a scheduled appointment tomorrow:</p>
            <hr>
            <p><strong>Client:</strong> {$appointment['client_name']}</p>
            <p><strong>Date:</strong> $date</p>
            <p><strong>Time:</strong> $time</p>
            <p><strong>Service:</strong> {$appointment['service_type']}</p>
            <hr>
            <p>Please arrive on time. Contact the office if you have any questions.</p>
            <p>Thank you,<br>Idaho Sky In-Home Care</p>
        ";
    }
    
    return $html;
}

/**
 * Build invoice reminder email
 */
function buildInvoiceReminderEmail($invoice) {
    $due_date = date('F j, Y', strtotime($invoice['due_date']));
    
    $html = "
        <h2>Payment Reminder</h2>
        <p>Dear {$invoice['client_name']},</p>
        <p>This is a friendly reminder that your invoice is due soon.</p>
        <hr>
        <p><strong>Invoice Number:</strong> {$invoice['invoice_number']}</p>
        <p><strong>Amount Due:</strong> \${$invoice['total_amount']}</p>
        <p><strong>Due Date:</strong> $due_date</p>
        <hr>
        <p>Please ensure payment is made by the due date to avoid any late fees.</p>
        <p>Thank you for your prompt attention to this matter.</p>
        <p>Idaho Sky In-Home Care</p>
    ";
    
    return $html;
}

/**
 * Build invoice overdue email
 */
function buildInvoiceOverdueEmail($invoice) {
    $due_date = date('F j, Y', strtotime($invoice['due_date']));
    $days_overdue = floor((time() - strtotime($invoice['due_date'])) / (60 * 60 * 24));
    
    $html = "
        <h2>Overdue Invoice Notice</h2>
        <p>Dear {$invoice['client_name']},</p>
        <p>Your invoice is now <strong>$days_overdue days overdue</strong>. Please make payment immediately.</p>
        <hr>
        <p><strong>Invoice Number:</strong> {$invoice['invoice_number']}</p>
        <p><strong>Amount Due:</strong> \${$invoice['total_amount']}</p>
        <p><strong>Original Due Date:</strong> $due_date</p>
        <p><strong>Status:</strong> <span style='color:red;'>OVERDUE</span></p>
        <hr>
        <p>Please contact us immediately if you need to discuss payment arrangements.</p>
        <p>Idaho Sky In-Home Care<br>Phone: (555) 123-4567</p>
    ";
    
    return $html;
}
?>