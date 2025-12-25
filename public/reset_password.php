<?php
require_once '../app/core/Database.php';
require_once '../config/config.php';

use App\Core\Database;

$db = Database::getInstance()->getConnection();
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$email = 'admin@protrack.com';

$sql = "UPDATE users SET password = :password WHERE email = :email";
$stmt = $db->prepare($sql);
$stmt->bindValue(':password', $hashed_password);
$stmt->bindValue(':email', $email);

if ($stmt->execute()) {
    echo "Password for $email has been reset to: $password";
} else {
    echo "Failed to reset password.";
}
