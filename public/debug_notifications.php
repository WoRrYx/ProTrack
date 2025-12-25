<?php
require_once '../app/core/Database.php';
require_once '../config/config.php';

use App\Core\Database;

try {
    $db = Database::getInstance()->getConnection();
    echo "Database Connected.<br>";
    
    $sql = "SELECT * FROM notifications LIMIT 1";
    $stmt = $db->query($sql);
    echo "Table 'notifications' exists.<br>";
    
    $count = $stmt->rowCount();
    echo "Notifications count: $count<br>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
