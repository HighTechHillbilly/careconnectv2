/**
 * File: email.js
 * Path: /idahosky.us/careconnect/assets/js/email.js
 * 
 * Email Management JavaScript
 * Handles all email functionality for CareConnect
 * Updated for PHP version of the site
 */

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    loadContacts();
    loadTemplates();
    loadQueue();
    loadLogs();
    loadSettings();
    
    // Set up form handlers
    document.getElementById('composeForm').addEventListener('submit', sendEmail);
    document.getElementById('settingsForm').addEventListener('submit', saveSettings);
    document.getElementById('templateForm').addEventListener('submit', saveTemplate);
    
    // Contact select handler
    document.getElementById('contactSelect').addEventListener('change', function() {
        if (this.value) {
            document.getElementById('toEmail').value = this.value;
        }
    });
    
    // Template select handler
    document.getElementById('templateSelect').addEventListener('change', loadTemplate);
    
    // Auto-refresh queue every 30 seconds
    setInterval(loadQueue, 30000);
});

/**
 * Send Email
 */
function sendEmail(e) {
    e.preventDefault();
    
    const toEmail = document.getElementById('toEmail').value;
    const subject = document.getElementById('subject').value;
    const body = document.getElementById('body').value;
    const sendNow = document.getElementById('sendNow').checked;
    
    // Show loading
    const btn = e.target.querySelector('button[type="submit"]');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
    btn.disabled = true;
    
    fetch('/careconnect/api/email.php?action=send', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            to_email: toEmail,
            subject: subject,
            body: body,
            type: 'custom',
            send_immediately: sendNow
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Email ' + (sendNow ? 'sent' : 'queued') + ' successfully!');
            // Clear form
            document.getElementById('composeForm').reset();
            document.getElementById('sendNow').checked = true;
            document.getElementById('isHtml').checked = true;
            // Reload queue
            loadQueue();
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to send email');
    })
    .finally(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
}

/**
 * Load Contacts for dropdown
 */
function loadContacts() {
    // Load clients
    fetch('/careconnect/api/clients.php?action=list')
        .then(response => response.json())
        .then(data => {
            const select = document.getElementById('contactSelect');
            select.innerHTML = '<option value="">-- Select Contact --</option>';
            
            if (data.clients) {
                const clientGroup = document.createElement('optgroup');
                clientGroup.label = 'Clients';
                
                data.clients.forEach(client => {
                    const option = document.createElement('option');
                    option.value = client.email;
                    option.textContent = client.first_name + ' ' + client.last_name;
                    clientGroup.appendChild(option);
                });
                
                select.appendChild(clientGroup);
            }
        })
        .catch(error => console.error('Error loading contacts:', error));
    
    // Load caregivers
    fetch('/careconnect/api/caregivers.php?action=list')
        .then(response => response.json())
        .then(data => {
            const select = document.getElementById('contactSelect');
            
            if (data.caregivers) {
                const caregiverGroup = document.createElement('optgroup');
                caregiverGroup.label = 'Caregivers';
                
                data.caregivers.forEach(caregiver => {
                    const option = document.createElement('option');
                    option.value = caregiver.email;
                    option.textContent = caregiver.first_name + ' ' + caregiver.last_name;
                    caregiverGroup.appendChild(option);
                });
                
                select.appendChild(caregiverGroup);
            }
        })
        .catch(error => console.error('Error loading caregivers:', error));
}

/**
 * Load Email Templates
 */
function loadTemplates() {
    fetch('/careconnect/api/email.php?action=templates')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.templates) {
                // Update template select
                const select = document.getElementById('templateSelect');
                select.innerHTML = '<option value="">-- No Template --</option>';
                
                data.templates.forEach(template => {
                    const option = document.createElement('option');
                    option.value = template.id;
                    option.textContent = template.name;
                    option.dataset.subject = template.subject;
                    option.dataset.body = template.body;
                    select.appendChild(option);
                });
                
                // Display template cards
                displayTemplateCards(data.templates);
            }
        })
        .catch(error => console.error('Error loading templates:', error));
}

/**
 * Load selected template into compose form
 */
function loadTemplate() {
    const select = document.getElementById('templateSelect');
    const option = select.options[select.selectedIndex];
    
    if (option.value) {
        document.getElementById('subject').value = option.dataset.subject || '';
        document.getElementById('body').value = option.dataset.body || '';
    }
}

/**
 * Display template cards
 */
function displayTemplateCards(templates) {
    const container = document.getElementById('templateCards');
    container.innerHTML = '';
    
    if (templates.length === 0) {
        container.innerHTML = '<div class="col-12"><p class="text-muted">No templates found. Create your first template!</p></div>';
        return;
    }
    
    templates.forEach(template => {
        const card = document.createElement('div');
        card.className = 'col-md-6 mb-3';
        card.innerHTML = `
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">${template.name}</h6>
                    <span class="badge bg-info mb-2">${template.type}</span>
                    <p class="card-text small"><strong>Subject:</strong> ${template.subject}</p>
                    <button class="btn btn-sm btn-primary" onclick="editTemplate(${template.id})">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <button class="btn btn-sm btn-success" onclick="useTemplate(${template.id})">
                        <i class="fas fa-check"></i> Use
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteTemplate(${template.id})">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
            </div>
        `;
        container.appendChild(card);
    });
}

