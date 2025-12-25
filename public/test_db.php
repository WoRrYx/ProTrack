<?php
// Quick database connection test
$host = 'localhost';
$dbname = 'protrack_db';
$username = 'root';
$password = '';

try {
    $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password);
    echo "<h1 style='color:green'>✓ Database Connected Successfully!</h1>";
    echo "<p>Database: $dbname</p>";
    
    // Test if users table exists
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "<h2>Tables in database:</h2><ul>";
    foreach($tables as $table) {
        echo "<li>$table</li>";
    }
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "<h1 style='color:red'>✗ Database Connection Failed!</h1>";
    echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
    echo "<h3>Possible solutions:</h3>";
    echo "<ul>";
    echo "<li>Make sure XAMPP MySQL service is running</li>";
    echo "<li>Check if database 'protrack_db' exists in phpMyAdmin</li>";
    echo "<li>Verify username and password are correct</li>";
    echo "</ul>";
}
?>
