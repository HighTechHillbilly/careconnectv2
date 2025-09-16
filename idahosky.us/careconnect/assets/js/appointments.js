// Filename: careconnect/assets/js/appointments.js
// FIXED Appointments JavaScript with correct form element IDs
$(document).ready(function() {
    console.log('Appointments page loading...');
    
    // Load initial data
    loadAppointments();
    loadClients();
    loadCaregivers();
    loadServiceTypes();
    
    // Set today's date as default
    const today = new Date().toISOString().split('T')[0];
    $('#appointmentDate').val(today);
    
    // Initialize modal
    const appointmentModal = new bootstrap.Modal(document.getElementById('appointmentModal'));
    
    // Form submission
    $('#appointmentForm').on('submit', function(e) {
        e.preventDefault();
        saveAppointment();
    });
    
    // Auto-calculate end time when start time and duration change
    $('#appointmentStartTime, #appointmentDuration').on('change', function() {
        calculateEndTime();
    });
    
    // Add new appointment button
    $('#addAppointmentBtn').on('click', function() {
        resetForm();
        $('#modalTitle').text('Schedule New Appointment');
        $('#appointmentId').val('');
        appointmentModal.show();
    });
});

// Load appointments
function loadAppointments() {
    console.log('Loading appointments...');
    $.ajax({
        url: 'api/appointments.php?action=get_all',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            console.log('Appointments loaded:', response);
            if (response.success) {
                displayAppointments(response.data);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading appointments:', error);
            showAlert('Error loading appointments', 'danger');
        }
    });
}

