// Filename: careconnect/assets/js/caregivers.js
// Complete JavaScript with View, Edit, and Delete buttons
$(document).ready(function() {
    console.log('Caregivers page loading...');
    
    // Load caregivers when page loads
    loadCaregivers();
    
    // Initialize modals
    let caregiverModal = null;
    let viewCaregiverModal = null;
    
    const modalElement = document.getElementById('caregiverModal');
    const viewModalElement = document.getElementById('viewCaregiverModal');
    
    if (modalElement) {
        caregiverModal = new bootstrap.Modal(modalElement);
    }
    
    if (viewModalElement) {
        viewCaregiverModal = new bootstrap.Modal(viewModalElement);
    }
    
    // Save caregiver form
    $('#saveCaregiverBtn').click(function() {
        saveCaregiver();
    });

    // Edit from view modal
    $('#editFromViewBtn').click(function() {
        const caregiverId = $(this).data('caregiver-id');
        if (viewCaregiverModal) {
            viewCaregiverModal.hide();
        }
        editCaregiver(caregiverId);
    });
});

// Load and display caregivers
function loadCaregivers() {
    console.log('Loading caregivers from API...');
    
    $.ajax({
        url: 'api/caregivers.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            console.log('API Response:', response);
            if (response.success && response.data) {
                displayCaregivers(response.data);
            } else {
                console.error('No caregiver data received');
                $('#caregiverTableBody').html('<tr><td colspan="7" class="text-center">No caregivers found</td></tr>');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading caregivers:', error);
            $('#caregiverTableBody').html('<tr><td colspan="7" class="text-center text-danger">Error loading caregivers. Please refresh the page.</td></tr>');
        }
    });
}

