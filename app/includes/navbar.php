<!-- navbar.php -->
  <?php if ($_SESSION['role'] === 'admin'): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand" href="analyst_dashboard.php">📊 ERMS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#ermsNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="ermsNavbar">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        
        <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">🏠 Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="strategic_risk_register.php">📋 Risk Register</a></li>
        <li class="nav-item"><a class="nav-link" href="risk_matrix_tabs.php">📈 Risk Assessment</a></li>
        <li class="nav-item"><a class="nav-link" href="risk_treatment.php">🛠 Treatment</a></li>
        <li class="nav-item"><a class="nav-link" href="report_incident.php">🚨 Report Incident</a></li>
        <li class="nav-item"><a class="nav-link" href="assess_controls.php">🛡️ Controls</a></li>
        <li class="nav-item"><a class="nav-link" href="compliance_checklist.php">✅ Compliance</a></li>
        <li class="nav-item"><a class="nav-link" href="map_regulation.php">📚 Regulations</a></li>
        <li class="nav-item"><a class="nav-link" href="report_export.php">📄 Reports</a></li>
        
      </ul>
      <span class="navbar-text me-3">
        👤 <?= htmlspecialchars($_SESSION['username'] ?? 'User') ?>
      </span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>
<?php endif; ?>
