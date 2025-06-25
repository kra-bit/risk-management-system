<?php
session_start();
require_once __DIR__ . '/../../app/includes/connect.php'; // Database connection file

if (!isset($_SESSION['user_id'])) {
    header("Location: ./login.php");
    exit();
}

// Optional role-based gate
function require_role($role) {
    if ($_SESSION['role'] !== $role) {
        echo "<h3>⛔ Access Denied</h3>";
        exit();
    }
}
