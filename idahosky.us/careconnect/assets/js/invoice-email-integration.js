/**
 * File: invoice-email-integration.js
 * Path: /idahosky.us/careconnect/assets/js/invoice-email-integration.js
 * 
 * Invoice Email Integration
 * Adds email functionality to the invoice system
 * Updated for PHP version of the site
 */

// Add email buttons to invoice pages
document.addEventListener('DOMContentLoaded', function() {
    // Check if we're on the invoices page
    if (window.location.pathname.includes('invoices.php')) {
        addInvoiceEmailButtons();
        setupInvoiceEmailHandlers();
    }
});

/**
 * Add email buttons to invoice rows
 */
function addInvoiceEmailButtons() {
    // Wait for invoices to load
    setTimeout(() => {
        const invoiceRows = document.querySelectorAll('tr[data-invoice-id]');
        
        invoiceRows.forEach(row => {
            const invoiceId = row.dataset.invoiceId;
            const actionsCell = row.querySelector('td:last-child');
            
            if (actionsCell && !actionsCell.querySelector('.btn-email')) {
                // Add email button
                const emailBtn = document.createElement('button');
                emailBtn.className = 'btn btn-sm btn-info btn-email ms-1';
                emailBtn.innerHTML = '<i class="fas fa-envelope"></i>';
                emailBtn.title = 'Send Email';
                emailBtn.onclick = () => showInvoiceEmailDialog(invoiceId);
                
                actionsCell.appendChild(emailBtn);
            }
        });
    }, 1000);
}

/**
 * Show invoice email dialog
 */
function showInvoiceEmailDialog(invoiceId) {
    // Get invoice details
    fetch(`/careconnect/api/invoices.php?action=get&id=${invoiceId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.invoice) {
                const invoice = data.invoice;
                showEmailOptions(invoice);
            } else {
                alert('Error loading invoice details');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to load invoice');
        });
}

/**
 * Show email options for invoice
 */
function showEmailOptions(invoice) {
    // Create modal
    const modalHtml = `
        <div class="modal fade" id="invoiceEmailModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Send Invoice Email</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p><strong>Invoice:</strong> #${invoice.invoice_number}</p>
                        <p><strong>Client:</strong> ${invoice.client_name}</p>
                        <p><strong>Amount:</strong> $${invoice.total_amount}</p>
                        <hr>
                        <p>Select email type:</p>
                        <div class="list-group">
                            <button class="list-group-item list-group-item-action" onclick="sendInvoiceEmail(${invoice.id}, 'new')">
                                <i class="fas fa-file-invoice"></i> New Invoice Notification
                            </button>
                            <button class="list-group-item list-group-item-action" onclick="sendInvoiceEmail(${invoice.id}, 'reminder')">
                                <i class="fas fa-bell"></i> Payment Reminder
                            </button>
                            <button class="list-group-item list-group-item-action" onclick="sendInvoiceEmail(${invoice.id}, 'overdue')">
                                <i class="fas fa-exclamation-triangle"></i> Overdue Notice
                            </button>
                            <button class="list-group-item list-group-item-action" onclick="sendInvoiceEmail(${invoice.id}, 'receipt')">
                                <i class="fas fa-check-circle"></i> Payment Receipt
                            </button>
                            <button class="list-group-item list-group-item-action" onclick="sendCustomInvoiceEmail(${invoice.id})">
                                <i class="fas fa-edit"></i> Custom Email
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Remove existing modal if any
    const existingModal = document.getElementById('invoiceEmailModal');
    if (existingModal) {
        existingModal.remove();
    }
    
    // Add modal to body
    document.body.insertAdjacentHTML('beforeend', modalHtml);
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('invoiceEmailModal'));
    modal.show();
}

/**
 * Send invoice email
 */
