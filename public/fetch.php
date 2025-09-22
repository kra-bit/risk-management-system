<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Risk Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../public/css/risk_register.css">
  </head>
<style>
  /* Skeleton style */
  .skeleton {
    background: #eee;
    border-radius: 4px;
    height: 16px;
    animation: pulse 1.5s infinite;
  }
  @keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.4; }
    100% { opacity: 1; }
  }
</style>

<body>
<table border="1" cellpadding="6" cellspacing="0" width="100%">
  <thead>
    <tr>
      <th>Risk ID</th>
      <th>Description</th>
      <th>Likelihood</th>
      <th>Impact</th>
    </tr>
  </thead>
  <tbody id="risk-table-body">
    <!-- Skeleton rows -->
    <tr>
      <td><div class="skeleton" style="width:50px;"></div></td>
      <td><div class="skeleton" style="width:200px;"></div></td>
      <td><div class="skeleton" style="width:80px;"></div></td>
      <td><div class="skeleton" style="width:80px;"></div></td>
    </tr>
    <tr>
      <td><div class="skeleton" style="width:50px;"></div></td>
      <td><div class="skeleton" style="width:200px;"></div></td>
      <td><div class="skeleton" style="width:80px;"></div></td>
      <td><div class="skeleton" style="width:80px;"></div></td>
    </tr>
    <tr>
      <td><div class="skeleton" style="width:50px;"></div></td>
      <td><div class="skeleton" style="width:200px;"></div></td>
      <td><div class="skeleton" style="width:80px;"></div></td>
      <td><div class="skeleton" style="width:80px;"></div></td>
    </tr>
    <tr>
      <td><div class="skeleton" style="width:50px;"></div></td>
      <td><div class="skeleton" style="width:200px;"></div></td>
      <td><div class="skeleton" style="width:80px;"></div></td>
      <td><div class="skeleton" style="width:80px;"></div></td>
    </tr>
    
  </tbody>
</table>

<script>
async function loadRisks() {
  const tbody = document.getElementById("risk-table-body");

  try {
    const response = await fetch("get_risks.php"); // Replace with your PHP API
    if (!response.ok) throw new Error("Network error");

    const data = await response.json();

    // Clear skeletons
    tbody.innerHTML = "";

    // Insert real rows
    data.forEach(risk => {
      const row = `
        <tr>
          <td>${risk.RiskID}</td>
          <td>${risk.Description}</td>
          <td>${risk.InherentLikelihood}</td>
          <td>${risk.InherentImpact}</td>
        </tr>
      `;
      tbody.insertAdjacentHTML("beforeend", row);
    });
  } catch (error) {
    tbody.innerHTML = `
      <tr>
        <td colspan="4" style="color:red;">Error loading risks</td>
      </tr>
    `;
    console.error(error);
  }
}

loadRisks();
</script>
</body>
</html>

