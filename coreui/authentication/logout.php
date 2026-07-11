<?php
require_once __DIR__ . '../../../app/helpers/log_action.php';

logAction("Logged out ");

session_start();
session_unset();
session_destroy();
header("Location: ./login.php");
exit();