function sendInvoiceEmail(invoiceId, emailType) {
    // Close modal
    bootstrap.Modal.getInstance(document.getElementById('invoiceEmailModal')).hide();
    
    // Show loading
    showLoading('Sending email...');
    
    // Get invoice details and send email
    fetch(`/careconnect/api/invoices.php?action=get&id=${invoiceId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.invoice) {
                const invoice = data.invoice;
                const emailData = buildInvoiceEmail(invoice, emailType);
                
                // Send email
                return fetch('/careconnect/api/email.php?action=send', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        to_email: invoice.client_email,
                        subject: emailData.subject,
                        body: emailData.body,
                        type: 'invoice',
                        related_id: invoiceId,
                        send_immediately: true
                    })
                });
            } else {
                throw new Error('Failed to load invoice');
            }
        })
        .then(response => response.json())
        .then(data => {
            hideLoading();
            if (data.success) {
                showSuccess('Email sent successfully!');
                // Log the email
                logInvoiceEmail(invoiceId, emailType);
            } else {
                alert('Error: ' + data.error);
            }
        })
        .catch(error => {
            hideLoading();
            console.error('Error:', error);
            alert('Failed to send email');
        });
}

/**
 * Build invoice email content
 */
function buildInvoiceEmail(invoice, emailType) {
    let subject = '';
    let body = '';
    
    const dueDate = new Date(invoice.due_date).toLocaleDateString();
    const invoiceLink = `${window.location.origin}/careconnect/view-invoice.php?id=${invoice.id}`;
    
    switch(emailType) {
        case 'new':
            subject = `Invoice #${invoice.invoice_number} from Idaho Sky In-Home Care`;
            body = `
                <h2>New Invoice</h2>
                <p>Dear ${invoice.client_name},</p>
                <p>We have generated a new invoice for your account.</p>
                <hr>
                <p><strong>Invoice Number:</strong> ${invoice.invoice_number}</p>
                <p><strong>Amount Due:</strong> $${invoice.total_amount}</p>
                <p><strong>Due Date:</strong> ${dueDate}</p>
                <hr>
                <p><a href="${invoiceLink}" style="background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">View Invoice</a></p>
                <p>Thank you for your business!</p>
                <p>Idaho Sky In-Home Care</p>
            `;
            break;
            
        case 'reminder':
            subject = `Payment Reminder: Invoice #${invoice.invoice_number}`;
            body = `
                <h2>Payment Reminder</h2>
                <p>Dear ${invoice.client_name},</p>
                <p>This is a friendly reminder that invoice #${invoice.invoice_number} is due on ${dueDate}.</p>
                <hr>
                <p><strong>Amount Due:</strong> $${invoice.total_amount}</p>
                <p><strong>Due Date:</strong> ${dueDate}</p>
                <hr>
                <p><a href="${invoiceLink}" style="background: #ffc107; color: black; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Pay Invoice</a></p>
                <p>Please let us know if you have any questions.</p>
                <p>Idaho Sky In-Home Care</p>
            `;
            break;
            
        case 'overdue':
            subject = `Overdue Notice: Invoice #${invoice.invoice_number}`;
            body = `
                <h2>Overdue Invoice Notice</h2>
                <p>Dear ${invoice.client_name},</p>
                <p>Invoice #${invoice.invoice_number} is now overdue. Please make payment as soon as possible.</p>
                <hr>
                <p><strong>Amount Due:</strong> $${invoice.total_amount}</p>
                <p><strong>Original Due Date:</strong> ${dueDate}</p>
                <p><strong>Status:</strong> <span style="color: red;">OVERDUE</span></p>
                <hr>
                <p><a href="${invoiceLink}" style="background: #dc3545; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Pay Now</a></p>
                <p>Please contact us if you need to discuss payment arrangements.</p>
                <p>Idaho Sky In-Home Care</p>
            `;
            break;
            
        case 'receipt':
            subject = `Payment Receipt: Invoice #${invoice.invoice_number}`;
            body = `
                <h2>Payment Receipt</h2>
                <p>Dear ${invoice.client_name},</p>
                <p>Thank you for your payment! This email confirms we have received payment for invoice #${invoice.invoice_number}.</p>
                <hr>
                <p><strong>Invoice Number:</strong> ${invoice.invoice_number}</p>
                <p><strong>Amount Paid:</strong> $${invoice.total_amount}</p>
                <p><strong>Payment Date:</strong> ${new Date().toLocaleDateString()}</p>
                <hr>
                <p>Thank you for your prompt payment!</p>
                <p>Idaho Sky In-Home Care</p>
            `;
            break;
    }
    
    return { subject, body };
}

/**
 * Send custom invoice email
 */
function sendCustomInvoiceEmail(invoiceId) {
    // Close current modal
    bootstrap.Modal.getInstance(document.getElementById('invoiceEmailModal')).hide();
    
    // Redirect to email page with invoice context
    window.location.href = `/careconnect/emails.php?invoice=${invoiceId}`;
}

/**
 * Log invoice email
 */
function logInvoiceEmail(invoiceId, emailType) {
    // Log to database (optional)
    fetch('/careconnect/api/invoices.php?action=log_email', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            invoice_id: invoiceId,
            email_type: emailType,
            sent_at: new Date().toISOString()
        })
    })
    .catch(error => console.error('Error logging email:', error));
}

/**
 * Setup invoice email handlers
 */
function setupInvoiceEmailHandlers() {
    // Check for invoice parameter in email page
    if (window.location.pathname.includes('emails.php')) {
        const urlParams = new URLSearchParams(window.location.search);
        const invoiceId = urlParams.get('invoice');
        
        if (invoiceId) {
            // Load invoice details and pre-fill email
            fetch(`/careconnect/api/invoices.php?action=get&id=${invoiceId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.invoice) {
                        const invoice = data.invoice;
                        document.getElementById('toEmail').value = invoice.client_email;
                        document.getElementById('subject').value = `Invoice #${invoice.invoice_number}`;
                    }
                });
        }
    }
}

/**
 * Show loading indicator
 */
function showLoading(message) {
    const loadingDiv = document.createElement('div');
    loadingDiv.id = 'emailLoading';
    loadingDiv.className = 'position-fixed top-50 start-50 translate-middle bg-white p-4 rounded shadow';
    loadingDiv.style.zIndex = '9999';
    loadingDiv.innerHTML = `
        <div class="text-center">
            <div class="spinner-border text-primary mb-2" role="status"></div>
            <p>${message}</p>
        </div>
    `;
    document.body.appendChild(loadingDiv);
}

/**
 * Hide loading indicator
 */
function hideLoading() {
    const loadingDiv = document.getElementById('emailLoading');
    if (loadingDiv) {
        loadingDiv.remove();
    }
}

/**
 * Show success message
 */
function showSuccess(message) {
    const successDiv = document.createElement('div');
    successDiv.className = 'position-fixed top-0 start-50 translate-middle-x mt-3 alert alert-success';
    successDiv.style.zIndex = '9999';
    successDiv.innerHTML = `
        <i class="fas fa-check-circle"></i> ${message}
    `;
    document.body.appendChild(successDiv);
    
    setTimeout(() => {
        successDiv.remove();
    }, 3000);
}

// Auto-refresh invoice email buttons when new invoices are added
if (window.location.pathname.includes('invoices.php')) {
    setInterval(addInvoiceEmailButtons, 5000);
}