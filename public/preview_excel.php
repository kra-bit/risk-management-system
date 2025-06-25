<?php
require_once __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== UPLOAD_ERR_OK) {
    die("<div class='alert alert-danger'>❌ No file uploaded.</div>");
}

$tmp = $_FILES['excel_file']['tmp_name'];

try {
    $spreadsheet = IOFactory::load($tmp);
    $sheet = $spreadsheet->getActiveSheet();
    $highestRow = $sheet->getHighestRow();
    $highestColIndex = Coordinate::columnIndexFromString($sheet->getHighestColumn());

    echo "<style>
    .preview-wrapper {
        margin-top: 20px;
        max-height: 400px;
        overflow-y: auto;
        overflow-x: auto;
        border: 1px solid #ccc;
    }
    table {
        border-collapse: collapse;
        width: 100%;
        min-width: 1200px; /* ensure enough space */
    }
    th, td {
        border: 1px solid #ccc;
        padding: 8px;
        font-size: 13px;
        text-align: left;
    }
    th {
        background-color: #f1f1f1;
        position: sticky;
        top: 0;
        z-index: 1;
    }
    td[contenteditable='true'] {
        background: #f9f9f9;
    }
   </style>";

   echo "<div class='preview-wrapper'>";
   echo "<table>";
   echo "<thead><tr>";

    // Read header row
    $headers = [];
    for ($col = 1; $col <= $highestColIndex; $col++) {
        $colLetter = Coordinate::stringFromColumnIndex($col);
        $header = $sheet->getCell($colLetter . '1')->getValue();
        $headers[] = $header;
        echo "<th>" . htmlspecialchars($header) . "</th>";
    }
    echo "</tr></thead><tbody>";

    // Read and display data rows
    for ($row = 2; $row <= $highestRow; $row++) {
        echo "<tr>";
        for ($col = 1; $col <= $highestColIndex; $col++) {
            $colLetter = Coordinate::stringFromColumnIndex($col);
            $cell = $sheet->getCell($colLetter . $row);
            $value = $cell->getValue();

            $headerName = strtolower(trim($headers[$col - 1]));

            // Format Timeframe if detected by header
            if ($headerName === 'timeframe') {
                try {
                    if (Date::isDateTime($cell) || is_numeric($value)) {
                        $value = Date::excelToDateTimeObject($value)->format('Y-m-d');
                    } elseif (preg_match('/\d{4}-\d{2}-\d{2}/', $value)) {
                        $value = (new DateTime($value))->format('Y-m-d');
                    }
                } catch (Exception $e) {
                    $value = "";
                }
            }

            echo "<td contenteditable='true'>" . htmlspecialchars($value ?? '') . "</td>";
        }
        echo "</tr>";
    }

    echo "</tbody></table>";
    echo "</div>";
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</div>";
}
?>