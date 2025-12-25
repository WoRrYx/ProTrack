<?php
require_once '../app/core/Database.php';
require_once '../config/config.php';

use App\Core\Database;

$db = Database::getInstance()->getConnection();

try {
    $sql = "ALTER TABLE projects ADD COLUMN feedback TEXT DEFAULT NULL AFTER description";
    $db->exec($sql);
    echo "Successfully added 'feedback' column to 'projects' table.";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "Column 'feedback' already exists.";
    } else {
        echo "Error adding column: " . $e->getMessage();
    }
}
