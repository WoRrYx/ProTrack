<?php
// Diagnostic test file
echo "<h1>PHP Test File</h1>";
echo "<p>If you see this, PHP is working correctly!</p>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Current time: " . date('Y-m-d H:i:s') . "</p>";

// Test autoload path
$testPath = __DIR__ . '/../app/';
echo "<p>App directory path: " . realpath($testPath) . "</p>";
echo "<p>App directory exists: " . (file_exists($testPath) ? 'YES' : 'NO') . "</p>";

// Test config
$configPath = __DIR__ . '/../config/config.php';
echo "<p>Config path: " . realpath($configPath) . "</p>";
echo "<p>Config exists: " . (file_exists($configPath) ? 'YES' : 'NO') . "</p>";

if (file_exists($configPath)) {
    require_once $configPath;
    echo "<p>Config loaded successfully!</p>";
    echo "<p>URLROOT: " . (defined('URLROOT') ? URLROOT : 'NOT DEFINED') . "</p>";
    echo "<p>DB_NAME: " . (defined('DB_NAME') ? DB_NAME : 'NOT DEFINED') . "</p>";
}

phpinfo();
?>
