<?php
require_once __DIR__ . '/../../app/includes/connect.php';

function logAction($action, $page = null) {
    if (!isset($_SESSION)) session_start();

    $username = $_SESSION['username'] ?? 'Guest';
    $ip = $_SERVER['REMOTE_ADDR'];
    $page = $page ?? basename($_SERVER['PHP_SELF']);

    $sql = "INSERT INTO audit_logs_sql (username, action, page, ip_address) VALUES (?, ?, ?, ?)";
    $params = [$username, $action, $page, $ip];

    $stmt = sqlsrv_query($GLOBALS['conn'], $sql, $params);
    if ($stmt === false) {
        error_log(print_r(sqlsrv_errors(), true)); // Optional debug
    }
}
