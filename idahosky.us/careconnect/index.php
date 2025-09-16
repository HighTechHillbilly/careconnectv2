<?php
// PATH: /public_html/idahosky.us/careconnect/index.php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - CareConnect</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <link rel="icon" href="assets/img/logo/favicon.ico">
</head>
<body>
  <?php include __DIR__ . '/includes/navigation.php'; ?>

  <main class="container-fluid mt-4">
    <h1 class="page-title">Dashboard</h1>

    <div class="row">
      <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
          <div class="card-header">Active Clients</div>
          <div class="card-body"><h5 class="card-title" id="client-count">...</h5></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
          <div class="card-header">Active Caregivers</div>
          <div class="card-body"><h5 class="card-title" id="caregiver-count">...</h5></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card text-dark bg-light mb-3">
          <div class="card-header">Appointments Today</div>
          <div class="card-body"><h5 class="card-title" id="appointment-count">...</h5></div>
        </div>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/security-v2.js?v=final-fix"></script>
  <script src="assets/js/dashboard.js?v=final-fix"></script>
  <script>$(function(){ $('#nav-dashboard').addClass('active'); });</script>
</body>
</html>
