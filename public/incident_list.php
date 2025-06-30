<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';

// Handle filters
$severityFilter = $_GET['severity'] ?? '';
$departmentFilter = $_GET['department'] ?? '';

// Build SQL with optional filters
$sql = "
  SELECT i.IncidentID, i.RiskID, srr.Description AS RiskDescription,
         i.IncidentDate, i.Description, i.Department, i.ReportedBy, i.Severity
  FROM Incidents i
  JOIN StrategicRiskRegister srr ON i.RiskID = srr.RiskID
  WHERE 1=1
";
$params = [];

if (!empty($severityFilter)) {
  $sql .= " AND i.Severity = ?";
  $params[] = $severityFilter;
}
if (!empty($departmentFilter)) {
  $sql .= " AND i.Department = ?";
  $params[] = $departmentFilter;
}

$sql .= " ORDER BY i.IncidentDate DESC";
$stmt = sqlsrv_query($conn, $sql, $params);

// Get departments for filter dropdown
$departmentsResult = sqlsrv_query($conn, "SELECT DISTINCT Department FROM Incidents WHERE Department IS NOT NULL ORDER BY Department");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Incident Reports</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: palegoldenrod;
      min-height: 100vh;
      padding-top: 40px;
    }
    .filter-box {
      background-color: #fff3cd;
      border-left: 5px solid #ffc107;
      padding: 20px;
      border-radius: 8px;
      margin-bottom: 25px;
    }
    .badge-low {
      background-color: #28a745;
    }
    .badge-medium {
      background-color: #ffc107;
      color: #000;
    }
    .badge-high {
      background-color: #fd7e14;
    }
    .badge-critical {
      background-color: #dc3545;
    }
    .table thead {
      background-color: #f8f9fa;
    }
  </style>
</head>
<body>
  <!-- include navbar -->
   <?php require_once __DIR__ . '/../app/includes/navbar.php';?><br>
<div class="container">
  <h4 class="text-danger mb-4 text-center">🚨 Reported Incidents</h4>

  <!-- Filters -->
  <form method="GET" class="row g-3 filter-box">
    <div class="col-md-4">
      <label for="severity" class="form-label">Severity</label>
      <select name="severity" id="severity" class="form-select">
        <option value="">-- All Severities --</option>
        <?php foreach (['Low', 'Medium', 'High', 'Critical'] as $sev): ?>
          <option value="<?= $sev ?>" <?= ($severityFilter === $sev) ? 'selected' : '' ?>><?= $sev ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-md-4">
      <label for="department" class="form-label">Department</label>
      <select name="department" id="department" class="form-select">
        <option value="">-- All Departments --</option>
        <?php while ($d = sqlsrv_fetch_array($departmentsResult, SQLSRV_FETCH_ASSOC)): ?>
          <option value="<?= $d['Department'] ?>" <?= ($d['Department'] === $departmentFilter) ? 'selected' : '' ?>>
            <?= $d['Department'] ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="col-md-4 d-flex align-items-end gap-2">
      <button type="submit" class="btn btn-outline-danger">🔎 Apply Filters</button>
      <a href="incident_list.php" class="btn btn-outline-secondary">🔁 Reset</a>
    </div>
  </form>

  <!-- Incident Table -->
  <div class="table-responsive">
    <table class="table table-bordered table-hover table-striped align-middle">
      <thead>
        <tr>
          <th>Incident ID</th>
          <th>Risk</th>
          <th>Description</th>
          <th>Severity</th>
          <th>Department</th>
          <th>Reported By</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
        <tr>
          <td><?= $row['IncidentID'] ?></td>
          <td><?= htmlspecialchars($row['RiskDescription']) ?></td>
          <td><?= htmlspecialchars($row['Description']) ?></td>
          <td>
            <span class="badge 
              <?= match ($row['Severity']) {
                'Low' => 'badge-low',
                'Medium' => 'badge-medium',
                'High' => 'badge-high',
                'Critical' => 'badge-critical',
                default => 'bg-secondary'
              } ?>">
              <?= $row['Severity'] ?>
            </span>
          </td>
          <td><?= htmlspecialchars($row['Department']) ?></td>
          <td><?= htmlspecialchars($row['ReportedBy']) ?></td>
          <td><?= $row['IncidentDate'] instanceof DateTime ? $row['IncidentDate']->format('Y-m-d') : '' ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
