<?php
// app/models/ProgressReport.php
namespace App\Models;

use App\Core\Database;
use PDO;

class ProgressReport {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function submitReport($data) {
        $sql = "INSERT INTO progress_reports 
                (project_id, student_id, report_period, work_completed, challenges_faced, next_steps, completion_percentage, attachment_path) 
                VALUES (:project_id, :student_id, :report_period, :work_completed, :challenges_faced, :next_steps, :completion_percentage, :attachment_path)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':project_id', $data['project_id']);
        $stmt->bindValue(':student_id', $data['student_id']);
        $stmt->bindValue(':report_period', $data['report_period']);
        $stmt->bindValue(':work_completed', $data['work_completed']);
        $stmt->bindValue(':challenges_faced', $data['challenges_faced'] ?? null);
        $stmt->bindValue(':next_steps', $data['next_steps'] ?? null);
        $stmt->bindValue(':completion_percentage', $data['completion_percentage']);
        $stmt->bindValue(':attachment_path', $data['attachment_path'] ?? null);
        
        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function getReportsByProject($project_id) {
        $sql = "SELECT pr.*, u.name as student_name
                FROM progress_reports pr
                JOIN users u ON pr.student_id = u.id
                WHERE pr.project_id = :project_id
                ORDER BY pr.submitted_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':project_id', $project_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getReportById($id) {
        $sql = "SELECT * FROM progress_reports WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function reviewReport($report_id, $comments) {
        $sql = "UPDATE progress_reports 
                SET supervisor_comments = :comments, reviewed_at = NOW() 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':comments', $comments);
        $stmt->bindValue(':id', $report_id);
        return $stmt->execute();
    }

    public function getLatestReport($project_id) {
        $sql = "SELECT * FROM progress_reports 
                WHERE project_id = :project_id 
                ORDER BY submitted_at DESC LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':project_id', $project_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getPendingReviews($supervisor_id) {
        $sql = "SELECT pr.*, p.title as project_title, u.name as student_name
                FROM progress_reports pr
                JOIN projects p ON pr.project_id = p.id
                JOIN users u ON pr.student_id = u.id
                WHERE p.supervisor_id = :supervisor_id AND pr.reviewed_at IS NULL
                ORDER BY pr.submitted_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':supervisor_id', $supervisor_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
