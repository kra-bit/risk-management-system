<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';
require_once __DIR__ . '/../app/auth/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Strategic Risk Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../public/css/risk_form.css">
</head>
<body>

<div class="container form-container">
  <h2>📝 Strategic Risk Input Form</h2>

  <form id="riskForm">
    <div class="accordion" id="riskAccordion">

      <!-- Section 1 -->
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true">
            📌 Section 1: Basic Risk Details
          </button>
        </h2>
        <div id="collapseOne" class="accordion-collapse collapse show">
          <div class="accordion-body">
            <div class="mb-3">
              <label for="RiskID" class="form-label">Risk ID</label>
              <input type="text" id="RiskID" class="form-control" placeholder="Will be generated automatically" readonly>
            </div>
            <div class="mb-3">
              <label for="Objective" class="form-label">Strategic Objective</label>
              <select class="form-select" id="Objective" required></select>
            </div>
            <div class="mb-3">
              <label for="Description" class="form-label">Risk Description</label>
              <textarea class="form-control" id="Description" rows="2" required></textarea>
            </div>
          </div>
        </div>
      </div>

      <!-- Section 2 -->
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
            ⚙️ Section 2: Risk Analysis
          </button>
        </h2>
        <div id="collapseTwo" class="accordion-collapse collapse">
          <div class="accordion-body">
            <div class="mb-3">
              <label for="Category" class="form-label">Risk Category</label>
              <select class="form-select" id="Category" required></select>
            </div>
            <div class="mb-3">
              <label for="Causes" class="form-label">Causes</label>
              <textarea class="form-control" id="Causes" rows="2" required></textarea>
            </div>
            <div class="mb-3">
              <label for="Consequence" class="form-label">Consequence</label>
              <textarea class="form-control" id="Consequence" rows="2" required></textarea>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="InherentLikelihood" class="form-label">Inherent Likelihood</label>
                <select class="form-select" id="InherentLikelihood" required></select>
              </div>
              <div class="col-md-6 mb-3">
                <label for="InherentImpact" class="form-label">Inherent Impact</label>
                <select class="form-select" id="InherentImpact" required></select>
              </div>
              <div class="col-12 mb-3">
                <label for="InherentScore" class="form-label">Calculated Inherent Score</label>
                <input type="text" class="form-control" id="InherentScore" readonly>
              </div>
              <div class="cl-md-6 mb-3">
                <label for="Timeframe" class="form-label">Timeframe</label>
                <input type="date" class="form-control" id="Timeframe">
              </div>
              
            </div>
          </div>
        </div>
      </div>

    </div>

    <div class="text-center mt-4">
      <button type="submit" class="btn btn-success px-4">💾 Submit Risk</button>
    </div>
  </form>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../public/js/risk_form.js"></script>
</body>
</html>
