// Filename: careconnect/assets/js/security-v2.js
function checkLoginStatus() {
    return new Promise((resolve, reject) => {
        $.ajax({
            url: 'api/auth.php?action=status',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success && response.loggedIn) {
                    resolve(response);
                } else {
                    window.location.href = 'login.html';
                    reject('Not logged in');
                }
            },
            error: function() {
                alert('Session check failed. Please log in again.');
                window.location.href = 'login.html';
                reject('Session check failed');
            }
        });
    });
}

function loadUserInfo() {
    const userToken = sessionStorage.getItem('user_token');
    if (userToken) {
        const userData = JSON.parse(userToken);
        $('#username-display').text(userData.username);
    }
}

function setupLogout() {
    $(document).on('click', '#logout-link', function(e) {
        e.preventDefault();
        $.ajax({
            url: 'api/auth.php?action=logout',
            type: 'GET',
            success: function() {
                sessionStorage.removeItem('user_token');
                window.location.href = 'login.html';
            }
        });
    });
}

