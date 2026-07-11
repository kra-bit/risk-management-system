<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';
require_once __DIR__ . '/../app/auth/functions.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <base href="./">
  <?php include('head.php'); ?>
  
  <style>
    h4 {
      color: black;
      font-weight: 600;
      text-align: center;
      margin-bottom: 25px;
    }
    /*.orange {
      border-left: 5px solid darkblue;
      border-right: 5px solid darkblue;
      border-radius: 8px;
    }*/
    .form-label {
      font-weight: 500;
    }
    .card-header {
     text-align: center;
    }
  </style>
</head>
<body>
  <?php include('sidebar.php'); ?>

  <div class="wrapper d-flex flex-column min-vh-100">
   <?php include('header.php'); ?>

    <div class="body flex-grow-1">
      <div class="container-lg px-4">
        <h4>Risk Form</h4>     
        <div class="row">
          <div class="col-12">
            <div class="card mb-4">
              <!--div class="card-header"><strong>Risk Form</strong></div-->
                <div class="card-body orange">
                  <!--p class="text-body-secondary small">Click the accordions below to expand/collapse the risk input fields.</p-->
                    <div class="example">

                      <div class="tab-content rounded-bottom">
                        <div class="tab-pane p-3 active preview" role="tabpanel" id="preview-1000">
                        
                          <form id="riskForm">
                            <div class="accordion" id="accordionExample"> <!-- id="riskAccordion" -->
                              <!--div class="accordion-item"-->
                                <!--h2 class="accordion-header" id="headingOne">
                                  <button class="accordion-button collapsed" type="button" data-coreui-toggle="collapse" data-coreui-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                  📌 Section 1: Basic Risk Details</button>
                                </h2-->
                                  <!--div class="accordion-collapse collapse" id="collapseOne" aria-labelledby="headingOne" data-coreui-parent="#accordionExample">
                                    <div class="accordion-body"-->
                                      <div class="mb-3">
                                        <label for="RiskID" class="form-label">Risk ID</label>
                                        <input type="text" id="RiskID" class="form-control" placeholder="Will be generated automatically" disabled>
                                      </div>
                                      <div class="mb-3">
                                        <label for="Objective" class="form-label">Strategic Objective</label>
                                        <select class="form-select" id="Objective" required></select>
                                      </div>
                                      <div class="mb-3">
                                      <label for="Description" class="form-label">Risk Description</label>
                                      <textarea class="form-control" id="Description" rows="2" required></textarea>
                                    <!--/div-->
                                  </div>
                              <!--/div-->
                            </div>
                            <!--div class="accordion-item">
                              <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-coreui-toggle="collapse" data-coreui-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                 ⚙️ Section 2: Risk Analysis</button>
                              </h2-->
                              <!--div class="accordion-collapse collapse" id="collapseTwo" aria-labelledby="headingTwo" data-coreui-parent="#accordionExample"-->
                                <!--div class="accordion-body"-->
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
                                    <div class="text-center mt-4">
                                     <button type="submit" class="btn btn-primary px-4">💾 Submit Risk</button>
                                    </div>
                                  </div>
                                <!--/div-->
                              <!--/div-->
                            <!--/div-->
                          </form>                 
                        </div>
                      </div>
                   </div>
                </div>
              <!--/div-->
            </div>
          </div>
        </div>
      </div>
    <?php include('footer.php'); ?>
  </div>
  
  <script>
  function populateDropdown(id, items) {
    const select = document.getElementById(id);
    select.innerHTML = "";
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
      populateDropdown("Objective", data.objectives);
      populateDropdown("Category", data.categories);
      populateDropdown("InherentLikelihood", data.likelihoodLevels);
      populateDropdown("InherentImpact", data.impactLevels);
    })
    .catch(err => {
      console.error("Dropdown load error:", err);
      alert("Failed to load form options.");
    });

  const likelihood = document.getElementById("InherentLikelihood");
  const impact = document.getElementById("InherentImpact");
  const scoreField = document.getElementById("InherentScore");

  function calculateRiskScore() {
    const l = parseInt(likelihood.value);
    const i = parseInt(impact.value);
    const score = l * i;
    scoreField.value = score ? `${score} (${riskLevel(score)})` : '';
  }

  function riskLevel(score) {
    if (score >= 16) return 'Very High';
    if (score >= 9) return 'High';
    if (score >= 5) return 'Tolerable';
    return 'Low';
  }

  likelihood.addEventListener("change", calculateRiskScore);
  impact.addEventListener("change", calculateRiskScore);

  document.getElementById("riskForm").addEventListener("submit", function (e) {
    e.preventDefault();
    const data = {};
    Array.from(this.elements).forEach(el => {
      if (el.id && el.tagName !== 'BUTTON') data[el.id] = el.value;
    });

    fetch("../public/submit_risks.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(result => {
      if (result.success) {
        alert("✅ Risk submitted successfully!");
        this.reset();
        //scoreField.value = '';
      } else {
        alert("❌ Submission failed:\n" + JSON.stringify(result.error));
      }
    })
    .catch(error => {
      console.error("Submission error:", error);
      alert("Submission failed.");
    });
  });
  </script>

<!--script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script-->

    <!-- CoreUI and necessary plugins-->
    <!--script src="vendors/@coreui/coreui/js/coreui.bundle.min.js"></script>
    <script src="vendors/simplebar/js/simplebar.min.js"></script>
    <script>
      const header = document.querySelector("header.header");

      document.addEventListener("scroll", () => {
        if (header) {
          header.classList.toggle("shadow-sm", document.documentElement.scrollTop > 0);
        }
      });
    </script-->
</body>
</html>
