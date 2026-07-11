<?php
require_once __DIR__ . '/../app/includes/connect.php';

$fields = [
  'RiskID', 'Objective', 'Description', 'Category', 'Causes', 'Consequence', 'InherentLikelihood', 'InherentImpact',
  'InherentScore','Controls', 'ControlRating','ResidualLikelihood', 'ResidualImpact', 'ResidualScore', 'TreatmentOptions', 
  'TreatmentActions', 'Timeframe', 'RiskOwner', 'Status'
];

// Step 1: Validate all fields exist
$data = [];
foreach ($fields as $field) {
  if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
    die("Missing field: $field");
  }
  $data[$field] = trim($_POST[$field]);
}

// Step 2: Check for duplicate RiskID after collecting input
$check = sqlsrv_query($conn, "SELECT RiskID FROM StrategicRiskRegister WHERE RiskID = ?", [$data['RiskID']]);
if ($check === false) {
    die("Error checking duplicates: " . print_r(sqlsrv_errors(), true));
}
if (sqlsrv_fetch_array($check)) {
    die("RiskID already exists.");
}

// Step 3: Prepare SQL insert
$sql = "INSERT INTO StrategicRiskRegister (
    RiskID, Objective, Description, Category, Causes, Consequence, InherentLikelihood, InherentImpact, InherentScore,
    Controls, ControlRating, ResidualLikelihood, ResidualImpact, ResidualScore, TreatmentOptions, TreatmentActions, 
    Timeframe, RiskOwner, Status
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?,?,?)";

// Step 4: Prepare parameters (convert Timeframe to DateTime)
$params = array_values($data);
$params[16] = date_create_from_format('Y-m-d', $params[16]); // index 13 = Timeframe

// Step 5: Execute query
$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt === false) {
    die("Insert failed: " . print_r(sqlsrv_errors(), true));
}

echo "Success";
sqlsrv_close($conn);

file_put_contents("debug_post.txt", print_r($_POST, true));

?>
