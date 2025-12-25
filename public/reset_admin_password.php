<?php
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../config/config.php';

use App\Core\Database;

try {
    $db = Database::getInstance()->getConnection();
    
    $email = 'admin@protrack.com';
    $password = '123456';
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Check if user exists
    $stmt = $db->prepare("SELECT id FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    
    if ($stmt->rowCount() > 0) {
        // Update
        $stmt = $db->prepare("UPDATE users SET password = :password WHERE email = :email");
        if ($stmt->execute([':password' => $hashed_password, ':email' => $email])) {
             echo "SUCCESS: Password for '$email' has been reset to '$password'.";
        } else {
             echo "ERROR: Could not update password.";
        }
    } else {
        // Create
        $stmt = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)");
        if($stmt->execute([
            ':name' => 'Super Admin',
            ':email' => $email,
            ':password' => $hashed_password,
            ':role' => 'admin'
        ])) {
             echo "SUCCESS: Created user '$email' with password '$password'.";
        } else {
             echo "ERROR: Could not create user.";
        }
    }

} catch (Exception $e) {
    echo "EXCEPTION: " . $e->getMessage();
}
