// Filename: careconnect/assets/js/login.js
// Fixed login JavaScript to properly handle form submission
$(document).ready(function() {
    console.log('Login page ready');
    
    // Handle login form submission
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();
        
        // Get form values
        const username = $('#username').val().trim();
        const password = $('#password').val();
        
        // Basic validation
        if (!username || !password) {
            showError('Please enter both username and password');
            return;
        }
        
        // Disable submit button and show loading
        const $submitBtn = $(this).find('button[type="submit"]');
        const originalText = $submitBtn.text();
        $submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Logging in...');
        
        // Clear previous errors
        $('.alert').remove();
        
        // Send login request
        $.ajax({
            url: 'api/login.php',
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify({
                username: username,
                password: password
            }),
            success: function(response) {
                console.log('Login response:', response);
                
                if (response.success) {
                    // Show success message
                    showSuccess(response.message || 'Login successful!');
                    
                    // Store user info if needed
                    if (response.user) {
                        sessionStorage.setItem('user', JSON.stringify(response.user));
                    }
                    
                    // Redirect to dashboard
                    setTimeout(function() {
                        window.location.href = response.redirect || 'dashboard.html';
                    }, 1000);
                } else {
                    // Show error message
                    showError(response.message || 'Login failed');
                    
                    // Re-enable submit button
                    $submitBtn.prop('disabled', false).text(originalText);
                }
            },
            error: function(xhr, status, error) {
                console.error('Login error:', error);
                console.error('Response:', xhr.responseText);
                
                // Try to parse error message
                let errorMessage = 'An error occurred during login';
                try {
                    const errorResponse = JSON.parse(xhr.responseText);
                    errorMessage = errorResponse.message || errorMessage;
                } catch (e) {
                    errorMessage = 'Connection error. Please try again.';
                }
                
                showError(errorMessage);
                
                // Re-enable submit button
                $submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });
    
    // Alternative: Handle form with regular POST (if JSON doesn't work)
    $('#loginFormAlt').on('submit', function(e) {
        e.preventDefault();
        
        const formData = $(this).serialize();
        
        $.post('api/login.php', formData)
            .done(function(response) {
                if (typeof response === 'string') {
                    response = JSON.parse(response);
                }
                
                if (response.success) {
                    window.location.href = response.redirect || 'dashboard.html';
                } else {
                    showError(response.message);
                }
            })
            .fail(function(xhr) {
                showError('Login failed. Please check your credentials.');
            });
    });
    
    // Show error message
    function showError(message) {
        const alert = `
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        $('#loginForm').before(alert);
    }
    
    // Show success message
    function showSuccess(message) {
        const alert = `
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> ${message}
            </div>
        `;
        $('#loginForm').before(alert);
    }
    
    // Handle Enter key in form fields
    $('#username, #password').on('keypress', function(e) {
        if (e.which === 13) {
            $('#loginForm').submit();
        }
    });
    
    // Focus on username field
    $('#username').focus();
});