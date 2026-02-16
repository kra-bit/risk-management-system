<?php
// Enable error reporting (only for development)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Set header to return JSON
header('Content-Type: application/json');

require_once __DIR__ . '/../app/includes/connect.php'; // Include the database connection file
require_once __DIR__ . '/../app/auth/functions.php'; // Include the functions file 

// Read and decode incoming JSON
$data = json_decode(file_get_contents("php://input"), true);

// Validate JSON structure
if (!is_array($data)) {
    echo json_encode(['success' => false, 'error' => 'Invalid JSON input']);
    exit;
}

// Defensive coding: check if all required fields exist
$requiredFields = ['Objective', 'Description', 'Category', 'Causes', 'Consequence', 
'InherentLikelihood', 'InherentImpact', 'InherentScore', 'Timeframe'];
foreach ($requiredFields as $field) {
    if (!isset($data[$field])) {
        echo json_encode(['success' => false, 'error' => "Missing field: $field"]);
        exit;
    }
}

$sql = "INSERT INTO StrategicRiskRegister (
    RiskID, Objective, Description, Category, Causes, Consequence, 
    InherentLikelihood, InherentImpact, InherentScore, Timeframe
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

// Prepare parameters for the SQL query
// Ensure all parameters are properly sanitized and escaped
$params = [
    $data['RiskID'] = generateNextRiskID($conn),
    $data['Objective'],
    $data['Description'],
    $data['Category'],
    $data['Causes'],
    $data['Consequence'],
    $data['InherentLikelihood'],
    $data['InherentImpact'],
    $data['InherentScore'],
    $data['Timeframe']
];

$params = array_values($data);
$params[9] = date_create_from_format('Y-m-d', $params[9]);

$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt === false) {
    // Collect and return detailed SQL Server errors
    $errors = sqlsrv_errors();
    echo json_encode(['success' => false, 'error' => $errors]);
} else {
    echo json_encode(['success' => true, 'message' => 'Risk successfully submitted']);
}

sqlsrv_close($conn);
?>
