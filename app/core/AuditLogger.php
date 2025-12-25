<?php
// app/core/AuditLogger.php
namespace App\Core;

use App\Core\Database;
use PDO;

class AuditLogger {
    
    public static function log($action, $target_entity, $target_id, $details = null) {
        if (!isset($_SESSION['user_id'])) {
            return; // Or log as 'system' / 'guest'
        }

        try {
            $db = Database::getInstance()->getConnection();
            
            $sql = "INSERT INTO audit_logs (user_id, action, target_entity, target_id, details, ip_address) 
                    VALUES (:user_id, :action, :target_entity, :target_id, :details, :ip_address)";
            
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':user_id', $_SESSION['user_id']);
            $stmt->bindValue(':action', $action);
            $stmt->bindValue(':target_entity', $target_entity);
            $stmt->bindValue(':target_id', $target_id);
            $stmt->bindValue(':details', $details ? json_encode($details) : null);
            $stmt->bindValue(':ip_address', $_SERVER['REMOTE_ADDR'] ?? null);
            
            $stmt->execute();
        } catch (\PDOException $e) {
            // checking error log might be good, but don't stop execution
            error_log("Audit Log Failed: " . $e->getMessage());
        }
    }
}
