<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';
require_once __DIR__ . '/../app/helpers/log_action.php';

logAction("Accessed View Compliance Checklist Page");

$sql = "SELECT cc.ChecklistID, cc.RiskID, srr.Description AS RiskDescription,
        reg.RegulationName, reg.Authority, cc.Status, cc.Remarks, cc.SubmittedBy, cc.SubmittedAt
        FROM ComplianceChecklist cc
        JOIN StrategicRiskRegister srr ON cc.RiskID = srr.RiskID
        JOIN Regulations reg ON cc.RegulationID = reg.RegulationID
        ORDER BY cc.SubmittedAt DESC";

$stmt = sqlsrv_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
  <base href="./">
  <?php include('head.php'); ?> 
  <!--meta charset="UTF-8">
  <title>Compliance Checklist Entries</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"-->
</head>
<body>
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
                                <strong>📋 Compliance Checklist Submissions</strong>
                                <!--span class="small ms-1">Basic example</span-->
                            </div>
                            <div class="card-body">
                                <div class="example">
                                   <div class="container mt-4">
                                       <!--h4 class="text-primary">📋 Compliance Checklist Submissions</h4-->

                                       <div class="table-responsive mt-3">
                                           <table class="table table-bordered table-striped">
                                               <thead class="table-dark">
                                                   <tr>
                                                       <th>Checklist ID</th>
                                                       <th>Risk ID</th>
                                                       <th>Risk Description</th>
                                                       <th>Regulation</th>
                                                       <th>Authority</th>
                                                       <th>Status</th>
                                                       <th>Remarks</th>
                                                       <th>Submitted By</th>
                                                       <th>Date Submitted</th>
                                                       <th>Action</th> <!-- NEW -->
                                                   </tr>
                                               </thead>
                                               <tbody>
                                                  <?php while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
                                                  <tr>
                                                      <td><?= $row['ChecklistID'] ?></td>
                                                      <td><?= $row['RiskID'] ?></td>
                                                      <td><?= htmlspecialchars($row['RiskDescription']) ?></td>
                                                      <td><?= htmlspecialchars($row['RegulationName']) ?></td>
                                                      <td><?= htmlspecialchars($row['Authority']) ?></td>
                                                      <td>
                                                           <span class="badge bg-<?= $row['Status'] === 'Compliant' ? 'success' : ($row['Status'] === 'Non-Compliant' ? 'danger' : 'warning') ?>">
                                                              <?= $row['Status'] ?>
                                                           </span>
                                                      </td>
                                                      <td><?= htmlspecialchars($row['Remarks']) ?></td>
                                                      <td><?= htmlspecialchars($row['SubmittedBy']) ?></td>
                                                      <td><?= $row['SubmittedAt']->format('Y-m-d H:i') ?></td>
                                                      <td>
                                                         <a href="review_compliance_checklist.php?id=<?= $row['ChecklistID'] ?>" class="btn btn-sm btn-outline-primary">Review</a>
                                                      </td>
                                                  </tr>
                                                  <?php endwhile; ?>
                                               </tbody>

                                            </table>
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
</body>
</html>
