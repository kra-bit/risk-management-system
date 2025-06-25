<?php
require_once __DIR__ . '/../connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $IncidentID   = $_POST['IncidentID'];
    $IncidentDate = $_POST['IncidentDate'];
    $Description  = $_POST['Description'];
    $Department   = $_POST['Department'];
    $Severity     = $_POST['Severity'];
    $RootCause    = $_POST['RootCause'] ?? null; // Optional field

    $sql = "
      UPDATE Incidents
      SET IncidentDate = ?, Description = ?, Department = ?, Severity = ?, RootCause = ?
      WHERE IncidentID = ?
    ";

    $params = [$IncidentDate, $Description, $Department, $Severity, $RootCause, $IncidentID];
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    // Log and redirect
    require_once 'log_action.php';
    logAction("Updated incident ID: $IncidentID");

    header("Location: incident_list.php?updated=1");
    exit;
}
