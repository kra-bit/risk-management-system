<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';

$sql = "SELECT RiskID, Description, InherentLikelihood, InherentImpact, InherentScore,
ResidualLikelihood, ResidualImpact, ResidualScore FROM StrategicRiskRegister ORDER BY RiskID DESC";

$stmt = sqlsrv_query($conn, $sql);
if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$risks = [];
while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $risks[] = $row;
}

$likelihoods = [1 => "1-Rare", 2 => "2-Unlikely", 3 => "3-Possible", 4 => "4-Likely", 5 => "5-Almost Certain"];
$impacts = [1 => "1-Negligible", 2 => "2-Minor", 3 => "3-Moderate", 4 => "4-Major", 5 => "5-Catastrophic"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <base href="./">
  <?php include('head.php'); ?>
  <!--meta charset="UTF-8">
  <title>📊 Risk Assessment Tabs</title-->
  <!--link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"-->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      /*background-color: palegoldenrod;*/
      font-family: "Segoe UI", sans-serif;
    }
    h4 {
      font-weight: bold;
      color: #198754;
    }
    .nav-pills .nav-link.active {
      background-color: #198754;
      color: #fff;
    }
    /*.nav-link {
      color: #555;
      font-weight: 500;
    }*/
    .tab-pane {
      background-color: #ffffff;
      border: 1px solid #ddd;
      border-radius: 10px;
      padding: 20px;
      margin-top: 10px;
    }
    /*.table th {
      background-color: #f5f5f5;
      color: #333;
    }*/
    .table td select,
    .table td input {
      font-size: 0.85rem;
    }
    .score {
      background-color: #f8f9fa;
    }
    .heat-cell {
      width: 80px;
      height: 80px;
      padding: 4px;
      text-align: center;
      font-size: 12px;
      color: #000;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-weight: bold;
    }
    .modal-content {
      background-color: #fefae0;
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
                                <strong>📊 Risk Assessment Dashboard</strong>
                                <!--span class="small ms-1">Basic example</span-->
                            </div>
                            <div class="card-body">
                                <div class="example">
         

                                    <div class="container mt-4">
                                        <!--h4 class="mb-4">📊 Risk Assessment Dashboard</h4-->

                                        <ul class="nav nav-pills mb-3" id="tabs" role="tablist">
                                            <li class="nav-item"><button class="nav-link active" id="inherent-tab" data-bs-toggle="pill" data-bs-target="#inherent" type="button">🔍 Inherent</button></li>
                                            <li class="nav-item"><button class="nav-link" id="residual-tab" data-bs-toggle="pill" data-bs-target="#residual" type="button">🛡 Residual</button></li>
                                            <li class="nav-item"><button class="nav-link" id="heatmap-tab" data-bs-toggle="pill" data-bs-target="#heatmap" type="button">🔥 Heatmap</button></li>
                                        </ul>

                                        <div class="tab-content">
                                            <!-- Inherent Tab -->
                                            <div class="tab-pane fade show active" id="inherent">
                                                <table class="table table-bordered table-sm align-middle">
                                                    <thead class="table table-dark">
                                                        <tr><th>Risk ID</th><th>Description</th><th>Likelihood</th><th>Impact</th><th>Score</th><th>Action</th></tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($risks as $row): ?>
                                                        <tr data-id="<?= $row['RiskID'] ?>" data-type="inherent">
                                                            <td><?= $row['RiskID'] ?></td>
                                                            <td><?= htmlspecialchars($row['Description']) ?></td>
                                                            <td>
                                                               <select class="form-select form-select-sm l">
                                                                   <?php foreach ($likelihoods as $val => $label): ?>
                                                                   <option value="<?= $val ?>" <?= ($row['InherentLikelihood'] == $val) ? "selected" : "" ?>><?= $label ?></option>
                                                                   <?php endforeach; ?>
                                                               </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-select form-select-sm i">
                                                                   <?php foreach ($impacts as $val => $label): ?>
                                                                    <option value="<?= $val ?>" <?= ($row['InherentImpact'] == $val) ? "selected" : "" ?>><?= $label ?></option>
                                                                   <?php endforeach; ?>
                                                                </select>
                                                            </td>
                                                            <td><input type="text" class="form-control form-control-sm score" readonly></td>
                                                            <td class="text-center">
                                                                <button class="btn btn-sm btn-outline-success view-btn"
                                                                  data-id="<?= $row['RiskID'] ?>"
                                                                  data-likelihood="<?= $row['InherentLikelihood'] ?>"
                                                                  data-impact="<?= $row['InherentImpact'] ?>"
                                                                data-score="<?= $row['InherentScore'] ?>">View</button>
                                                            </td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <!-- Residual Tab -->
                                            <div class="tab-pane fade" id="residual">
                                                <table class="table table-bordered table-sm align-middle">
                                                    <thead class="table table-dark">
                                                       <tr><th>Risk ID</th><th>Description</th><th>Likelihood</th><th>Impact</th><th>Score</th><th>Action</th></tr>
                                                    </thead>
                                                    <tbody>
                                                      <?php foreach ($risks as $row): ?>
                                                        <tr data-id="<?= $row['RiskID'] ?>" data-type="residual">
                                                            <td><?= $row['RiskID'] ?></td>
                                                            <td><?= htmlspecialchars($row['Description']) ?></td>
                                                            <td>
                                                                <select class="form-select form-select-sm l">
                                                                    <?php foreach ($likelihoods as $val => $label): ?>
                                                                    <option value="<?= $val ?>" <?= ($row['ResidualLikelihood'] == $val) ? "selected" : "" ?>><?= $label ?></option>
                                                                    <?php endforeach; ?>
                                                               </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-select form-select-sm i">
                                                                    <?php foreach ($impacts as $val => $label): ?>
                                                                    <option value="<?= $val ?>" <?= ($row['ResidualImpact'] == $val) ? "selected" : "" ?>><?= $label ?></option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </td>
                                                            <td><input type="text" class="form-control form-control-sm score" readonly></td>
                                                            <td class="text-center">
                                                               <button class="btn btn-sm btn-outline-success view-btn"
                                                                 data-id="<?= $row['RiskID'] ?>"
                                                                 data-likelihood="<?= $row['ResidualLikelihood'] ?>"
                                                                 data-impact="<?= $row['ResidualImpact'] ?>"
                                                                data-score="<?= $row['ResidualScore'] ?>">View</button>
                                                            </td>
                                                        </tr>
                                                      <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <!-- Heatmap Tab -->
                                            <div class="tab-pane fade" id="heatmap">
                                                <div class="p-3">
                                                    <canvas id="heatmapCanvas" height="300"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal -->
                                    <div class="modal fade" id="riskModal" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content shadow">
                                                <div class="modal-header bg-success text-white">
                                                    <h5 class="modal-title">Risk Details</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p><strong>Likelihood:</strong> <span id="modalLikelihood"></span></p>
                                                    <p><strong>Impact:</strong> <span id="modalImpact"></span></p>
                                                    <p><strong>Score:</strong> <span id="modalScore"></span></p>
                                                    <div id="heatMatrix" class="d-grid mt-3" style="grid-template-columns: repeat(6, 80px); gap: 5px;"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include('footer.php') ;?>
    </div>




<script>
document.querySelectorAll("tr[data-id]").forEach(row => {
  const type = row.dataset.type;
  const id = row.dataset.id;
  const l = row.querySelector(".l"), i = row.querySelector(".i"), score = row.querySelector(".score");

  const calculate = () => {
    const lv = parseInt(l.value), iv = parseInt(i.value);
    if (!lv || !iv) return score.value = "";
    const result = lv * iv;
    let label = result + " (Low)";
    if (result >= 16) label = result + " (Very High)";
    else if (result >= 9) label = result + " (High)";
    else if (result >= 5) label = result + " (Tolerable)";
    score.value = label;

    fetch("../public/update_riskscore.php", {
      method: "POST",
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ RiskID: id, type, likelihood: lv, impact: iv })
    });
  };
  l.addEventListener("change", calculate);
  i.addEventListener("change", calculate);
  calculate();
});

