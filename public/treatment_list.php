<?php
require_once __DIR__ .'/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';
require_once __DIR__ .'/../app/helpers/log_action.php';

logAction("Accessed Treatment List Page");

// Fetch treatment plans with optional filters
$filters = "";
$params = [];

if (!empty($_GET['status'])) {
  $filters .= " AND ProgressStatus = ?";
  $params[] = $_GET['status'];
}
if (!empty($_GET['strategy'])) {
  $filters .= " AND Strategy = ?";
  $params[] = $_GET['strategy'];
}

$sql = "SELECT T.*, R.Description FROM RiskTreatmentPlans T 
        JOIN StrategicRiskRegister R ON T.RiskID = R.RiskID
        WHERE 1=1 $filters ORDER BY T.TreatmentID DESC";
$stmt = sqlsrv_query($conn, $sql, $params);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Risk Treatment Plans</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: palegoldenrod;
      font-size: 0.95rem;
    }
    .container {
      margin-top: 40px;
    }
    h4 {
      text-align: center;
      color: #a04000;
      margin-bottom: 25px;
      font-weight: bold;
    }
    label {
      font-weight: 500;
      color: #333;
    }
    .form-section {
      background: #fffdf5;
      border-radius: 8px;
      padding: 15px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      margin-bottom: 20px;
    }
    .btn-primary {
      background-color: #2874a6;
      border: none;
    }
    .btn-outline-success, .btn-outline-danger {
      margin-left: 10px;
    }
    .table {
      background-color: #ffffff;
      border-radius: 8px;
    }
    .table th {
      background-color: #f8c471;
      color: #000;
    }
    .table tbody tr:hover {
      background-color: #fcf3cf;
    }
  </style>
</head>
<body>
  <!-- include navbar -->
   <?php require_once __DIR__ . '/../app/includes/navbar.php';?><br>
   
<div class="container">
  <h4>📋 Risk Treatment Plans</h4>

  <form class="row g-3 form-section" method="GET">
    <div class="col-md-4">
      <label>Status</label>
      <select name="status" class="form-select">
        <option value="">All</option>
        <?php foreach (['Not Started', 'In Progress', 'Completed'] as $status): ?>
        <option value="<?= $status ?>" <?= ($_GET['status'] ?? '') == $status ? 'selected' : '' ?>><?= $status ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-4">
      <label>Strategy</label>
      <select name="strategy" class="form-select">
        <option value="">All</option>
        <?php foreach (['Avoid', 'Mitigate', 'Transfer', 'Accept'] as $strat): ?>
        <option value="<?= $strat ?>" <?= ($_GET['strategy'] ?? '') == $strat ? 'selected' : '' ?>><?= $strat ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-4 d-flex align-items-end justify-content-between">
      <div>
        <button type="submit" class="btn btn-primary">🔍 Filter</button>
      </div>
      <div>
        <a href="export_treatment_residual_excel.php" class="btn btn-outline-success btn-sm">📥 Excel</a>
        <a href="export_treatment_residual_pdf.php" class="btn btn-outline-danger btn-sm" target="_blank">🧾 PDF</a>
      </div>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-bordered table-hover table-sm">
      <thead>
        <tr>
          <th>Risk</th>
          <th>Strategy</th>
          <th>Action Plan</th>
          <th>Responsible</th>
          <th>Deadline</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
      <?php while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
        <tr>
          <td><?= htmlspecialchars($row['Description']) ?></td>
          <td><?= $row['Strategy'] ?></td>
          <td><?= $row['ActionPlan'] ?></td>
          <td><?= $row['ResponsiblePerson'] ?></td>
          <td><?= $row['Deadline'] ? $row['Deadline']->format('Y-m-d') : '-' ?></td>
          <td>
            <span class="badge bg-<?= 
              $row['ProgressStatus'] === 'Completed' ? 'success' : 
              ($row['ProgressStatus'] === 'In Progress' ? 'warning' : 'secondary') ?>">
              <?= $row['ProgressStatus'] ?>
            </span>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
