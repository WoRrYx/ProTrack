<?php
// public/index.php

// Error reporting - log errors but don't display them
// This prevents PHP warnings/notices from corrupting JSON responses
error_reporting(E_ALL);
ini_set('display_errors', '0');  // Don't display errors to browser
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');  // Log errors to file instead

// Start Session
session_start();

// Load Config
require_once '../config/config.php';

// Autoloading (Simple implementation)
spl_autoload_register(function ($class) {
    // Convert namespace to full file path
    // App\Core\Database -> ../app/core/Database.php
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

// Initialize Router
use App\Core\Router;

$app = new Router();
