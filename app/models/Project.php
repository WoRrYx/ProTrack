<?php
// app/models/Project.php
namespace App\Models;

use App\Core\Database;
use PDO;

class Project {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function addProject($data) {
        $sql = "INSERT INTO projects (title, description, student_id, status, attachment_path) VALUES (:title, :description, :student_id, 'pending', :attachment_path)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':title', $data['title']);
        $stmt->bindValue(':description', $data['description']);
        $stmt->bindValue(':student_id', $data['student_id']);
        $stmt->bindValue(':attachment_path', $data['attachment_path'] ?? null);
        
        if ($stmt->execute()) {
            $projectId = $this->db->lastInsertId();
            $this->seedMilestones($projectId); // Auto-create milestones
            return $projectId;
        } else {
            return false;
        }
    }

    public function addProjectMembers($project_id, $members) {
        $sql = "INSERT INTO project_members (project_id, name, student_id_number) VALUES (:project_id, :name, :student_id_number)";
        $stmt = $this->db->prepare($sql);
        
        foreach($members as $member) {
            $stmt->bindValue(':project_id', $project_id);
            $stmt->bindValue(':name', $member['name']);
            $stmt->bindValue(':student_id_number', $member['id_number']);
            if(!$stmt->execute()) return false;
        }
        return true;
    }

