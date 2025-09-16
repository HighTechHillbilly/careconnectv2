// Filename: careconnect/assets/js/invoices.js
// Enhanced Invoice Management System with Templates

$(document).ready(function() {
    
    // Initialize modals
    const generateInvoiceModal = new bootstrap.Modal(document.getElementById('generateInvoiceModal'));
    const viewInvoiceModal = new bootstrap.Modal(document.getElementById('viewInvoiceModal'));
    const emailReminderModal = new bootstrap.Modal(document.getElementById('emailReminderModal'));
    const companySettingsModal = document.getElementById('companySettingsModal') ? 
        new bootstrap.Modal(document.getElementById('companySettingsModal')) : null;
    
    // Global variables
    let currentInvoices = [];
    let currentTemplates = [];
    let selectedTemplate = null;
    let lineItemCount = 0;
    let companyInfo = {};
    
    // Initialize on load
    loadInvoices();
    loadClients();
    loadTemplates();
    loadCompanyInfo();
    updateStatistics();
    setDefaultDates();
    
    // Main Functions
    function loadInvoices() {
        $.ajax({
            url: 'api/invoices.php',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                currentInvoices = response.data || [];
                displayInvoices();
                updateStatistics();
            },
            error: function() {
                console.error('Failed to load invoices');
                $('#invoicesTableBody').html('<tr><td colspan="7">Error loading invoices</td></tr>');
            }
        });
    }
    
    function displayInvoices() {
        const tbody = $('#invoicesTableBody');
        tbody.empty();
        
        if (currentInvoices.length === 0) {
            tbody.append('<tr><td colspan="7">No invoices found</td></tr>');
            return;
        }
        
        currentInvoices.forEach(invoice => {
            const statusClass = getStatusClass(invoice.status);
            const row = `
                <tr>
                    <td>${invoice.invoice_number || 'N/A'}</td>
                    <td>${invoice.first_name || ''} ${invoice.last_name || ''}</td>
                    <td>${formatDate(invoice.billing_period_start)}</td>
                    <td>${formatDate(invoice.due_date || invoice.billing_period_end)}</td>
                    <td>$${parseFloat(invoice.total_amount || 0).toFixed(2)}</td>
                    <td><span class="badge ${statusClass}">${invoice.status || 'draft'}</span></td>
                    <td>
                        <button class="btn btn-sm btn-info view-btn" data-id="${invoice.id}">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn btn-sm btn-primary edit-btn" data-id="${invoice.id}">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger delete-btn" data-id="${invoice.id}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            tbody.append(row);
        });
    }
    
    function loadClients() {
        $.ajax({
            url: 'api/clients.php',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    let options = '<option value="">Select Client</option>';
                    response.data.forEach(client => {
                        options += `<option value="${client.id}">${client.first_name} ${client.last_name}</option>`;
                    });
                    $('#clientId').html(options);
                    $('#filterClient').html(options);
                }
            }
        });
    }
    
    function loadTemplates() {
        $.ajax({
            url: 'api/invoices.php?action=get_templates',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success && response.data) {
                    currentTemplates = response.data;
                    displayTemplates();
                }
            },
            error: function() {
                console.log('Templates not available, using default');
                // Use sample templates if API not ready
                currentTemplates = [
                    {
                        id: 1,
                        template_name: 'Standard Home Care',
                        items: [
                            {description: 'Personal Care Services', quantity: 4, unit_rate: 25},
                            {description: 'Medication Management', quantity: 1, unit_rate: 30}
                        ],
                        tax_rate: 0.0875
                    },
                    {
                        id: 2,
                        template_name: 'VA Services',
                        items: [
                            {description: 'Skilled Nursing', quantity: 2, unit_rate: 55},
                            {description: 'Physical Therapy', quantity: 1, unit_rate: 45}
                        ],
                        tax_rate: 0
                    }
                ];
                displayTemplates();
            }
        });
    }
    
    function loadCompanyInfo() {
        $.ajax({
            url: 'api/invoices.php?action=get_company_info',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success && response.data) {
                    companyInfo = response.data;
                    // Set default logo if not present
                    if (!companyInfo.invoice_logo_path && !companyInfo.company_logo) {
                        companyInfo.company_logo = 'assets/img/fav-logo.png';
                    }
                }
            }
        });
    }
    
    function displayTemplates() {
        const container = $('#templateSelection');
        if (container.length === 0) return;
        
        container.empty();
        if (currentTemplates.length > 0) {
            container.append('<label class="form-label">Quick Start with Template:</label>');
            const templateBtns = $('<div class="btn-group mb-3" role="group"></div>');
            
            currentTemplates.forEach(template => {
                templateBtns.append(`
                    <button type="button" class="btn btn-outline-primary template-btn" data-id="${template.id}">
                        ${template.template_name}
                    </button>
                `);
            });
            container.append(templateBtns);
        }
    }
    
    // Event Handlers
    $('#generateInvoiceBtn').on('click', function() {
        resetInvoiceForm();
        $('#modalTitle').text('Generate New Invoice');
        generateInvoiceModal.show();
    });
    
    // Template selection
    $(document).on('click', '.template-btn', function() {
        const templateId = $(this).data('id');
        const template = currentTemplates.find(t => t.id == templateId);
        if (template) {
            loadTemplate(template);
            $('.template-btn').removeClass('active');
            $(this).addClass('active');
        }
    });
    
    function loadTemplate(template) {
        selectedTemplate = template;
        $('#invoiceItems').empty();
        lineItemCount = 0;
        
        if (template.items && template.items.length > 0) {
            template.items.forEach(item => {
                addLineItem(item.description, item.quantity, item.unit_rate);
            });
        }
        
        if (template.tax_rate) {
            $('#taxRate').val((template.tax_rate * 100).toFixed(2));
        }
        
        if (template.discount_percentage) {
            $('#discount').val(template.discount_percentage);
        }
        
        if (template.invoice_notes) {
            $('#notes').val(template.invoice_notes);
        }
        
        calculateTotals();
    }
    
    // Add line item
    $('#addItemBtn').on('click', function() {
        addLineItem();
    });
    
    function addLineItem(description = '', quantity = 1, rate = 0) {
        lineItemCount++;
        const itemHtml = `
            <tr class="invoice-item" data-item-id="${lineItemCount}">
                <td>
                    <input type="text" class="form-control item-description" value="${description}" placeholder="Service description">
                </td>
                <td>
                    <input type="number" class="form-control item-quantity" value="${quantity}" min="0" step="0.5">
                </td>
                <td>
                    <input type="number" class="form-control item-rate" value="${rate}" min="0" step="0.01">
                </td>
                <td>
                    <input type="text" class="form-control item-amount" readonly value="$0.00">
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger remove-item">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        $('#invoiceItems').append(itemHtml);
        calculateTotals();
    }
    
    // Remove line item
    $(document).on('click', '.remove-item', function() {
        $(this).closest('tr').remove();
        calculateTotals();
    });
    
    // Calculate on change
    $(document).on('input', '.item-quantity, .item-rate', function() {
        calculateTotals();
    });
    
    $('#taxRate, #discount').on('input', function() {
        calculateTotals();
    });
    
    function calculateTotals() {
        let subtotal = 0;
        
        $('.invoice-item').each(function() {
            const qty = parseFloat($(this).find('.item-quantity').val()) || 0;
            const rate = parseFloat($(this).find('.item-rate').val()) || 0;
            const amount = qty * rate;
            $(this).find('.item-amount').val('$' + amount.toFixed(2));
            subtotal += amount;
        });
        
        const taxRate = parseFloat($('#taxRate').val()) || 0;
        const discountAmount = parseFloat($('#discount').val()) || 0;
        
        const discountTotal = subtotal * (discountAmount / 100);
        const taxableAmount = subtotal - discountTotal;
        const tax = taxableAmount * (taxRate / 100);
        const total = taxableAmount + tax;
        
        $('#subtotal').text('$' + subtotal.toFixed(2));
        $('#total').text('$' + total.toFixed(2));
    }
    
    // Save invoice
    $('#saveAsDraftBtn').on('click', function() {
        saveInvoice('draft');
    });
    
    $('#saveAndSendBtn').on('click', function() {
        saveInvoice('sent');
    });
    
    function saveInvoice(status) {
        const clientId = $('#clientId').val();
        if (!clientId) {
            alert('Please select a client');
            return;
        }
        
        const items = [];
        $('.invoice-item').each(function() {
            const description = $(this).find('.item-description').val();
            const quantity = parseFloat($(this).find('.item-quantity').val()) || 0;
            const rate = parseFloat($(this).find('.item-rate').val()) || 0;
            
            if (description && quantity && rate) {
                items.push({
                    description: description,
                    quantity: quantity,
                    unit_rate: rate,
                    line_total: quantity * rate
                });
            }
        });
        
        if (items.length === 0) {
            alert('Please add at least one line item');
            return;
        }
        
        const invoiceData = {
            client_id: clientId,
            invoice_number: $('#invoiceNumber').val() || null,
            billing_period_start: $('#periodStart').val() || $('#invoiceDate').val(),
            billing_period_end: $('#periodEnd').val() || $('#dueDate').val(),
            due_date: $('#dueDate').val(),
            status: status,
            items: items,
            tax_rate: (parseFloat($('#taxRate').val()) || 0) / 100,
            discount_percentage: parseFloat($('#discount').val()) || 0,
            notes: $('#notes').val(),
            payment_terms: $('#paymentTerms').val(),
            template_id: selectedTemplate ? selectedTemplate.id : null
        };
        
        // Calculate totals
        let subtotal = 0;
        items.forEach(item => {
            subtotal += item.line_total;
        });
        
        const discountAmount = subtotal * (invoiceData.discount_percentage / 100);
        const taxableAmount = subtotal - discountAmount;
        const taxAmount = taxableAmount * invoiceData.tax_rate;
        
        invoiceData.subtotal = subtotal;
        invoiceData.discount_amount = discountAmount;
        invoiceData.tax_amount = taxAmount;
        invoiceData.total_amount = taxableAmount + taxAmount;
        
        $.ajax({
            url: 'api/invoices.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({action: 'create_invoice', ...invoiceData}),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert('Invoice saved successfully!');
                    generateInvoiceModal.hide();
                    loadInvoices();
                } else {
                    alert('Error: ' + (response.message || 'Failed to save invoice'));
                }
            },
            error: function() {
                alert('Server error while saving invoice');
            }
        });
    }
    
    // View invoice - maintain compatibility with existing functionality
    $(document).on('click', '.view-btn', function() {
        const invoiceId = $(this).data('id');
        $.ajax({
            url: `api/invoices.php?id=${invoiceId}`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success && response.data) {
                    displayInvoiceDetails(response.data);
                    viewInvoiceModal.show();
                }
            }
        });
    });
    
    function displayInvoiceDetails(invoice) {
        // Get logo path
        const logoPath = companyInfo.invoice_logo_path || companyInfo.company_logo || 'assets/img/fav-logo.png';
        const companyName = companyInfo.company_name || 'CareConnect Healthcare Services';
        const companyAddress = companyInfo.company_address || '';
        const companyPhone = companyInfo.company_phone || '';
        const companyEmail = companyInfo.company_email || '';
        
        const detailsHtml = `
            <div class="invoice-header">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <img src="${logoPath}" alt="Company Logo" style="max-height: 80px; max-width: 200px;">
                        <h5 class="mt-2">${companyName}</h5>
                        ${companyAddress ? `<p class="mb-0">${companyAddress}</p>` : ''}
                        ${companyPhone ? `<p class="mb-0">Phone: ${companyPhone}</p>` : ''}
                        ${companyEmail ? `<p class="mb-0">Email: ${companyEmail}</p>` : ''}
                    </div>
                    <div class="col-md-6 text-end">
                        <h4>INVOICE</h4>
                        <p class="mb-1"><strong>Invoice #:</strong> ${invoice.invoice_number}</p>
                        <p class="mb-1"><strong>Date:</strong> ${formatDate(invoice.billing_period_start)}</p>
                        <p class="mb-1"><strong>Due Date:</strong> ${formatDate(invoice.due_date || invoice.billing_period_end)}</p>
                        <p><strong>Status:</strong> <span class="badge ${getStatusClass(invoice.status)}">${invoice.status}</span></p>
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Bill To:</h6>
                        <p class="mb-1"><strong>${invoice.first_name} ${invoice.last_name}</strong></p>
                        ${invoice.address_line1 ? `<p class="mb-0">${invoice.address_line1}</p>` : ''}
                        ${invoice.city && invoice.state ? `<p class="mb-0">${invoice.city}, ${invoice.state} ${invoice.zip_code || ''}</p>` : ''}
                        ${invoice.phone ? `<p class="mb-0">Phone: ${invoice.phone}</p>` : ''}
                        ${invoice.email ? `<p class="mb-0">Email: ${invoice.email}</p>` : ''}
                    </div>
                    <div class="col-md-6">
                        <h6>Service Period:</h6>
                        <p>${formatDate(invoice.billing_period_start)} to ${formatDate(invoice.billing_period_end)}</p>
                    </div>
                </div>
            </div>
            
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Description</th>
                        <th class="text-center">Quantity</th>
                        <th class="text-end">Rate</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody id="viewInvoiceItems"></tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Subtotal:</strong></td>
                        <td class="text-end">$${parseFloat(invoice.subtotal || invoice.total_amount || 0).toFixed(2)}</td>
                    </tr>
                    ${invoice.discount_amount ? `
                    <tr>
                        <td colspan="3" class="text-end">Discount:</td>
                        <td class="text-end">-$${parseFloat(invoice.discount_amount).toFixed(2)}</td>
                    </tr>` : ''}
                    ${invoice.tax_amount ? `
                    <tr>
                        <td colspan="3" class="text-end">Tax:</td>
                        <td class="text-end">$${parseFloat(invoice.tax_amount).toFixed(2)}</td>
                    </tr>` : ''}
                    <tr class="table-active">
                        <td colspan="3" class="text-end"><h5>Total Due:</h5></td>
                        <td class="text-end"><h5>$${parseFloat(invoice.total_amount || 0).toFixed(2)}</h5></td>
                    </tr>
                </tfoot>
            </table>
            ${invoice.notes ? `<div class="mt-3"><strong>Notes:</strong> ${invoice.notes}</div>` : ''}
            ${invoice.payment_terms ? `<div class="mt-2"><strong>Payment Terms:</strong> ${invoice.payment_terms}</div>` : ''}
        `;
        
        $('#invoiceDetails').html(detailsHtml);
        
        // Add items
        const itemsBody = $('#viewInvoiceItems');
        if (invoice.items && invoice.items.length > 0) {
            invoice.items.forEach(item => {
                const row = `
                    <tr>
                        <td>${item.description || item.service_name || 'Service'}</td>
                        <td>${item.quantity || (item.scheduled_duration_minutes ? (item.scheduled_duration_minutes/60).toFixed(2) : '1')}</td>
                        <td>$${parseFloat(item.unit_rate || 0).toFixed(2)}</td>
                        <td>$${parseFloat(item.line_total || 0).toFixed(2)}</td>
                    </tr>
                `;
                itemsBody.append(row);
            });
        }
        
        // Set invoice ID for actions
        $('#markPaidBtn').data('invoice-id', invoice.id);
        $('#emailInvoiceBtn').data('invoice-id', invoice.id);
    }
    
    // Delete invoice - maintain compatibility
    $(document).on('click', '.delete-btn', function() {
        if (confirm('Are you sure you want to delete this invoice?')) {
            const invoiceId = $(this).data('id');
            $.ajax({
                url: 'api/invoices.php',
                type: 'DELETE',
                contentType: 'application/json',
                data: JSON.stringify({id: invoiceId}),
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        loadInvoices();
                    } else {
                        alert('Error: ' + (response.message || 'Could not delete invoice'));
                    }
                }
            });
        }
    });
    
    // Mark as paid
    $('#markPaidBtn').on('click', function() {
        const invoiceId = $(this).data('invoice-id');
        $.ajax({
            url: 'api/invoices.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                action: 'mark_paid',
                id: invoiceId
            }),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert('Invoice marked as paid');
                    viewInvoiceModal.hide();
                    loadInvoices();
                }
            }
        });
    });
    
    // Print invoice
    $('#printInvoiceBtn').on('click', function() {
        window.print();
    });
    
    // Email functionality
    $('#emailInvoiceBtn').on('click', function() {
        const invoiceId = $(this).data('invoice-id');
        emailReminderModal.show();
    });
    
    $('#sendReminderBtn').on('click', function() {
        alert('Email functionality will be implemented with your email server settings');
        emailReminderModal.hide();
    });
    
    // Filter functionality
    $('#filterBtn').on('click', applyFilters);
    $('#clearFilterBtn').on('click', function() {
        $('#filterStatus, #filterClient, #filterDateRange').val('');
        loadInvoices();
    });
    
    function applyFilters() {
        const status = $('#filterStatus').val();
        const clientId = $('#filterClient').val();
        const dateRange = $('#filterDateRange').val();
        
        let filtered = [...currentInvoices];
        
        if (status) {
            filtered = filtered.filter(inv => inv.status === status);
        }
        
        if (clientId) {
            filtered = filtered.filter(inv => inv.client_id == clientId);
        }
        
        if (dateRange) {
            const today = new Date();
            let startDate = new Date();
            
            switch(dateRange) {
                case 'today':
                    startDate = today;
                    break;
                case 'week':
                    startDate.setDate(today.getDate() - 7);
                    break;
                case 'month':
                    startDate.setMonth(today.getMonth() - 1);
                    break;
                case 'quarter':
                    startDate.setMonth(today.getMonth() - 3);
                    break;
                case 'year':
                    startDate.setFullYear(today.getFullYear() - 1);
                    break;
            }
            
            filtered = filtered.filter(inv => new Date(inv.billing_period_start) >= startDate);
        }
        
        currentInvoices = filtered;
        displayInvoices();
        currentInvoices = []; // Reset for next load
        loadInvoices();
    }
    
    // Statistics
    function updateStatistics() {
        let outstanding = 0;
        let overdue = 0;
        let paidThisMonth = 0;
        let pending = 0;
        
        const today = new Date();
        const thisMonth = today.getMonth();
        const thisYear = today.getFullYear();
        
        currentInvoices.forEach(invoice => {
            const amount = parseFloat(invoice.total_amount) || 0;
            const dueDate = new Date(invoice.due_date || invoice.billing_period_end);
            const createdDate = new Date(invoice.billing_period_start);
            
            switch(invoice.status) {
                case 'sent':
                case 'draft':
                    outstanding += amount;
                    if (dueDate < today) {
                        overdue += amount;
                    } else {
                        pending += amount;
                    }
                    break;
                case 'paid':
                    if (createdDate.getMonth() === thisMonth && createdDate.getFullYear() === thisYear) {
                        paidThisMonth += amount;
                    }
                    break;
            }
        });
        
        $('#totalOutstanding').text('$' + outstanding.toFixed(2));
        $('#totalOverdue').text('$' + overdue.toFixed(2));
        $('#paidThisMonth').text('$' + paidThisMonth.toFixed(2));
        $('#totalPending').text('$' + pending.toFixed(2));
    }
    
    // Helper functions
    function resetInvoiceForm() {
        $('#invoiceForm')[0].reset();
        $('#invoiceItems').empty();
        selectedTemplate = null;
        lineItemCount = 0;
        addLineItem(); // Add one empty line
        setDefaultDates();
        $('.template-btn').removeClass('active');
    }
    
    function setDefaultDates() {
        const today = new Date().toISOString().split('T')[0];
        const thirtyDays = new Date(Date.now() + 30*24*60*60*1000).toISOString().split('T')[0];
        
        $('#invoiceDate, #periodStart').val(today);
        $('#dueDate, #periodEnd').val(thirtyDays);
    }
    
    function formatDate(dateStr) {
        if (!dateStr) return 'N/A';
        const date = new Date(dateStr);
        return date.toLocaleDateString('en-US', {year: 'numeric', month: 'short', day: 'numeric'});
    }
    
    function getStatusClass(status) {
        const classes = {
            'draft': 'bg-secondary',
            'sent': 'bg-primary',
            'paid': 'bg-success',
            'overdue': 'bg-danger',
            'cancelled': 'bg-warning'
        };
        return classes[status] || 'bg-secondary';
    }
    
    // Template Management
    $('#saveAsTemplateBtn').on('click', function() {
        const templateName = prompt('Enter template name:');
        if (!templateName) return;
        
        const items = [];
        $('.invoice-item').each(function() {
            const description = $(this).find('.item-description').val();
            const quantity = parseFloat($(this).find('.item-quantity').val()) || 0;
            const rate = parseFloat($(this).find('.item-rate').val()) || 0;
            
            if (description) {
                items.push({
                    description: description,
                    quantity: quantity,
                    unit_rate: rate
                });
            }
        });
        
        const templateData = {
            action: 'save_template',
            template_name: templateName,
            items: items,
            tax_rate: (parseFloat($('#taxRate').val()) || 0) / 100,
            discount_percentage: parseFloat($('#discount').val()) || 0,
            invoice_notes: $('#notes').val(),
            payment_terms: $('#paymentTerms').val()
        };
        
        $.ajax({
            url: 'api/invoices.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(templateData),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert('Template saved successfully!');
                    loadTemplates();
                }
            }
        });
    });
    
    // Company Settings
    $('#companySettingsBtn').on('click', function() {
        if (companySettingsModal) {
            // Load current settings
            $('#companyName').val(companyInfo.company_name || '');
            $('#companyAddress').val(companyInfo.company_address || '');
            $('#companyPhone').val(companyInfo.company_phone || '');
            $('#companyEmail').val(companyInfo.company_email || '');
            $('#currentLogo').attr('src', companyInfo.invoice_logo_path || companyInfo.company_logo || 'assets/img/fav-logo.png');
            
            companySettingsModal.show();
        }
    });
    
    // Handle logo upload preview
    $('#logoUpload').on('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#currentLogo').attr('src', e.target.result);
            };
            reader.readAsDataURL(file);
        }
    });
    
    // Save company settings
    $('#saveCompanySettingsBtn').on('click', function() {
        const formData = new FormData();
        formData.append('action', 'update_company_info');
        
        // Check if new logo was selected
        const logoFile = $('#logoUpload')[0].files[0];
        if (logoFile) {
            // Upload logo first
            const logoFormData = new FormData();
            logoFormData.append('action', 'upload_logo');
            logoFormData.append('logo', logoFile);
            
            $.ajax({
                url: 'api/invoices.php',
                type: 'POST',
                data: logoFormData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        companyInfo.invoice_logo_path = response.logo_path;
                    }
                }
            });
        }
        
        // Save company info
        const settingsData = {
            action: 'update_company_info',
            company_name: $('#companyName').val(),
            company_address: $('#companyAddress').val(),
            company_phone: $('#companyPhone').val(),
            company_email: $('#companyEmail').val(),
            default_tax_rate: $('#defaultTaxRate').val(),
            invoice_due_days: $('#defaultPaymentTerms').val()
        };
        
        $.ajax({
            url: 'api/invoices.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(settingsData),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert('Company settings saved successfully!');
                    loadCompanyInfo();
                    if (companySettingsModal) {
                        companySettingsModal.hide();
                    }
                }
            }
        });
    });
});