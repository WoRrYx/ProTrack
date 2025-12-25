<?php
// app/models/Analytics.php
namespace App\Models;

use App\Core\Database;
use PDO;

class Analytics {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getProjectStats() {
        $sql = "SELECT 
                COUNT(*) as total_projects,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_projects,
                SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved_projects,
                SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected_projects,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_projects
                FROM projects";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getSupervisorPerformance() {
        $sql = "SELECT 
                u.id, u.name,
                COUNT(DISTINCT p.id) as total_projects,
                AVG(e.score) as average_grade,
                COUNT(DISTINCT CASE WHEN p.status = 'completed' THEN p.id END) as completed_projects
                FROM users u
                LEFT JOIN projects p ON u.id = p.supervisor_id
                LEFT JOIN evaluations e ON p.id = e.project_id
                WHERE u.role = 'supervisor'
                GROUP BY u.id, u.name
                ORDER BY total_projects DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStudentRankings($limit = 10) {
        $sql = "SELECT 
                u.id, u.name,
                p.title as project_title,
                e.score,
                dc.final_grade
                FROM users u
                JOIN projects p ON u.id = p.student_id
                LEFT JOIN evaluations e ON p.id = e.project_id
                LEFT JOIN defense_committees dc ON p.id = dc.project_id
                WHERE u.role = 'student' AND (e.score IS NOT NULL OR dc.final_grade IS NOT NULL)
                ORDER BY COALESCE(dc.final_grade, e.score) DESC
                LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCompletionRates($months = 6) {
        $sql = "SELECT 
                DATE_FORMAT(created_at, '%Y-%m') as month,
                COUNT(*) as total_projects,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_projects,
                ROUND(SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) / COUNT(*) * 100, 2) as completion_rate
                FROM projects
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL :months MONTH)
                GROUP BY month
                ORDER BY month DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':months', $months, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUserStats() {
        $sql = "SELECT 
                role,
                COUNT(*) as count
                FROM users
                GROUP BY role";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRecentActivity($limit = 10) {
        $sql = "SELECT 
                'project' as type,
                p.id,
                p.title as description,
                u.name as user_name,
                p.created_at as activity_date
                FROM projects p
                JOIN users u ON p.student_id = u.id
                UNION ALL
                SELECT 
                'meeting' as type,
                m.id,
                CONCAT('Meeting: ', m.title) as description,
                u.name as user_name,
                m.created_at as activity_date
                FROM meetings m
                JOIN users u ON m.supervisor_id = u.id
                UNION ALL
                SELECT 
                'report' as type,
                pr.id,
                CONCAT('Progress Report: ', pr.report_period) as description,
                u.name as user_name,
                pr.submitted_at as activity_date
                FROM progress_reports pr
                JOIN users u ON pr.student_id = u.id
                ORDER BY activity_date DESC
                LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMilestoneStats() {
        $sql = "SELECT 
                COUNT(*) as total_milestones,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_milestones,
                SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_milestones,
                SUM(CASE WHEN deadline < CURDATE() AND status != 'completed' THEN 1 ELSE 0 END) as overdue_milestones
                FROM milestones";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getProjectsByCategory() {
        $sql = "SELECT 
                SUBSTRING_INDEX(title, ' ', 1) as category,
                COUNT(*) as count
                FROM projects
                GROUP BY category
                ORDER BY count DESC
                LIMIT 10";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
