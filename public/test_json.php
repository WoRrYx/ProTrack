<?php
// Test file to check if JSON responses work without errors

// Disable all output
error_reporting(E_ALL);
ini_set('display_errors', '0');
ob_start();

// Start session to simulate real environment
session_start();

// Clear any accidental output
if (ob_get_length()) ob_clean();

// Send JSON
header('Content-Type: application/json');
echo json_encode([
    'status' => 'success',
    'message' => 'JSON response works!',
    'timestamp' => date('Y-m-d H:i:s')
]);
exit;
