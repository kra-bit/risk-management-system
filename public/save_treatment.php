<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $RiskID = $_POST['RiskID'];
  $Strategy = $_POST['Strategy'];
  $ActionPlan = $_POST['ActionPlan'];
  $ResponsiblePerson = $_POST['ResponsiblePerson'];
  $Deadline = $_POST['Deadline'];
  $ProgressStatus = $_POST['ProgressStatus'];

  $sql = "INSERT INTO RiskTreatmentPlans (RiskID, Strategy, ActionPlan, ResponsiblePerson, Deadline, ProgressStatus)
          VALUES (?, ?, ?, ?, ?, ?)";

  $params = [$RiskID, $Strategy, $ActionPlan, $ResponsiblePerson, $Deadline, $ProgressStatus];
  $stmt = sqlsrv_query($conn, $sql, $params);

  if ($stmt) {
    // ✅ If marked as Completed, update StrategicRiskRegister status
    if ($ProgressStatus === 'Completed') {
      $updateSQL = "UPDATE StrategicRiskRegister
                    SET ResidualStatus = 'Ready for Review',
                        ResidualRiskLastReviewed = GETDATE()
                    WHERE RiskID = ?";
      sqlsrv_query($conn, $updateSQL, [$RiskID]);
    }

    header("Location: treatment_list.php?success=1");
    exit;
  } else {
    die(print_r(sqlsrv_errors(), true));
  }
}
?>
