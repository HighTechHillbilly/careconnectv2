<?php
// Filename: careconnect/install-email-system.php
// Web-based Email System Installer for cPanel Users
// Access this file through your browser to set up the email system

session_start();

// Check if user is logged in as admin
require_once 'config/database.php';

// Simple authentication check
$authenticated = false;
if (isset($_POST['password'])) {
    // Set your installation password here
    $install_password = 'install123'; // CHANGE THIS!
    if ($_POST['password'] === $install_password) {
        $_SESSION['installer_auth'] = true;
    }
}

if (isset($_SESSION['installer_auth']) && $_SESSION['installer_auth'] === true) {
    $authenticated = true;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareConnect Email System Installer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <style>
        .step-card {
            margin-bottom: 20px;
            border-left: 4px solid #007bff;
        }
        .step-card.success {
            border-left-color: #28a745;
        }
        .step-card.error {
            border-left-color: #dc3545;
        }
        .step-card.warning {
            border-left-color: #ffc107;
        }
        .log-output {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 12px;
            max-height: 200px;
            overflow-y: auto;
        }
        .copy-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            padding: 5px 10px;
            font-size: 12px;
        }
        .code-block {
            position: relative;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <h1 class="mb-4">
                    <i class="bi bi-envelope"></i> CareConnect Email System Installer
                </h1>
                
                <?php if (!$authenticated): ?>
                <!-- Authentication Form -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Authentication Required</h5>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Installation Password</label>
                                <input type="password" name="password" class="form-control" required autofocus>
                                <small class="text-muted">Default: install123 (change in install-email-system.php line 11)</small>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-unlock"></i> Login to Installer
                            </button>
                        </form>
                    </div>
                </div>
                <?php else: ?>
                
                <!-- Installation Steps -->
                <?php
                $steps = [];
                $overall_success = true;
                
                // Get server paths
                $base_path = realpath(dirname(__FILE__));
                $home_path = isset($_SERVER['HOME']) ? $_SERVER['HOME'] : '/home/' . get_current_user();
                
                // Step 1: Check PHP Version
                $php_version = phpversion();
                $php_ok = version_compare($php_version, '7.4.0', '>=');
                $steps[] = [
                    'title' => 'PHP Version Check',
                    'status' => $php_ok ? 'success' : 'error',
                    'message' => "PHP Version: $php_version " . ($php_ok ? '✓' : '(7.4+ required)'),
                ];
                if (!$php_ok) $overall_success = false;
                
                // Step 2: Check Database Connection
                $db_ok = false;
                try {
                    if ($pdo) {
                        $stmt = $pdo->query("SELECT 1");
                        $db_ok = true;
                        $steps[] = [
                            'title' => 'Database Connection',
                            'status' => 'success',
                            'message' => 'Database connected successfully ✓',
                        ];
                    }
                } catch (Exception $e) {
                    $steps[] = [
                        'title' => 'Database Connection',
                        'status' => 'error',
                        'message' => 'Database connection failed: ' . $e->getMessage(),
                    ];
                    $overall_success = false;
                }
                
                // Step 3: Check Email Tables
                if ($db_ok) {
                    $tables_to_check = [
                        'email_config',
                        'email_templates',
                        'email_queue',
                        'email_logs',
                        'invoice_emails',
                        'email_preferences',
                        'email_automation_rules'
                    ];
                    
                    $missing_tables = [];
                    foreach ($tables_to_check as $table) {
                        try {
                            $stmt = $pdo->query("SELECT 1 FROM $table LIMIT 1");
                        } catch (Exception $e) {
                            $missing_tables[] = $table;
                        }
                    }
                    
                    if (empty($missing_tables)) {
                        $steps[] = [
                            'title' => 'Database Tables',
                            'status' => 'success',
                            'message' => 'All email tables exist ✓',
                        ];
                        
                        // Check if templates are populated
                        $stmt = $pdo->query("SELECT COUNT(*) as count FROM email_templates");
                        $template_count = $stmt->fetch()['count'];
                        if ($template_count == 0) {
                            $steps[] = [
                                'title' => 'Email Templates',
                                'status' => 'warning',
                                'message' => 'No email templates found. Import sql/email_tables.sql to add default templates.',
                            ];
                        }
                    } else {
                        $steps[] = [
                            'title' => 'Database Tables',
                            'status' => 'error',
                            'message' => 'Missing tables: ' . implode(', ', $missing_tables) . 
                                        '<br><strong>Action Required:</strong> Import sql/email_tables.sql via phpMyAdmin',
                        ];
                        $overall_success = false;
                    }
                }
                
                // Step 4: Check Required Directories
                $dirs_to_check = [
                    'cron' => is_dir('cron'),
                    'logs' => is_dir('logs'),
                    'sql' => is_dir('sql'),
                ];
                
                $missing_dirs = [];
                foreach ($dirs_to_check as $dir => $exists) {
                    if (!$exists) {
                        // Try to create the directory
                        if (@mkdir($dir, 0755)) {
                            $dirs_to_check[$dir] = true;
                        } else {
                            $missing_dirs[] = $dir;
                        }
                    }
                }
                
                if (empty($missing_dirs)) {
                    $steps[] = [
                        'title' => 'Required Directories',
                        'status' => 'success',
                        'message' => 'All directories exist ✓',
                    ];
                } else {
                    $steps[] = [
                        'title' => 'Required Directories',
                        'status' => 'warning',
                        'message' => 'Could not create: ' . implode(', ', $missing_dirs) . 
                                    '<br>Create these folders manually in File Manager',
                    ];
                }
                
                // Step 5: Check Required Files
                $files_to_check = [
                    'api/email.php' => 'Email API',
                    'cron/email_processor.php' => 'Email Processor',
                    'assets/js/email.js' => 'Email JavaScript',
                    'emails.html' => 'Email Interface',
                ];
                
                $missing_files = [];
                foreach ($files_to_check as $file => $name) {
                    if (!file_exists($file)) {
                        $missing_files[$file] = $name;
                    }
                }
                
                if (empty($missing_files)) {
                    $steps[] = [
                        'title' => 'Required Files',
                        'status' => 'success',
                        'message' => 'All required files present ✓',
                    ];
                } else {
                    $file_list = '';
                    foreach ($missing_files as $file => $name) {
                        $file_list .= "• <code>$file</code> - $name<br>";
                    }
                    $steps[] = [
                        'title' => 'Required Files',
                        'status' => 'warning',
                        'message' => 'Missing files:<br>' . $file_list . 
                                    '<br><strong>Action:</strong> Upload these files via File Manager',
                    ];
                }
                
                // Step 6: Check PHPMailer
                $phpmailer_installed = false;
                if (file_exists('vendor/autoload.php')) {
                    require_once 'vendor/autoload.php';
                    if (class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
                        $phpmailer_installed = true;
                    }
                }
                
                $steps[] = [
                    'title' => 'PHPMailer Library',
                    'status' => $phpmailer_installed ? 'success' : 'warning',
                    'message' => $phpmailer_installed ? 
                        'PHPMailer installed ✓' : 
                        'PHPMailer not installed (optional but recommended for better email delivery)',
                ];
                
                // Step 7: Check Email Configuration
                if ($db_ok && empty($missing_tables)) {
                    try {
                        $stmt = $pdo->query("SELECT * FROM email_config WHERE is_default = 1 LIMIT 1");
                        $config = $stmt->fetch(PDO::FETCH_ASSOC);
                        
                        if ($config) {
                            $steps[] = [
                                'title' => 'Email Configuration',
                                'status' => 'success',
                                'message' => 'Email configuration found ✓<br>' .
                                           'SMTP Host: ' . $config['smtp_host'] . '<br>' .
                                           'From: ' . $config['from_email'],
                            ];
                        } else {
                            $steps[] = [
                                'title' => 'Email Configuration',
                                'status' => 'warning',
                                'message' => 'No email configuration found.<br>' .
                                           '<strong>Action:</strong> Configure in Emails > Settings tab after setup.',
                            ];
                        }
                    } catch (Exception $e) {
                        // Table might not exist yet
                    }
                }
                
                // Step 8: Test Email Sending
                if (isset($_POST['test_email'])) {
                    $test_email = filter_var($_POST['test_email_address'], FILTER_VALIDATE_EMAIL);
                    if ($test_email) {
                        $headers = "From: noreply@" . $_SERVER['HTTP_HOST'] . "\r\n";
                        $headers .= "Reply-To: noreply@" . $_SERVER['HTTP_HOST'] . "\r\n";
                        $headers .= "X-Mailer: PHP/" . phpversion();
                        
                        $test_result = @mail(
                            $test_email,
                            'CareConnect Test Email',
                            'This is a test email from CareConnect Email System. If you received this, your email system is working!',
                            $headers
                        );
                        
                        $steps[] = [
                            'title' => 'Email Test',
                            'status' => $test_result ? 'success' : 'error',
                            'message' => $test_result ? 
                                "Test email sent to $test_email ✓<br>Check your inbox!" : 
                                'Failed to send test email. Check your server email configuration.',
                        ];
                    } else {
                        $steps[] = [
                            'title' => 'Email Test',
                            'status' => 'error',
                            'message' => 'Invalid email address provided',
                        ];
                    }
                }
                ?>
                
                <!-- Progress Summary -->
                <div class="alert alert-<?php echo $overall_success ? 'success' : 'warning'; ?> mb-4">
                    <h5 class="alert-heading">
                        <?php if ($overall_success): ?>
                            <i class="bi bi-check-circle"></i> System Ready!
                        <?php else: ?>
                            <i class="bi bi-exclamation-triangle"></i> Setup Required
                        <?php endif; ?>
                    </h5>
                    <p class="mb-0">
                        <?php if ($overall_success): ?>
                            Your email system is configured and ready to use.
                        <?php else: ?>
                            Please complete the required steps below to finish setup.
                        <?php endif; ?>
                    </p>
                </div>
                
                <!-- Display Installation Steps -->
                <?php foreach ($steps as $step): ?>
                <div class="card step-card <?php echo $step['status']; ?>">
                    <div class="card-body">
                        <h6 class="card-title">
                            <?php if ($step['status'] === 'success'): ?>
                                <i class="bi bi-check-circle text-success"></i>
                            <?php elseif ($step['status'] === 'error'): ?>
                                <i class="bi bi-x-circle text-danger"></i>
                            <?php else: ?>
                                <i class="bi bi-exclamation-triangle text-warning"></i>
                            <?php endif; ?>
                            <?php echo $step['title']; ?>
                        </h6>
                        <p class="card-text mb-0"><?php echo $step['message']; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <!-- Test Email Form -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-envelope"></i> Send Test Email
                        </h5>
                        <form method="POST" class="row g-3">
                            <div class="col-md-8">
                                <input type="email" name="test_email_address" class="form-control" 
                                       placeholder="your@email.com" required>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" name="test_email" class="btn btn-primary w-100">
                                    <i class="bi bi-send"></i> Send Test
                                </button>
                            </div>
                        </form>
                        <small class="text-muted">This tests the basic PHP mail() function on your server.</small>
                    </div>
                </div>
                
                <!-- Cron Job Setup Instructions -->
                <div class="card mt-3">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-clock"></i> Cron Job Setup (cPanel)
                        </h5>
                        <p>Copy these commands and add them in cPanel > Cron Jobs:</p>
                        
                        <div class="code-block">
                            <button class="btn btn-sm btn-outline-secondary copy-btn" onclick="copyToClipboard('cron1')">
                                <i class="bi bi-clipboard"></i> Copy
                            </button>
                            <strong>Every 5 minutes - Process Email Queue</strong><br>
                            <code id="cron1">*/5 * * * * /usr/bin/php <?php echo $base_path; ?>/cron/email_processor.php queue</code>
                        </div>
                        
                        <div class="code-block">
                            <button class="btn btn-sm btn-outline-secondary copy-btn" onclick="copyToClipboard('cron2')">
                                <i class="bi bi-clipboard"></i> Copy
                            </button>
                            <strong>Daily at 9 AM - Appointment Reminders</strong><br>
                            <code id="cron2">0 9 * * * /usr/bin/php <?php echo $base_path; ?>/cron/email_processor.php reminders</code>
                        </div>
                        
                        <div class="code-block">
                            <button class="btn btn-sm btn-outline-secondary copy-btn" onclick="copyToClipboard('cron3')">
                                <i class="bi bi-clipboard"></i> Copy
                            </button>
                            <strong>Daily at 10 AM - Invoice Reminders</strong><br>
                            <code id="cron3">0 10 * * * /usr/bin/php <?php echo $base_path; ?>/cron/email_processor.php invoices</code>
                        </div>
                        
                        <div class="code-block">
                            <button class="btn btn-sm btn-outline-secondary copy-btn" onclick="copyToClipboard('cron4')">
                                <i class="bi bi-clipboard"></i> Copy
                            </button>
                            <strong>Daily at 8 AM - All Tasks</strong><br>
                            <code id="cron4">0 8 * * * /usr/bin/php <?php echo $base_path; ?>/cron/email_processor.php all</code>
                        </div>
                    </div>
                </div>
                
                <!-- Email Configuration Guide -->
                <div class="card mt-3">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-gear"></i> Email Configuration Settings
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h6>For cPanel Email (Recommended)</h6>
                                <ul class="list-unstyled">
                                    <li><strong>SMTP Host:</strong> localhost</li>
                                    <li><strong>SMTP Port:</strong> 465</li>
                                    <li><strong>Security:</strong> SSL</li>
                                    <li><strong>Username:</strong> noreply@<?php echo $_SERVER['HTTP_HOST']; ?></li>
                                    <li><strong>Password:</strong> [your email password]</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>For Gmail (Alternative)</h6>
                                <ul class="list-unstyled">
                                    <li><strong>SMTP Host:</strong> smtp.gmail.com</li>
                                    <li><strong>SMTP Port:</strong> 587</li>
                                    <li><strong>Security:</strong> TLS</li>
                                    <li><strong>Username:</strong> your@gmail.com</li>
                                    <li><strong>Password:</strong> [App Password]</li>
                                </ul>
                                <small class="text-muted">Gmail requires 2FA and App Password</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="card mt-3">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-link-45deg"></i> Quick Links
                        </h5>
                        <div class="btn-group" role="group">
                            <a href="emails.html" class="btn btn-primary" target="_blank">
                                <i class="bi bi-envelope"></i> Email Management
                            </a>
                            <a href="email-test.html" class="btn btn-secondary" target="_blank">
                                <i class="bi bi-bug"></i> Advanced Test Page
                            </a>
                            <a href="/phpmyadmin" class="btn btn-warning" target="_blank">
                                <i class="bi bi-database"></i> phpMyAdmin
                            </a>
                            <a href="/cpanel" class="btn btn-info" target="_blank">
                                <i class="bi bi-gear"></i> cPanel
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Next Steps -->
                <div class="card mt-3">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-list-check"></i> Next Steps
                        </h5>
                        <ol>
                            <li><strong>Import Database Tables</strong> - Use phpMyAdmin to import <code>sql/email_tables.sql</code></li>
                            <li><strong>Upload Missing Files</strong> - Use File Manager to upload any missing files</li>
                            <li><strong>Set Up Cron Jobs</strong> - Copy the commands above into cPanel Cron Jobs</li>
                            <li><strong>Configure Email Settings</strong> - Go to Emails > Settings to configure SMTP</li>
                            <li><strong>Test Email Sending</strong> - Send a test invoice or use the test form above</li>
                            <li><strong>Delete This Installer</strong> - Remove this file for security</li>
                        </ol>
                    </div>
                </div>
                
                <!-- Security Warning -->
                <div class="alert alert-danger mt-3">
                    <h5 class="alert-heading">
                        <i class="bi bi-shield-exclamation"></i> Security Warning
                    </h5>
                    <p>Delete this installation file after setup is complete to prevent unauthorized access!</p>
                    <form method="POST" class="mt-2">
                        <button type="submit" name="delete_installer" class="btn btn-danger"
                                onclick="return confirm('Are you sure you want to delete this installer? Make sure setup is complete first!')">
                            <i class="bi bi-trash"></i> Delete This Installer
                        </button>
                    </form>
                </div>
                
                <?php
                // Handle installer deletion
                if (isset($_POST['delete_installer'])) {
                    if (@unlink(__FILE__)) {
                        echo '<div class="alert alert-success">
                                <i class="bi bi-check-circle"></i> Installer deleted successfully! 
                                Redirecting to email management...
                              </div>';
                        echo '<script>setTimeout(function(){ window.location = "emails.html"; }, 2000);</script>';
                    } else {
                        echo '<div class="alert alert-danger">
                                <i class="bi bi-x-circle"></i> Could not delete installer. 
                                Please delete manually via File Manager: ' . basename(__FILE__) . '
                              </div>';
                    }
                }
                ?>
                
                <?php endif; // authenticated ?>
            </div>
        </div>
    </div>
    
    <script>
        function copyToClipboard(elementId) {
            const element = document.getElementById(elementId);
            const text = element.textContent || element.innerText;
            
            if (navigator.clipboard) {
                navigator.clipboard.writeText(text).then(function() {
                    showToast('Copied to clipboard!');
                });
            } else {
                // Fallback for older browsers
                const textarea = document.createElement('textarea');
                textarea.value = text;
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);
                showToast('Copied to clipboard!');
            }
        }
        
        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'alert alert-success position-fixed top-0 start-50 translate-middle-x mt-3';
            toast.style.zIndex = '9999';
            toast.innerHTML = '<i class="bi bi-check-circle"></i> ' + message;
            document.body.appendChild(toast);
            
            setTimeout(function() {
                toast.remove();
            }, 3000);
        }
    </script>
</body>
</html>
