<?php
require_once __DIR__ . '/../app/includes/connect.php';

$sql = "SELECT RiskID, Description, InherentLikelihood, InherentImpact FROM StrategicRiskRegister";
$stmt = sqlsrv_query($conn, $sql);

if ($stmt === false) {
    http_response_code(500);
    echo json_encode(["error" => sqlsrv_errors()]);
    exit;
}

$risks = [];
while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $risks[] = $row;
}

header('Content-Type: application/json');
echo json_encode($risks);
