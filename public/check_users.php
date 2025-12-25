<?php
// Check users in database
require_once '../config/config.php';

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->query("SELECT id, name, email, role FROM users ORDER BY id");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h1>Users in Database</h1>";
    
    if (empty($users)) {
        echo "<p style='color:red'>⚠️ No users found in database!</p>";
        echo "<p>You need to create users first. The default password for seeded users is usually <code>123456</code></p>";
    } else {
        echo "<table border='1' style='border-collapse:collapse; width:100%'>";
        echo "<tr style='background:#eee'><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Default Password (if seeded)</th></tr>";
        foreach($users as $user) {
            echo "<tr>";
            echo "<td>{$user['id']}</td>";
            echo "<td>{$user['name']}</td>";
            echo "<td><strong>{$user['email']}</strong></td>";
            echo "<td>{$user['role']}</td>";
            echo "<td>123456</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "<br><p><strong>Use any of the above emails with password: 123456</strong></p>";
    }
    
} catch (PDOException $e) {
    echo "<h1 style='color:red'>Database Error</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>
