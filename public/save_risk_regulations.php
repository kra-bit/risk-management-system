<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $riskID = isset($_POST['RiskID']) ? trim($_POST['RiskID']) : '';
    $regulations = isset($_POST['RegulationID']) ? $_POST['RegulationID'] : [];

    if (!empty($riskID) && is_array($regulations) && count($regulations) > 0) {
        foreach ($regulations as $regulationID) {
            $regulationID = (int)$regulationID;

            // Check if this mapping already exists
            $checkSQL = "SELECT MappingID FROM RiskRegulationMapping WHERE RiskID = ? AND RegulationID = ?";
            $check = sqlsrv_query($conn, $checkSQL, [$riskID, $regulationID]);

            if ($check === false) {
                die("❌ Query error: " . print_r(sqlsrv_errors(), true));
            }

            if (sqlsrv_has_rows($check)) {
                continue; // Mapping already exists, skip
            }

            // Insert the mapping
            $insertSQL = "INSERT INTO RiskRegulationMapping (RiskID, RegulationID) VALUES (?, ?)";
            $insert = sqlsrv_query($conn, $insertSQL, [$riskID, $regulationID]);

            if ($insert === false) {
                die("❌ Insert error: " . print_r(sqlsrv_errors(), true));
            }
        }

        // Optional: Audit logging
        require_once __DIR__ .'/../app/helpers/log_action.php';
        logAction("Mapped regulations to RiskID = $riskID");

        // Redirect with success
        header("Location: ../coreui/map_regulations.php?success=1&RiskID=$riskID");
        exit;

    } else {
        // Redirect with error
        header("Location: ../coreui/map_regulations.php?error=1");
        exit;
    }
} else {
    // Invalid access
    http_response_code(405);
    echo "Method Not Allowed";
}
