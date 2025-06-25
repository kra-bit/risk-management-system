<?php
require_once __DIR__ . '/../app/includes/connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['RiskID'])) {
    http_response_code(400);
    exit("❌ Invalid request.");
}

$RiskID = $_POST['RiskID'];
$sql = "DELETE FROM StrategicRiskRegister WHERE RiskID = ?";
$stmt = sqlsrv_query($conn, $sql, [$RiskID]);

if ($stmt) {
    echo "✅ Risk with ID $RiskID deleted successfully.";
} else {
    echo "❌ Failed to delete risk.";
}

sqlsrv_close($conn);
?>
