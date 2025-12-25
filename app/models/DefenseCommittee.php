<?php
// app/models/DefenseCommittee.php
namespace App\Models;

use App\Core\Database;
use PDO;

class DefenseCommittee {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function createCommittee($data) {
        $sql = "INSERT INTO defense_committees (project_id, defense_date, defense_location) 
                VALUES (:project_id, :defense_date, :defense_location)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':project_id', $data['project_id']);
        $stmt->bindValue(':defense_date', $data['defense_date'] ?? null);
        $stmt->bindValue(':defense_location', $data['defense_location'] ?? null);
        
        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function addCommitteeMember($committee_id, $member_id, $role) {
        $sql = "INSERT INTO committee_members (committee_id, member_id, role) 
                VALUES (:committee_id, :member_id, :role)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':committee_id', $committee_id);
        $stmt->bindValue(':member_id', $member_id);
        $stmt->bindValue(':role', $role);
        return $stmt->execute();
    }

    public function getCommitteeByProject($project_id) {
        $sql = "SELECT * FROM defense_committees WHERE project_id = :project_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':project_id', $project_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getCommitteeMembers($committee_id) {
        $sql = "SELECT cm.*, u.name, u.email, u.role as user_role
                FROM committee_members cm
                JOIN users u ON cm.member_id = u.id
                WHERE cm.committee_id = :committee_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':committee_id', $committee_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function scheduleDefense($committee_id, $date, $location) {
        $sql = "UPDATE defense_committees 
                SET defense_date = :date, defense_location = :location 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':date', $date);
        $stmt->bindValue(':location', $location);
        $stmt->bindValue(':id', $committee_id);
        return $stmt->execute();
    }

    public function submitEvaluation($data) {
        $sql = "INSERT INTO committee_evaluations (committee_id, evaluator_id, criteria, score, comments) 
                VALUES (:committee_id, :evaluator_id, :criteria, :score, :comments)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':committee_id', $data['committee_id']);
        $stmt->bindValue(':evaluator_id', $data['evaluator_id']);
        $stmt->bindValue(':criteria', $data['criteria']);
        $stmt->bindValue(':score', $data['score']);
        $stmt->bindValue(':comments', $data['comments'] ?? null);
        return $stmt->execute();
    }

    public function getEvaluations($committee_id) {
        $sql = "SELECT ce.*, u.name as evaluator_name
                FROM committee_evaluations ce
                JOIN users u ON ce.evaluator_id = u.id
                WHERE ce.committee_id = :committee_id
                ORDER BY ce.submitted_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':committee_id', $committee_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function calculateFinalGrade($committee_id) {
        $sql = "SELECT AVG(score) as average_score FROM committee_evaluations 
                WHERE committee_id = :committee_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':committee_id', $committee_id);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result && $result['average_score']) {
            $final_grade = round($result['average_score'], 2);
            
            // Update committee with final grade
            $sql = "UPDATE defense_committees SET final_grade = :grade, status = 'completed' 
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':grade', $final_grade);
            $stmt->bindValue(':id', $committee_id);
            $stmt->execute();
            
            return $final_grade;
        }
        return null;
    }

    public function getAllCommittees() {
        $sql = "SELECT dc.*, p.title as project_title, u.name as student_name
                FROM defense_committees dc
                JOIN projects p ON dc.project_id = p.id
                JOIN users u ON p.student_id = u.id
                ORDER BY dc.defense_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCommitteesByMember($member_id) {
        $sql = "SELECT dc.*, p.title as project_title, u.name as student_name, cm.role as member_role
                FROM defense_committees dc
                JOIN committee_members cm ON dc.id = cm.committee_id
                JOIN projects p ON dc.project_id = p.id
                JOIN users u ON p.student_id = u.id
                WHERE cm.member_id = :member_id
                ORDER BY dc.defense_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':member_id', $member_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateCommitteeStatus($committee_id, $status) {
        $sql = "UPDATE defense_committees SET status = :status WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':status', $status);
        $stmt->bindValue(':id', $committee_id);
        return $stmt->execute();
    }

    public function deleteCommittee($committee_id) {
        $sql = "DELETE FROM defense_committees WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $committee_id);
        return $stmt->execute();
    }
}
