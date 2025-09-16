<?php
// PATH: /public_html/idahosky.us/careconnect/admin/sms/sms_thread.php
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

$phone = $_GET['phone'] ?? '';
$smsThread = [];

if ($phone) {
    try {
        $stmt = $pdo->prepare("
            SELECT from_number, to_number, direction, body, status, created_at
            FROM sms_messages
            WHERE from_number = :phone OR to_number = :phone
            ORDER BY created_at ASC
        ");
        $stmt->execute([':phone' => $phone]);
        $smsThread = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Error fetching SMS thread: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SMS Thread - CareConnect</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="/assets/css/style.css" rel="stylesheet">
  <link rel="icon" href="/assets/img/logo/favicon.ico">
</head>
<body>
  <?php include __DIR__ . '/../../includes/navigation.php'; ?>
  <div class="container mt-4">
    <h1 class="mb-3"><i class="bi bi-chat-dots"></i> SMS Thread</h1>

    <form method="GET" class="mb-3">
      <label for="phone" class="form-label">Phone Number</label>
      <div class="input-group">
        <input type="text" name="phone" id="phone" class="form-control" value="<?= htmlspecialchars($phone) ?>" placeholder="+12085551234" required>
        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> View</button>
      </div>
    </form>

    <?php if ($phone && $smsThread): ?>
      <div class="list-group">
        <?php foreach ($smsThread as $msg): ?>
          <div class="list-group-item">
            <div>
              <strong>
                <?= $msg['direction'] === 'outbound' ? 'You' : htmlspecialchars($msg['from_number']) ?>
              </strong>
              <span class="small text-muted">(<?= $msg['created_at'] ?>)</span>
            </div>
            <div><?= nl2br(htmlspecialchars($msg['body'])) ?></div>
            <div class="small text-muted">Status: <?= htmlspecialchars($msg['status']) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php elseif ($phone): ?>
      <div class="alert alert-info">No messages found for this number.</div>
    <?php endif; ?>
  </div>
</body>
</html>
