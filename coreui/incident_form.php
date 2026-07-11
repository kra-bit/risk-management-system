<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ .'/../app/auth/check_login.php';
require_once __DIR__ .'/../app/helpers/log_action.php';

logAction("Accessed Report Incident Page");

$sql = "SELECT RiskID, Description FROM StrategicRiskRegister ORDER BY RiskID DESC";
$stmt = sqlsrv_query($conn, $sql);
if (!$stmt) {
    die(print_r(sqlsrv_errors(), true));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <base href="./">
  <?php include('head.php'); ?>
  <!--title>Report Incident</title-->
  <!--link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"-->
  
  <style>
    /*body {
      min-height: 100vh;
      padding-top: 50px;
    }*/
    .incident-form {
      background: #fff7e6;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
      max-width: 780px;
      margin: 0 auto;
    }
    h4 {
      color: black;
      font-weight: 600;
      text-align: center;
      margin-bottom: 25px;
    }
    .card-header {
      text-align: center;
    }
    .form-label {
      font-weight: 500;
    }
    .btn-submit {
      background-color: #35dc5f;
      color: white;
    }
    .btn-submit:hover {
      background-color: darkblue;
    }
    .btn-outline-secondary {
      border-color: #999;
      color: #555;
    }
    .btn-outline-secondary:hover {
      background-color: #eee;
      color: #000;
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
         <h4>Incident Form</h4>
          <div class="row">
            <div class="col-12">
              <div class="card mb-4">
                <div class="card-body">
                  <div class="example">

                   <form method="POST" action="../public/save_incident.php">
                    <div class="tab-content rounded-bottom"> 
                      <div class="tab-pane p-3 active preview" role="tabpanel" id="preview-1000">
                        <div class="mb-3">
                         <label for="RiskID" class="form-label">Related Risk</label>
                         <select class="form-select" name="RiskID" id="RiskID" required>
                           <option value="">-- Select Risk --</option>
                           <?php while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
                           <option value="<?= $row['RiskID'] ?>"><?= htmlspecialchars($row['Description']) ?></option>
                           <?php endwhile; ?>
                         </select>
                        </div>
                      </div>
                      <div class="tab-pane p-3 active preview" role="tabpanel" id="preview-1001">
                        <div class="mb-3">
                          <label class="form-label" for="IncidentDate">Date of Incident</label><!-- exampleFormControlInput1 -->
                          <input class="form-control" id="IncidentDate" name="IncidentDate" type="date" required>
                        </div>
                        <div class="mb-3">
                          <label class="form-label" for="Description">Incident Description</label>
                          <textarea class="form-control" id="Description" name="Description" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                         <label for="Department" class="form-label">Affected Department</label>
                         <input type="text" class="form-control" name="Department" id="Department" required>
                        </div>
                        <div class="mb-3">
                          <label for="ReportedBy" class="form-label">Reported By</label>
                          <input type="text" class="form-control" name="ReportedBy" id="ReportedBy">
                        </div>
                      </div>
                      <div class="tab-content rounded-bottom">
                        <div class="tab-pane p-3 active preview" role="tabpanel" id="preview-1002">
                          <label for="Severity" class="form-label">Severity Level</label>
                          <select class="form-select" name="Severity" id="Severity">
                            <option selected>Open this select menu</option>
                            <option value="Low">Low</option>
                            <option value="Medium">Medium</option>
                            <option value="High">High</option>
                            <option value="Critical">Critical</option>
                          </select>
                        </div>     
                      </div>
                      <div class="d-flex justify-content-center gap-3 mt-4">
                       <button type="submit" class="btn btn-success px-4">📩 Submit Incident</button>
                       <a href="incident_list.php" class="btn btn-outline-secondary px-3">📄 View Incidents</a>
                      </div>
                    </div>
                   </form>
                  </div>
                </div>
              </div>
            </div>  
          </div>
        </div>
      </div>
    <?php include('footer.php'); ?>
  </div>

  <!--script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script-->
</body>
</html>
