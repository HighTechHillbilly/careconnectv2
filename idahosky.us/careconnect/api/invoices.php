<?php
// Filename: careconnect/api/invoices.php
// Enhanced Invoice Management API with Template and Logo Support
// Version 2.1 - With Logo Management

header('Content-Type: application/json');
require_once '../config/database.php';

// AUTHENTICATION CHECK TEMPORARILY DISABLED
/*
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}
*/

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? null;

try {
    switch ($method) {
        case 'GET':
            if ($action === 'get_templates') {
                getTemplates($pdo);
            } elseif ($action === 'get_company_info') {
                getCompanyInfo($pdo);
            } elseif ($action === 'get_invoice_preview') {
                getInvoicePreview($pdo, $_GET['id']);
            } elseif (isset($_GET['id'])) {
                getInvoiceDetails($pdo, $_GET['id']);
            } else {
                getAllInvoices($pdo);
            }
            break;

        case 'POST':
            $data = json_decode(file_get_contents('php://input'), true);
            $postAction = $data['action'] ?? 'generate';
            
            switch ($postAction) {
                case 'create_invoice':
                    createInvoice($pdo, $data);
                    break;
                case 'mark_paid':
                    markInvoiceAsPaid($pdo, $data['id']);
                    break;
                case 'save_template':
                    saveTemplate($pdo, $data);
                    break;
                case 'upload_logo':
                    uploadLogo($pdo);
                    break;
                case 'update_company_info':
                    updateCompanyInfo($pdo, $data);
                    break;
                case 'generate':
                default:
                    generateInvoicesFromAppointments($pdo, $data);
                    break;
            }
            break;
            
        case 'PUT':
            $data = json_decode(file_get_contents('php://input'), true);
            updateInvoice($pdo, $data);
            break;

        case 'DELETE':
            $data = json_decode(file_get_contents('php://input'), true);
            deleteInvoice($pdo, $data['id']);
            break;

        default:
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not supported']);
            break;
    }
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    error_log("API Error in invoices.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
}

// Get company information including logo
function getCompanyInfo($pdo) {
    $stmt = $pdo->query("
        SELECT setting_key, setting_value 
        FROM system_settings 
        WHERE setting_key IN ('company_name', 'company_address', 'company_phone', 'company_email', 'company_logo', 'invoice_logo_path')
    ");
    $settings = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    
    // Add default logo if not set
    if (empty($settings['company_logo']) && empty($settings['invoice_logo_path'])) {
        $settings['company_logo'] = 'assets/img/fav-logo.png';
    }
    
    echo json_encode(['success' => true, 'data' => $settings]);
}

// Update company information
function updateCompanyInfo($pdo, $data) {
    $pdo->beginTransaction();
    
    try {
        foreach ($data as $key => $value) {
            if ($key !== 'action') {
                $stmt = $pdo->prepare("
                    INSERT INTO system_settings (setting_key, setting_value, updated_at) 
                    VALUES (?, ?, NOW())
                    ON DUPLICATE KEY UPDATE setting_value = ?, updated_at = NOW()
                ");
                $stmt->execute([$key, $value, $value]);
            }
        }
        
        $pdo->commit();
        echo json_encode(['success' => true, 'message' => 'Company information updated']);
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

// Upload logo handler
function uploadLogo($pdo) {
    if (!isset($_FILES['logo'])) {
        echo json_encode(['success' => false, 'message' => 'No logo file uploaded']);
        return;
    }
    
    $file = $_FILES['logo'];
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml'];
    
    if (!in_array($file['type'], $allowedTypes)) {
        echo json_encode(['success' => false, 'message' => 'Invalid file type. Please upload JPG, PNG, GIF, or SVG']);
        return;
    }
    
    // Create uploads directory if it doesn't exist
    $uploadDir = '../uploads/logos/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'invoice_logo_' . time() . '.' . $extension;
    $filepath = $uploadDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        // Save path to database
        $stmt = $pdo->prepare("
            INSERT INTO system_settings (setting_key, setting_value, updated_at) 
            VALUES ('invoice_logo_path', ?, NOW())
            ON DUPLICATE KEY UPDATE setting_value = ?, updated_at = NOW()
        ");
        $relativePath = 'uploads/logos/' . $filename;
        $stmt->execute([$relativePath, $relativePath]);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Logo uploaded successfully',
            'logo_path' => $relativePath
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to upload logo']);
    }
}

// Get invoice preview (for printing with logo)
function getInvoicePreview($pdo, $id) {
    // Get invoice details
    $invoiceStmt = $pdo->prepare("
        SELECT i.*, c.first_name, c.last_name, c.email, c.phone,
               c.address_line1, c.city, c.state, c.zip_code
        FROM invoices i 
        JOIN clients c ON i.client_id = c.id 
        WHERE i.id = ?
    ");
    $invoiceStmt->execute([$id]);
    $invoice = $invoiceStmt->fetch(PDO::FETCH_ASSOC);

    if (!$invoice) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Invoice not found']);
        return;
    }

    // Get invoice items
    $itemsStmt = $pdo->prepare("
        SELECT ii.*, st.name as service_name 
        FROM invoice_items ii 
        LEFT JOIN service_types st ON ii.service_type_id = st.id
        WHERE ii.invoice_id = ?
    ");
    $itemsStmt->execute([$id]);
    $invoice['items'] = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get company info
    $stmt = $pdo->query("
        SELECT setting_key, setting_value 
        FROM system_settings 
        WHERE setting_key IN ('company_name', 'company_address', 'company_phone', 'company_email', 'invoice_logo_path')
    ");
    $company = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $company[$row['setting_key']] = $row['setting_value'];
    }
    
    $invoice['company'] = $company;
    echo json_encode(['success' => true, 'data' => $invoice]);
}

// Get all invoices
function getAllInvoices($pdo) {
    $stmt = $pdo->query("
        SELECT 
            i.id,
            i.invoice_number,
            i.template_id,
            i.billing_period_start,
            i.billing_period_end,
            i.subtotal,
            i.tax_amount,
            i.discount_amount,
            i.total_amount,
            i.status,
            i.due_date,
            i.paid_date,
            c.id as client_id,
            c.first_name,
            c.last_name
        FROM invoices i
        JOIN clients c ON i.client_id = c.id
        ORDER BY i.created_at DESC
    ");
    $invoices = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'data' => $invoices]);
}

// Get single invoice with details
function getInvoiceDetails($pdo, $id) {
    $invoiceStmt = $pdo->prepare("
        SELECT i.*, c.first_name, c.last_name, c.email, c.phone,
               c.address_line1, c.city, c.state, c.zip_code
        FROM invoices i 
        JOIN clients c ON i.client_id = c.id 
        WHERE i.id = ?
    ");
    $invoiceStmt->execute([$id]);
    $invoice = $invoiceStmt->fetch(PDO::FETCH_ASSOC);

    if (!$invoice) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Invoice not found']);
        return;
    }

    // Get invoice items
    $itemsStmt = $pdo->prepare("
        SELECT ii.*, a.scheduled_date, a.scheduled_duration_minutes, st.name as service_name 
        FROM invoice_items ii 
        LEFT JOIN appointments a ON ii.appointment_id = a.id 
        LEFT JOIN service_types st ON ii.service_type_id = st.id OR a.service_type_id = st.id
        WHERE ii.invoice_id = ?
    ");
    $itemsStmt->execute([$id]);
    $items = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

    $invoice['items'] = $items;
    echo json_encode(['success' => true, 'data' => $invoice]);
}

// Create new invoice
function createInvoice($pdo, $data) {
    $pdo->beginTransaction();
    
    try {
        // Generate invoice number if not provided
        $invoiceNumber = $data['invoice_number'] ?? null;
        if (!$invoiceNumber) {
            $year = date('Y');
            $stmt = $pdo->query("SELECT MAX(CAST(SUBSTRING_INDEX(invoice_number, '-', -1) AS UNSIGNED)) as max_num 
                                FROM invoices WHERE invoice_number LIKE 'INV-$year-%'");
            $result = $stmt->fetch();
            $nextNum = ($result['max_num'] ?? 0) + 1;
            $invoiceNumber = sprintf('INV-%s-%04d', $year, $nextNum);
        }
        
        // Insert invoice
        $stmt = $pdo->prepare("
            INSERT INTO invoices (
                invoice_number, template_id, client_id, billing_period_start, billing_period_end,
                subtotal, tax_rate, tax_amount, discount_percentage, discount_amount,
                total_amount, status, due_date, notes, payment_terms, created_at
            ) VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW()
            )
        ");
        
        $stmt->execute([
            $invoiceNumber,
            $data['template_id'] ?? null,
            $data['client_id'],
            $data['billing_period_start'],
            $data['billing_period_end'],
            $data['subtotal'] ?? 0,
            $data['tax_rate'] ?? 0,
            $data['tax_amount'] ?? 0,
            $data['discount_percentage'] ?? 0,
            $data['discount_amount'] ?? 0,
            $data['total_amount'] ?? 0,
            $data['status'] ?? 'draft',
            $data['due_date'],
            $data['notes'] ?? null,
            $data['payment_terms'] ?? 'Net 30 days'
        ]);
        
        $invoiceId = $pdo->lastInsertId();
        
        // Insert invoice items
        if (isset($data['items']) && is_array($data['items'])) {
            $itemStmt = $pdo->prepare("
                INSERT INTO invoice_items (
                    invoice_id, service_type_id, description, quantity, unit_rate, line_total
                ) VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            foreach ($data['items'] as $item) {
                $itemStmt->execute([
                    $invoiceId,
                    $item['service_type_id'] ?? null,
                    $item['description'],
                    $item['quantity'],
                    $item['unit_rate'],
                    $item['line_total'] ?? ($item['quantity'] * $item['unit_rate'])
                ]);
            }
        }
        
        $pdo->commit();
        echo json_encode([
            'success' => true,
            'message' => 'Invoice created successfully',
            'invoice_id' => $invoiceId,
            'invoice_number' => $invoiceNumber
        ]);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

// Update invoice
function updateInvoice($pdo, $data) {
    if (!isset($data['id'])) {
        echo json_encode(['success' => false, 'message' => 'Invoice ID required']);
        return;
    }
    
    $pdo->beginTransaction();
    
    try {
        // Update invoice
        $stmt = $pdo->prepare("
            UPDATE invoices SET
                client_id = ?,
                billing_period_start = ?,
                billing_period_end = ?,
                subtotal = ?,
                tax_rate = ?,
                tax_amount = ?,
                discount_percentage = ?,
                discount_amount = ?,
                total_amount = ?,
                status = ?,
                due_date = ?,
                notes = ?,
                payment_terms = ?,
                updated_at = NOW()
            WHERE id = ?
        ");
        
        $stmt->execute([
            $data['client_id'],
            $data['billing_period_start'],
            $data['billing_period_end'],
            $data['subtotal'] ?? 0,
            $data['tax_rate'] ?? 0,
            $data['tax_amount'] ?? 0,
            $data['discount_percentage'] ?? 0,
            $data['discount_amount'] ?? 0,
            $data['total_amount'] ?? 0,
            $data['status'] ?? 'draft',
            $data['due_date'],
            $data['notes'] ?? null,
            $data['payment_terms'] ?? 'Net 30 days',
            $data['id']
        ]);
        
        // Delete existing items and re-insert
        $stmt = $pdo->prepare("DELETE FROM invoice_items WHERE invoice_id = ?");
        $stmt->execute([$data['id']]);
        
        // Insert new items
        if (isset($data['items']) && is_array($data['items'])) {
            $itemStmt = $pdo->prepare("
                INSERT INTO invoice_items (
                    invoice_id, service_type_id, description, quantity, unit_rate, line_total
                ) VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            foreach ($data['items'] as $item) {
                $itemStmt->execute([
                    $data['id'],
                    $item['service_type_id'] ?? null,
                    $item['description'],
                    $item['quantity'],
                    $item['unit_rate'],
                    $item['line_total'] ?? ($item['quantity'] * $item['unit_rate'])
                ]);
            }
        }
        
        $pdo->commit();
        echo json_encode(['success' => true, 'message' => 'Invoice updated successfully']);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

// Delete invoice (backwards compatible)
function deleteInvoice($pdo, $invoiceId) {
    if (!$invoiceId) {
        echo json_encode(['success' => false, 'message' => 'Invoice ID not provided']);
        return;
    }

    $pdo->beginTransaction();

    try {
        // Reset appointments to unbilled if they exist
        $updateApptsStmt = $pdo->prepare("
            UPDATE appointments SET is_billed = 0 
            WHERE id IN (SELECT appointment_id FROM invoice_items WHERE invoice_id = ? AND appointment_id IS NOT NULL)
        ");
        $updateApptsStmt->execute([$invoiceId]);

        // Delete invoice items
        $deleteItemsStmt = $pdo->prepare("DELETE FROM invoice_items WHERE invoice_id = ?");
        $deleteItemsStmt->execute([$invoiceId]);
        
        // Delete invoice
        $deleteInvoiceStmt = $pdo->prepare("DELETE FROM invoices WHERE id = ?");
        $deleteInvoiceStmt->execute([$invoiceId]);

        $pdo->commit();
        echo json_encode(['success' => true, 'message' => 'Invoice deleted successfully']);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

// Mark invoice as paid
function markInvoiceAsPaid($pdo, $invoiceId) {
    if (!$invoiceId) {
        echo json_encode(['success' => false, 'message' => 'Invoice ID required']);
        return;
    }
    
    $stmt = $pdo->prepare("
        UPDATE invoices 
        SET status = 'paid', paid_date = NOW(), updated_at = NOW() 
        WHERE id = ?
    ");
    $stmt->execute([$invoiceId]);
    
    echo json_encode(['success' => true, 'message' => 'Invoice marked as paid']);
}

// Get invoice templates
function getTemplates($pdo) {
    $stmt = $pdo->query("
        SELECT t.*, 
               (SELECT COUNT(*) FROM invoice_template_items WHERE template_id = t.id) as item_count
        FROM invoice_templates t
        WHERE t.is_active = 1
        ORDER BY t.template_name
    ");
    $templates = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get items for each template
    foreach ($templates as &$template) {
        $itemStmt = $pdo->prepare("
            SELECT iti.*, st.name as service_name
            FROM invoice_template_items iti
            LEFT JOIN service_types st ON iti.service_type_id = st.id
            WHERE iti.template_id = ?
            ORDER BY iti.item_order
        ");
        $itemStmt->execute([$template['id']]);
        $template['items'] = $itemStmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    echo json_encode(['success' => true, 'data' => $templates]);
}

// Save new template
function saveTemplate($pdo, $data) {
    if (!isset($data['template_name'])) {
        echo json_encode(['success' => false, 'message' => 'Template name required']);
        return;
    }
    
    $pdo->beginTransaction();
    
    try {
        // Insert template
        $stmt = $pdo->prepare("
            INSERT INTO invoice_templates (
                template_name, template_type, description, tax_rate, 
                discount_percentage, invoice_notes, payment_terms, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        
        $stmt->execute([
            $data['template_name'],
            $data['template_type'] ?? 'custom',
            $data['description'] ?? null,
            $data['tax_rate'] ?? 0,
            $data['discount_percentage'] ?? 0,
            $data['invoice_notes'] ?? null,
            $data['payment_terms'] ?? 'Net 30 days'
        ]);
        
        $templateId = $pdo->lastInsertId();
        
        // Insert template items
        if (isset($data['items']) && is_array($data['items'])) {
            $itemStmt = $pdo->prepare("
                INSERT INTO invoice_template_items (
                    template_id, service_type_id, description, quantity, unit_rate, item_order
                ) VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            $order = 0;
            foreach ($data['items'] as $item) {
                $itemStmt->execute([
                    $templateId,
                    $item['service_type_id'] ?? null,
                    $item['description'],
                    $item['quantity'] ?? 1,
                    $item['unit_rate'] ?? 0,
                    $order++
                ]);
            }
        }
        
        $pdo->commit();
        echo json_encode([
            'success' => true,
            'message' => 'Template saved successfully',
            'template_id' => $templateId
        ]);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

// Generate invoices from appointments (backwards compatible)
function generateInvoicesFromAppointments($pdo, $data) {
    $endDate = $data['endDate'] ?? date('Y-m-d');

    $pdo->beginTransaction();

    try {
        // Find unbilled completed appointments
        $stmt = $pdo->prepare("
            SELECT * FROM appointments 
            WHERE status = 'completed' 
            AND is_billed = 0 
            AND scheduled_date <= ?
        ");
        $stmt->execute([$endDate]);
        $appointmentsToBill = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($appointmentsToBill)) {
            echo json_encode(['success' => true, 'message' => 'No new appointments to bill', 'count' => 0]);
            $pdo->rollBack();
            return;
        }

        // Group appointments by client
        $clientAppointments = [];
        foreach ($appointmentsToBill as $appointment) {
            $clientAppointments[$appointment['client_id']][] = $appointment;
        }

        $createdCount = 0;
        foreach ($clientAppointments as $clientId => $appointments) {
            $totalAmount = 0;
            $subtotal = 0;
            $startDate = min(array_column($appointments, 'scheduled_date'));

            // Generate invoice number
            $year = date('Y');
            $stmt = $pdo->query("SELECT MAX(CAST(SUBSTRING_INDEX(invoice_number, '-', -1) AS UNSIGNED)) as max_num 
                                FROM invoices WHERE invoice_number LIKE 'INV-$year-%'");
            $result = $stmt->fetch();
            $nextNum = ($result['max_num'] ?? 0) + 1;
            $invoiceNumber = sprintf('INV-%s-%04d', $year, $nextNum);
            
            // Calculate totals
            foreach ($appointments as $appointment) {
                $amount = $appointment['total_amount'] ?? 0;
                if ($amount == 0 && $appointment['billable_hours'] && $appointment['hourly_rate']) {
                    $amount = $appointment['billable_hours'] * $appointment['hourly_rate'];
                }
                $subtotal += $amount;
            }
            
            $totalAmount = $subtotal; // Can add tax calculation here if needed
            
            // Create invoice
            $invStmt = $pdo->prepare("
                INSERT INTO invoices (
                    invoice_number, client_id, billing_period_start, billing_period_end, 
                    subtotal, total_amount, status, due_date, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $dueDate = date('Y-m-d', strtotime('+30 days'));
            $invStmt->execute([
                $invoiceNumber, $clientId, $startDate, $endDate, 
                $subtotal, $totalAmount, 'draft', $dueDate
            ]);
            $invoiceId = $pdo->lastInsertId();

            // Add invoice items
            foreach ($appointments as $appointment) {
                $description = "Service on " . $appointment['scheduled_date'];
                $quantity = ($appointment['scheduled_duration_minutes'] ?? 60) / 60;
                $unitRate = $appointment['hourly_rate'] ?? 25.00;
                $lineTotal = $appointment['total_amount'] ?? ($quantity * $unitRate);
                
                $itemStmt = $pdo->prepare("
                    INSERT INTO invoice_items (
                        invoice_id, appointment_id, service_type_id, description, 
                        quantity, unit_rate, line_total
                    ) VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $itemStmt->execute([
                    $invoiceId, $appointment['id'], $appointment['service_type_id'] ?? null,
                    $description, $quantity, $unitRate, $lineTotal
                ]);
            
                // Mark appointment as billed
                $updateApptStmt = $pdo->prepare("UPDATE appointments SET is_billed = 1 WHERE id = ?");
                $updateApptStmt->execute([$appointment['id']]);
            }
            $createdCount++;
        }

        $pdo->commit();
        echo json_encode([
            'success' => true, 
            'message' => "$createdCount new invoice(s) created", 
            'count' => $createdCount
        ]);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}
?>