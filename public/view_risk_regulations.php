<?php
require_once __DIR__ . '/../app/includes/connect.php';

$riskID = isset($_GET['RiskID']) ? trim($_GET['RiskID']) : '';

if (!$riskID) {
    echo '<div class="alert alert-warning">⚠️ No Risk ID provided.</div>';
    exit;
}

$sql = "
    SELECT rrm.RiskID, srr.Description AS RiskDescription,
           reg.RegulationName, reg.Authority, reg.RequirementType, reg.Description AS RegulationDesc
    FROM RiskRegulationMapping rrm
    JOIN StrategicRiskRegister srr ON rrm.RiskID = srr.RiskID
    JOIN Regulations reg ON rrm.RegulationID = reg.RegulationID
    WHERE rrm.RiskID = ?
    ORDER BY reg.RegulationName";

$stmt = sqlsrv_query($conn, $sql, [$riskID]);
if (!$stmt) {
    echo '<div class="alert alert-danger">❌ Query error.</div>';
    exit;
}

if (!sqlsrv_has_rows($stmt)) {
    echo '<div class="alert alert-info">ℹ️ No regulations mapped for this risk.</div>';
    exit;
}
?>

<table class="table table-bordered table-sm mt-3">
  <thead class="table table-dark">
    <tr>
      <th>Regulation Name</th>
      <th>Authority</th>
      <th>Requirement Type</th>
      <th>Description</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
    <tr>
      <td><?= htmlspecialchars($row['RegulationName']) ?></td>
      <td><?= htmlspecialchars($row['Authority']) ?></td>
      <td><?= htmlspecialchars($row['RequirementType']) ?></td>
      <td><?= htmlspecialchars($row['RegulationDesc']) ?></td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>
