<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ .'/../app/auth/check_login.php';
require_once __DIR__ .'/../app/helpers/log_action.php';

logAction("Accessed Report Incident Page");

$sql = "SELECT RiskID, Description FROM StrategicRiskRegister ORDER BY RiskID DESC";
$stmt = sqlsrv_query($conn, $sql);
if (!$stmt) {
    die(print_r(sqlsrv_errors(), true));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Report Incident</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: palegoldenrod;
      min-height: 100vh;
      padding-top: 50px;
    }

    .incident-form {
      background: #fff7e6;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
      max-width: 780px;
      margin: 0 auto;
    }

    h4 {
      color: #dc3545;
      font-weight: 600;
      text-align: center;
      margin-bottom: 25px;
    }

    .form-label {
      font-weight: 500;
    }

    .btn-submit {
      background-color: #dc3545;
      color: white;
    }

    .btn-submit:hover {
      background-color: #bb2d3b;
    }

    .btn-outline-secondary {
      border-color: #999;
      color: #555;
    }

    .btn-outline-secondary:hover {
      background-color: #eee;
      color: #000;
    }
  </style>
</head>
<body>
  <!--`navbar.php` is included here -->
<?php require_once __DIR__ . '/../app/includes/navbar.php'; ?>
<br>
<div class="container">
  <div class="incident-form">
    <h4>🚨 Incident Reporting Form</h4>

    <form method="POST" action="save_incident.php">
      <div class="mb-3">
        <label for="RiskID" class="form-label">Related Risk</label>
        <select class="form-select" name="RiskID" id="RiskID" required>
          <option value="">-- Select Risk --</option>
          <?php while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
            <option value="<?= $row['RiskID'] ?>"><?= htmlspecialchars($row['Description']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="mb-3">
        <label for="IncidentDate" class="form-label">Date of Incident</label>
        <input type="date" class="form-control" name="IncidentDate" id="IncidentDate" required>
      </div>

      <div class="mb-3">
        <label for="Description" class="form-label">Incident Description</label>
        <textarea class="form-control" name="Description" id="Description" rows="3" required></textarea>
      </div>

      <div class="mb-3">
        <label for="Department" class="form-label">Affected Department</label>
        <input type="text" class="form-control" name="Department" id="Department" required>
      </div>

      <div class="mb-3">
        <label for="ReportedBy" class="form-label">Reported By</label>
        <input type="text" class="form-control" name="ReportedBy" id="ReportedBy" required>
      </div>

      <div class="mb-3">
        <label for="Severity" class="form-label">Severity Level</label>
        <select class="form-select" name="Severity" id="Severity" required>
          <option value="">-- Select Severity --</option>
          <option value="Low">Low</option>
          <option value="Medium">Medium</option>
          <option value="High">High</option>
          <option value="Critical">Critical</option>
        </select>
      </div>

      <div class="d-flex justify-content-center gap-3 mt-4">
        <button type="submit" class="btn btn-submit px-4">📩 Submit Incident</button>
        <a href="incident_list.php" class="btn btn-outline-secondary px-3">📄 View Incidents</a>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
