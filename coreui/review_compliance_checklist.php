<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';

$checklistID = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT cc.*, srr.Description AS RiskDescription, reg.RegulationName, reg.Authority
        FROM ComplianceChecklist cc
        JOIN StrategicRiskRegister srr ON cc.RiskID = srr.RiskID
        JOIN Regulations reg ON cc.RegulationID = reg.RegulationID
        WHERE ChecklistID = ?";
$stmt = sqlsrv_query($conn, $sql, [$checklistID]);
$data = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

if (!$data) {
    die("Invalid Checklist ID");
}
?>

<!DOCTYPE html>
<html>
<head>
  <base href="./">
  <?php include('head.php'); ?>
  <!--meta charset="UTF-8">
  <title>Review Compliance Checklist</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"-->
</head>
<body>
    <!-- include navbar -->
   <!--?php require_once __DIR__ . '/../app/includes/navbar.php';?><br-->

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
                                <strong>📝 Review Compliance Checklist</strong>
                                <!--span class="small ms-1">Basic example</span-->
                            </div>
                            <div class="card-body">
                                <div class="example">
   
                                    <div class="container mt-4">
                                        <!--h4 class="text-primary">📝 Review Compliance Checklist</h4-->

                                        <form method="POST" action="../public/update_checklist_status.php">
                                           <input type="hidden" name="ChecklistID" value="<?= $data['ChecklistID'] ?>">

                                            <div class="mb-3">
                                              <label class="form-label">Risk</label>
                                              <input type="text" class="form-control" value="<?= htmlspecialchars($data['RiskDescription']) ?>" readonly>
                                            </div>

                                            <div class="mb-3">
                                               <label class="form-label">Regulation</label>
                                               <input type="text" class="form-control" value="<?= htmlspecialchars($data['RegulationName']) ?> (<?= $data['Authority'] ?>)" readonly>
                                            </div>

                                            <div class="mb-3">
                                               <label class="form-label">Submitted Remarks</label>
                                               <textarea class="form-control" rows="2" readonly><?= htmlspecialchars($data['Remarks']) ?></textarea>
                                            </div>

                                            <div class="mb-3">
                                               <label for="Status" class="form-label">Update Status</label>
                                                <select name="Status" id="Status" class="form-select" required>
                                                  <option value="">-- Select --</option>
                                                  <option value="Compliant" <?= $data['Status'] === 'Compliant' ? 'selected' : '' ?>>Compliant</option>
                                                  <option value="Non-Compliant" <?= $data['Status'] === 'Non-Compliant' ? 'selected' : '' ?>>Non-Compliant</option>
                                                  <option value="Pending" <?= $data['Status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                                                </select>
                                            </div>

                                            <div class="mb-3"> 
                                               <label for="Remarks" class="form-label">Reviewer Remarks</label>
                                               <textarea name="Remarks" id="Remarks" class="form-control" rows="3"><?= htmlspecialchars($data['Remarks'] ?? '') ?></textarea>
                                            </div>

                                            <button type="submit" class="btn btn-primary">✅ Update Checklist</button>
                                            <a href="view_compliance_checklist.php" class="btn btn-secondary">🔙 Back</a>
                                        </form>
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
</body>
</html>
