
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

  fetch("get_options.php")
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

    fetch("submit_risks.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(result => {
      if (result.success) {
        alert("✅ Risk submitted successfully!");
        this.reset();
        scoreField.value = '';
      } else {
        alert("❌ Submission failed:\n" + JSON.stringify(result.error));
      }
    })
    .catch(error => {
      console.error("Submission error:", error);
      alert("Submission failed.");
    });
  });
