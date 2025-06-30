<?php
session_start();
require_once __DIR__ . '/../app/includes/connect.php'; // Adjust the path as necessary

// If already logged in, redirect to appropriate dashboard
if (isset($_SESSION['username']) && isset($_SESSION['role'])) {
    $role = $_SESSION['role'];
    if ($role === 'admin') {
        header('Location: ../public/admin_dashboard.php');
    } elseif ($role === 'analyst') {
        header('Location: ../public/analyst_dashboard.php');
    } elseif ($role === 'viewer') {
        header('Location: ../public/viewer_dashboard.php');
    } else {
        echo "Unknown role. Please contact system admin.";
    }
    exit;
}

// If not logged in, show login screen
header('Location: ../public/login.php');
exit;
