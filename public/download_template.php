<?php
require_once __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$headers = [
    'RiskID', 'Objective', 'Description', 'Category', 'Causes', 'Consequence', 'InherentLikelihood',
    'InherentImpact', 'InherentScore', 'Controls','ControlRating', 'ResidualLikelihood', 'ResidualImpact',
    'ResidualScore', 'TreatmentOption', 'TreatmentActions', 'Timeframe', 'RiskOwner', 'Status'
];

$sheet->fromArray($headers, NULL, 'A1');

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="StrategicRiskTemplate.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
