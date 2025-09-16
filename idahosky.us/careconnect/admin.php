<?php
// PATH: /public_html/idahosky.us/careconnect/admin.php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - CareConnect</title>

  <!-- CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="/assets/css/style.css" rel="stylesheet">
  <link rel="icon" href="/assets/img/logo/favicon.ico" />
  <style>
    .admin-wrap { display:flex; min-height: calc(100vh - 56px); }
    .admin-sidebar { width:280px; background:#fff; border-right:1px solid #e5e7eb; }
    .admin-main { flex:1; padding:24px; background:#f8fafc; }
    .menu-header { cursor:pointer; user-select:none; }
    .menu-link { text-decoration:none; color:#334155; display:block; padding:.5rem .75rem; border-radius:.375rem; }
    .menu-link:hover { background:#eef2ff; color:#1e40af; }
  </style>
</head>
<body>
  <?php include __DIR__ . '/includes/navigation.php'; ?>

  <div class="admin-wrap">
    <!-- Sidebar -->
    <aside class="admin-sidebar p-3">
      <div class="accordion" id="adminMenu">

        <!-- SMS Management -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="smsHeading">
            <button class="accordion-button collapsed menu-header" type="button" data-bs-toggle="collapse" data-bs-target="#smsMenu">
              <i class="bi bi-phone me-2"></i> SMS Management
            </button>
          </h2>
          <div id="smsMenu" class="accordion-collapse collapse" data-bs-parent="#adminMenu">
            <div class="accordion-body">
              <a class="menu-link" href="/admin/sms/sms_log.php">View SMS Log</a>
              <a class="menu-link" href="/admin/sms/sms_thread.php">View SMS Thread</a>
              <a class="menu-link" href="/admin/sms/sms_compose.php">Compose SMS</a>
              <a class="menu-link" href="/admin/sms/sms_bulk.php">Bulk SMS</a>
              <a class="menu-link" href="/admin/sms/sms_settings.php">SMS Settings</a>
            </div>
          </div>
        </div>

        <!-- User Management -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="usersHeading">
            <button class="accordion-button collapsed menu-header" type="button" data-bs-toggle="collapse" data-bs-target="#usersMenu">
              <i class="bi bi-people-gear me-2"></i> User Management
            </button>
          </h2>
          <div id="usersMenu" class="accordion-collapse collapse" data-bs-parent="#adminMenu">
            <div class="accordion-body">
              <a class="menu-link" href="/admin/users/caregivers.php">Manage Caregivers</a>
              <a class="menu-link" href="/admin/users/admins.php">Manage Admins</a>
              <a class="menu-link" href="/admin/users/roles.php">Assign Roles</a>
            </div>
          </div>
        </div>

        <!-- Scheduling -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="scheduleHeading">
            <button class="accordion-button collapsed menu-header" type="button" data-bs-toggle="collapse" data-bs-target="#scheduleMenu">
              <i class="bi bi-calendar-check me-2"></i> Scheduling
            </button>
          </h2>
          <div id="scheduleMenu" class="accordion-collapse collapse" data-bs-parent="#adminMenu">
            <div class="accordion-body">
              <a class="menu-link" href="/admin/scheduling/appointments.php">Appointments</a>
              <a class="menu-link" href="/admin/scheduling/shifts.php">Shifts</a>
              <a class="menu-link" href="/admin/scheduling/calendar.php">Calendar</a>
            </div>
          </div>
        </div>

        <!-- Billing & Invoices -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="billingHeading">
            <button class="accordion-button collapsed menu-header" type="button" data-bs-toggle="collapse" data-bs-target="#billingMenu">
              <i class="bi bi-receipt me-2"></i> Billing & Invoices
            </button>
          </h2>
          <div id="billingMenu" class="accordion-collapse collapse" data-bs-parent="#adminMenu">
            <div class="accordion-body">
              <a class="menu-link" href="/admin/billing/invoices.php">Invoices</a>
              <a class="menu-link" href="/admin/billing/payments.php">Payments</a>
              <a class="menu-link" href="/admin/billing/reports.php">Billing Reports</a>
            </div>
          </div>
        </div>

        <!-- Medications -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="medicationsHeading">
            <button class="accordion-button collapsed menu-header" type="button" data-bs-toggle="collapse" data-bs-target="#medicationsMenu">
              <i class="bi bi-capsule me-2"></i> Medications
            </button>
          </h2>
          <div id="medicationsMenu" class="accordion-collapse collapse" data-bs-parent="#adminMenu">
            <div class="accordion-body">
              <a class="menu-link" href="/admin/medications/list.php">Medication List</a>
              <a class="menu-link" href="/admin/medications/reminders.php">Reminders</a>
              <a class="menu-link" href="/admin/medications/reports.php">Medication Reports</a>
            </div>
          </div>
        </div>

        <!-- Reports -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="reportsHeading">
            <button class="accordion-button collapsed menu-header" type="button" data-bs-toggle="collapse" data-bs-target="#reportsMenu">
              <i class="bi bi-graph-up me-2"></i> Reports
            </button>
          </h2>
          <div id="reportsMenu" class="accordion-collapse collapse" data-bs-parent="#adminMenu">
            <div class="accordion-body">
              <a class="menu-link" href="/admin/reports/sms_daily.php">Daily SMS Report</a>
              <a class="menu-link" href="/admin/reports/shift_summary.php">Shift Summary</a>
              <a class="menu-link" href="/admin/reports/caregiver_activity.php">Caregiver Activity</a>
              <a class="menu-link" href="/admin/reports/payroll.php">Payroll Report</a>
            </div>
          </div>
        </div>

        <!-- System Settings -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="systemHeading">
            <button class="accordion-button collapsed menu-header" type="button" data-bs-toggle="collapse" data-bs-target="#systemMenu">
              <i class="bi bi-gear me-2"></i> System Settings
            </button>
          </h2>
          <div id="systemMenu" class="accordion-collapse collapse" data-bs-parent="#adminMenu">
            <div class="accordion-body">
              <a class="menu-link" href="/admin/system/config.php">General Config</a>
              <a class="menu-link" href="/admin/system/backup.php">Database Backup</a>
              <a class="menu-link" href="/admin/system/audit_logs.php">Audit Logs</a>
            </div>
          </div>
        </div>

      </div>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
      <div class="container-fluid">
        <h1 class="page-title mb-3">Admin</h1>
        <div class="card p-3 shadow-sm">
          <p class="mb-0">Use the <b>top navigation</b> for global sections and the <b>left menu</b> for detailed admin tools.</p>
        </div>
      </div>
    </main>
  </div>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>$(function(){ $('#nav-admin').addClass('active'); });</script>
</body>
</html>
