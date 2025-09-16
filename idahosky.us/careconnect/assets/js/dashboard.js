// PATH: /public_html/idahosky.us/careconnect/assets/js/dashboard.js
$(document).ready(function () {
    $.ajax({
        url: "/api/dashboard.php",
        method: "GET",
        dataType: "json",
        success: function (data) {
            if (data.error) {
                console.error("Dashboard API error:", data.error);
                $("#client-count").text("0");
                $("#caregiver-count").text("0");
                $("#appointment-count").text("0");
                return;
            }

            $("#client-count").text(data.clients ?? 0);
            $("#caregiver-count").text(data.caregivers ?? 0);
            $("#appointment-count").text(data.appointments_today ?? 0);
        },
        error: function (xhr, status, error) {
            console.error("AJAX error fetching dashboard data:", error);
            $("#client-count").text("0");
            $("#caregiver-count").text("0");
            $("#appointment-count").text("0");
        }
    });
});
