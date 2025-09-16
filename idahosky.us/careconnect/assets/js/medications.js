// Filename: careconnect/assets/js/medications.js
// Medication Management JavaScript

$(document).ready(function() {
    console.log('Medications page loading...');
    
    // Initialize modals
    let medicationModal = null;
    let administerModal = null;
    
    const medicationModalElement = document.getElementById('medicationModal');
    const administerModalElement = document.getElementById('administerModal');
    
    if (medicationModalElement) {
        medicationModal = new bootstrap.Modal(medicationModalElement);
    }
    
    if (administerModalElement) {
        administerModal = new bootstrap.Modal(administerModalElement);
    }
    
    // Load initial data
    loadMedications();
    loadClients();
    loadTodayMAR();
    
    // Add medication button
    $('#addMedicationBtn').click(function() {
        $('#modalTitle').text('Add New Medication');
        $('#medicationForm')[0].reset();
        $('#medicationId').val('');
        $('#isActive').prop('checked', true);
        
        if (medicationModal) {
            medicationModal.show();
        }
    });
    
    // Save medication
    $('#saveMedicationBtn').click(function() {
        saveMedication();
    });
    
    // Save MAR entry
    $('#saveAdministerBtn').click(function() {
        saveAdministration();
    });
    
    // Filter button
    $('#filterBtn').click(function() {
        loadMedications();
    });
    
    // Load all medications
    function loadMedications() {
        console.log('Loading medications...');
        
        const filters = {
            client_id: $('#filterClient').val(),
            status: $('#filterStatus').val(),
            route: $('#filterRoute').val()
        };
        
        $.ajax({
            url: 'api/medications.php',
            method: 'GET',
            data: filters,
            dataType: 'json',
            success: function(response) {
                console.log('Medications response:', response);
                
                if (response.success && response.data) {
                    displayMedications(response.data);
                } else {
                    $('#medicationsTableBody').html('<tr><td colspan="9" class="text-center">No medications found</td></tr>');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading medications:', error);
                $('#medicationsTableBody').html('<tr><td colspan="9" class="text-center text-danger">Error loading medications</td></tr>');
            }
        });
    }
    
    // Display medications in table
    function displayMedications(medications) {
        console.log('Displaying ' + medications.length + ' medications');
        
        let html = '';
        
        if (medications.length === 0) {
            html = '<tr><td colspan="9" class="text-center">No medications found</td></tr>';
        } else {
            medications.forEach(function(med) {
                const statusBadge = med.is_active == 1 ? 
                    '<span class="badge bg-success">Active</span>' : 
                    '<span class="badge bg-secondary">Inactive</span>';
                
                html += `
                    <tr>
                        <td>${med.client_name || 'Unknown'}</td>
                        <td><strong>${med.medication_name}</strong></td>
                        <td>${med.dosage || 'N/A'}</td>
                        <td>${med.frequency || 'N/A'}</td>
                        <td>${med.route || 'N/A'}</td>
                        <td>${med.prescribing_doctor || 'N/A'}</td>
                        <td>${med.start_date || 'N/A'}</td>
                        <td>${statusBadge}</td>
                        <td>
                            <button class="btn btn-sm btn-info" onclick="viewMedication(${med.id})" title="View">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-primary" onclick="editMedication(${med.id})" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteMedication(${med.id})" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
        }
        
        $('#medicationsTableBody').html(html);
    }
    
    // Load today's MAR
    function loadTodayMAR() {
        console.log('Loading today\'s MAR...');
        
        $.ajax({
            url: 'api/medications.php?action=today_mar',
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                console.log('MAR response:', response);
                
                if (response.success && response.data) {
                    displayMAR(response.data);
                } else {
                    $('#marTableBody').html('<tr><td colspan="7" class="text-center">No medications scheduled for today</td></tr>');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading MAR:', error);
                $('#marTableBody').html('<tr><td colspan="7" class="text-center text-danger">Error loading schedule</td></tr>');
            }
        });
    }
    
    // Display MAR entries
    function displayMAR(entries) {
        let html = '';
        
        if (entries.length === 0) {
            html = '<tr><td colspan="7" class="text-center">No medications scheduled for today</td></tr>';
        } else {
            entries.forEach(function(entry) {
                let statusBadge = '';
                let actionButton = '';
                
                switch(entry.status) {
                    case 'given':
                        statusBadge = '<span class="badge bg-success">Given</span>';
                        actionButton = '<button class="btn btn-sm btn-secondary" disabled>Completed</button>';
                        break;
                    case 'refused':
                        statusBadge = '<span class="badge bg-warning">Refused</span>';
                        actionButton = '<button class="btn btn-sm btn-secondary" disabled>Completed</button>';
                        break;
                    case 'missed':
                        statusBadge = '<span class="badge bg-danger">Missed</span>';
                        actionButton = '<button class="btn btn-sm btn-secondary" disabled>Completed</button>';
                        break;
                    default:
                        statusBadge = '<span class="badge bg-info">Pending</span>';
                        actionButton = `<button class="btn btn-sm btn-success" onclick="administerMedication(${entry.id}, '${entry.client_name}', '${entry.medication_name}')">
                            <i class="fas fa-check"></i> Administer
                        </button>`;
                }
                
                html += `
                    <tr>
                        <td>${entry.scheduled_time || 'N/A'}</td>
                        <td>${entry.client_name || 'Unknown'}</td>
                        <td><strong>${entry.medication_name}</strong></td>
                        <td>${entry.dosage || 'N/A'}</td>
                        <td>${entry.caregiver_name || 'Unassigned'}</td>
                        <td>${statusBadge}</td>
                        <td>${actionButton}</td>
                    </tr>
                `;
            });
        }
        
        $('#marTableBody').html(html);
    }
    
    // Load clients for dropdown
    function loadClients() {
        $.ajax({
            url: 'api/clients.php',
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success && response.data) {
                    let html = '<option value="">Select Client</option>';
                    let filterHtml = '<option value="">All Clients</option>';
                    
                    response.data.forEach(function(client) {
                        if (client.status === 'active') {
                            const clientName = client.first_name + ' ' + client.last_name;
                            html += `<option value="${client.id}">${clientName}</option>`;
                            filterHtml += `<option value="${client.id}">${clientName}</option>`;
                        }
                    });
                    
                    $('#clientId').html(html);
                    $('#filterClient').html(filterHtml);
                }
            }
        });
    }
    
    // Save medication
    function saveMedication() {
        const medicationId = $('#medicationId').val();
        const formData = {
            client_id: $('#clientId').val(),
            medication_name: $('#medicationName').val(),
            dosage: $('#dosage').val(),
            frequency: $('#frequency').val(),
            route: $('#route').val(),
            prescribing_doctor: $('#prescribingDoctor').val(),
            pharmacy: $('#pharmacy').val(),
            start_date: $('#startDate').val(),
            end_date: $('#endDate').val(),
            notes: $('#notes').val(),
            is_active: $('#isActive').is(':checked') ? 1 : 0
        };
        
        if (medicationId) {
            formData.id = medicationId;
        }
        
        $.ajax({
            url: 'api/medications.php' + (medicationId ? '?id=' + medicationId : ''),
            method: medicationId ? 'PUT' : 'POST',
            data: JSON.stringify(formData),
            contentType: 'application/json',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert(medicationId ? 'Medication updated successfully' : 'Medication added successfully');
                    
                    if (medicationModal) {
                        medicationModal.hide();
                    }
                    
                    loadMedications();
                    loadTodayMAR();
                } else {
                    alert('Error saving medication: ' + (response.message || 'Unknown error'));
                }
            },
            error: function(xhr, status, error) {
                console.error('Error saving medication:', error);
                alert('Error saving medication');
            }
        });
    }
    
    // Edit medication
    window.editMedication = function(id) {
        console.log('Editing medication ID:', id);
        
        $.ajax({
            url: 'api/medications.php?id=' + id,
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success && response.data) {
                    const med = response.data;
                    
                    $('#modalTitle').text('Edit Medication');
                    $('#medicationId').val(med.id);
                    $('#clientId').val(med.client_id);
                    $('#medicationName').val(med.medication_name);
                    $('#dosage').val(med.dosage);
                    $('#frequency').val(med.frequency);
                    $('#route').val(med.route);
                    $('#prescribingDoctor').val(med.prescribing_doctor);
                    $('#pharmacy').val(med.pharmacy || '');
                    $('#startDate').val(med.start_date);
                    $('#endDate').val(med.end_date);
                    $('#notes').val(med.notes);
                    $('#isActive').prop('checked', med.is_active == 1);
                    
                    if (medicationModal) {
                        medicationModal.show();
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading medication:', error);
                alert('Error loading medication details');
            }
        });
    };
    
    // Delete medication
    window.deleteMedication = function(id) {
        if (confirm('Are you sure you want to delete this medication? This will also delete all administration records.')) {
            $.ajax({
                url: 'api/medications.php?id=' + id,
                method: 'DELETE',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert('Medication deleted successfully');
                        loadMedications();
                        loadTodayMAR();
                    } else {
                        alert('Error deleting medication: ' + (response.message || 'Unknown error'));
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error deleting medication:', error);
                    alert('Error deleting medication');
                }
            });
        }
    };
    
    // View medication details
    window.viewMedication = function(id) {
        // For now, just edit - could create a read-only view modal
        editMedication(id);
    };
    
    // Administer medication
    window.administerMedication = function(marId, clientName, medicationName) {
        $('#marId').val(marId);
        $('#marClientName').text(clientName);
        $('#marMedicationName').text(medicationName);
        $('#administerForm')[0].reset();
        $('#marId').val(marId);
        
        if (administerModal) {
            administerModal.show();
        }
    };
    
    // Save administration record
    function saveAdministration() {
        const formData = {
            mar_id: $('#marId').val(),
            status: $('#marStatus').val(),
            administered_time: $('#administeredTime').val(),
            reason_if_not_given: $('#marReason').val(),
            notes: $('#marNotes').val()
        };
        
        $.ajax({
            url: 'api/medications.php?action=administer',
            method: 'POST',
            data: JSON.stringify(formData),
            contentType: 'application/json',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert('Medication administration recorded');
                    
                    if (administerModal) {
                        administerModal.hide();
                    }
                    
                    loadTodayMAR();
                } else {
                    alert('Error recording administration: ' + (response.message || 'Unknown error'));
                }
            },
            error: function(xhr, status, error) {
                console.error('Error saving administration:', error);
                alert('Error recording administration');
            }
        });
    }
});