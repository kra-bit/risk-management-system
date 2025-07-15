<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';
require_once __DIR__ . '/../app/helpers/log_action.php';

logAction("Accessed Risk Treatment Page");

// Fetch all risks for dropdown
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
  <title>Risk Treatment Plan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #fdf2e9, #fcefe3);
      font-size: 0.95rem;
    }
    .form-container {
      background: linear-gradient(to right, #fef5e7, #f9e79f);
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      padding: 30px;
      max-width: 750px;
      margin: 50px auto;
    }
    h3 {
      color: #b03a2e;
      text-align: center;
      margin-bottom: 25px;
      font-weight: 600;
    }
    label.form-label {
      font-weight: 500;
      color: #3b3b3b;
    }
    .btn-success {
      background-color: #28a745;
    }
    .btn-secondary {
      background-color: #6c757d;
    }
  </style>
</head>
<body>
<!-- Include Navbar -->
<?php require_once __DIR__ . '/../app/includes/navbar.php'; ?>

<div class="container form-container">
  <h3>🛠️ Risk Treatment Plan Entry</h3>

  <form action="save_treatment.php" method="POST">
    <!-- Risk Selection -->
    <div class="mb-3">
      <label for="RiskID" class="form-label">Select Risk</label>
      <select name="RiskID" id="RiskID" class="form-select" required>
        <option value="">-- Choose a risk --</option>
        <?php while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
          <option value="<?= $row['RiskID'] ?>"><?= htmlspecialchars($row['Description']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>

    <!-- Strategy -->
    <div class="mb-3">
      <label for="Strategy" class="form-label">Response Strategy</label>
      <select name="Strategy" id="Strategy" class="form-select" required>
        <option value="">-- Select strategy --</option>
        <option value="Avoid">Avoid</option>
        <option value="Mitigate">Mitigate</option>
        <option value="Transfer">Transfer</option>
        <option value="Accept">Accept</option>
      </select>
    </div>

    <!-- Action Plan -->
    <div class="mb-3">
      <label for="ActionPlan" class="form-label">Action Plan</label>
      <textarea name="ActionPlan" id="ActionPlan" class="form-control" rows="3" required></textarea>
    </div>

    <!-- Responsible Person -->
    <div class="mb-3">
      <label for="ResponsiblePerson" class="form-label">Responsible Person</label>
      <input type="text" name="ResponsiblePerson" id="ResponsiblePerson" class="form-control" required>
    </div>

    <!-- Deadline -->
    <div class="mb-3">
      <label for="Deadline" class="form-label">Deadline</label>
      <input type="date" name="Deadline" id="Deadline" class="form-control" required>
    </div>

    <!-- Progress -->
    <div class="mb-4">
      <label for="ProgressStatus" class="form-label">Progress</label>
      <select name="ProgressStatus" id="ProgressStatus" class="form-select" required>
        <option value="">-- Select progress --</option>
        <option value="Not Started">Not Started</option>
        <option value="In Progress">In Progress</option>
        <option value="Completed">Completed</option>
      </select>
    </div>

    <!-- Submit -->
    <div class="d-flex justify-content-between">
      <button type="submit" class="btn btn-success">💾 Save Treatment Plan</button>
      <a href="treatment_list.php" class="btn btn-secondary">📄 View Treatment List</a>
    </div>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
