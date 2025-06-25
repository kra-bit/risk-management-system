<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('defaultFont', 'Helvetica');
$dompdf = new Dompdf($options);

$sql = "SELECT RTR.RiskID, R.Description, RTR.Strategy, RTR.ActionPlan, RTR.ResponsiblePerson, RTR.Deadline, RTR.ProgressStatus
        FROM RiskTreatmentPlans RTR
        JOIN StrategicRiskRegister R ON RTR.RiskID = R.RiskID
        ORDER BY RTR.Deadline ASC";
$stmt = sqlsrv_query($conn, $sql);

$html = '<h3>🛡 Residual Treatment Plans Report</h3>';
$html .= '<table border="1" cellspacing="0" cellpadding="4" width="100%">
<tr><th>Risk ID</th><th>Description</th><th>Strategy</th><th>Action Plan</th><th>Responsible</th><th>Deadline</th><th>Status</th></tr>';

while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
  $html .= "<tr>
    <td>{$row['RiskID']}</td>
    <td>{$row['Description']}</td>
    <td>{$row['Strategy']}</td>
    <td>{$row['ActionPlan']}</td>
    <td>{$row['ResponsiblePerson']}</td>
    <td>" . $row['Deadline']->format('Y-m-d') . "</td>
    <td>{$row['ProgressStatus']}</td>
  </tr>";
}
$html .= '</table>';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("residual_treatment_report.pdf", ["Attachment" => false]);
exit;
?>
