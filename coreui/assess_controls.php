<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';
require_once __DIR__ . '/../app/helpers/log_action.php';
logAction("Accessed Controls Page");

$sql = "SELECT RiskID, Description, Controls, ControlRating FROM StrategicRiskRegister ORDER BY RiskID DESC";
$stmt = sqlsrv_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <base href="./">
  <?php include('head.php'); ?>
  <!--meta charset="UTF-8"-->
  <!--title>🛡️ Control Assessment</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../public/css/assess_controls.css"-->
</head>
<body>
  <!-- Include the navbar -->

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
                       <strong>Controls Assessment Table</strong>
                        <!--span class="small ms-1">Basic example</span-->
                     </div>
                     <div class="card-body">
                        <div class="example">
                          <div class="container mt-5 mb-5">
                            <!--h3>🛡️ Control Assessment</h3-->
                            <form action="../public/save_control_assessment.php" method="POST">
                              <div class="table-responsive">
                                <table class="table table-bordered table-striped table-sm align-middle">
                                 <thead class="table table-dark">
                                  <tr>
                                    <th>Risk ID</th>
                                    <th>Description</th>
                                    <th>Controls</th>
                                    <th>Current Rating</th>
                                    <th>Assessment Rating</th>
                                    <th>Effectiveness %</th>
                                    <th>Comments</th>
                                    <th>Reviewer</th>
                                    <th>Date</th>
                                  </tr>
                                 </thead>
                                 <tbody>
                                   <?php while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
                                   <tr>
                                     <td><?= htmlspecialchars($row['RiskID']) ?></td>
                                     <td><?= htmlspecialchars($row['Description']) ?></td>
                                     <td><?= htmlspecialchars($row['Controls'] ?? '') ?></td>
                                     <td><?= htmlspecialchars($row['ControlRating'] ?? '') ?></td>
                                     <td>
                                       <select name="rating[<?= $row['RiskID'] ?>]" class="form-select form-select-sm effectiveness-select" data-risk="<?= $row['RiskID'] ?>">
                                         <option value="">-- Select --</option>
                                         <option value="None">None</option>
                                         <option value="Needs Improvement">Needs Improvement</option>
                                         <option value="Adequate">Adequate</option>
                                         <option value="Strong">Strong</option>
                                         <option value="Effective">Effective</option>
                                       </select>
                                     </td>
                                     <td>
                                       <input type="text" name="effectiveness[<?= $row['RiskID'] ?>]" id="effectiveness_<?= $row['RiskID'] ?>" class="form-control form-control-sm" readonly placeholder="Effectiveness %">
                                     </td>
                                     <td>
                                       <input type="text" name="comment[<?= $row['RiskID'] ?>]" class="form-control form-control-sm">
                                     </td>
                                     <td>
                                       <input type="text" name="reviewer[<?= $row['RiskID'] ?>]" class="form-control form-control-sm" value="<?= htmlspecialchars($_SESSION['username']) ?>">
                                     </td>
                                     <td>
                                       <input type="date" name="date[<?= $row['RiskID'] ?>]" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>">
                                     </td>
                                    </tr>
                                    <?php endwhile; ?>
                                 </tbody>
                                </table>
                              </div>
                              <button type="submit" class="btn btn-success">💾 Save Assessments</button>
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



<script src="../public/js/assess_controls.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
