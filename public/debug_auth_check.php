<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/core/Database.php';

use App\Core\Database;

$db = Database::getInstance()->getConnection();

echo "Checking Users...\n";
$stmt = $db->query("SELECT id, name, email, password, role FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($users as $user) {
    echo "ID: " . $user['id'] . " | Name: " . $user['name'] . " | Email: " . $user['email'] . "\n";
    echo "Hash Length: " . strlen($user['password']) . "\n";
    echo "Hash: " . $user['password'] . "\n";
    
    // Test 'admin123'
    if (password_verify('admin123', $user['password'])) {
        echo "[MATCH] Password is 'admin123'\n";
    } else {
        echo "[NO MATCH] Password is NOT 'admin123'\n";
    }
    echo "------------------------------------------------\n";
}

echo "\nTest Hashing:\n";
$test = "123456";
$hash = password_hash($test, PASSWORD_DEFAULT);
echo "Hash of '123456': $hash\n";
if (password_verify($test, $hash)) {
    echo "Verification Working.\n";
} else {
    echo "Verification FAILED.\n";
}
