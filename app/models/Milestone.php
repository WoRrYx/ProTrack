<?php
// app/models/Milestone.php
namespace App\Models;

use App\Core\Database;
use PDO;

class Milestone {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function createMilestone($data) {
        $sql = "INSERT INTO milestones (project_id, title, description, deadline, created_by) 
                VALUES (:project_id, :title, :description, :deadline, :created_by)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':project_id', $data['project_id']);
        $stmt->bindValue(':title', $data['title']);
        $stmt->bindValue(':description', $data['description']);
        $stmt->bindValue(':deadline', $data['deadline']);
        $stmt->bindValue(':created_by', $data['created_by']);
        
        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function getMilestonesByProject($project_id) {
        $sql = "SELECT m.*, 
                COUNT(d.id) as deliverables_count,
                u.name as created_by_name
                FROM milestones m
                LEFT JOIN deliverables d ON m.id = d.milestone_id
                LEFT JOIN users u ON m.created_by = u.id
                WHERE m.project_id = :project_id
                GROUP BY m.id
                ORDER BY m.deadline ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':project_id', $project_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMilestoneById($id) {
        $sql = "SELECT * FROM milestones WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateMilestoneStatus($id, $status) {
        $sql = "UPDATE milestones SET status = :status WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':status', $status);
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    public function updateMilestone($data) {
        $sql = "UPDATE milestones SET title = :title, description = :description, deadline = :deadline 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':title', $data['title']);
        $stmt->bindValue(':description', $data['description']);
        $stmt->bindValue(':deadline', $data['deadline']);
        $stmt->bindValue(':id', $data['id']);
        return $stmt->execute();
    }

    public function deleteMilestone($id) {
        $sql = "DELETE FROM milestones WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    public function getUpcomingDeadlines($days = 7) {
        $sql = "SELECT m.*, p.title as project_title, u.name as student_name
                FROM milestones m
                JOIN projects p ON m.project_id = p.id
                JOIN users u ON p.student_id = u.id
                WHERE m.deadline BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL :days DAY)
                AND m.status != 'completed'
                ORDER BY m.deadline ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':days', $days, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function submitDeliverable($data) {
        $sql = "INSERT INTO deliverables (milestone_id, submitted_by, file_path, submission_notes) 
                VALUES (:milestone_id, :submitted_by, :file_path, :submission_notes)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':milestone_id', $data['milestone_id']);
        $stmt->bindValue(':submitted_by', $data['submitted_by']);
        $stmt->bindValue(':file_path', $data['file_path']);
        $stmt->bindValue(':submission_notes', $data['submission_notes'] ?? null);
        return $stmt->execute();
    }

    public function getDeliverablesByMilestone($milestone_id) {
        $sql = "SELECT d.*, u.name as submitted_by_name
                FROM deliverables d
                JOIN users u ON d.submitted_by = u.id
                WHERE d.milestone_id = :milestone_id
                ORDER BY d.submitted_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':milestone_id', $milestone_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function evaluateDeliverable($deliverable_id, $score, $comments) {
        $sql = "UPDATE deliverables 
                SET evaluation_score = :score, 
                    evaluation_comments = :comments,
                    evaluated_at = NOW()
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':score', $score);
        $stmt->bindValue(':comments', $comments);
        $stmt->bindValue(':id', $deliverable_id);
        return $stmt->execute();
    }
}
