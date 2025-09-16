// Filename: careconnect/assets/js/login.js
$(document).ready(function() {
    const loginForm = $('#loginForm');
    const alertPlaceholder = $('#alert-placeholder');

    if (sessionStorage.getItem('user_token')) {
        window.location.href = 'dashboard.html';
    }

    loginForm.on('submit', function(e) {
        e.preventDefault();

        const username = $('#username').val();
        const password = $('#password').val();
        const loginButton = $(this).find('button[type="submit"]');

        loginButton.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Signing In...');

        $.ajax({
            // ---> THIS IS THE FIX <---
            // Changed the URL to point to the correct file we have been working on.
            url: 'login.php', 
            type: 'POST',
            // We also need to send data as form data, not JSON,
            // because your PHP script expects it that way.
            data: { 
                username: username, 
                password: password 
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    sessionStorage.setItem('user_token', JSON.stringify({
                        username: response.username,
                        role: response.role
                    }));
                    window.location.href = 'dashboard.html';
                } else {
                    showAlert(response.message || 'An unknown error occurred.', 'danger');
                }
            },
            error: function() {
                showAlert('Failed to connect to the server. Please try again.', 'danger');
            },
            complete: function() {
                loginButton.prop('disabled', false).text('Sign in');
            }
        });
    });

    function showAlert(message, type) {
        const wrapper = document.createElement('div');
        wrapper.innerHTML = [
            `<div class="alert alert-${type} alert-dismissible" role="alert">`,
            `   <div>${message}</div>`,
            '   <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>',
            '</div>'
        ].join('');
        alertPlaceholder.html(wrapper);
    }
});