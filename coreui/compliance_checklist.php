<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';
require_once __DIR__ . '/../app/helpers/log_action.php';

logAction("Accessed Compliance Checklist Page");

// Fetch mapped risks and regulations
$sql = "
    SELECT 
        rrm.RiskID, srr.Description AS RiskDescription,
        reg.RegulationID, reg.RegulationName, reg.RequirementType
    FROM RiskRegulationMapping rrm
    JOIN StrategicRiskRegister srr ON rrm.RiskID = srr.RiskID
    JOIN Regulations reg ON rrm.RegulationID = reg.RegulationID
    ORDER BY rrm.RiskID
";

$stmt = sqlsrv_query($conn, $sql);
if ($stmt === false) die(print_r(sqlsrv_errors(), true));

$checklist = [];
while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $checklist[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <base href="./">
  <?php include('head.php'); ?>
  <!--meta charset="UTF-8">
  <title>Compliance Checklist</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"-->
  <style>
    .compliant { color: green; font-weight: bold; }
    .non-compliant { color: red; font-weight: bold; }
  </style>
</head>
<body>
  <!-- Include the navbar -->
  <!--?php require_once __DIR__ . '/../app/includes/navbar.php'; ?-->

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
                  <strong>✅ Compliance Checklist</strong>
                  <!--span class="small ms-1">Basic example</span-->
                </div>
                <div class="card-body">
                  <div class="example">

                   <div class="container mt-4">
                      <!--h4 class="text-primary">✅ Compliance Checklist</h4-->

                      <?php if (count($checklist) === 0): ?>
                       <div class="alert alert-warning">No mapped risks or regulations found.</div>
                        <?php else: ?>
                          <form action="../public/save_compliance_checklist.php" method="POST">
                            <table class="table table-bordered table-striped align-middle">
                              <thead class="table-dark">
                                <tr>
                                  <th>Risk ID</th>
                                  <th>Risk Description</th>
                                  <th>Regulation</th>
                                  <th>Requirement Type</th>
                                  <th>Status</th>
                                  <th>Remarks</th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php foreach ($checklist as $index => $row): ?>
                                  <tr>
                                    <td><?= htmlspecialchars($row['RiskID']) ?></td>
                                    <td><?= htmlspecialchars($row['RiskDescription']) ?></td>
                                    <td><?= htmlspecialchars($row['RegulationName']) ?></td>
                                    <td><?= htmlspecialchars($row['RequirementType']) ?></td>
                                    <td>
                                      <select name="status[<?= $index ?>]" class="form-select" required>
                                        <option value="">-- Select --</option>
                                        <option value="Compliant">Compliant</option>
                                        <option value="Non-Compliant">Non-Compliant</option>
                                      </select>
                                      <input type="hidden" name="RiskID[<?= $index ?>]" value="<?= $row['RiskID'] ?>">
                                      <input type="hidden" name="RegulationID[<?= $index ?>]" value="<?= $row['RegulationID'] ?>">
                                    </td>
                                    <td>
                                      <input type="text" name="remarks[<?= $index ?>]" class="form-control">
                                    </td>
                                  </tr>
                                <?php endforeach; ?>
                              </tbody>
                            </table>
                            <button type="submit" class="btn btn-success">💾 Save Checklist</button>
                            <a href="view_compliance_checklist.php" class="btn btn-secondary">📋 View Compliance Submission</a>
                          </form>
                      <?php endif; ?>
                    </div>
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

 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
