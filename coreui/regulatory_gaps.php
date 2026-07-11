<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';
require_once __DIR__ . '/../app/helpers/log_action.php';

logAction("Accessed Regulatory Gaps Page");

// Unmapped Regulations
$unmappedRegulationsSQL = "
  SELECT r.RegulationID, r.RegulationName, r.Authority, r.RequirementType
  FROM Regulations r
  LEFT JOIN RiskRegulationMapping m ON r.RegulationID = m.RegulationID
  WHERE m.RegulationID IS NULL
  ORDER BY r.RegulationName
";
$regStmt = sqlsrv_query($conn, $unmappedRegulationsSQL);

// Risks Without Regulations
$unmappedRisksSQL = "
  SELECT s.RiskID, s.Description, s.RiskOwner, s.Category
  FROM StrategicRiskRegister s
  LEFT JOIN RiskRegulationMapping m ON s.RiskID = m.RiskID
  WHERE m.RiskID IS NULL
  ORDER BY s.RiskID
";
$riskStmt = sqlsrv_query($conn, $unmappedRisksSQL);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <base href="./">
  <?php include('head.php'); ?>
  <!--meta charset="UTF-8">
  <title>Regulatory Gaps Report</title>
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
                                <strong>🚫 Regulatory Gaps Report</strong>
                                <!--span class="small ms-1">Basic example</span-->
                            </div>
                            <div class="card-body">
                                <div class="example">

                                    <div class="container mt-4">
                                        <!--h4 class="text-primary mb-4">🚫 Regulatory Gaps Report</h4-->

                                        <!--div class="d-flex justify-content-end mb-3 gap-2">
                                            <form action="generate_report.php" method="POST">
                                                <input type="hidden" name="report_type" value="regulatory_gaps">
                                                <button type="submit" name="format" value="excel" class="btn btn-outline-success btn-sm">📥 Export to Excel</button>
                                                <button type="submit" name="format" value="pdf" class="btn btn-outline-danger btn-sm">🧾 Export to PDF</button>
                                            </form>
                                        </div-->

                                        <!-- Section A: Regulations not mapped -->
                                        <h5 class="text-danger">📌 Regulations Without Mapped Risks</h5>
                                        <div class="table-responsive mb-4">
                                            <table class="table table-bordered table-striped">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th>Regulation ID</th>
                                                        <th>Regulation Name</th>
                                                        <th>Authority</th>
                                                        <th>Requirement Type</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php while ($r = sqlsrv_fetch_array($regStmt, SQLSRV_FETCH_ASSOC)): ?>
                                                       <tr>
                                                           <td><?= $r['RegulationID'] ?></td>
                                                           <td><?= htmlspecialchars($r['RegulationName']) ?></td>
                                                           <td><?= htmlspecialchars($r['Authority']) ?></td>
                                                           <td><?= htmlspecialchars($r['RequirementType']) ?></td>
                                                       </tr>
                                                    <?php endwhile; ?>
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Section B: Risks without regulations -->
                                        <h5 class="text-warning">⚠ Risks Not Covered by Any Regulation</h5>
                                        <div class="table-responsive">
                                        <table class="table table-bordered table-striped">
                                           <thead class="table-dark">
                                                <tr>
                                                    <th>Risk ID</th>
                                                    <th>Description</th>
                                                    <th>Category</th>
                                                    <th>Risk Owner</th>
                                                </tr>
                                           </thead>
                                        <tbody>
                                        <?php while ($r = sqlsrv_fetch_array($riskStmt, SQLSRV_FETCH_ASSOC)): ?>
                                            <tr>
                                                <td><?= $r['RiskID'] ?></td>
                                                <td><?= htmlspecialchars($r['Description'] ?? '') ?></td>
                                                <td><?= htmlspecialchars($r['Category'] ?? '') ?></td>
                                                <td><?= htmlspecialchars($r['RiskOwner'] ?? $_SESSION['username']) ?></td>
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
        <?php include('footer.php'); ?>
    </div>   
                        


</body>
</html>
