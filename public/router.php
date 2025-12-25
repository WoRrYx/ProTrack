<?php
// router.php - Router for PHP built-in server

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// If the request is for an actual file or directory, serve it directly
if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    return false; // Let PHP serve the file directly
}

// Otherwise, route everything through index.php
$_GET['url'] = ltrim($uri, '/');
require_once __DIR__ . '/index.php';
