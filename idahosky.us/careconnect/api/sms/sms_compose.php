<?php
// PATH: careconnect/api/sms/sms_compose.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Compose SMS - CareConnect</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/careconnect/assets/css/style.css" rel="stylesheet">
  <link href="/careconnect/assets/css/admin.css" rel="stylesheet">
</head>
<body>
  <header id="navbar-placeholder"></header>

  <div class="container-admin">
    <div id="sidebar-placeholder"></div>

    <main class="admin-main">
      <h2>✉️ Compose SMS</h2>
      <form action="sms_send.php" method="post" class="card p-3">
        <div class="mb-3">
          <label for="to" class="form-label">Recipient Number</label>
          <input type="text" name="to" id="to" class="form-control" placeholder="+12085550123" required>
        </div>
        <div class="mb-3">
          <label for="body" class="form-label">Message</label>
          <textarea name="body" id="body" class="form-control" rows="4" required></textarea>
        </div>
        <button type="submit" class="btn btn-success">Send SMS</button>
      </form>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
  <script>
    $(function() {
      $('#navbar-placeholder').load('/careconnect/includes/navigation.html?v=1', function() {
        $('#nav-admin').addClass('active');
      });
      $('#sidebar-placeholder').load('/careconnect/includes/admin_sidebar.html?v=1', function() {
        $(".menu-header:contains('SMS Management')").next().show();
        $("a[href$='sms_compose.php']").addClass('active');
      });
    });
  </script>
</body>
</html>
