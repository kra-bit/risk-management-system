<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';
require_once __DIR__ . '/../app/helpers/log_action.php';

logAction("Accessed Map Regulation Page");

// Fetch all risks
$risks = [];
$riskQuery = sqlsrv_query($conn, "SELECT RiskID, Description FROM StrategicRiskRegister ORDER BY RiskID DESC");
while ($row = sqlsrv_fetch_array($riskQuery, SQLSRV_FETCH_ASSOC)) {
    $risks[] = $row;
}

// Fetch all regulations
$regulations = [];
$regQuery = sqlsrv_query($conn, "SELECT RegulationID, RegulationName FROM Regulations ORDER BY RegulationName ASC");
while ($row = sqlsrv_fetch_array($regQuery, SQLSRV_FETCH_ASSOC)) {
    $regulations[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <base href="./">
  <?php include('head.php'); ?>
  <!--meta charset="UTF-8">
  <title>Map Regulations to Risks</title-->
  <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> -->
  <style>
    /*body {
      background-color: palegoldenrod;
    }*/
    .form-container {
      background: #ffffff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    .form-label {
      font-weight: 500;
    }
    .table-header {
      background-color: #d1e7dd;
    }
    #mappedResults {
      background: #f8f9fa;
      padding: 20px;
      border-radius: 8px;
      border: 1px solid #dee2e6;
    }
  </style>
</head>
<body>
   <!-- Include Navbar -->  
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
                                <strong>📚 Map Regulations to Strategic Risk</strong>
                                <!--span class="small ms-1">Basic example</span-->
                            </div>
                            <div class="card-body">
                                <div class="example">

                                    <div class="container my-5">
                                       <!--h4 class="mb-4 text-primary">📚 Map Regulations to Strategic Risk</h4-->

                                        <!-- Mapping Form -->
                                        <div class="form-container">
                                            <form id="mappingForm" method="POST" action="../public/save_risk_regulations.php">
                                               <div class="mb-3">
                                                   <label for="RiskID" class="form-label">Select Risk</label>
                                                   <select name="RiskID" id="RiskID" class="form-select" required>
                                                        <option value="">-- Choose Risk --</option>
                                                        <?php foreach ($risks as $risk): ?>
                                                        <option value="<?= $risk['RiskID'] ?>"><?= htmlspecialchars($risk['Description']) ?></option>
                                                        <?php endforeach; ?>
                                                   </select>
                                               </div>

                                               <div class="mb-3">
                                                   <label for="RegulationID" class="form-label">Select Regulations</label>
                                                   <select name="RegulationID[]" id="RegulationID" class="form-select" multiple required>
                                                        <?php foreach ($regulations as $reg): ?>
                                                        <option value="<?= $reg['RegulationID'] ?>"><?= htmlspecialchars($reg['RegulationName']) ?></option>
                                                        <?php endforeach; ?>
                                                   </select>
                                                   <small class="text-muted">Hold <kbd>Ctrl</kbd> (Windows) or <kbd>Cmd</kbd> (Mac) to select multiple.</small>
                                               </div>

                                               <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                    <button type="submit" class="btn btn-success">💾 Map Selected Regulations</button>
                                               </div>
                                            </form>
                                        </div>

                                        <!-- Mapped Regulations -->
                                        <div class="mt-5">
                                            <h5 class="text-secondary mb-3">📋 Currently Mapped Regulations</h5>
                                            <div id="mappedResults">🔍 Select a risk above to view mapped regulations.</div>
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

 <script>
  document.getElementById('RiskID').addEventListener('change', function () {
    const riskId = this.value;
    const outputDiv = document.getElementById('mappedResults');
    if (!riskId) {
      outputDiv.innerHTML = '🔍 Select a risk above to view mapped regulations.';
      return;
    }

    fetch('../public/view_risk_regulations.php?RiskID=' + encodeURIComponent(riskId))
      .then(res => res.text())
      .then(html => {
        outputDiv.innerHTML = html;
      })
      .catch(() => {
        outputDiv.innerHTML = '<div class="alert alert-danger">⚠️ Failed to load mapped regulations.</div>';
      });
  });
 </script>

</body>
</html>
