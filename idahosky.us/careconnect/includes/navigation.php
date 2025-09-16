<?php
// PATH: /public_html/idahosky.us/careconnect/includes/navigation.php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$userName = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Guest';
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <!-- Brand / Logo -->
    <a class="navbar-brand d-flex align-items-center" href="/index.php">
      <img src="/assets/img/logo/logo.png" alt="CareConnect Logo" height="32" class="me-2">
      <span>CareConnect</span>
    </a>

    <!-- Mobile toggle -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Nav links -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" id="nav-dashboard" href="/index.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" id="nav-clients" href="/clients.php"><i class="bi bi-people"></i> Clients</a></li>
        <li class="nav-item"><a class="nav-link" id="nav-caregivers" href="/caregivers.php"><i class="bi bi-person-badge"></i> Caregivers</a></li>
        <li class="nav-item"><a class="nav-link" id="nav-appointments" href="/appointments.php"><i class="bi bi-calendar-event"></i> Appointments</a></li>
        <li class="nav-item"><a class="nav-link" id="nav-medications" href="/medications.php"><i class="bi bi-capsule"></i> Medications</a></li>
        <li class="nav-item"><a class="nav-link" id="nav-invoices" href="/invoices.php"><i class="bi bi-receipt"></i> Invoices</a></li>
        <li class="nav-item"><a class="nav-link" id="nav-reports" href="/reports.php"><i class="bi bi-graph-up"></i> Reports</a></li>
        <li class="nav-item"><a class="nav-link" id="nav-admin" href="/admin.php"><i class="bi bi-gear"></i> Admin</a></li>

        <!-- User dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-circle"></i> <?php echo $userName; ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
            <li><a class="dropdown-item" href="/profile.php">Profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="/logout.php">Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>
