<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Notification {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function createNotification($user_id, $message, $link = '#') {
        $sql = "INSERT INTO notifications (user_id, message, link) VALUES (:user_id, :message, :link)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $user_id);
        $stmt->bindValue(':message', $message);
        $stmt->bindValue(':link', $link);
        return $stmt->execute();
    }
    
    // Alias for createNotification
    public function addNotification($user_id, $message, $link = '#') {
        return $this->createNotification($user_id, $message, $link);
    }

    public function getUnreadNotifications($user_id) {
        $sql = "SELECT * FROM notifications WHERE user_id = :user_id AND is_read = 0 ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getAllNotifications($user_id) {
        $sql = "SELECT * FROM notifications WHERE user_id = :user_id ORDER BY created_at DESC LIMIT 20";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function markAsRead($notification_id) {
        $sql = "UPDATE notifications SET is_read = 1 WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $notification_id);
        return $stmt->execute();
    }

    public function markAllAsRead($user_id) {
        $sql = "UPDATE notifications SET is_read = 1 WHERE user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $user_id);
        return $stmt->execute();
    }
}
