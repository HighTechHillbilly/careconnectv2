// Filename: careconnect/assets/js/admin.js
$(document).ready(function() {
    const changePasswordForm = $('#changePasswordForm');
    const messageContainer = $('#message-container');

    changePasswordForm.on('submit', function(e) {
        e.preventDefault();
        messageContainer.empty();

        const currentPassword = $('#currentPassword').val();
        const newPassword = $('#newPassword').val();
        const confirmPassword = $('#confirmPassword').val();

        if (newPassword !== confirmPassword) {
            showMessage('New passwords do not match.', 'danger');
            return;
        }

        if (newPassword.length < 8) {
             showMessage('New password must be at least 8 characters long.', 'danger');
            return;
        }

        $.ajax({
            url: 'api/auth.php?action=change_password',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                current_password: currentPassword,
                new_password: newPassword
            }),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showMessage(response.message, 'success');
                    changePasswordForm[0].reset(); // Clear the form
                } else {
                    showMessage(response.message, 'danger');
                }
            },
            error: function() {
                showMessage('An error occurred while communicating with the server.', 'danger');
            }
        });
    });

    function showMessage(message, type) {
        const alert = `<div class="alert alert-${type}" role="alert">${message}</div>`;
        messageContainer.html(alert);
    }
});
