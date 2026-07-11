<?php
session_start();
//require_once __DIR__ . '/../app/includes/connect.php'; // Adjust the path as necessary
//require_once __DIR__ . '/../../app/auth/check_login.php';

// If not logged in, show login screen
header("Location: ./coreui/authentication/login.php");
exit;
