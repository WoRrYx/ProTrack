<?php
session_start();
require_once '../config/config.php';

// Simulate being logged in as supervisor
$_SESSION['user_id'] = 2; // Assuming ID 2 is a supervisor
$_SESSION['user_role'] = 'supervisor';

// Simpleاختبار: انشاء response JSON مباشر
error_reporting(E_ALL);
ini_set('display_errors', '0');

if (ob_get_length()) ob_clean();

header('Content-Type: application/json');
echo json_encode([
    'status' => 'success',
    'message' => 'Supervisor test endpoint works!',
    'session_user' => $_SESSION['user_id']
]);
exit;
