<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';

// Handle filters
$severityFilter = $_GET['severity'] ?? '';
$departmentFilter = $_GET['department'] ?? '';

// Build SQL with optional filters
$sql = "
  SELECT i.IncidentID, i.RiskID, srr.Description AS RiskDescription,
         i.IncidentDate, i.Description, i.Department, i.ReportedBy, i.Severity
  FROM Incidents i
  JOIN StrategicRiskRegister srr ON i.RiskID = srr.RiskID
  WHERE 1=1
";
$params = [];

if (!empty($severityFilter)) {
  $sql .= " AND i.Severity = ?";
  $params[] = $severityFilter;
}
if (!empty($departmentFilter)) {
  $sql .= " AND i.Department = ?";
  $params[] = $departmentFilter;
}

$sql .= " ORDER BY i.IncidentDate DESC";
$stmt = sqlsrv_query($conn, $sql, $params);

// Get departments for filter dropdown
$departmentsResult = sqlsrv_query($conn, "SELECT DISTINCT Department FROM Incidents WHERE Department IS NOT NULL ORDER BY Department");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <base href="./">
  <?php include('head.php'); ?>
  <!--meta charset="UTF-8">
  <title>Incident Reports</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"-->
  
  <style>
    /*body {
      background: palegoldenrod;
      min-height: 100vh;
      padding-top: 40px;
    }*/
    .filter-box {
      background-color: #cdfdffec;
      border-left: 5px solid darkblue;
      border-right: 5px solid darkblue;
      padding: 20px;
      border-radius: 8px;
      margin-bottom: 25px;
    }
    .badge-low {
      background-color: #28a745;
    }
    .badge-medium {
      background-color: #ffc107;
      color: #000;
    }
    .badge-high {
      background-color: #fd7e14;
    }
    .badge-critical {
      background-color: #dc3545;
    }
    .table thead {
      background-color: #f8f9fa;
    }
    .form-label {
      font-weight: bold;
    }
  </style>
</head>
<body>
  
  <!--`sidebar.php` is included here -->
  <?php include('sidebar.php'); ?>

  <div class="wrapper d-flex flex-column min-vh-100">
    <?php include('header.php'); ?>
     <br>
      <div class="body flex-grow-1">
        <div class="container-lg px-4">
          <!--div class="container"-->
            <!--div class="incident-form"-->
         <!--h4>🚨 Reported Incidents</h4-->
         
          <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                 <div class="card-header" style="text-align:center;">
                   <strong>Reported Incidents Table</strong>
                   <!--span class="small ms-1">Basic example</span-->
                 </div>
                 <div class="card-body">
                  <div class="example">
                    <!-- Filters -->
                    <form method="GET" class="row g-3 filter-box">
                     <div class="col-md-4">
                       <label for="severity" class="form-label">Severity</label>
                        <select name="severity" id="severity" class="form-select">
                           <option value="">-- All Severities --</option>
                            <?php foreach (['Low', 'Medium', 'High', 'Critical'] as $sev): ?>
                           <option value="<?= $sev ?>" <?= ($severityFilter === $sev) ? 'selected' : '' ?>><?= $sev ?></option>
                            <?php endforeach; ?>
                        </select>
                     </div>
                     <div class="col-md-4">
                        <label for="department" class="form-label">Department</label>
                        <select name="department" id="department" class="form-select">
                         <option value="">-- All Departments --</option>
                          <?php while ($d = sqlsrv_fetch_array($departmentsResult, SQLSRV_FETCH_ASSOC)): ?>
                          <option value="<?= $d['Department'] ?>" <?= ($d['Department'] === $departmentFilter) ? 'selected' : '' ?>>
                          <?= $d['Department'] ?>
                          </option>
                         <?php endwhile; ?>
                        </select>
                     </div>
                     <div class="col-md-4 d-flex align-items-end gap-2">
                       <button type="submit" class="btn btn-outline-danger">🔎 Apply Filters</button>
                       <a href="incident_list.php" class="btn btn-outline-secondary">🔁 Reset</a>
                     </div>
                    </form>


                    <div class="tab-content rounded-bottom">
                      <div class="tab-pane p-3 active preview" role="tabpanel" id="preview-1002">
                        <table class="table table-striped">
                          <thead class="table table-dark">               
                            <tr>
                             <th scope="col">ID</th>
                             <th scope="col">Risk</th>
                             <th scope="col">Description</th>
                             <th scope="col">Severity</th>
                             <th scope="col">Department</th>
                             <th scope="col">Report By</th>
                             <th scope="col">Date</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
                            <tr>
                             <td><?= $row['IncidentID'] ?></td>
                             <td><?= htmlspecialchars($row['RiskDescription']) ?></td>
                             <td><?= htmlspecialchars($row['Description']) ?></td>
                             <td>
                                <span class="badge 
                                 <?= match ($row['Severity']) {
                                 'Low' => 'badge-low',
                                 'Medium' => 'badge-medium',
                                 'High' => 'badge-high',
                                 'Critical' => 'badge-critical',
                                 default => 'bg-secondary'
                                 } ?>">
                                 <?= $row['Severity'] ?>
                                </span>
                              </td>
                              <td><?= htmlspecialchars($row['Department']) ?></td>
                              <td><?= htmlspecialchars($row['ReportedBy']) ?></td>
                              <td><?= $row['IncidentDate'] instanceof DateTime ? $row['IncidentDate']->format('Y-m-d') : '' ?></td>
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

<!--div class="container">
  <h4 class="text-danger mb-4 text-center">🚨 Reported Incidents</h4>

  <!--Incident Table -->
  <!--div class="table-responsive">
    <table class="table table-bordered table-hover table-striped align-middle">

    </table>
  </div>
</div-->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
