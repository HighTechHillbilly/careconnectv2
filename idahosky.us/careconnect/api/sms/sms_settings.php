<?php
// PATH: /public_html/idahosky.us/careconnect/admin/sms/sms_settings.php
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

$agencyNumbers = [];
$optOuts = [];

try {
    $agencyNumbers = $pdo->query("SELECT id, phone_e164, label FROM sms_agency_numbers ORDER BY id ASC")->fetchAll();
    $optOuts = $pdo->query("SELECT id, phone_e164, reason, created_at FROM sms_opt_outs ORDER BY created_at DESC")->fetchAll();
} catch (Exception $e) {
    error_log("Error fetching SMS settings: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SMS Settings - CareConnect</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="/assets/css/style.css" rel="stylesheet">
  <link rel="icon" href="/assets/img/logo/favicon.ico">
</head>
<body>
  <?php include __DIR__ . '/../../includes/navigation.php'; ?>
  <div class="container mt-4">
    <h1 class="mb-3"><i class="bi bi-gear"></i> SMS Settings</h1>

    <h3>Agency Numbers</h3>
    <table class="table table-bordered">
      <thead class="table-dark"><tr><th>ID</th><th>Phone</th><th>Label</th></tr></thead>
      <tbody>
        <?php foreach ($agencyNumbers as $row): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['phone_e164']) ?></td>
            <td><?= htmlspecialchars($row['label']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <h3>Opt-Out Numbers</h3>
    <table class="table table-bordered">
      <thead class="table-dark"><tr><th>ID</th><th>Phone</th><th>Reason</th><th>Created</th></tr></thead>
      <tbody>
        <?php foreach ($optOuts as $row): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['phone_e164']) ?></td>
            <td><?= htmlspecialchars($row['reason']) ?></td>
            <td><?= $row['created_at'] ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