function getRiskColor(score) {
  if (score <= 5) return "#4CAF50";
  if (score <= 10) return "#FFEB3B";
  if (score <= 15) return "#FF9800";
  return "#F44336";
}
function getRiskLabel(score) {
  if (score <= 5) return "Low";
  if (score <= 10) return "Tolerable";
  if (score <= 15) return "High";
  return "Very High";
}
function createHeatMatrix(likelihood, impact) {
  const matrix = document.getElementById("heatMatrix");
  matrix.innerHTML = "<div></div>";
  for (let i = 1; i <= 5; i++) matrix.innerHTML += `<div class='fw-bold text-center'>${i}</div>`;
  for (let row = 1; row <= 5; row++) {
    matrix.innerHTML += `<div class='fw-bold text-center'>${row}</div>`;
    for (let col = 1; col <= 5; col++) {
      const score = row * col;
      const color = getRiskColor(score);
      const label = getRiskLabel(score);
      matrix.innerHTML += `<div class='heat-cell' style="background-color:${color}; ${row === likelihood && col === impact ? 'outline: 3px solid black;' : ''}">
        <strong>${score}</strong><br><small>${label}</small>
      </div>`;
    }
  }
}

document.querySelectorAll(".view-btn").forEach(button => {
  button.addEventListener("click", () => {
    const likelihood = parseInt(button.dataset.likelihood);
    const impact = parseInt(button.dataset.impact);
    const score = parseInt(button.dataset.score);
    document.getElementById("modalLikelihood").textContent = likelihood;
    document.getElementById("modalImpact").textContent = impact;
    document.getElementById("modalScore").textContent = `${score} (${getRiskLabel(score)})`;
    createHeatMatrix(likelihood, impact);
    new bootstrap.Modal(document.getElementById('riskModal')).show();
  });
});

let chartRendered = false;
document.getElementById('heatmap-tab').addEventListener('shown.bs.tab', function () {
  if (chartRendered) return;
  const ctx = document.getElementById('heatmapCanvas').getContext('2d');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Very Low', 'Low', 'Tolerable', 'High', 'Very High'],
      datasets: [{
        label: 'Risk Levels',
        data: [2, 5, 7, 3, 1], // you may want to fetch real data
        backgroundColor: ['#a8dadc', '#f1faee', '#ffd166', '#f4a261', '#e63946']
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: {
        y: { beginAtZero: true, title: { display: true, text: 'Number of Risks' }},
        x: { title: { display: true, text: 'Risk Level' }}
      }
    }
  });
  chartRendered = true;
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
