<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ .'/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$sql = "SELECT RTR.RiskID, R.Description, RTR.Strategy, RTR.ActionPlan, RTR.ResponsiblePerson, RTR.Deadline, RTR.ProgressStatus
        FROM RiskTreatmentPlans RTR
        JOIN StrategicRiskRegister R ON RTR.RiskID = R.RiskID
        ORDER BY RTR.Deadline ASC";
$stmt = sqlsrv_query($conn, $sql);

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Treatment Plans');

$sheet->fromArray(['Risk ID', 'Description', 'Strategy', 'Action Plan', 'Responsible', 'Deadline', 'Status'], null, 'A1');

$rowNum = 2;
while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
  $sheet->fromArray([
    $row['RiskID'],
    $row['Description'],
    $row['Strategy'],
    $row['ActionPlan'],
    $row['ResponsiblePerson'],
    $row['Deadline']->format('Y-m-d'),
    $row['ProgressStatus']
  ], null, 'A' . $rowNum++);
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="residual_treatment_report.xlsx"');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
