<?php
// app/models/Issue.php
namespace App\Models;

use App\Core\Database;
use PDO;

class Issue {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function reportIssue($data) {
        $sql = "INSERT INTO project_issues 
                (project_id, reported_by, issue_type, priority, title, description) 
                VALUES (:project_id, :reported_by, :issue_type, :priority, :title, :description)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':project_id', $data['project_id'] ?? null);
        $stmt->bindValue(':reported_by', $data['reported_by']);
        $stmt->bindValue(':issue_type', $data['issue_type']);
        $stmt->bindValue(':priority', $data['priority']);
        $stmt->bindValue(':title', $data['title']);
        $stmt->bindValue(':description', $data['description']);
        
        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function getAllIssues() {
        $sql = "SELECT i.*, 
                u.name as reported_by_name,
                p.title as project_title,
                a.name as assigned_to_name
                FROM project_issues i
                JOIN users u ON i.reported_by = u.id
                LEFT JOIN projects p ON i.project_id = p.id
                LEFT JOIN users a ON i.assigned_to = a.id
                ORDER BY 
                    FIELD(i.priority, 'critical', 'high', 'medium', 'low'),
                    i.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getIssuesByProject($project_id) {
        $sql = "SELECT i.*, u.name as reported_by_name, a.name as assigned_to_name
                FROM project_issues i
                JOIN users u ON i.reported_by = u.id
                LEFT JOIN users a ON i.assigned_to = a.id
                WHERE i.project_id = :project_id
                ORDER BY i.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':project_id', $project_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getIssuesByUser($user_id) {
        $sql = "SELECT i.*, u.name as reported_by_name, p.title as project_title
                FROM project_issues i
                JOIN users u ON i.reported_by = u.id
                LEFT JOIN projects p ON i.project_id = p.id
                WHERE i.reported_by = :user_id OR i.assigned_to = :user_id
                ORDER BY i.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getIssueById($id) {
        $sql = "SELECT i.*, 
                u.name as reported_by_name,
                p.title as project_title,
                a.name as assigned_to_name
                FROM project_issues i
                JOIN users u ON i.reported_by = u.id
                LEFT JOIN projects p ON i.project_id = p.id
                LEFT JOIN users a ON i.assigned_to = a.id
                WHERE i.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateIssueStatus($id, $status, $resolution = null) {
        $sql = "UPDATE project_issues 
                SET status = :status, resolution = :resolution";
        
        if ($status == 'resolved' || $status == 'closed') {
            $sql .= ", resolved_at = NOW()";
        }
        
        $sql .= " WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':status', $status);
        $stmt->bindValue(':resolution', $resolution);
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    public function assignIssue($id, $assigned_to) {
        $sql = "UPDATE project_issues SET assigned_to = :assigned_to, status = 'in_progress' 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':assigned_to', $assigned_to);
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    public function addIssueComment($data) {
        $sql = "INSERT INTO issue_comments (issue_id, user_id, comment) 
                VALUES (:issue_id, :user_id, :comment)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':issue_id', $data['issue_id']);
        $stmt->bindValue(':user_id', $data['user_id']);
        $stmt->bindValue(':comment', $data['comment']);
        return $stmt->execute();
    }

    public function getIssueComments($issue_id) {
        $sql = "SELECT ic.*, u.name as user_name, u.role as user_role
                FROM issue_comments ic
                JOIN users u ON ic.user_id = u.id
                WHERE ic.issue_id = :issue_id
                ORDER BY ic.created_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':issue_id', $issue_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getIssueStats() {
        $sql = "SELECT 
                COUNT(*) as total_issues,
                SUM(CASE WHEN status = 'open' THEN 1 ELSE 0 END) as open_issues,
                SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_issues,
                SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) as resolved_issues,
                SUM(CASE WHEN status = 'closed' THEN 1 ELSE 0 END) as closed_issues,
                SUM(CASE WHEN priority = 'critical' THEN 1 ELSE 0 END) as critical_issues
                FROM project_issues";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
