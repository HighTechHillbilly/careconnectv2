// Filename: careconnect/assets/js/clients.js
// Complete JavaScript file with View, Edit, and Delete buttons

$(document).ready(function() {
    console.log('Clients page loading...');
    
    // Load clients when page loads
    loadClients();
    
    // Initialize modals
    let clientModal = null;
    let viewClientModal = null;
    const modalElement = document.getElementById('clientModal');
    const viewModalElement = document.getElementById('viewClientModal');
    
    if (modalElement) {
        console.log('Modal element found, initializing...');
        clientModal = new bootstrap.Modal(modalElement);
    } else {
        console.log('Warning: clientModal element not found in HTML');
    }
    
    if (viewModalElement) {
        console.log('View modal element found, initializing...');
        viewClientModal = new bootstrap.Modal(viewModalElement);
    }
    
    // Add client button
    $('#addClientBtn').click(function() {
        $('#modalTitle').text('Add New Client');
        $('#clientForm')[0].reset();
        $('#clientId').val('');
        
        if (clientModal) {
            clientModal.show();
        } else {
            $('#clientModal').modal('show');
        }
    });
    
    // Save client form
    $('#saveClientBtn').click(function() {
        saveClient();
    });
    
    // Edit from view modal
    $('#editFromViewBtn').click(function() {
        const clientId = $(this).data('client-id');
        if (viewClientModal) {
            viewClientModal.hide();
        }
        setTimeout(() => editClient(clientId), 300);
    });
    
    // Load all clients
    function loadClients() {
        console.log('Loading clients from API...');
        
        $.ajax({
            url: 'api/clients.php',
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                console.log('API Response:', response);
                
                if (response.success && response.data) {
                    displayClients(response.data);
                } else if (response.data) {
                    displayClients(response.data);
                } else if (Array.isArray(response)) {
                    displayClients(response);
                } else {
                    console.error('No client data received');
                    $('#clientTableBody').html('<tr><td colspan="7" class="text-center">No clients found</td></tr>');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading clients:', error);
                console.error('Status:', status);
                console.error('Response:', xhr.responseText);
                
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response.data) {
                        displayClients(response.data);
                        return;
                    }
                } catch(e) {
                    // Not valid JSON
                }
                
                $('#clientTableBody').html('<tr><td colspan="7" class="text-center text-danger">Error loading clients. Please refresh the page.</td></tr>');
            }
        });
    }
    
    // Display clients in table
    function displayClients(clients) {
        console.log('Displaying ' + clients.length + ' clients');
        
        let html = '';
        
        if (clients.length === 0) {
            html = '<tr><td colspan="7" class="text-center">No clients found</td></tr>';
        } else {
            clients.forEach(function(client) {
                const clientIdDisplay = client.client_id || 'CL' + String(client.id).padStart(3, '0');
                
                // BUILD THE ROW WITH VIEW, EDIT, AND DELETE BUTTONS
                html += `
                    <tr>
                        <td>${clientIdDisplay}</td>
                        <td>${client.first_name || ''} ${client.last_name || ''}</td>
                        <td>${client.phone || 'N/A'}</td>
                        <td>${client.email || 'N/A'}</td>
                        <td>${client.city || 'N/A'}, ${client.state || ''}</td>
                        <td><span class="badge bg-${client.status === 'active' ? 'success' : 'secondary'}">${client.status || 'active'}</span></td>
                        <td>
                            <button class="btn btn-sm btn-info" onclick="viewClient(${client.id})" title="View">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-primary" onclick="editClient(${client.id})" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteClient(${client.id})" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
        }
        
        $('#clientTableBody').html(html);
        console.log('Clients displayed successfully with View, Edit, and Delete buttons');
    }
    
    // View client (read-only) with ALL related data
    window.viewClient = function(id) {
        console.log('Viewing client ID:', id);
        
        $.ajax({
            url: 'api/clients.php?id=' + id,
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success && response.data) {
                    const client = response.data;
                    
                    // Store client ID for edit button
                    $('#editFromViewBtn').data('client-id', client.id);
                    
                    // Build contacts section
                    let contactsHtml = '';
                    if (client.contacts && client.contacts.length > 0) {
                        contactsHtml = '<h6><strong>Additional Contacts</strong></h6><ul class="list-unstyled">';
                        client.contacts.forEach(contact => {
                            contactsHtml += `<li>${contact.contact_name} (${contact.relationship}) - ${contact.contact_phone}${contact.is_primary ? ' <span class="badge bg-primary">Primary</span>' : ''}</li>`;
                        });
                        contactsHtml += '</ul>';
                    }
                    
                    // Build care plans section
                    let carePlansHtml = '';
                    if (client.care_plans && client.care_plans.length > 0) {
                        carePlansHtml = '<h6><strong>Care Plans</strong></h6><ul class="list-unstyled">';
                        client.care_plans.forEach(plan => {
                            carePlansHtml += `<li>${plan.plan_name || 'Care Plan'} - Status: ${plan.status} (${plan.start_date || 'No start date'})</li>`;
                        });
                        carePlansHtml += '</ul>';
                    }
                    
                    // Build appointments section
                    let appointmentsHtml = '';
                    if (client.recent_appointments && client.recent_appointments.length > 0) {
                        appointmentsHtml = '<h6><strong>Recent Appointments</strong></h6><div class="table-responsive"><table class="table table-sm"><thead><tr><th>Date</th><th>Caregiver</th><th>Service</th></tr></thead><tbody>';
                        client.recent_appointments.forEach(apt => {
                            appointmentsHtml += `<tr><td>${apt.appointment_date}</td><td>${apt.caregiver_name || 'N/A'}</td><td>${apt.service_name || 'N/A'}</td></tr>`;
                        });
                        appointmentsHtml += '</tbody></table></div>';
                    }
                    
                    // Build the main details HTML
                    let detailsHtml = `
                        <ul class="nav nav-tabs" id="clientTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="basic-tab" data-bs-toggle="tab" data-bs-target="#basic" type="button">Basic Info</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="medical-tab" data-bs-toggle="tab" data-bs-target="#medical" type="button">Medical</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="services-tab" data-bs-toggle="tab" data-bs-target="#services" type="button">Services</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#history" type="button">History</button>
                            </li>
                        </ul>
                        
                        <div class="tab-content mt-3" id="clientTabContent">
                            <!-- Basic Info Tab -->
                            <div class="tab-pane fade show active" id="basic" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6><strong>Basic Information</strong></h6>
                                        <table class="table table-sm">
                                            <tr><th>Client ID:</th><td>${client.client_id || 'CL' + String(client.id).padStart(3, '0')}</td></tr>
                                            <tr><th>Name:</th><td>${client.first_name || ''} ${client.last_name || ''}</td></tr>
                                            <tr><th>Date of Birth:</th><td>${client.date_of_birth || 'Not specified'}</td></tr>
                                            <tr><th>Gender:</th><td>${client.gender || 'Not specified'}</td></tr>
                                            <tr><th>Status:</th><td><span class="badge bg-${client.status === 'active' ? 'success' : 'secondary'}">${client.status || 'active'}</span></td></tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <h6><strong>Contact Information</strong></h6>
                                        <table class="table table-sm">
                                            <tr><th>Phone:</th><td>${client.phone || 'Not provided'}</td></tr>
                                            <tr><th>Email:</th><td>${client.email || 'Not provided'}</td></tr>
                                            <tr><th>Address:</th><td>
                                                ${client.address_line1 || ''}
                                                ${client.address_line2 ? '<br>' + client.address_line2 : ''}
                                                ${(client.city || client.state || client.zip_code) ? '<br>' : ''}
                                                ${client.city || ''} ${client.state || ''} ${client.zip_code || ''}
                                            </td></tr>
                                        </table>
                                    </div>
                                </div>
                                
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <h6><strong>Emergency Contact</strong></h6>
                                        <table class="table table-sm">
                                            <tr><th>Name:</th><td>${client.emergency_contact_name || 'Not provided'}</td></tr>
                                            <tr><th>Phone:</th><td>${client.emergency_contact_phone || 'Not provided'}</td></tr>
                                            <tr><th>Relationship:</th><td>${client.emergency_contact_relationship || 'Not specified'}</td></tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        ${contactsHtml}
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Medical Tab -->
                            <div class="tab-pane fade" id="medical" role="tabpanel">
                                <div class="row">
                                    <div class="col-12">
                                        <h6><strong>Medical Information</strong></h6>
                                        <table class="table table-sm">
                                            <tr><th width="25%">Medical Conditions:</th><td>${client.medical_conditions || 'None reported'}</td></tr>
                                            <tr><th>Medications:</th><td>${client.medications || 'None reported'}</td></tr>
                                            <tr><th>Allergies:</th><td>${client.allergies || 'None reported'}</td></tr>
                                            <tr><th>Dietary Restrictions:</th><td>${client.dietary_restrictions || 'None reported'}</td></tr>
                                            <tr><th>Mobility Notes:</th><td>${client.mobility_notes || 'None reported'}</td></tr>
                                            <tr><th>Special Instructions:</th><td>${client.special_instructions || 'None'}</td></tr>
                                        </table>
                                    </div>
                                </div>
                                
                                <div class="row mt-3">
                                    <div class="col-12">
                                        <h6><strong>Insurance Information</strong></h6>
                                        <table class="table table-sm">
                                            <tr><th width="25%">Provider:</th><td>${client.insurance_provider || 'Not provided'}</td></tr>
                                            <tr><th>Policy Number:</th><td>${client.insurance_policy_number || 'Not provided'}</td></tr>
                                            <tr><th>Group Number:</th><td>${client.insurance_group_number || 'Not provided'}</td></tr>
                                        </table>
                                    </div>
                                </div>
                                
                                ${carePlansHtml}
                            </div>
                            
                            <!-- Services Tab -->
                            <div class="tab-pane fade" id="services" role="tabpanel">
                                <div class="row">
                                    <div class="col-12">
                                        <h6><strong>Service Information</strong></h6>
                                        <table class="table table-sm">
                                            <tr><th>Service Start:</th><td>${client.service_start_date || 'Not set'}</td></tr>
                                            <tr><th>Service End:</th><td>${client.service_end_date || 'Not set'}</td></tr>
                                            <tr><th>Appointment Count:</th><td>${client.appointment_count || 0}</td></tr>
                                            <tr><th>Invoice Count:</th><td>${client.invoice_count || 0}</td></tr>
                                        </table>
                                    </div>
                                </div>
                                
                                ${appointmentsHtml}
                                
                                ${client.service_plans && client.service_plans.length > 0 ? 
                                    '<h6 class="mt-3"><strong>Service Plans</strong></h6>' +
                                    '<ul class="list-unstyled">' +
                                    client.service_plans.map(plan => 
                                        `<li>${plan.service_name} - ${plan.frequency} (${plan.start_date} to ${plan.end_date || 'Ongoing'})</li>`
                                    ).join('') +
                                    '</ul>' : ''}
                            </div>
                            
                            <!-- History Tab -->
                            <div class="tab-pane fade" id="history" role="tabpanel">
                                <div class="row">
                                    <div class="col-12">
                                        <h6><strong>Account Information</strong></h6>
                                        <table class="table table-sm">
                                            <tr><th>Created:</th><td>${client.created_at || ''}</td></tr>
                                            <tr><th>Last Updated:</th><td>${client.updated_at || ''}</td></tr>
                                        </table>
                                    </div>
                                </div>
                                
                                ${client.incident_reports && client.incident_reports.length > 0 ?
                                    '<h6 class="mt-3"><strong>Incident Reports</strong></h6>' +
                                    '<ul class="list-unstyled">' +
                                    client.incident_reports.map(report =>
                                        `<li>${report.incident_date} - ${report.incident_type}: ${report.description.substring(0, 50)}...</li>`
                                    ).join('') +
                                    '</ul>' : ''}
                                
                                ${client.activity_logs && client.activity_logs.length > 0 ?
                                    '<h6 class="mt-3"><strong>Recent Activity</strong></h6>' +
                                    '<div class="table-responsive"><table class="table table-sm"><thead><tr><th>Date</th><th>User</th><th>Action</th></tr></thead><tbody>' +
                                    client.activity_logs.slice(0, 10).map(log =>
                                        `<tr><td>${log.created_at}</td><td>${log.username || 'System'}</td><td>${log.action}: ${log.details || ''}</td></tr>`
                                    ).join('') +
                                    '</tbody></table></div>' : ''}
                            </div>
                        </div>
                    `;
                    
                    $('#clientDetails').html(detailsHtml);
                    
                    if (viewClientModal) {
                        viewClientModal.show();
                    } else {
                        $('#viewClientModal').modal('show');
                    }
                } else {
                    alert('Error loading client details');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading client:', error);
                alert('Error loading client details');
            }
        });
    };
    
    // Edit client
    window.editClient = function(id) {
        console.log('Editing client ID:', id);
        
        $.ajax({
            url: 'api/clients.php?id=' + id,
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success && response.data) {
                    const client = response.data;
                    
                    $('#modalTitle').text('Edit Client');
                    $('#clientId').val(client.id);
                    $('#firstName').val(client.first_name || '');
                    $('#lastName').val(client.last_name || '');
                    $('#email').val(client.email || '');
                    $('#phone').val(client.phone || '');
                    $('#addressLine1').val(client.address_line1 || '');
                    $('#addressLine2').val(client.address_line2 || '');
                    $('#city').val(client.city || '');
                    $('#state').val(client.state || '');
                    $('#zipCode').val(client.zip_code || '');
                    $('#dateOfBirth').val(client.date_of_birth || '');
                    $('#emergencyContactName').val(client.emergency_contact_name || '');
                    $('#emergencyContactPhone').val(client.emergency_contact_phone || '');
                    $('#medicalConditions').val(client.medical_conditions || '');
                    $('#medications').val(client.medications || '');
                    $('#allergies').val(client.allergies || '');
                    $('#specialInstructions').val(client.special_instructions || '');
                    
                    if (clientModal) {
                        clientModal.show();
                    } else {
                        $('#clientModal').modal('show');
                    }
                } else {
                    alert('Error loading client details');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading client:', error);
                alert('Error loading client details');
            }
        });
    };
    
    // Delete client
    window.deleteClient = function(id) {
        if (confirm('Are you sure you want to delete this client?')) {
            $.ajax({
                url: 'api/clients.php?id=' + id,
                method: 'DELETE',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert('Client deleted successfully');
                        loadClients();
                    } else {
                        alert('Error deleting client: ' + (response.message || 'Unknown error'));
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error deleting client:', error);
                    alert('Error deleting client');
                }
            });
        }
    };
    
    // Save client (add or update)
    function saveClient() {
        const clientId = $('#clientId').val();
        const formData = {
            first_name: $('#firstName').val(),
            last_name: $('#lastName').val(),
            email: $('#email').val(),
            phone: $('#phone').val(),
            address_line1: $('#addressLine1').val(),
            address_line2: $('#addressLine2').val(),
            city: $('#city').val(),
            state: $('#state').val(),
            zip_code: $('#zipCode').val(),
            date_of_birth: $('#dateOfBirth').val(),
            emergency_contact_name: $('#emergencyContactName').val(),
            emergency_contact_phone: $('#emergencyContactPhone').val(),
            medical_conditions: $('#medicalConditions').val(),
            medications: $('#medications').val(),
            allergies: $('#allergies').val(),
            special_instructions: $('#specialInstructions').val()
        };
        
        if (clientId) {
            formData.id = clientId;
        }
        
        $.ajax({
            url: 'api/clients.php' + (clientId ? '?id=' + clientId : ''),
            method: clientId ? 'PUT' : 'POST',
            data: JSON.stringify(formData),
            contentType: 'application/json',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert(clientId ? 'Client updated successfully' : 'Client added successfully');
                    
                    if (clientModal) {
                        clientModal.hide();
                    } else {
                        $('#clientModal').modal('hide');
                    }
                    
                    loadClients();
                } else {
                    alert('Error saving client: ' + (response.message || 'Unknown error'));
                }
            },
            error: function(xhr, status, error) {
                console.error('Error saving client:', error);
                console.error('Response:', xhr.responseText);
                
                alert('There was an error, but the client may have been saved. Refreshing list...');
                
                loadClients();
                
                if (clientModal) {
                    clientModal.hide();
                } else {
                    $('#clientModal').modal('hide');
                }
            }
        });
    }
});