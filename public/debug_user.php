<?php
require_once '../app/core/Database.php';
require_once '../config/config.php';

use App\Core\Database;

$db = Database::getInstance()->getConnection();
$email = 'admin@protrack.com';

$sql = "SELECT * FROM users WHERE email = :email";
$stmt = $db->prepare($sql);
$stmt->bindValue(':email', $email);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    echo "User found: " . $user['name'] . "\n";
    echo "Email: " . $user['email'] . "\n";
    echo "Hash: " . $user['password'] . "\n";
    echo "Role: " . $user['role'] . "\n";
    
    if (password_verify('admin123', $user['password'])) {
        echo "Password 'admin123' MATCHES the hash.\n";
    } else {
        echo "Password 'admin123' DOES NOT MATCH the hash.\n";
    }
} else {
    echo "User not found.\n";
}
