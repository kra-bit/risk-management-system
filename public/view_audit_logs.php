<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';

// Handle filter input
$startDate = $_GET['start'] ?? '';
$endDate = $_GET['end'] ?? '';
$userFilter = $_GET['user'] ?? '';

// Build WHERE clause
$filters = [];
$params = [];

if ($startDate && $endDate) {
    $filters[] = "timestamp BETWEEN ? AND ?";
    $params[] = $startDate . " 00:00:00";
    $params[] = $endDate . " 23:59:59";
}

if ($userFilter) {
    $filters[] = "username = ?";
    $params[] = $userFilter;
}

$whereSQL = $filters ? "WHERE " . implode(" AND ", $filters) : "";

// Pagination setup
$limit = 20;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Count total
$countSQL = "SELECT COUNT(*) AS total FROM audit_logs_sql $whereSQL";
$countStmt = sqlsrv_query($conn, $countSQL, $params);
$totalRows = sqlsrv_fetch_array($countStmt)['total'];
$totalPages = ceil($totalRows / $limit);

// Fetch logs with pagination
$sql = "SELECT * FROM audit_logs_sql $whereSQL ORDER BY timestamp DESC OFFSET ? ROWS FETCH NEXT ? ROWS ONLY";
$params[] = $offset;
$params[] = $limit;
$stmt = sqlsrv_query($conn, $sql, $params);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Audit Logs</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <!-- include navbar -->
   <?php require_once __DIR__ . '/../app/includes/navbar.php';?>
   
<div class="container mt-5">
  <h3 class="mb-4">📋 Audit Logs</h3>

  <form class="row g-3 mb-4" method="get">
    <div class="col-md-3">
      <label for="start" class="form-label">Start Date</label>
      <input type="date" class="form-control" name="start" value="<?= htmlspecialchars($startDate) ?>">
    </div>
    <div class="col-md-3">
      <label for="end" class="form-label">End Date</label>
      <input type="date" class="form-control" name="end" value="<?= htmlspecialchars($endDate) ?>">
    </div>
    <div class="col-md-3">
      <label for="user" class="form-label">Username</label>
      <input type="text" class="form-control" name="user" value="<?= htmlspecialchars($userFilter) ?>">
    </div>
    <div class="col-md-3 d-flex align-items-end">
      <button class="btn btn-primary me-2">Filter</button>
      <a href="export_audit_logs_excel.php" class="btn btn-outline-success">📥 Excel</a>
      <a href="export_audit_logs_pdf.php" class="btn btn-outline-danger" target="_blank">🧾 PDF</a>
    </div>
  </form>

  <table class="table table-striped table-bordered">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>User</th>
        <th>Action</th>
        <th>Page</th>
        <th>IP</th>
        <th>Time</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($log = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
      <tr>
        <td><?= $log['id'] ?></td>
        <td><?= htmlspecialchars($log['username']) ?></td>
        <td><?= htmlspecialchars($log['action']) ?></td>
        <td><?= htmlspecialchars($log['page']) ?></td>
        <td><?= htmlspecialchars($log['ip_address']) ?></td>
        <td><?= $log['timestamp']->format('Y-m-d H:i:s') ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <nav>
    <ul class="pagination justify-content-center">
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
          <a class="page-link" href="?start=<?= $startDate ?>&end=<?= $endDate ?>&user=<?= $userFilter ?>&page=<?= $i ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
</div>
</body>
</html>