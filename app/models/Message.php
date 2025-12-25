<?php
// app/models/Message.php
namespace App\Models;

use App\Core\Database;
use PDO;

class Message {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function sendMessage($data) {
        $sql = "INSERT INTO messages (sender_id, receiver_id, project_id, subject, message, attachment_path) 
                VALUES (:sender_id, :receiver_id, :project_id, :subject, :message, :attachment_path)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':sender_id', $data['sender_id']);
        $stmt->bindValue(':receiver_id', $data['receiver_id']);
        $stmt->bindValue(':project_id', $data['project_id'] ?? null);
        $stmt->bindValue(':subject', $data['subject'] ?? null);
        $stmt->bindValue(':message', $data['message']);
        $stmt->bindValue(':attachment_path', $data['attachment_path'] ?? null);
        
        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function getConversation($user1_id, $user2_id, $project_id = null) {
        $sql = "SELECT m.*, 
                s.name as sender_name, s.role as sender_role,
                r.name as receiver_name, r.role as receiver_role
                FROM messages m
                JOIN users s ON m.sender_id = s.id
                JOIN users r ON m.receiver_id = r.id
                WHERE ((m.sender_id = :user1_id AND m.receiver_id = :user2_id) 
                    OR (m.sender_id = :user2_id_alt AND m.receiver_id = :user1_id_alt))";
        
        if ($project_id) {
            $sql .= " AND m.project_id = :project_id";
        }
        
        $sql .= " ORDER BY m.sent_at ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user1_id', $user1_id);
        $stmt->bindValue(':user2_id', $user2_id);
        $stmt->bindValue(':user2_id_alt', $user2_id);
        $stmt->bindValue(':user1_id_alt', $user1_id);
        if ($project_id) {
            $stmt->bindValue(':project_id', $project_id);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getInbox($user_id) {
        $sql = "SELECT m.*, 
                s.name as sender_name, s.role as sender_role
                FROM messages m
                JOIN users s ON m.sender_id = s.id
                WHERE m.receiver_id = :user_id
                ORDER BY m.sent_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSent($user_id) {
        $sql = "SELECT m.*, 
                r.name as receiver_name, r.role as receiver_role
                FROM messages m
                JOIN users r ON m.receiver_id = r.id
                WHERE m.sender_id = :user_id
                ORDER BY m.sent_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function markAsRead($message_id) {
        $sql = "UPDATE messages SET is_read = 1 WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $message_id);
        return $stmt->execute();
    }

    public function markConversationAsRead($user_id, $sender_id) {
        $sql = "UPDATE messages SET is_read = 1 
                WHERE receiver_id = :user_id AND sender_id = :sender_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $user_id);
        $stmt->bindValue(':sender_id', $sender_id);
        return $stmt->execute();
    }

    public function getUnreadCount($user_id) {
        $sql = "SELECT COUNT(*) as count FROM messages 
                WHERE receiver_id = :user_id AND is_read = 0";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    }

    public function getRecentContacts($user_id, $limit = 10) {
        $sql = "SELECT DISTINCT 
                CASE 
                    WHEN m.sender_id = :user_id THEN m.receiver_id 
                    ELSE m.sender_id 
                END as contact_id,
                u.name as contact_name,
                u.role as contact_role,
                MAX(m.sent_at) as last_message_time,
                (SELECT COUNT(*) FROM messages 
                 WHERE receiver_id = :user_id2 AND sender_id = u.id AND is_read = 0) as unread_count
                FROM messages m
                JOIN users u ON (u.id = CASE WHEN m.sender_id = :user_id3 THEN m.receiver_id ELSE m.sender_id END)
                WHERE m.sender_id = :user_id4 OR m.receiver_id = :user_id5
                GROUP BY contact_id, u.name, u.role
                ORDER BY last_message_time DESC
                LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $user_id);
        $stmt->bindValue(':user_id2', $user_id);
        $stmt->bindValue(':user_id3', $user_id);
        $stmt->bindValue(':user_id4', $user_id);
        $stmt->bindValue(':user_id5', $user_id);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
