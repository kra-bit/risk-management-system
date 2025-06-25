<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../vendor/autoload.php'; // Composer autoload

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$sql = "SELECT id, username, page, action, timestamp FROM audit_logs_sql ORDER BY timestamp DESC";
$stmt = sqlsrv_query($conn, $sql);

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Audit Logs');

$headers = ['LogID', 'Username', 'Module', 'Action', 'Timestamp'];
$sheet->fromArray($headers, NULL, 'A1');

$row = 2;
while ($data = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $sheet->setCellValue("A{$row}", $data['id']);
    $sheet->setCellValue("B{$row}", $data['username']);
    $sheet->setCellValue("C{$row}", $data['page']);
    $sheet->setCellValue("D{$row}", $data['action']);
    $sheet->setCellValue("E{$row}", $data['timestamp']->format('Y-m-d H:i:s'));
    $row++;
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Audit_Logs.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
