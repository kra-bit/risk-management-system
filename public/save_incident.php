<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $RiskID        = $_POST['RiskID'] ?? '';
    $IncidentDate  = $_POST['IncidentDate'] ?? '';
    $Description   = $_POST['Description'] ?? '';
    $Department    = $_POST['Department'] ?? '';
    $ReportedBy    = $_POST['ReportedBy'] ?? $_SESSION['username'];
    $Severity      = $_POST['Severity'] ?? 'Medium';
    $RootCause     = $_POST['RootCause'] ?? null; // Optional field

    if (empty($RiskID) || empty($IncidentDate) || empty($Description)) {
        die("⚠ Missing required fields.");
    }

    $sql = "INSERT INTO Incidents (RiskID, IncidentDate, Description, Department, ReportedBy, Severity, RootCause)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $params = [$RiskID, $IncidentDate, $Description, $Department, $ReportedBy, $Severity, $RootCause];
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    // Log and redirect
    require_once __DIR__ .'/../app/helpers/log_action.php';
    logAction("Submitted new incident report for Risk ID: $RiskID");

    header("Location: incident_list.php?success=1");
    exit;
} else {
    http_response_code(405);
    echo "Method not allowed.";
}
