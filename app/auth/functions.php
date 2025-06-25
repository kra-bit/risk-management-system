<?php
require_once __DIR__ . '/../../app/includes/connect.php';

function getTotalUsers() {
    global $conn;
    $stmt = sqlsrv_query($conn, "SELECT COUNT(*) AS total FROM users");
    if ($stmt && $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row['total'];
    }
    return 0;
}

function getTotalRisks() {
    global $conn;
    $stmt = sqlsrv_query($conn, "SELECT COUNT(*) AS total FROM StrategicRiskRegister");
    if ($stmt && $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row['total'];
    }
    return 0;
}

function getTotalControls() {
    global $conn;
    $stmt = sqlsrv_query($conn, "SELECT COUNT(*) AS total FROM StrategicRiskRegister WHERE Controls IS NOT NULL");
    if ($stmt && $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row['total'];
    }
    return 0;
}

function getTotalRegulations() {
    global $conn;
    $stmt = sqlsrv_query($conn, "SELECT COUNT(*) AS total FROM Regulations");
    if ($stmt && $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row['total'];
    }
    return 0;
}

function getTotalComplianceChecklist() {
    global $conn;
    $sql = "SELECT COUNT(*) AS Total FROM ComplianceChecklist";
    $stmt = sqlsrv_query($conn, $sql);
    if ($stmt && ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))) {
        return $row['Total'];
    }
    return 0;
}

function getTotalIncidents() {
    global $conn;
    $result = sqlsrv_query($conn, "SELECT COUNT(*) AS total FROM Incidents");
    $row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
    return $row['total'] ?? 0;
}

function generateNextRiskID($conn) {
    $sql = "SELECT TOP 1 RiskID FROM StrategicRiskRegister WHERE RiskID LIKE 'RM-%' ORDER BY CAST(SUBSTRING(RiskID, 4, LEN(RiskID)) AS INT) DESC";
    $stmt = sqlsrv_query($conn, $sql);

    if ($stmt === false) {
        die("Failed to fetch latest RiskID: " . print_r(sqlsrv_errors(), true));
    }

    $latestID = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    if (!$latestID) {
        return "RM-001"; // start with RM-001 if none exists
    }

    $number = (int)substr($latestID['RiskID'], 3); // extract numeric part
    $nextNumber = str_pad($number + 1, 3, '0', STR_PAD_LEFT);

    return "RM-" . $nextNumber;
}

function getTotalRiskSources() {
    global $conn;
    $stmt = sqlsrv_query($conn, "SELECT COUNT(*) AS total FROM risk_sources");
    if ($stmt && $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row['total'];
    }
    return 0;
}

?>
