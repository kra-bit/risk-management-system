<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';
header('Content-Type: application/json');

// Get JSON input
$input = json_decode(file_get_contents("php://input"), true);

if (!$input || !isset($input['RiskID'], $input['type'], $input['likelihood'], $input['impact'])) {
    echo json_encode(["success" => false, "message" => "Invalid input"]);
    exit;
}

$riskID = $input['RiskID'];
$type = $input['type'];
$likelihood = (int)$input['likelihood'];
$impact = (int)$input['impact'];
$score = $likelihood * $impact;

// Determine which fields to update
if ($type === 'inherent') {
    $sql = "UPDATE StrategicRiskRegister
            SET InherentLikelihood = ?, InherentImpact = ?, InherentScore = ?
            WHERE RiskID = ?";
} elseif ($type === 'residual') {
    $sql = "UPDATE StrategicRiskRegister
            SET ResidualLikelihood = ?, ResidualImpact = ?, ResidualScore = ?
            WHERE RiskID = ?";
} else {
    echo json_encode(["success" => false, "message" => "Invalid type"]);
    exit;
}

$params = [$likelihood, $impact, $score, $riskID];
$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt) {
    echo json_encode(["success" => true, "score" => $score]);
} else {
    echo json_encode(["success" => false, "error" => sqlsrv_errors()]);
}
