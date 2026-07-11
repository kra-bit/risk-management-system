<?php
require_once __DIR__ . '/../app/auth/check_login.php';
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/helpers/log_action.php';

logAction("Accessed Report Export Page");
?> 

<!DOCTYPE html>
<html lang="en">
<head>
  <base href="./">
  <?php include('head.php'); ?>
  <!--base href="<!-?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']); ?>/"-->
  <!--meta charset="UTF-8">
  <title>Export Reports</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"-->
  <style>
    /*body { background-color: palegoldenrod; padding: 40px; }*/
    .card {
      max-width: 600px;
      margin: 0 auto;
      padding: 25px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>
<!-- Include Navbar -->
<!--?php if($_SESSION['role']=='admin') {
    require_once __DIR__ . '/../app/includes/navbar.php'; 
   } else if ($_SESSION['role']=='analyst') {
    require_once __DIR__ . '/../app/includes/dashboard_nav.php';
} else {
    // For viewers, include the viewer navigation bar
  require_once __DIR__ . '/../app/includes/viewer_navbar.php';
}
?-->
  <!--`sidebar.php` is included here -->
  <?php include('sidebar.php'); ?>

    <div class="wrapper d-flex flex-column min-vh-100">
      <?php include('header.php'); ?>
      <br>
        <div class="body flex-grow-1">
            <div class="container-lg px-4">
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header" style="text-align:center;">
                                <strong>📤 Export Reports</strong>
                                    <!--span class="small ms-1">Basic example</span-->
                            </div>
                            <div class="card-body">
                                <div class="example">

                                   <div class="card">
                                        <!--h4 class="mb-4 text-center text-primary">📤 Export Reports</h4-->

                                        <form method="POST" action="generate_report.php" target="_blank">
                                            <div class="mb-3">
                                                <label for="report_type" class="form-label">Choose Report</label>
                                                <select class="form-select" name="report_type" id="report_type" required>
                                                    <option value="">-- Select Report --</option>
                                                    <option value="risk_register">📋 Strategic Risk Register</option>
                                                    <option value="risk_matrix">📊 Risk Assessment Matrix</option>
                                                    <option value="control_assessment">🛡️ Control Assessment Summary</option>
                                                    <option value="treatment_plans">📝 Treatment Plans</option>
                                                    <option value="compliance_checklist">📋 Compliance Checklist</option>
                                                    <option value="regulatory_gaps">🚫 Regulatory Gaps</option>
                                                    <option value="incident_log">🚨 Incident Log</option>
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                              <label for="format" class="form-label">Export Format</label>
                                                <select class="form-select" name="format" id="format" required>
                                                  <option value="">-- Select Format --</option>
                                                  <option value="pdf">📄 PDF</option>
                                                  <option value="excel">📊 Excel (.xlsx)</option>
                                                </select>
                                            </div>

                                            <div class="d-grid">
                                                <button type="submit" class="btn btn-success">Export Report</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include('footer.php'); ?>
    </div>
</body>
</html>
