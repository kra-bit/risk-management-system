<?php
//$_SESSION['role'] ='admin'; // For testing purposes only. Remove in production.
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';
require_once __DIR__ .'/../app/helpers/log_action.php';

logAction("Accessed Monitor Treatment Page");

$filter = $_GET['status'] ?? '';
$today = date('Y-m-d');
$nextWeek = date('Y-m-d', strtotime('+7 days'));

$sql = "SELECT tp.*, sr.Description AS RiskDescription 
        FROM RiskTreatmentPlans tp 
        JOIN StrategicRiskRegister sr ON tp.RiskID = sr.RiskID 
        ORDER BY tp.Deadline ASC";

$stmt = sqlsrv_query($conn, $sql);
if (!$stmt) die(print_r(sqlsrv_errors(), true));

$treatments = [];
while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $treatments[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>📢 Monitor Treatment Progress</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: palegoldenrod;
      font-family: 'Segoe UI', sans-serif;
    }
    h4 {
      text-align: center;
      margin-top: 20px;
      color: #a04000;
      font-weight: bold;
    }
    .filter-section {
      background-color: #fffef9;
      border-radius: 8px;
      padding: 15px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      margin-bottom: 25px;
    }
    .table {
      background-color: #ffffff;
      border-radius: 8px;
    }
    .table thead th {
      background-color: #f9c784;
      color: #333;
    }
    .table tbody tr:hover {
      background-color: #fff9e6;
    }
    .due-soon {
      background-color: #fff3cd !important;
    }
    .overdue {
      background-color: #f8d7da !important;
    }
    .badge-status {
      padding: 5px 10px;
      font-size: 0.75rem;
    }
  </style>
</head>
<body>
  <!-- Navigation Bar -->
<?php require_once __DIR__ . '/../app/includes/navbar.php'; ?>

<div class="container mt-4">
  <h4>📢 Risk Treatment Monitoring Dashboard</h4>

  <!-- Filter -->
  <form method="GET" class="row g-3 filter-section">
    <div class="col-md-6">
      <label class="form-label">Filter by Progress Status</label>
      <select name="status" class="form-select">
        <option value="">-- All Statuses --</option>
        <?php foreach (['Not Started', 'In Progress', 'Completed'] as $status): ?>
          <option value="<?= $status ?>" <?= $filter === $status ? 'selected' : '' ?>><?= $status ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-6 d-flex align-items-end">
      <button type="submit" class="btn btn-primary">🔎 Apply Filter</button>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-bordered table-hover table-sm align-middle">
      <thead>
        <tr>
          <th>Risk</th>
          <th>Strategy</th>
          <th>Action Plan</th>
          <th>Responsible</th>
          <th>Deadline</th>
          <th>Status</th>
          <th>Alert</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($treatments as $row): ?>
          <?php
            $rowClass = '';
            $deadline = $row['Deadline'] instanceof DateTime ? $row['Deadline']->format('Y-m-d') : '';
            if ($deadline < $today && $row['ProgressStatus'] !== 'Completed') {
              $rowClass = 'overdue';
            } elseif ($deadline <= $nextWeek && $row['ProgressStatus'] !== 'Completed') {
              $rowClass = 'due-soon';
            }
            if ($filter && $row['ProgressStatus'] !== $filter) continue;
          ?>
          <tr class="<?= $rowClass ?>">
            <td><?= htmlspecialchars($row['RiskDescription']) ?></td>
            <td><?= htmlspecialchars($row['Strategy']) ?></td>
            <td><?= htmlspecialchars($row['ActionPlan']) ?></td>
            <td><?= htmlspecialchars($row['ResponsiblePerson']) ?></td>
            <td><?= $deadline ?></td>
            <td>
              <span class="badge bg-<?= 
                $row['ProgressStatus'] === 'Completed' ? 'success' : 
                ($row['ProgressStatus'] === 'In Progress' ? 'warning' : 'secondary') ?> badge-status">
                <?= $row['ProgressStatus'] ?>
              </span>
            </td>
            <td>
              <?php if ($rowClass === 'overdue'): ?>
                <span class="badge bg-danger text-white badge-status">⏰ Overdue</span>
              <?php elseif ($rowClass === 'due-soon'): ?>
                <span class="badge bg-warning text-dark badge-status">⚠️ Due Soon</span>
              <?php elseif ($row['ProgressStatus'] === 'Completed'): ?>
                <span class="badge bg-success text-white badge-status">✅ Completed</span>
              <?php else: ?>
                <span class="badge bg-light text-dark badge-status">🟡 On Track</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
