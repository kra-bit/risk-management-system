<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $riskIDs = $_POST['RiskID'] ?? [];
    $regIDs = $_POST['RegulationID'] ?? [];
    $statuses = $_POST['status'] ?? [];
    $remarks = $_POST['remarks'] ?? [];

    for ($i = 0; $i < count($riskIDs); $i++) {
        $riskID = trim($riskIDs[$i]);
        $regID = (int)$regIDs[$i];
        $status = trim($statuses[$i]);
        $remark = trim($remarks[$i] ?? '');
        $submittedBy = $_SESSION['username'];

        if (!empty($riskID) && $regID && !empty($status)) {
            $sql = "INSERT INTO ComplianceChecklist (RiskID, RegulationID, Status, Remarks, SubmittedBy)
                    VALUES (?, ?, ?, ?, ?)";
            $params = [$riskID, $regID, $status, $remark, $submittedBy];
            $stmt = sqlsrv_query($conn, $sql, $params);
            if ($stmt === false) {
                die(print_r(sqlsrv_errors(), true));
            }
        }
    }

    // Optional: log action
    require_once __DIR__ .'/../app/helpers/log_action.php';
    logAction("Submitted compliance checklist");

    // Redirect
    header("Location: ../coreui/compliance_checklist.php?success=1");
    exit();
} else {
    header("HTTP/1.1 405 Method Not Allowed");
    echo "Method not allowed.";
}
