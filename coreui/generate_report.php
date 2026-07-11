<?php
ini_set('memory_limit', '512M'); // or '1024M' if needed

require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/auth/check_login.php';

use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$reportType = $_POST['report_type'] ?? '';
$format = $_POST['format'] ?? '';

if (!$reportType || !$format) {
    die('❌ Invalid request.');
}

switch ($reportType) {
    case 'risk_register':
        $query = "SELECT RiskID, Objective, Description, Category, Causes, Consequence, InherentLikelihood,
                  InherentImpact, InherentScore, Controls, ControlRating, ResidualLikelihood, ResidualImpact, 
                  ResidualScore, TreatmentOptions, TreatmentActions, Timeframe, RiskOwner, Status FROM StrategicRiskRegister";
        $title = "Strategic Risk Register";
        break;
    case 'risk_matrix':
        $query = "SELECT RiskID, Description, InherentLikelihood, InherentImpact, InherentScore, ResidualLikelihood, ResidualImpact, ResidualScore FROM StrategicRiskRegister";
        $title = "Risk Assessment Matrix";
        break;
    case 'control_assessment':
        $query = "SELECT RiskID, Controls, ControlRating FROM StrategicRiskRegister";
        $title = "Control Assessment Summary";
        break;
    case 'treatment_plans':
        $query = "SELECT RiskID, TreatmentOptions, TreatmentActions, Timeframe, RiskOwner, Status FROM StrategicRiskRegister";
        $title = "Treatment Plans";
        break;
    case 'compliance_checklist':
        $query = "SELECT cc.RiskID, srr.Description AS RiskDescription,
        reg.RegulationName, reg.Authority, cc.Status, cc.Remarks, cc.SubmittedBy, cc.SubmittedAt
        FROM ComplianceChecklist cc
        JOIN StrategicRiskRegister srr ON cc.RiskID = srr.RiskID
        JOIN Regulations reg ON cc.RegulationID = reg.RegulationID
        ORDER BY cc.SubmittedAt DESC";
        $title = "Compliance Checklist";
        break;
    case 'regulatory_gaps':
        $query = "SELECT r.RegulationID, r.RegulationName, r.Authority, r.RequirementType
        FROM Regulations r
        LEFT JOIN RiskRegulationMapping m ON r.RegulationID = m.RegulationID
        WHERE m.RegulationID IS NULL
        ORDER BY r.RegulationName";
        /*$query = "SELECT s.RiskID, s.Description, s.RiskOwner, s.Category
        FROM StrategicRiskRegister s
        LEFT JOIN RiskRegulationMapping m ON s.RiskID = m.RiskID
        WHERE m.RiskID IS NULL";*/
        /*$query = "
        SELECT r.RegulationID, r.RegulationName, r.Authority, r.RequirementType,
        NULL AS RiskID, NULL AS RiskDescription, NULL AS RiskOwner, NULL AS Category
        FROM Regulations r
        LEFT JOIN RiskRegulationMapping m ON r.RegulationID = m.RegulationID
        WHERE m.RegulationID IS NULL
        UNION ALL";*/
        $title = "Regulatory Gaps Report";
        break;
    case 'incident_log':
        $query = "SELECT IncidentID, RiskID, IncidentDate, Description, Department, ReportedBy, Severity 
        FROM Incidents";
        $title = "Incident Log";
        break;
    default:
        die('❌ Unknown report type.');
}

$stmt = sqlsrv_query($conn, $query);
if (!$stmt) {
    die("❌ Query failed.");
}

$headers = [];
$data = [];
while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    if (empty($headers)) $headers = array_keys($row);
    $data[] = $row;
}

if ($format === 'pdf') {
    ob_start();
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body {
                font-family: Arial, sans-serif;
                font-size: 9px;
            }
            h3 {
                text-align: center;
                margin-bottom: 10px;
            }
            table {
                width: 100%;
                border-collapse: collapse;
            }
            th, td {
                border: 1px solid #999;
                padding: 4px;
                word-break: break-word;
                white-space: pre-wrap;
                font-size: 9px;
                vertical-align: top;
            }
            thead {
                background-color: #f2f2f2;
            }
        </style>
    </head>
    <body>

    <h3><?= htmlspecialchars($title) ?></h3>
    <table>
        <thead>
        <tr>
            <?php foreach ($headers as $head): ?>
                <th><?= htmlspecialchars($head) ?></th>
            <?php endforeach; ?>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($data as $row): ?>
            <tr>
                <?php foreach ($headers as $h): ?>
                    <?php
                    $value = isset($row[$h]) ? $row[$h] : '';
                    if ($value instanceof DateTime) {
                        $output = $value->format('Y-m-d');
                    } else {
                        $output = htmlspecialchars((string)$value);
                    }
                    ?>
                    <td><?= $output ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    </body>
    </html>
    <?php
    $html = ob_get_clean();

    try {
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape'); // or portrait if needed
        $dompdf->render();

        header("Content-Type: application/pdf");
        $dompdf->stream($title . ".pdf", ["Attachment" => false]); // true to force download
    } catch (\Exception $e) {
        die("❌ DomPDF Error: " . $e->getMessage());
    }
    exit();
}


if ($format === 'excel') {
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    // Set headers
foreach ($headers as $colIndex => $header) {
    $sheet->setCellValue([$colIndex + 1, 1], $header);
}

// Fill data rows
$rowNum = 2;
foreach ($data as $row) {
    foreach ($headers as $colIndex => $h) {
        $sheet->setCellValue([$colIndex + 1, $rowNum], $row[$h]);
    }
    $rowNum++;
}
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment; filename=\"$title.xlsx\"");
    $writer = new Xlsx($spreadsheet);
    $writer->save("php://output");
    exit();
}
?>

