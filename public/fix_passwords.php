<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/core/Database.php';

use App\Core\Database;

$db = Database::getInstance()->getConnection();

echo "Resetting all passwords to '123456'...<br>\n";

$password = '123456';
$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "UPDATE users SET password = :password";
$stmt = $db->prepare($sql);
$success = $stmt->execute([':password' => $hash]);

if ($success) {
    echo "Success! All passwords are now '123456'.\n";
} else {
    echo "Failed to update passwords.\n";
}
