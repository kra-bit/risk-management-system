<?php
require_once  __DIR__ .'/../connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';

$checklistID = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$checklistID) {
    header("Location: view_compliance_checklist.php");
    exit;
}

$sql = "SELECT * FROM ComplianceChecklist WHERE ChecklistID = ?";
$stmt = sqlsrv_query($conn, $sql, [$checklistID]);
$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

if (!$row) {
    echo "Checklist entry not found.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Edit Compliance Checklist</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h4 class="text-primary">✏️ Edit Checklist #<?= $checklistID ?></h4>

  <form action="update_compliance_checklist.php" method="POST">
    <input type="hidden" name="ChecklistID" value="<?= $checklistID ?>">

    <div class="mb-3">
      <label class="form-label">Status</label>
      <select name="Status" class="form-select" required>
        <option value="Compliant" <?= $row['Status'] === 'Compliant' ? 'selected' : '' ?>>Compliant</option>
        <option value="Non-Compliant" <?= $row['Status'] === 'Non-Compliant' ? 'selected' : '' ?>>Non-Compliant</option>
        <option value="Pending Review" <?= $row['Status'] === 'Pending Review' ? 'selected' : '' ?>>Pending Review</option>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Remarks</label>
      <textarea name="Remarks" class="form-control" rows="4"><?= htmlspecialchars($row['Remarks']) ?></textarea>
    </div>

    <button type="submit" class="btn btn-success">💾 Update Checklist</button>
    <a href="view_compliance_checklist.php" class="btn btn-secondary">🔙 Cancel</a>
  </form>
</div>
</body>
</html>
