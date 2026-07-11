<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';

$sqlChart = "SELECT ControlRating, COUNT(*) as total FROM StrategicRiskRegister 
             WHERE ControlRating IS NOT NULL
             GROUP BY ControlRating";
$stmtChart = sqlsrv_query($conn, $sqlChart);

$labels = [];
$data = [];

while ($row = sqlsrv_fetch_array($stmtChart, SQLSRV_FETCH_ASSOC)) {
    $labels[] = $row['ControlRating'];
    $data[] = $row['total'];
}

// Get full list of assessments for table
$sqlTable = "SELECT RiskID, Description, ControlRating, ControlAssessmentComments, RiskOwner, ControlReviewDate 
             FROM StrategicRiskRegister 
             WHERE ControlRating IS NOT NULL";
$stmtTable = sqlsrv_query($conn, $sqlTable);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <base href="./">
    <?php include('head.php')?>
    <!--meta charset="UTF-8">
    <title>Control Assessment Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"-->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!--link rel="stylesheet" href="../public/css/controls_dashboard.css"-->
</head>
<body>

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
                       <strong>Controls Assessment Dashboard</strong>
                        <!--span class="small ms-1">Basic example</span-->
                     </div>
                     <div class="card-body">
                        <div class="example">
                            <div class="dashboard-container">
                             <!--h3>🧩 Control Assessment Dashboard</h3-->

                             <div class="row mb-5">
                                <div class="col-md-6">
                                 <canvas id="controlChart" height="260"></canvas>
                                </div>
                             </div>

                             <div class="table-responsive">
                               <h5>📋 Control Assessment Records</h5>
                                <table class="table table-bordered table-hover table-sm">
                                 <thead class="table table-dark">
                                   <tr>
                                     <th>Risk ID</th>
                                     <th>Description</th>
                                     <th>Assessment Rating</th>
                                     <th>Comments</th>
                                     <th>Reviewer</th>
                                     <th>Review Date</th>
                                   </tr>
                                 </thead>
                                 <tbody>
                                   <?php while ($row = sqlsrv_fetch_array($stmtTable, SQLSRV_FETCH_ASSOC)): ?>
                                   <tr>
                                     <td><?= htmlspecialchars($row['RiskID']) ?></td>
                                     <td><?= htmlspecialchars($row['Description']) ?></td>
                                     <td><?= htmlspecialchars($row['ControlRating']) ?></td>
                                     <td><?= htmlspecialchars($row['ControlAssessmentComments']) ?></td>
                                     <td><?= htmlspecialchars($_SESSION['username']) ?></td>
                                     <td><?= isset($row['ControlReviewDate']) ? $row['ControlReviewDate']->format('Y-m-d') : '' ?></td>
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



<script>
// Initialize Chart.js for the control effectiveness overview    
const ctx = document.getElementById('controlChart').getContext('2d');
const chart = new Chart(ctx, {
    type: 'pie',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            data: <?= json_encode($data) ?>,
            backgroundColor: ['#198754', '#ffc107', '#fd7e14', '#dc3545', '#6c757d'],
            borderWidth: 1
        }]
    },
    options: {
        plugins: {
            title: {
                display: true,
                text: 'Control Effectiveness Overview',
                color: '#2c3e50',
                font: {
                    size: 18
                }
            },
            legend: {
                position: 'bottom',
                labels: {
                    color: '#34495e',
                    font: {
                        size: 13
                    }
                }
            }
        }
    }
});

</script>

</body>
</html>