// Display appointments in table
function displayAppointments(appointments) {
    let html = '';
    
    if (appointments.length === 0) {
        html = '<tr><td colspan="8" class="text-center">No appointments scheduled</td></tr>';
    } else {
        appointments.forEach(function(apt) {
            const clientName = apt.client_first_name + ' ' + apt.client_last_name;
            const caregiverName = apt.caregiver_first_name + ' ' + apt.caregiver_last_name;
            const duration = calculateDuration(apt.scheduled_start_time, apt.scheduled_end_time);
            
            // Status badge color
            let statusClass = 'secondary';
            switch(apt.status) {
                case 'scheduled': statusClass = 'primary'; break;
                case 'confirmed': statusClass = 'info'; break;
                case 'completed': statusClass = 'success'; break;
                case 'cancelled': statusClass = 'danger'; break;
                case 'no_show': statusClass = 'warning'; break;
            }
            
            html += `
                <tr>
                    <td>${apt.scheduled_date}</td>
                    <td>${formatTime(apt.scheduled_start_time)}</td>
                    <td>${formatTime(apt.scheduled_end_time)}</td>
                    <td>${clientName}</td>
                    <td>${caregiverName}</td>
                    <td>${apt.service_name || 'N/A'}</td>
                    <td><span class="badge bg-${statusClass}">${apt.status}</span></td>
                    <td>
                        <button class="btn btn-sm btn-primary" onclick="editAppointment(${apt.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="deleteAppointment(${apt.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        });
    }
    
    $('#appointmentsTableBody').html(html);
}

// Load clients for dropdown
function loadClients() {
    $.ajax({
        url: 'api/clients.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                let html = '<option value="">Select Client</option>';
                response.data.forEach(function(client) {
                    html += `<option value="${client.id}">${client.first_name} ${client.last_name}</option>`;
                });
                $('#clientId').html(html);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading clients:', error);
        }
    });
}

// Load caregivers for dropdown
function loadCaregivers() {
    $.ajax({
        url: 'api/caregivers.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                let html = '<option value="">Select Caregiver</option>';
                response.data.forEach(function(caregiver) {
                    html += `<option value="${caregiver.id}">${caregiver.first_name} ${caregiver.last_name}</option>`;
                });
                $('#caregiverId').html(html);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading caregivers:', error);
        }
    });
}

// Load service types for dropdown
function loadServiceTypes() {
    $.ajax({
        url: 'api/service_types.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                let html = '<option value="">Select Service</option>';
                response.data.forEach(function(service) {
                    html += `<option value="${service.id}">${service.name} ($${service.base_rate}/hr)</option>`;
                });
                $('#serviceType').html(html);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading service types:', error);
        }
    });
}

// Save appointment
function saveAppointment() {
    const appointmentId = $('#appointmentId').val();
    const isEdit = appointmentId !== '';
    
    const data = {
        id: appointmentId,
        client_id: $('#clientId').val(),
        caregiver_id: $('#caregiverId').val(),
        service_type_id: $('#serviceType').val(),
        scheduled_date: $('#appointmentDate').val(),
        scheduled_start_time: $('#appointmentStartTime').val(),
        scheduled_end_time: $('#appointmentEndTime').val(),
        status: $('#appointmentStatus').val() || 'scheduled',
        visit_notes: $('#visitNotes').val()
    };
    
    // Validation
    if (!data.client_id || !data.caregiver_id || !data.service_type_id || 
        !data.scheduled_date || !data.scheduled_start_time || !data.scheduled_end_time) {
        showAlert('Please fill in all required fields', 'warning');
        return;
    }
    
    const url = isEdit ? 
        'api/appointments.php?action=update&id=' + appointmentId : 
        'api/appointments.php?action=create';
    
    $.ajax({
        url: url,
        method: 'POST',
        data: JSON.stringify(data),
        contentType: 'application/json',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showAlert(response.message, 'success');
                $('#appointmentModal').modal('hide');
                loadAppointments();
                resetForm();
            } else {
                showAlert(response.message || 'Error saving appointment', 'danger');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error saving appointment:', error);
            showAlert('Error saving appointment', 'danger');
        }
    });
}

// Edit appointment
function editAppointment(id) {
    $.ajax({
        url: 'api/appointments.php?action=get&id=' + id,
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                const apt = response.data;
                $('#appointmentId').val(apt.id);
                $('#clientId').val(apt.client_id);
                $('#caregiverId').val(apt.caregiver_id);
                $('#serviceType').val(apt.service_type_id);
                $('#appointmentDate').val(apt.scheduled_date);
                $('#appointmentStartTime').val(apt.scheduled_start_time);
                $('#appointmentEndTime').val(apt.scheduled_end_time);
                $('#appointmentStatus').val(apt.status);
                $('#visitNotes').val(apt.visit_notes || '');
                
                $('#modalTitle').text('Edit Appointment');
                $('#appointmentModal').modal('show');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading appointment:', error);
            showAlert('Error loading appointment details', 'danger');
        }
    });
}

// Delete appointment
function deleteAppointment(id) {
    if (confirm('Are you sure you want to delete this appointment?')) {
        $.ajax({
            url: 'api/appointments.php?action=delete&id=' + id,
            method: 'DELETE',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showAlert('Appointment deleted successfully', 'success');
                    loadAppointments();
                } else {
                    showAlert('Error deleting appointment', 'danger');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error deleting appointment:', error);
                showAlert('Error deleting appointment', 'danger');
            }
        });
    }
}

// Calculate end time based on start time and duration
function calculateEndTime() {
    const startTime = $('#appointmentStartTime').val();
    const duration = parseInt($('#appointmentDuration').val()) || 60;
    
    if (startTime) {
        const [hours, minutes] = startTime.split(':').map(Number);
        const startDate = new Date();
        startDate.setHours(hours, minutes, 0);
        
        const endDate = new Date(startDate.getTime() + duration * 60000);
        const endHours = String(endDate.getHours()).padStart(2, '0');
        const endMinutes = String(endDate.getMinutes()).padStart(2, '0');
        
        $('#appointmentEndTime').val(`${endHours}:${endMinutes}`);
    }
}

// Calculate duration from start and end times
function calculateDuration(startTime, endTime) {
    const start = new Date('2000-01-01 ' + startTime);
    const end = new Date('2000-01-01 ' + endTime);
    const diff = (end - start) / 60000; // Convert to minutes
    return diff + ' min';
}

// Format time for display
function formatTime(time) {
    const [hours, minutes] = time.split(':');
    const h = parseInt(hours);
    const ampm = h >= 12 ? 'PM' : 'AM';
    const displayHours = h === 0 ? 12 : h > 12 ? h - 12 : h;
    return `${displayHours}:${minutes} ${ampm}`;
}

// Reset form
function resetForm() {
    $('#appointmentForm')[0].reset();
    $('#appointmentId').val('');
    const today = new Date().toISOString().split('T')[0];
    $('#appointmentDate').val(today);
}

// Show alert message
function showAlert(message, type) {
    const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    $('#alertContainer').html(alertHtml);
    
    // Auto-dismiss after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut();
    }, 5000);
}