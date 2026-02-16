<?php
require_once __DIR__ . '/../app/auth/check_login.php';
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ .'/../app/helpers/log_action.php';

logAction("Accessed Import Page");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Import Strategic Risk Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: palegoldenrod;
      padding-top: 40px;
    }
    .container-custom {
      max-width: 500px;
      margin: auto;
      padding: 30px;
      background-color: white;
      border-radius: 15px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .table-container {
      margin-top: 30px;
    }
    .message {
      margin-top: 20px;
      font-weight: bold;
    }
    .btn-icon {
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
  </style>
</head>
<body>

<div class="container container-custom">
  <h3 class="text-center mb-4">📥 Import Strategic Risk Register (Excel)</h3>
  
  <form id="uploadForm" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="excel_file" class="form-label">Select Excel File:</label>
      <input class="form-control" type="file" id="excel_file" name="excel_file" accept=".xlsx" required>
    </div>
  
    <div class="d-flex justify-content-between flex-wrap gap-2">
      <button type="button" class="btn btn-outline-primary btn-icon" onclick="previewExcel()">
        🔍 Preview Data
      </button>
      <button type="button" class="btn btn-success btn-icon" onclick="importExcel()">
        📤 Import to Database
      </button>
      <button>
      <a href="download_template.php" class="btn btn-secondary btn-icon">
        ⬇️ Download Template
      </a>
      </button>
    </div>
  </form>

  <div class="message text-success" id="msg"></div>
</div>

<div class="container table-container" id="previewArea"></div>

<script>
function getFormData() {
  const input = document.getElementById('excel_file');
  if (!input.files.length) {
    alert("Please select an Excel file first.");
    return null;
  }
  const formData = new FormData();
  formData.append("excel_file", input.files[0]);
  return formData;
}

function previewExcel() {
  const formData = getFormData();
  if (!formData) return;

  fetch('preview_excel.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.text())
  .then(data => {
    document.getElementById('previewArea').innerHTML = data;
    document.getElementById('msg').innerHTML = "✅ Preview loaded successfully.";
  })
  .catch(err => {
    console.error(err);
    document.getElementById('msg').innerHTML = "❌ Failed to preview data.";
  });
}

function importExcel() {
  const formData = getFormData();
  if (!formData) return;

  fetch('process_import.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.text())
  .then(data => {
    document.getElementById('msg').innerHTML = data;
    document.getElementById('previewArea').innerHTML = '';
  })
  .catch(err => {
    console.error(err);
    document.getElementById('msg').innerHTML = "❌ Failed to import data.";
  });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