// Display caregivers in table
function displayCaregivers(caregivers) {
    console.log('Displaying ' + caregivers.length + ' caregivers');
    let html = '';
    
    if (caregivers.length === 0) {
        html = '<tr><td colspan="7" class="text-center">No caregivers found. Click "Add New Caregiver" to get started.</td></tr>';
    } else {
        caregivers.forEach(function(caregiver) {
            const caregiverIdDisplay = caregiver.caregiver_id || 'CG' + String(caregiver.id).padStart(3, '0');
            const employmentType = caregiver.employment_status ? caregiver.employment_status.replace('_', ' ') : 'N/A';
            
            html += `
                <tr>
                    <td>${caregiverIdDisplay}</td>
                    <td>${caregiver.first_name || ''} ${caregiver.last_name || ''}</td>
                    <td>${caregiver.phone || 'N/A'}</td>
                    <td>${caregiver.email || 'N/A'}</td>
                    <td>${employmentType}</td>
                    <td><span class="badge bg-${caregiver.status === 'active' ? 'success' : 'secondary'}">${caregiver.status || 'active'}</span></td>
                    <td>
                        <button class="btn btn-sm btn-info" onclick="viewCaregiver(${caregiver.id})" title="View">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn btn-sm btn-primary" onclick="editCaregiver(${caregiver.id})" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="deleteCaregiver(${caregiver.id})" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        });
    }
    
    $('#caregiverTableBody').html(html);
    console.log('Caregivers displayed successfully');
}

// View caregiver (read-only)
window.viewCaregiver = function(id) {
    console.log('Viewing caregiver ID:', id);
    
    $.ajax({
        url: 'api/caregivers.php?id=' + id,
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            console.log('Caregiver data received:', response);
            if (response.success && response.data) {
                displayCaregiverDetails(response.data);
                $('#editFromViewBtn').data('caregiver-id', id);
                const viewModal = bootstrap.Modal.getInstance(document.getElementById('viewCaregiverModal'));
                if (viewModal) {
                    viewModal.show();
                } else {
                    new bootstrap.Modal(document.getElementById('viewCaregiverModal')).show();
                }
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading caregiver:', error);
            alert('Error loading caregiver details. Please try again.');
        }
    });
};

// Display caregiver details in view modal
function displayCaregiverDetails(caregiver) {
    const caregiverIdDisplay = caregiver.caregiver_id || 'CG' + String(caregiver.id).padStart(3, '0');
    
    let html = `
        <div class="row">
            <div class="col-md-6">
                <h6>Basic Information</h6>
                <table class="table table-sm">
                    <tr><th>Caregiver ID:</th><td>${caregiverIdDisplay}</td></tr>
                    <tr><th>Employee ID:</th><td>${caregiver.employee_id || 'N/A'}</td></tr>
                    <tr><th>Name:</th><td>${caregiver.first_name || ''} ${caregiver.last_name || ''}</td></tr>
                    <tr><th>Date of Birth:</th><td>${caregiver.date_of_birth || 'N/A'}</td></tr>
                    <tr><th>Gender:</th><td>${caregiver.gender || 'N/A'}</td></tr>
                    <tr><th>Phone:</th><td>${caregiver.phone || 'N/A'}</td></tr>
                    <tr><th>Email:</th><td>${caregiver.email || 'N/A'}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6>Employment Information</h6>
                <table class="table table-sm">
                    <tr><th>Hire Date:</th><td>${caregiver.hire_date || 'N/A'}</td></tr>
                    <tr><th>Employment Status:</th><td>${caregiver.employment_status ? caregiver.employment_status.replace('_', ' ') : 'N/A'}</td></tr>
                    <tr><th>Employment Type:</th><td>${caregiver.employment_type || 'N/A'}</td></tr>
                    <tr><th>Hourly Rate:</th><td>${caregiver.hourly_rate ? '$' + caregiver.hourly_rate : 'N/A'}</td></tr>
                    <tr><th>Status:</th><td><span class="badge bg-${caregiver.status === 'active' ? 'success' : 'secondary'}">${caregiver.status || 'active'}</span></td></tr>
                </table>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-md-6">
                <h6>Compliance & Screening</h6>
                <table class="table table-sm">
                    <tr><th>Background Check:</th><td>${caregiver.background_check_date || 'N/A'}</td></tr>
                    <tr><th>Drug Test:</th><td>${caregiver.drug_test_date || 'N/A'}</td></tr>
                    <tr><th>TB Test:</th><td>${caregiver.tb_test_date || 'N/A'}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6>Additional Information</h6>
                <table class="table table-sm">
                    <tr><th>Certifications:</th><td>${caregiver.certifications || 'None'}</td></tr>
                    <tr><th>Created:</th><td>${caregiver.created_at || 'N/A'}</td></tr>
                    <tr><th>Updated:</th><td>${caregiver.updated_at || 'N/A'}</td></tr>
                </table>
            </div>
        </div>
        ${caregiver.notes ? '<div class="row mt-3"><div class="col-12"><h6>Notes</h6><p>' + caregiver.notes + '</p></div></div>' : ''}
    `;
    
    $('#viewCaregiverContent').html(html);
}

// Open add caregiver modal
window.openAddCaregiverModal = function() {
    console.log('Opening add caregiver modal');
    $('#caregiverModalTitle').text('Add New Caregiver');
    $('#caregiverForm')[0].reset();
    $('#caregiverId').val('');
    const modal = bootstrap.Modal.getInstance(document.getElementById('caregiverModal'));
    if (modal) {
        modal.show();
    } else {
        new bootstrap.Modal(document.getElementById('caregiverModal')).show();
    }
};

// Edit caregiver
window.editCaregiver = function(id) {
    console.log('Editing caregiver ID:', id);
    
    $.ajax({
        url: 'api/caregivers.php?id=' + id,
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                const caregiver = response.data;
                $('#caregiverModalTitle').text('Edit Caregiver');
                $('#caregiverId').val(caregiver.id);
                $('#first_name').val(caregiver.first_name);
                $('#last_name').val(caregiver.last_name);
                $('#phone').val(caregiver.phone);
                $('#email').val(caregiver.email);
                $('#date_of_birth').val(caregiver.date_of_birth);
                $('#gender').val(caregiver.gender);
                $('#employee_id').val(caregiver.employee_id);
                $('#hire_date').val(caregiver.hire_date);
                $('#employment_status').val(caregiver.employment_status);
                $('#hourly_rate').val(caregiver.hourly_rate);
                $('#background_check_date').val(caregiver.background_check_date);
                $('#drug_test_date').val(caregiver.drug_test_date);
                $('#tb_test_date').val(caregiver.tb_test_date);
                $('#certifications').val(caregiver.certifications);
                $('#notes').val(caregiver.notes);
                
                const modal = bootstrap.Modal.getInstance(document.getElementById('caregiverModal'));
                if (modal) {
                    modal.show();
                } else {
                    new bootstrap.Modal(document.getElementById('caregiverModal')).show();
                }
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading caregiver:', error);
            alert('Error loading caregiver data. Please try again.');
        }
    });
};

// Save caregiver
function saveCaregiver() {
    const formData = $('#caregiverForm').serialize();
    const caregiverId = $('#caregiverId').val();
    const url = caregiverId ? 'api/caregivers.php?id=' + caregiverId : 'api/caregivers.php';
    const method = caregiverId ? 'PUT' : 'POST';
    
    console.log('Saving caregiver...', method, url);
    
    $.ajax({
        url: url,
        method: method,
        data: formData,
        success: function(response) {
            console.log('Save response:', response);
            if (response.success) {
                alert('Caregiver saved successfully!');
                const modal = bootstrap.Modal.getInstance(document.getElementById('caregiverModal'));
                if (modal) {
                    modal.hide();
                }
                loadCaregivers();
            } else {
                alert('Error saving caregiver: ' + (response.message || 'Unknown error'));
            }
        },
        error: function(xhr, status, error) {
            console.error('Error saving caregiver:', error);
            alert('Error saving caregiver. Please check all required fields and try again.');
        }
    });
}

// Delete caregiver
window.deleteCaregiver = function(id) {
    if (confirm('Are you sure you want to delete this caregiver? This action cannot be undone.')) {
        console.log('Deleting caregiver ID:', id);
        
        $.ajax({
            url: 'api/caregivers.php?id=' + id,
            method: 'DELETE',
            success: function(response) {
                if (response.success) {
                    alert('Caregiver deleted successfully!');
                    loadCaregivers();
                } else {
                    alert('Error deleting caregiver: ' + (response.message || 'Unknown error'));
                }
            },
            error: function(xhr, status, error) {
                console.error('Error deleting caregiver:', error);
                alert('Error deleting caregiver. Please try again.');
            }
        });
    }
};