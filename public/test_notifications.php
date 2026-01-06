<?php
// Test notifications endpoint directly
session_start();
require_once '../config/config.php';

// Set user session
$_SESSION['user_id'] = 2;
$_SESSION['user_role'] = 'supervisor';

// Disable errors display
error_reporting(E_ALL);
ini_set('display_errors', '0');

// Load autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// Clean output buffer
if (ob_get_length()) ob_clean();

try {
    $controller = new \App\Controllers\Notifications();
    $controller->getUnread();
} catch (\Throwable $e) {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
}
