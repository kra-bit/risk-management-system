<?php
require_once __DIR__ . '/../app/auth/check_login.php';
require_once __DIR__ .  '/../app/includes/connect.php'; // Include the database connection file
require_once __DIR__ . '/../app/helpers/log_action.php';

logAction("Accessed Risk Register Page");

$sql = "SELECT RiskID, Objective, Description, Category, Causes, Consequence, InherentLikelihood, InherentImpact,
 InherentScore, Controls, ControlRating, ResidualLikelihood, ResidualImpact, ResidualScore, TreatmentOptions, 
 TreatmentActions, Timeframe, RiskOwner, Status FROM StrategicRiskRegister";

$stmt = sqlsrv_query($conn, $sql);

if ($stmt === false) {
    die("Query failed: " . print_r(sqlsrv_errors(), true));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <base href="./">
  <?php include('head.php'); ?>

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

  <!--link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"-->
  <!--link rel="stylesheet" href="../public/css/risk_register.css"-->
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
               <strong>Strategic Risk Register</strong>
                <!--span class="small ms-1">Basic example</span-->
              </div>
              <div class="card-body">
                <div class="example">

                    <!--div class="title">Strategic Risk Register</div>
                      <div class="sub-title">Risk Management Department</div-->
                       <div class="mb-3">
                         <input type="text" class="form-control" id="searchInput" placeholder="🔍 Search risk register...">
                       </div>
                        <!-- Table output starts here -->

                        <div class="tab-content rounded-bottom">
                          <div class="tab-pane p-3 active preview" role="tabpanel" id="preview-1002">
                            <table class="table table-striped">

                                <thead class="table table-dark">
                                 <tr>
                                   <th scope="col">ID</th>
                                   <!--th scope="col">Objective</th-->
                                   <th scope="col">Description</th>
                                   <th scope="col">Category</th>
                                   <!--th scope="col">Causes</th-->
                                   <!--th scope="col">Consequence</th-->
                                   <!--th colspan="3" class="merged-header">Inherent Risk Assessment</th-->
                                   <!--th colspan="2" class="merged-header">Existing Controls to Mitigate the Risk</th>
                                   <th colspan="3" class="merged-header">Residual Risk Assessment</th>
                                   <th colspan="6" class="merged-header">Risk Treatment and Monitoring</th-->
                                   <!--th scope="col">Likelihood</th>
                                   <th scope="col">Impact</th-->
                                   <th scope="col">Score</th>
                                   <!--th>Controls</th>
                                   <th>Control Rating</th>
                                   <th>Residual Likelihood</th>
                                   <th>Residual Impact</th>
                                   <th>Residual Risk Score</th>
                                   <th>Treatment Options</th>
                                   <th>Treatment Actions (SMART)</th-->
                                   <th scope="col">Timeframe</th>
                                   <!--th>Risk Owner</th-->
                                   <!--th scope="col">Status</th>
                                   <th scope="col">Action</th-->
                                 </tr>
                                </thead>
                                <!-- table header ends here -->
                                <!-- table footer starts here -->
                                <!--tfoot>
                                 <tr>
                                  <td><input type="text" id="new_RiskID" placeholder="RiskID"></td>
                                  <td><select type="text" id="new_Objective" placeholder="Strategic Objective"></select></td>
                                  <td><input type="text" id="new_Description" placeholder="Risk Description"></td>
                                  <td><select type="text" id="new_Category" placeholder="Category"></select></td>
                                  <td><input type="text" id="new_Causes" placeholder="Causes"></td>
                                  <td><input type="text" id="new_Consequence" placeholder="Consequence"></td>
                                  <td><select type="text" id="new_InherentLikelihood" placeholder="InherentLikelihood"></select></td>
                                  <td><select type="text" id="new_InherentImpact" placeholder="InherentImpact"></select></td>
                                  <td><input type="text" id="new_InherentScore" placeholder="InherentScore" readonly></td>
                                  <td><select type="text" id="new_Controls" placeholder="Controls"></select></td>
                                  <td><select type="text" id="new_ControlRating" placeholder="Rating"></select></td>
                                  <td><select type="text" id="new_ResidualLikelihood" placeholder="ResidualLikelihood"></select></td>
                                  <td><select type="text" id="new_ResidualImpact" placeholder="ResidualImpact"></select></td>
                                  <td><input type="text" id="new_ResidualScore" placeholder="ResidualScore" readonly></td>
                                  <td><select type="text" id="new_TreatmentOptions" placeholder="Option"></select></td>
                                  <td><select type="text" id="new_TreatmentActions" placeholder="SMART Action"></select></td>
                                  <td><input type="date" id="new_Timeframe"></td>
                                  <td><input type="text" id="new_RiskOwner" placeholder="Owner"></td>
                                  <td><select type="text" id="new_Status" placeholder="Status"></select></td>
    
                                  <td colspan="16" style="text-align: right;">
                                    <button id="addRiskBtn" style="padding: 8px 12px; font-weight: bold; background-color: #007BFF; color: white; border: none; border-radius: 5px;">+ Add Risk</button>
                                  </td>
                                 </tr>
                                </tfoot-->
                                <!-- table footer ends here -->
                                <!-- table body starts here -->
                                <tbody>     
                                  <?php while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
                                  <tr data-id="<?= $row['RiskID']?>">
                                   <td contenteditable="true" data-field="RiskID"><?= htmlspecialchars($row['RiskID'] ??'') ?></td>
                                   <!--td contenteditable="true" data-field="Objective"><?= htmlspecialchars($row['Objective'] ??'') ?></td-->
                                   <td contenteditable="true" data-field="Description"><?= nl2br(htmlspecialchars($row['Description']) ??'') ?></td>
                                   <td contenteditable="true" data-field="Category"><?= htmlspecialchars($row['Category'] ??'') ?></td>
                                   <!--td contenteditable="true" data-field="Causes"><?= nl2br(htmlspecialchars($row['Causes']) ?? '') ?></td>
                                   <td contenteditable="true" data-field="Consequence"><?= htmlspecialchars($row['Consequence'] ?? '') ?></td-->
                                   <!--td contenteditable="true" data-field="InherentLikelihood"><?= htmlspecialchars($row['InherentLikelihood'] ?? '') ?></td>
                                   <td contenteditable="true" data-field="InherentImpact"><?= htmlspecialchars($row['InherentImpact'] ?? '') ?></td-->
                                   <td contenteditable="true" data-field="InherentScore"><?= htmlspecialchars($row['InherentScore'] ?? '') ?></td>
                                   <!--td contenteditable="true" data-field="Controls"><?= htmlspecialchars($row['Controls'] ?? '') ?></td>
                                   <td contenteditable="true" data-field="ControlRating"><?= htmlspecialchars($row['ControlRating'] ?? '') ?></td>
                                   <td contenteditable="true" data-field="ResidualLikelihood"><?= htmlspecialchars($row['ResidualLikelihood'] ?? '') ?></td>
                                   <td contenteditable="true" data-field="ResidualImpact"><?= htmlspecialchars($row['ResidualImpact'] ?? '') ?></td>
                                   <td contenteditable="true" data-field="ResidualScore"><?= htmlspecialchars($row['ResidualScore'] ?? '') ?></td>
                                   <td contenteditable="true" data-field="TreatmentOptions"><?= htmlspecialchars($row['TreatmentOptions'] ?? '') ?></td>
                                   <td contenteditable="true" data-field="TreatmentActions"><?= nl2br(htmlspecialchars((string)$row['TreatmentActions']) ?? '') ?></td-->
                                   <td contenteditable="true" data-field="Timeframe"><?= isset($row['Timeframe']) ? htmlspecialchars(date_format($row['Timeframe'], 'Y-m-d')) : '' ?></td>
                                   <!--td contenteditable="true" data-field="RiskOwner"><?= htmlspecialchars($row['RiskOwner'] ?? '') ?></td-->
                                   <!--td contenteditable="true" data-field="Status"><?= htmlspecialchars($row['Status'] ?? '') ?></td-->
                                   <!--td><button class="delete-btn" data-id="<?= $row['RiskID'] ?>">🗑️ Delete</button></td-->
                                  </tr>
                                  <?php endwhile; ?>
                                </tbody>
                                <!-- table body ends here -->    
                            </table>
                          </div>
                        </div>

                      <!--/div-->
                    <!--/div-->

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
// JavaScript to populate dropdowns and handle form submission
function populateDropdown(id, items) {
  const select = document.getElementById(id);
  select.innerHTML = ""; // clear existing
  items.forEach(item => {
    const option = document.createElement("option");
    option.value = item.value;
    option.textContent = item.value;
    select.appendChild(option);
  });
}

fetch("../public/get_options.php")
  .then(response => response.json())
  .then(data => {
    /*populateDropdown("new_Objective", data.objectives)
    populateDropdown("new_Category", data.categories);
    populateDropdown("new_InherentLikelihood", data.likelihoodLevels);
    populateDropdown("new_InherentImpact", data.impactLevels);
    populateDropdown("new_Controls", data.controls);
    populateDropdown("new_ControlRating", data.controlRatings);
    populateDropdown("new_ResidualLikelihood", data.likelihoodLevels);
    populateDropdown("new_ResidualImpact", data.impactLevels);
    populateDropdown("new_TreatmentOptions", data.treatmentOptions);
    populateDropdown("new_TreatmentActions", data.treatmentActions);
    populateDropdown("new_Status", data.statuses);*/
  })
  .catch(err => {
    console.error("Failed to load dropdowns:", err);
    alert("Could not load form options.");
  }); 
  </script>
   
   <script>    
    // Inherent risk score calculation
    const inherentlikelihood = document.getElementById('new_InherentLikelihood');
    const inherentimpact = document.getElementById('new_InherentImpact');
    const inherentScore = document.getElementById('new_InherentScore');
  
    function calculateRiskScore() {
      const l = parseInt(inherentlikelihood.value) || 0;
      const i = parseInt(inherentimpact.value) || 0;
      const score = l * i;
      inherentScore.value = score ? `${score} (${riskLevel(score)})` : '';
    }
  
    function riskLevel(score) {
      if (score >= 16) return 'Very High';
      if (score >= 9) return 'High';
      if (score >= 5) return 'Tolerable';
      return 'Low';
    }
  
    inherentlikelihood.addEventListener('change', calculateRiskScore);
    inherentimpact.addEventListener('change', calculateRiskScore);
   </script>
    
    <script>
    // Residual risk score calculation
    const residuallikelihood = document.getElementById('new_ResidualLikelihood');
    const residualimpact = document.getElementById('new_ResidualImpact');
    const residualScore = document.getElementById('new_ResidualScore');
  
    function calculateRiskScore() {
      const l = parseInt(residuallikelihood.value) || 0;
      const i = parseInt(residualimpact.value) || 0;
      const score = l * i;
      residualScore.value = score ? `${score} (${riskLevel(score)})` : '';
    }
  
    function riskLevel(score) {
      if (score >= 16) return 'Very High';
      if (score >= 9) return 'High';
      if (score >= 5) return 'Tolerable';
      return 'Low';
    }
  
    residuallikelihood.addEventListener('change', calculateRiskScore);
    residualimpact.addEventListener('change', calculateRiskScore);
   </script>
  
   <script>
   // Add new risk
   document.getElementById("addRiskBtn").addEventListener("click", function () {
   const fields = [
    'RiskID', 'Objective', 'Description', 'Category', 'Causes', 'Consequence', 'InherentLikelihood',
    'InherentImpact','InherentScore', 'Controls', 'ControlRating','ResidualLikelihood', 'ResidualImpact', 
    'ResidualScore', 'TreatmentOptions', 'TreatmentActions', 'Timeframe', 'RiskOwner', 'Status'
  ];

  const data = {};
  let valid = true;

  fields.forEach(field => {
    const input = document.getElementById('new_' + field);
    
     if (!input) {
      console.warn(`Missing input for: new_${field}`);
      valid = false;
      return;
    }
    
    data[field] = input.value.trim();
    if (!data[field]) valid = false;
  });

  if (!valid) {
    alert("Please fill all fields before submitting.");
    return;
  }

  fetch("../public/add_risk.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: new URLSearchParams(data)
  })
  .then(res => res.text())
  .then(response => {
    alert("Risk added successfully.");
    location.reload(); // Reload to reflect new row
  })
  .catch(err => {
    console.error("Error adding risk:", err);
    alert("Failed to add risk.");
  });
});
</script>