    public function getProjectMembers($project_id) {
        $sql = "SELECT * FROM project_members WHERE project_id = :project_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':project_id', $project_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProjectsByStudent($student_id) {
        $sql = "SELECT p.*, s.name as supervisor_name 
                FROM projects p 
                LEFT JOIN users s ON p.supervisor_id = s.id 
                WHERE p.student_id = :student_id
                ORDER BY p.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':student_id', $student_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // For Admin/Supervisor
    public function getAllProjects() {
        // Join with users to get student name
        $sql = "SELECT p.*, u.name as student_name, s.name as supervisor_name 
                FROM projects p 
                JOIN users u ON p.student_id = u.id 
                LEFT JOIN users s ON p.supervisor_id = s.id
                ORDER BY p.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status) {
        $sql = "UPDATE projects SET status = :status WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':status', $status);
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    public function assignSupervisor($project_id, $supervisor_id) {
        $sql = "UPDATE projects SET supervisor_id = :supervisor_id WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':supervisor_id', $supervisor_id);
        $stmt->bindValue(':id', $project_id);
        return $stmt->execute();
    }

    public function removeMember($project_id, $user_id) {
        // Validation: Don't remove the project owner (student_id in projects table) via this method? 
        // Or do we allow removing the owner? Usually owner is fixed.
        // Let's assume this is for project_members table.
        
        $sql = "DELETE FROM project_members WHERE project_id = :project_id AND user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':project_id', $project_id);
        $stmt->bindValue(':user_id', $user_id);
        return $stmt->execute();
    }

    public function getProjectsBySupervisor($supervisor_id) {
        $sql = "SELECT p.*, u.name as student_name, e.score 
                FROM projects p 
                JOIN users u ON p.student_id = u.id 
                LEFT JOIN evaluations e ON p.id = e.project_id
                WHERE p.supervisor_id = :supervisor_id
                ORDER BY p.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':supervisor_id', $supervisor_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function saveEvaluation($data) {
        // Check if exists
        $sql = "SELECT id FROM evaluations WHERE project_id = :project_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':project_id', $data['project_id']);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            // Update
             $sql = "UPDATE evaluations SET score = :score, comments = :comments WHERE project_id = :project_id";
        } else {
            // Insert
             $sql = "INSERT INTO evaluations (project_id, supervisor_id, score, comments) VALUES (:project_id, :supervisor_id, :score, :comments)";
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':project_id', $data['project_id']);
        $stmt->bindValue(':score', $data['score']);
        $stmt->bindValue(':comments', $data['comments']);
        // supervisor_id only needed for insert, but bindValue ignores if not in query for update? No, it errors.
        // Let's be explicit.
        if(strpos($sql, ':supervisor_id') !== false) {
             $stmt->bindValue(':supervisor_id', $data['supervisor_id']);
        }
        
        // Update project status to completed if needed, or keep approved. Requirement: "Evaluation".
        return $stmt->execute();
    }
    public function getProjectById($id) {
        $sql = "SELECT * FROM projects WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProject($data) {
        $sql = "UPDATE projects SET title = :title, description = :description, feedback = :feedback WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':title', $data['title']);
        $stmt->bindValue(':description', $data['description']);
        $stmt->bindValue(':feedback', $data['feedback']);
        $stmt->bindValue(':id', $data['id']);
        return $stmt->execute();
    }

    public function updateProjectByStudent($data, $members = []) {
        try {
            $this->db->beginTransaction();

            $sql = "UPDATE projects SET title = :title, description = :description" . 
                   ($data['attachment_path'] ? ", attachment_path = :attachment_path" : "") . 
                   ", status = 'pending' WHERE id = :id AND student_id = :student_id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':title', $data['title']);
            $stmt->bindValue(':description', $data['description']);
            if($data['attachment_path']) $stmt->bindValue(':attachment_path', $data['attachment_path']);
            $stmt->bindValue(':id', $data['id']);
            $stmt->bindValue(':student_id', $data['student_id']);
            
            if(!$stmt->execute()) {
                $this->db->rollBack();
                return false;
            }

            // Sync Members: Delete old, Insert new
            $delSql = "DELETE FROM project_members WHERE project_id = :project_id";
            $delStmt = $this->db->prepare($delSql);
            $delStmt->bindValue(':project_id', $data['id']);
            $delStmt->execute();

            if(!empty($members)) {
                $this->addProjectMembers($data['id'], $members);
            }

            $this->db->commit();
            return true;

        } catch(\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function saveFeedback($id, $feedback) {
        $sql = "UPDATE projects SET feedback = :feedback WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':feedback', $feedback);
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    public function hasApprovedProject($student_id) {
        $sql = "SELECT id FROM projects WHERE student_id = :student_id AND (status = 'approved' OR status = 'completed')";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':student_id', $student_id);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }
    // ... (previous code)

    public function createRequest($data) {
        // Check if request already exists
        $sql = "SELECT id FROM project_requests WHERE project_id = :project_id AND user_id = :user_id AND status = 'pending'";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':project_id', $data['project_id']);
        $stmt->bindValue(':user_id', $data['user_id']);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return false; // Already pending
        }

        $sql = "INSERT INTO project_requests (project_id, user_id, type) VALUES (:project_id, :user_id, :type)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':project_id', $data['project_id']);
        $stmt->bindValue(':user_id', $data['user_id']);
        $stmt->bindValue(':type', $data['type']);
        return $stmt->execute();
    }

    public function getRequestsByProject($project_id) {
        $sql = "SELECT pr.*, u.name, u.email, u.id as user_id
                FROM project_requests pr
                JOIN users u ON pr.user_id = u.id
                WHERE pr.project_id = :project_id AND pr.status = 'pending'";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':project_id', $project_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function handleRequest($request_id, $status) {
        try {
            $this->db->beginTransaction();

            $sql = "UPDATE project_requests SET status = :status WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':status', $status);
            $stmt->bindValue(':id', $request_id);
            $stmt->execute();

            if ($status == 'approved') {
                // Get request info
                $sql = "SELECT * FROM project_requests WHERE id = :id";
                $stmt = $this->db->prepare($sql);
                $stmt->bindValue(':id', $request_id);
                $stmt->execute();
                $request = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($request) {
                    // Add to project members
                    // First get user details
                    $userSql = "SELECT name, email FROM users WHERE id = :uid"; // Assuming student ID is elsewhere or not strictly needed in table
                    $uStmt = $this->db->prepare($userSql);
                    $uStmt->bindValue(':uid', $request['user_id']);
                    $uStmt->execute();
                    $user = $uStmt->fetch(PDO::FETCH_ASSOC);

                    // Insert into project_members
                    $pmSql = "INSERT INTO project_members (project_id, user_id, name, student_id_number) VALUES (:pid, :uid, :name, 'N/A')";
                    $pmStmt = $this->db->prepare($pmSql);
                    $pmStmt->bindValue(':pid', $request['project_id']);
                    $pmStmt->bindValue(':uid', $request['user_id']);
                    $pmStmt->bindValue(':name', $user['name']);
                    $pmStmt->execute();
                }
            }

            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function seedMilestones($project_id, $supervisor_id = null) {
        // Default Stages
        $stages = [
            ['title' => 'Proposal', 'desc' => 'Initial Project Proposal'],
            ['title' => 'ERD & Database', 'desc' => 'Entity Relationship Diagram and Schema'],
            ['title' => 'System Design', 'desc' => 'UI/UX and Architecture'],
            ['title' => 'Implementation Phase 1', 'desc' => 'Core Features'],
            ['title' => 'Implementation Phase 2', 'desc' => 'Advanced Features'],
            ['title' => 'Testing', 'desc' => 'Unit and System Testing'],
            ['title' => 'Final Report', 'desc' => 'Documentation and Thesis']
        ];
        
        $sql = "INSERT INTO milestones (project_id, title, description, deadline, created_by, status) 
                VALUES (:pid, :title, :desc, DATE_ADD(NOW(), INTERVAL 1 MONTH), :creator, 'pending')";
        
        $stmt = $this->db->prepare($sql);
        
        $creator = $supervisor_id ?? $_SESSION['user_id'] ?? 1; // Default to current user or admin
        
        foreach($stages as $stage) {
            $stmt->bindValue(':pid', $project_id);
            $stmt->bindValue(':title', $stage['title']);
            $stmt->bindValue(':desc', $stage['desc']);
            $stmt->bindValue(':creator', $creator);
            $stmt->execute();
        }
    }

    public function getArchivedProjects($year = null, $search = null) {
        $sql = "SELECT p.*, u.name as student_name, s.name as supervisor_name, e.score 
                FROM projects p 
                JOIN users u ON p.student_id = u.id 
                LEFT JOIN users s ON p.supervisor_id = s.id
                LEFT JOIN evaluations e ON p.id = e.project_id
                WHERE p.status = 'completed'";
        
        $params = [];

        if ($year) {
            $sql .= " AND YEAR(p.created_at) = :year";
            $params[':year'] = $year;
        }

        if ($search) {
            $sql .= " AND (p.title LIKE :search OR u.name LIKE :search OR s.name LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }

        $sql .= " ORDER BY p.created_at DESC";

        $stmt = $this->db->prepare($sql);
        foreach($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
