// public/update_schema_v2.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/core/Database.php';

use App\Core\Database;

try {
    $db = Database::getInstance()->getConnection();
    echo "Connected to database...\n";

    // 1. Audit Logs Table
    $sql = "CREATE TABLE IF NOT EXISTS audit_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        action VARCHAR(50) NOT NULL,
        target_entity VARCHAR(50) NOT NULL,
        target_id INT DEFAULT NULL,
        details TEXT,
        ip_address VARCHAR(45),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $db->exec($sql);
    echo "Created audit_logs table.\n";

    // 2. Project Requests Table (for Join Requests)
    $sql = "CREATE TABLE IF NOT EXISTS project_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        project_id INT NOT NULL,
        user_id INT NOT NULL,
        type ENUM('join_request', 'invite') NOT NULL,
        status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $db->exec($sql);
    echo "Created project_requests table.\n";

    // 3. Update Users Role Enum
    // Note: modifying ENUMs can be tricky in generic SQL, but standard MySQL works like this:
    // We need to check if 'committee_member' exists or just force update it.
    $sql = "ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'student', 'supervisor', 'committee_member') NOT NULL";
    $db->exec($sql);
    echo "Updated users role enum.\n";
    
    // 4. Update Project Members table to include user_id if not present
    // First check if column exists
    $checkSql = "SHOW COLUMNS FROM project_members LIKE 'user_id'";
    $stmt = $db->query($checkSql);
    if ($stmt->rowCount() == 0) {
        $sql = "ALTER TABLE project_members ADD COLUMN user_id INT DEFAULT NULL AFTER project_id";
        $db->exec($sql);
        $sql = "ALTER TABLE project_members ADD CONSTRAINT fk_pm_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL";
        $db->exec($sql);
         echo "Updated project_members table with user_id.\n";
    }

    echo "Database schema updated successfully!\n";

} catch (PDOException $e) {
    die("DB Error: " . $e->getMessage());
}