<script>
// Add event listener to the search input
    //filter functionality
    let timeout;
  document.getElementById("searchInput").addEventListener("input", function () {
    clearTimeout(timeout);
    timeout = setTimeout(() => {
  const filter = this.value.toLowerCase();
  document.querySelectorAll("tbody tr").forEach(row => {
    row.style.display = Array.from(row.children).some(td =>
      td.textContent.toLowerCase().includes(filter)
    ) ? "" : "none";
  });
 },300);
});

// Sortable headers
document.querySelectorAll("th").forEach((header, colIndex) => {
  let asc = true;
  header.addEventListener("click", () => {
    const rows = Array.from(document.querySelector("tbody").rows);
    rows.sort((a, b) => {
      const textA = a.cells[colIndex].textContent.trim().toLowerCase();
      const textB = b.cells[colIndex].textContent.trim().toLowerCase();
      return asc ? textA.localeCompare(textB) : textB.localeCompare(textA);
    });
    asc = !asc;
    rows.forEach(row => document.querySelector("tbody").appendChild(row));
  });
});

// Inline editing
document.querySelectorAll("td[contenteditable=true]").forEach(cell => {
  cell.addEventListener("blur", function () {
    const row = cell.closest("tr");
    const riskID = row.getAttribute("data-id");
    const field = cell.getAttribute("data-field");
    const value = cell.textContent.trim();

     if (!riskID || !field) {
      console.error("Missing riskID or field information.");
      return;
    }

    fetch("../public/update_field.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: `id=${encodeURIComponent(riskID)}&field=${encodeURIComponent(field)}&value=${encodeURIComponent(value)}`
    })
    .then(response => response.text())
    .then(result => {
      console.log("Saved:", result);
      //alert("Change saved successfully.");
    })
    .catch(err => {
      console.error("Save failed", err);
      alert("Failed to save change.");
    });
  });
});

// Delete button functionality
document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".delete-btn").forEach(btn => {
    btn.addEventListener("click", function () {
      const riskID = this.getAttribute("data-id");
      if (confirm(`Are you sure you want to delete Risk ID ${riskID}?`)) {
        fetch("../public/delete_risk.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: `RiskID=${encodeURIComponent(riskID)}`
        })
        .then(res => res.text())
        .then(msg => {
          alert(msg);
          location.reload(); // Reload table after delete
        })
        .catch(err => {
          console.error("Delete error:", err);
          alert("❌ Failed to delete risk.");
        });
      }
    });
  });
});
</script> 

</body>
</html>
<?php
sqlsrv_close($conn); // Close the statement
?>