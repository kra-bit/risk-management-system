<?php
require_once __DIR__ .'/../app/auth/check_login.php';
require_once __DIR__ . '/../app/helpers/log_action.php';

logAction("Accessed Viewer Dashboard Page");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Viewer Dashboard | ERMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f5f7fa;
      font-family: 'Segoe UI', sans-serif;
    }

    .dashboard-header {
      padding: 30px 15px 15px;
      background-color: #0d6efd;
      color: white;
      border-radius: 0 0 8px 8px;
    }

    .card {
      transition: transform 0.2s ease;
      border: none;
      border-left: 5px solid #0d6efd;
    }

    .card:hover {
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .card-title {
      font-weight: 600;
    }

    .card-text {
      font-size: 14px;
      color: #6c757d;
    }

    .btn {
      font-weight: 500;
    }

    footer {
      margin-top: 60px;
      padding: 20px 0;
      text-align: center;
      font-size: 13px;
      color: #888;
    }
  </style>
</head>
<body>
<!-- Include the viewer navigation bar -->
<?php require_once __DIR__ . '/../app/includes/viewer_navbar.php'; ?>

<div class="container-fluid">
  <div class="dashboard-header text-center mb-4">
    <h2 class="mb-0">📊 Viewer Dashboard</h2>
    <p class="mb-0">Empowering Risk Analysts with the right tools for risk review and documentation.</p>
  </div>

  <div class="container mt-4">
    <div class="row g-4">
      <div class="col-md-6">
        <div class="card p-3">
          <div class="card-body">
            <h5 class="card-title">📚 Map Regulations</h5>
            <p class="card-text">Mapp Risks and Regulations.</p>
            <a href="../public/map_regulation.php" class="btn btn-outline-primary">Map Regulations</a>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card p-3">
          <div class="card-body">
            <h5 class="card-title">🚫 Regulatory Gaps</h5>
            <p class="card-text">View and manage unmapped Risks and Regulations.</p>
            <a href="../public/regulatory_gaps.php" class="btn btn-outline-secondary">Regulatory Gaps</a>
          </div>
        </div>
      </div>
    </div>

  <footer>
    Enterprise Risk Management System
  </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
