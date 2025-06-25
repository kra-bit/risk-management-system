<?php
ini_set('memory_limit', '512M'); // Increase memory for large PDFs

require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Set Dompdf options
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isPhpEnabled', false); // extra security
$options->set('defaultFont', 'Arial');

$dompdf = new Dompdf($options);

// Fetch audit logs
$sql = "SELECT id, username, page, action, timestamp FROM audit_logs_sql ORDER BY timestamp DESC";
$stmt = sqlsrv_query($conn, $sql);

ob_start();
?>

<!DOCTYPE html>
<html>
<head>
  <style>
    body { font-family: Arial, sans-serif; font-size: 12px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #333; padding: 6px; text-align: left; }
    th { background-color: #f2f2f2; }
    h3 { text-align: center; margin-bottom: 10px; }
    tr:nth-child(even) { background-color: #f9f9f9; }
    .page-break { page-break-after: always; }
  </style>
</head>
<body>
  <h3>📋 Audit Log Report</h3>
  <table>
    <thead>
      <tr>
        <th>Log ID</th>
        <th>User</th>
        <th>Module</th>
        <th>Action</th>
        <th>Timestamp</th>
      </tr>
    </thead>
    <tbody>
    <?php 
    $count = 0;
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): 
      $count++;
    ?>
      <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['username']) ?></td>
        <td><?= htmlspecialchars($row['page']) ?></td>
        <td><?= htmlspecialchars($row['action']) ?></td>
        <td><?= $row['timestamp'] ? $row['timestamp']->format('Y-m-d H:i:s') : '' ?></td>
      </tr>
      <?php if ($count % 40 === 0): ?>
        </tbody></table>
        <div class="page-break"></div>
        <table><tbody>
      <?php endif; ?>
    <?php endwhile; ?>
    </tbody>
  </table>
</body>
</html>

<?php
$html = ob_get_clean();

// Render to PDF
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("Audit_Logs.pdf", ["Attachment" => true]);
exit;
