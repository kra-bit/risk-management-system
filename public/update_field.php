<?php
require_once __DIR__ . '/../app/includes/connect.php';

$id = $_POST['id'];
$field = $_POST['field'];
$value = $_POST['value'];

// Whitelist fields
$allowed_fields = ['Objective', 'Description', 'Category', 'Causes', 'Consequence', 
'InherentLikelihood', 'InherentImpact', 'InherentScore', 'Controls', 'ControlRating', 
'ResidualLikelihood', 'ResidualImpact', 'ResidualScore', 'TreatmentOptions', 'TreatmentActions',
'Timeframe', 'RiskOwner', 'Status'];

if (!in_array($field, $allowed_fields)) {
    die("Invalid field");
}

// Special handling for date
if ($field == 'Timeframe') {
    $value = date('Y-m-d', strtotime($value));
}

$sql = "UPDATE StrategicRiskRegister SET $field = ? WHERE RiskID = ?";
$params = [$value, $id];
$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt) {
    echo "Updated";
} else {
    echo "Error: " . print_r(sqlsrv_errors(), true);
}
?>
