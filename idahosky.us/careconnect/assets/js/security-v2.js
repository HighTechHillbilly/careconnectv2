// Filename: careconnect/assets/js/security-v2.js
function checkLoginStatus() {
    return new Promise((resolve, reject) => {
        if (sessionStorage.getItem('user_token')) {
            resolve();
        } else {
            window.location.href = 'index.html';
            reject('User not logged in.');
        }
    });
}

function loadUserInfo() {
    const userToken = sessionStorage.getItem('user_token');
    if (userToken) {
        try {
            const userData = JSON.parse(userToken);
            $('#username-display').text(userData.username);
        } catch (e) {
            console.error("Failed to parse user token:", e);
        }
    }
}

function setupLogout() {
    $(document).on('click', '#logout-link', function(e) {
        e.preventDefault();
        $.ajax({
            url: 'api/auth.php?action=logout',
            type: 'GET',
            dataType: 'json',
            success: function() {
                sessionStorage.removeItem('user_token');
                window.location.href = 'index.html';
            },
            error: function() {
                alert('Logout failed. Please try again.');
            }
        });
    });
}

