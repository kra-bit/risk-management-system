<?php
if (!isset($_SESSION)) session_start();
?>
 <?php if ($_SESSION['role'] === 'viewer'): ?>
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #2c3e50;">
  <div class="container-fluid px-4">
    <a class="navbar-brand fw-bold text-info" href="#">ERMS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'viewer_dashboard.php' ? 'active text-white' : '' ?>" href="../public/viewer_dashboard.php">🏠 Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'map_regulation.php' ? 'active text-white' : '' ?>" href="../public/map_regulation.php">📚 Map Regulations</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'regulatory_gaps.php' ? 'active text-white' : '' ?>" href="../public/regulatory_gaps.php">🚫 Regulatory Gaps</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'report_export.php' ? 'active text-white' : '' ?>" href="../public/report_export.php">📤 Export Reports</a>
        </li>

      <div class="d-flex align-items-center">
        <span class="text-light me-3">
          <i class="bi bi-person-circle"></i>
          <?= htmlspecialchars($_SESSION['username']) ?> (<?= htmlspecialchars($_SESSION['role']) ?>)
        </span>
        <a href="logout.php" class="btn btn-outline-light btn-sm">🚪 Logout</a>
      </div>
    </div>
  </div>
</nav>
 <?php endif; ?>
