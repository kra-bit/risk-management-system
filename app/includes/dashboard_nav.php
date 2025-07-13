<?php
if (!isset($_SESSION)) session_start();
?>
 <?php if ($_SESSION['role'] === 'analyst'): ?>
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #2c3e50;">
  <div class="container-fluid px-4">
    <a class="navbar-brand fw-bold text-info" href="#">ERMS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'analyst_dashboard.php' ? 'active text-white' : '' ?>" href="../public/analyst_dashboard.php">🏠 Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'strategic_risk_register.php' ? 'active text-white' : '' ?>" href="../public/strategic_risk_register.php">📋 Risk Register</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'manage_risk_sources.php' ? 'active text-white' : '' ?>" href="../public/manage_risk_sources.php">🌐 Risk Sources</a>
        </li>
         <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'risk_matrix_tabs.php' ? 'active text-white' : '' ?>" href="../public/risk_matrix_tabs.php">📊 Risk Assessment</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'assess_controls.php' ? 'active text-white' : '' ?>" href="../public/assess_controls.php">🛡️ Control Assessment</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'report_export.php' ? 'active text-white' : '' ?>" href="../public/report_export.php">📤 Export Reports</a>
        </li
      </ul>

      <div class="d-flex align-items-center">
        <span class="text-light me-3">
          <i class="bi bi-person-circle"></i>
          <?= htmlspecialchars($_SESSION['username']) ?> (<?= htmlspecialchars($_SESSION['role']) ?>)
        </span>
        <a href="logout.php" class="btn btn-outline-light btn-sm">🚪 Logout</a>
      </div>
    </div>
  </div>
</nav>
 <?php endif; ?>
