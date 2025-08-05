<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';
//$_SESSION['role'] = 'admin'; // Ensure only admin can access this page
require_once __DIR__ . '/../app/auth/functions.php';
require_once __DIR__ . '/../app/helpers/log_action.php';

logAction("Accessed Admin Dashboard Page");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard | ERMS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../public/css/dashboard.css">
</head>
<body>

<div class="container-fluid">
  <div class="row min-vh-100">
    <nav class="col-md-3 col-lg-2 sidebar">
      <a href="#" class="active">🏠 Dashboard</a>
      <a href="manage_users.php">👥 Manage Users</a>
      <a href="manage_risk_sources.php">🧾 Risk Sources</a>
      <a href="manage_risk_categories.php">📂 Risk Categories</a>
      <a href="risk_input_form.php">➕ Register New Risk</a>
      <a href="strategic_risk_register.php">📋 Risk Register</a>
      <a href="assess_controls.php">🛡 Control Assessment</a>
      <a href="risk_matrix_tabs.php">📊 Risk Matrix</a>
      <a href="report_incident.php">🚨 Report Incident</a>
      <a href="compliance_checklist.php">✅ Compliance Checklist</a>
      <a href="view_compliance_checklist.php">📄 View Checklist</a>
      <a href="risk_treatment.php">🩺 Risk Treatment Plan</a>
      <a href="treatment_list.php">📈 Treatment Records</a>
      <a href="monitor_treatments.php">⏰ Monitor Treatments</a>
      <a href="map_regulation.php">📚 Map Regulations</a>
      <a href="regulatory_gaps.php">🚫 Regulatory Gaps</a>
      <a href="import_excel.php">📤 Import Reports</a>
      <a href="report_export.php">📤 Export Reports</a>
      <a href="view_audit_logs.php">📋 Audit Logs</a>
      <a href="logout.php">🚪 Logout</a>
    </nav>

    <main class="col-md-9 ms-sm-auto col-lg-10 main-content">
      <h2 class="mb-4">👋 Welcome <?=$_SESSION['username'];?></h2>

      <div class="row g-3">
        <div class="col-md-4">
          <div class="card-summary">
            <h5>📦 Risks</h5>
            <p><?=getTotalRisks();?> Registered</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card-summary">
            <h5>👥 Users</h5>
            <p><?=getTotalUsers();?> Accounts</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card-summary">
            <h5>🛡 Controls</h5>
            <p><?=getTotalControls();?> Controls</p>
          </div>
        </div>
      </div>

      <div class="row g-3 mt-3">
        <div class="col-md-4">
          <div class="card-summary">
            <h5>✅ Compliance</h5>
            <p><?=getTotalComplianceChecklist();?> Met</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card-summary">
            <h5>🚨 Incidents</h5>
            <p><?=getTotalIncidents();?> Reported</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card-summary">
            <h5>📜 Regulations</h5>
            <p><?=getTotalRegulations();?> Regulations</p>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>