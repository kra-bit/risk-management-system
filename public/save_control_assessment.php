<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ .'/../app/auth/check_login.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ratings = $_POST['rating'] ?? [];
    $effectiveness = $_POST['effectiveness'] ?? [];
    $comments = $_POST['comment'] ?? [];
    $reviewers = $_POST['reviewer'] ?? [];
    $dates = $_POST['date'] ?? [];

    $imported = 0;
    $skipped = 0;

    echo "<h3>🛠️ Processing Control Assessments...</h3><ul>";

    foreach ($ratings as $riskID => $rating) {
        if (empty($riskID) || empty($rating)) {
            echo "<li>⚠️ Skipped empty row or missing RiskID.</li>";
            $skipped++;
            continue;
        }

        $percent = $effectiveness[$riskID] ?? '';
        $comment = $comments[$riskID] ?? '';
        $reviewer = $reviewers[$riskID] ?? '';
        $date = $dates[$riskID] ?? date('Y-m-d');

        $sql = "UPDATE StrategicRiskRegister
                SET ControlRating = ?, ControlEffectiveness = ?, ControlAssessmentComments = ?, 
                ControlReviewer = ?, ControlReviewDate = ?
                WHERE RiskID = ?";
        $params = [$rating, $percent, $comment, $reviewer,$date, $riskID];

        $stmt = sqlsrv_query($conn, $sql, $params);
        if ($stmt === false) {
            echo "<li>❌ RiskID $riskID - Error: ";
            print_r(sqlsrv_errors());
            echo "</li>";
            $skipped++;
        } else {
            header('Location:../coreui/controls_dashboard.php?success=1');
            echo "<li>✅ RiskID $riskID - Updated successfully</li>";
            $imported++;
        }
    }

    echo "</ul>";
    echo "<div><strong>Result:</strong> $imported updated, $skipped skipped.</div>";
    echo "<a href='../coreui/assess_controls.php' class='btn btn-primary mt-3'>⬅️ Back to Assessment</a>";
}
?>