/**
 * Load Email Queue
 */
function loadQueue() {
    fetch('/careconnect/api/email.php?action=queue&status=pending')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const tbody = document.getElementById('queueTable');
                const badge = document.getElementById('queueCount');
                
                if (data.emails.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" class="text-center">No emails in queue</td></tr>';
                    badge.textContent = '0';
                    badge.className = 'badge bg-secondary';
                } else {
                    tbody.innerHTML = '';
                    badge.textContent = data.emails.length;
                    badge.className = 'badge bg-warning';
                    
                    data.emails.forEach(email => {
                        const row = tbody.insertRow();
                        row.innerHTML = `
                            <td>${email.to_email}</td>
                            <td>${email.subject}</td>
                            <td><span class="badge bg-info">${email.type}</span></td>
                            <td><span class="badge bg-${email.status === 'pending' ? 'warning' : email.status === 'sent' ? 'success' : 'danger'}">${email.status}</span></td>
                            <td>${formatDate(email.created_at)}</td>
                            <td>
                                <button class="btn btn-sm btn-primary" onclick="sendQueuedEmail(${email.id})">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="removeFromQueue(${email.id})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        `;
                    });
                }
            }
        })
        .catch(error => console.error('Error loading queue:', error));
}

/**
 * Load Email Logs
 */
function loadLogs() {
    const days = document.getElementById('logDays').value;
    
    fetch(`/careconnect/api/email.php?action=logs&days=${days}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const tbody = document.getElementById('logsTable');
                
                if (data.logs.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" class="text-center">No emails found</td></tr>';
                } else {
                    tbody.innerHTML = '';
                    
                    data.logs.forEach(log => {
                        const row = tbody.insertRow();
                        row.innerHTML = `
                            <td>${formatDate(log.sent_at)}</td>
                            <td>${log.to_email}</td>
                            <td>${log.subject}</td>
                            <td><span class="badge bg-info">${log.type}</span></td>
                            <td><span class="badge bg-${log.status === 'sent' ? 'success' : 'danger'}">${log.status}</span></td>
                            <td>${log.opened_at ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-times text-muted"></i>'}</td>
                        `;
                    });
                }
            }
        })
        .catch(error => console.error('Error loading logs:', error));
}

/**
 * Process Email Queue
 */
function processQueue() {
    if (!confirm('Process all pending emails now?')) return;
    
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    btn.disabled = true;
    
    fetch('/careconnect/api/email.php?action=process_queue')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(`Processed: ${data.processed} emails\nFailed: ${data.failed} emails`);
                loadQueue();
                loadLogs();
            } else {
                alert('Error processing queue');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to process queue');
        })
        .finally(() => {
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
}

/**
 * Test Email
 */
function testEmail() {
    const email = prompt('Enter email address for test:', '');
    if (!email) return;
    
    fetch(`/careconnect/api/email.php?action=test&to=${email}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Test email sent! Check your inbox.');
            } else {
                alert('Error: ' + data.error);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to send test email');
        });
}

/**
 * Load Settings
 */
function loadSettings() {
    fetch('/careconnect/api/email.php?action=settings')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.settings) {
                document.getElementById('fromEmail').value = data.settings.from_email || '';
                document.getElementById('fromName').value = data.settings.from_name || '';
                document.getElementById('replyTo').value = data.settings.reply_to_email || '';
            }
        })
        .catch(error => console.error('Error loading settings:', error));
}

/**
 * Save Settings
 */
function saveSettings(e) {
    e.preventDefault();
    
    const settings = {
        from_email: document.getElementById('fromEmail').value,
        from_name: document.getElementById('fromName').value,
        reply_to_email: document.getElementById('replyTo').value
    };
    
    fetch('/careconnect/api/email.php?action=settings', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(settings)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Settings saved successfully!');
        } else {
            alert('Error saving settings');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to save settings');
    });
}

/**
 * Show Template Modal
 */
function showTemplateModal() {
    document.getElementById('templateForm').reset();
    const modal = new bootstrap.Modal(document.getElementById('templateModal'));
    modal.show();
}

/**
 * Save Template
 */
function saveTemplate() {
    const template = {
        name: document.getElementById('templateName').value,
        type: document.getElementById('templateType').value,
        subject: document.getElementById('templateSubject').value,
        body: document.getElementById('templateBody').value
    };
    
    fetch('/careconnect/api/email.php?action=templates', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(template)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Template saved successfully!');
            bootstrap.Modal.getInstance(document.getElementById('templateModal')).hide();
            loadTemplates();
        } else {
            alert('Error saving template');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to save template');
    });
}

/**
 * Format Date
 */
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString() + ' ' + date.toLocaleTimeString();
}

/**
 * Logout
 */
function logout() {
    if (confirm('Are you sure you want to logout?')) {
        fetch('/careconnect/api/auth.php?action=logout')
            .then(() => {
                window.location.href = 'index.php';
            });
    }
}