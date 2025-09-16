<?php
// PATH: careconnect/includes/admin_header.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= isset($pageTitle) ? $pageTitle . ' - CareConnect' : 'Admin - CareConnect' ?></title>

  <!-- CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/careconnect/assets/css/style.css" rel="stylesheet">
  <link href="/careconnect/assets/css/admin.css" rel="stylesheet">
  <!-- Bootstrap Icons (so the <i class="bi ..."> icons show up) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- jQuery -->
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
</head>
<body>
  <!-- Top navbar gets injected here -->
  <header id="navbar-placeholder"></header>

  <div class="container-admin">
    <!-- Sidebar gets injected here -->
    <div id="sidebar-placeholder"></div>

    <!-- Main content starts -->
    <main class="admin-main">
