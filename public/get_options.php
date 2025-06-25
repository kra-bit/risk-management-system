<?php
require_once __DIR__ . '/../app/includes/connect.php'; // Include the database connection file

$tables = [
    'categories' => "SELECT id, name AS value FROM risk_categories",
    'objectives' => "SELECT id, name AS value FROM StrategicObjectives",
    'controls' => "SELECT id, description AS value FROM controls",
    'controlRatings' => "SELECT id, rating AS value FROM ControlRatings",
    'likelihoodLevels' => "SELECT id, level AS value FROM LikelihoodLevels",
    'impactLevels' => "SELECT id, level AS value FROM ImpactLevels",
    'treatmentOptions' => "SELECT id, option_name AS value FROM TreatmentOptions",
    'treatmentActions' => "SELECT id, strategy AS value FROM treatment_plans",
    'statuses' => "SELECT id, status AS value FROM RiskStatuses"
];

$response = [];

foreach ($tables as $key => $query) {
    $stmt = sqlsrv_query($conn, $query);
    $items = [];
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $items[] = $row;
    }
    $response[$key] = $items;
}

echo json_encode($response);
sqlsrv_close($conn);
?>
