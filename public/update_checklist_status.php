<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ .'/../app/auth/check_login.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $checklistID = (int)$_POST['ChecklistID'];
    $status = trim($_POST['Status']);
    $remarks = trim($_POST['Remarks']);

    $sql = "UPDATE ComplianceChecklist
            SET Status = ?, Remarks = ?
            WHERE ChecklistID = ?";
    $stmt = sqlsrv_query($conn, $sql, [$status, $remarks, $checklistID]);

    if ($stmt) {
        require_once __DIR__ . '/../app/helpers/log_action.php';
        logAction("Updated compliance checklist ID $checklistID to '$status'");

        header("Location: ../coreui/view_compliance_checklist.php?updated=1");
        exit;
    } else {
        die(print_r(sqlsrv_errors(), true));
    }
} else {
    echo "Invalid request.";
}
