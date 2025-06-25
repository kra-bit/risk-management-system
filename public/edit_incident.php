<?php
require 'connect.php';
require 'auth/check_login.php';

$incidentID = $_GET['id'] ?? '';
if (!$incidentID) {
    die("Invalid Incident ID.");
}

// Fetch incident details
$sql = "
  SELECT i.*, srr.Description AS RiskDescription
  FROM Incidents i
  JOIN StrategicRiskRegister srr ON i.RiskID = srr.RiskID
  WHERE i.IncidentID = ?
";
$stmt = sqlsrv_query($conn, $sql, [$incidentID]);
$data = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

if (!$data) {
    die("Incident not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Edit Incident</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h4 class="text-primary">📝 Review / Update Incident</h4>

  <form action="update_incident.php" method="POST">
    <input type="hidden" name="IncidentID" value="<?= $data['IncidentID'] ?>">

    <div class="mb-3">
      <label class="form-label">Risk ID</label>
      <input type="text" class="form-control" value="<?= $data['RiskID'] ?> - <?= htmlspecialchars($data['RiskDescription']) ?>" readonly>
    </div>

    <div class="mb-3">
      <label for="IncidentDate" class="form-label">Date</label>
      <input type="date" name="IncidentDate" class="form-control" value="<?= $data['IncidentDate']->format('Y-m-d') ?>" required>
    </div>

    <div class="mb-3">
      <label for="Description" class="form-label">Incident Description</label>
      <textarea name="Description" class="form-control" rows="3" required><?= htmlspecialchars($data['Description']) ?></textarea>
    </div>

    <div class="mb-3">
     <label for="RootCause" class="form-label">Root Cause (Optional)</label>
     <textarea name="RootCause" id="RootCause" class="form-control" rows="3"><?= htmlspecialchars($incident['RootCause'] ?? '') ?></textarea>
    </div>

    <div class="mb-3">
      <label for="Department" class="form-label">Department</label>
      <input type="text" name="Department" class="form-control" value="<?= htmlspecialchars($data['Department']) ?>" required>
    </div>

    <div class="mb-3">
      <label for="Severity" class="form-label">Severity</label>
      <select name="Severity" class="form-select" required>
        <?php foreach (['Low', 'Medium', 'High', 'Critical'] as $sev): ?>
          <option value="<?= $sev ?>" <?= $data['Severity'] === $sev ? 'selected' : '' ?>><?= $sev ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <button type="submit" class="btn btn-success">💾 Save Changes</button>
    <a href="incident_list.php" class="btn btn-secondary">🔙 Back</a>
  </form>
</div>
</body>
</html>
