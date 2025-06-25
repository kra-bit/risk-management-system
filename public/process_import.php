<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../vendor/autoload.php'; // PhpSpreadsheet autoloader

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Shared\Date;

if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== UPLOAD_ERR_OK) {
    die("❌ No Excel file uploaded.");
}

$tmpFile = $_FILES['excel_file']['tmp_name'];

try {
    $spreadsheet = IOFactory::load($tmpFile);
    $sheet = $spreadsheet->getActiveSheet();
    $highestRow = $sheet->getHighestRow();
    $highestCol = Coordinate::columnIndexFromString($sheet->getHighestColumn());

    $imported = 0;
    $skipped = 0;

    for ($i = 2; $i <= $highestRow; $i++) {
        $row = [];

        for ($col = 1; $col <= $highestCol; $col++) {
            $cell = $sheet->getCell(Coordinate::stringFromColumnIndex($col) . $i);
            $value = $cell->getValue();

            // Timeframe column is 17 (Q)
            if ($col === 17) {
                try {
                    if (is_numeric($value)) {
                        $value = Date::excelToDateTimeObject($value)->format('Y-m-d');
                    } elseif (!empty($value)) {
                        $value = (new DateTime($value))->format('Y-m-d');
                    }
                } catch (Exception $e) {
                    $value = null;
                }
            }

            $row[] = trim((string)$value);
        }

        if (empty($row[0])) {
            echo "<div style='color:orange;'>⚠️ Skipped row $i: Missing RiskID.</div>";
            $skipped++;
            continue;
        }

        $riskID = $row[0];

        $check = sqlsrv_query($conn, "SELECT RiskID FROM StrategicRiskRegister WHERE RiskID = ?", [$riskID]);
        if (sqlsrv_fetch_array($check)) {
            echo "<div style='color:orange;'>⚠️ Skipped row $i: Duplicate RiskID $riskID.</div>";
            $skipped++;
            continue;
        }

        $sql = "INSERT INTO StrategicRiskRegister (
            RiskID, Objective, Description, Category, Causes, Consequence,
            InherentLikelihood, InherentImpact, InherentScore,
            Controls, ControlRating, ResidualLikelihood, ResidualImpact, ResidualScore,
            TreatmentOptions, TreatmentActions, Timeframe, RiskOwner, Status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $params = [
            $row[0] ?? '',
            $row[1] ?? '',
            $row[2] ?? '',
            $row[3] ?? '',
            $row[4] ?? '',
            $row[5] ?? '',
            $row[6] ?? '',
            $row[7] ?? '',
            $row[8] ?? '',
            $row[9] ?? '',
            $row[10] ?? '',
            $row[11] ?? '',
            $row[12] ?? '',
            $row[13] ?? '',
            $row[14] ?? '',
            $row[15] ?? '',
            $row[16] ?? '',
            $row[17] ?? '',
            $row[18] ?? '',
        ];

        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            $skipped++;
            echo "<div style='color:red;'>❌ Error inserting row $i: " . print_r(sqlsrv_errors(), true) . "</div>";
        } else {
            $imported++;
        }
    }

    echo "<div style='color:green;'>✅ Import complete. $imported rows added, $skipped skipped.</div>";

} catch (Exception $e) {
    echo "<div style='color:red;'>❌ Import failed: " . htmlspecialchars($e->getMessage()) . "</div>";
}

sqlsrv_close($conn);
