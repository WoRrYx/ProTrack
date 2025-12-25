<?php
// app/models/Meeting.php
namespace App\Models;

use App\Core\Database;
use PDO;

class Meeting {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function createMeeting($data) {
        $sql = "INSERT INTO meetings (project_id, supervisor_id, student_id, title, meeting_date, location, meeting_type) 
                VALUES (:project_id, :supervisor_id, :student_id, :title, :meeting_date, :location, :meeting_type)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':project_id', $data['project_id']);
        $stmt->bindValue(':supervisor_id', $data['supervisor_id']);
        $stmt->bindValue(':student_id', $data['student_id']);
        $stmt->bindValue(':title', $data['title']);
        $stmt->bindValue(':meeting_date', $data['meeting_date']);
        $stmt->bindValue(':location', $data['location'] ?? null);
        $stmt->bindValue(':meeting_type', $data['meeting_type'] ?? 'in_person');
        
        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function getMeetingsByProject($project_id) {
        $sql = "SELECT m.*, 
                s.name as supervisor_name, 
                st.name as student_name
                FROM meetings m
                JOIN users s ON m.supervisor_id = s.id
                JOIN users st ON m.student_id = st.id
                WHERE m.project_id = :project_id
                ORDER BY m.meeting_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':project_id', $project_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMeetingsByUser($user_id) {
        $sql = "SELECT m.*, 
                p.title as project_title,
                s.name as supervisor_name, 
                st.name as student_name
                FROM meetings m
                JOIN projects p ON m.project_id = p.id
                JOIN users s ON m.supervisor_id = s.id
                JOIN users st ON m.student_id = st.id
                WHERE m.supervisor_id = :user_id OR m.student_id = :user_id
                ORDER BY m.meeting_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMeetingById($id) {
        $sql = "SELECT * FROM meetings WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateMeetingMinutes($id, $minutes) {
        $sql = "UPDATE meetings SET minutes = :minutes, status = 'completed' WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':minutes', $minutes);
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    public function updateMeetingStatus($id, $status) {
        $sql = "UPDATE meetings SET status = :status WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':status', $status);
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    public function deleteMeeting($id) {
        $sql = "DELETE FROM meetings WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    public function addMeetingTask($data) {
        $sql = "INSERT INTO meeting_tasks (meeting_id, task_description, assigned_to, due_date) 
                VALUES (:meeting_id, :task_description, :assigned_to, :due_date)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':meeting_id', $data['meeting_id']);
        $stmt->bindValue(':task_description', $data['task_description']);
        $stmt->bindValue(':assigned_to', $data['assigned_to']);
        $stmt->bindValue(':due_date', $data['due_date'] ?? null);
        return $stmt->execute();
    }

    public function getMeetingTasks($meeting_id) {
        $sql = "SELECT mt.*, u.name as assigned_to_name
                FROM meeting_tasks mt
                JOIN users u ON mt.assigned_to = u.id
                WHERE mt.meeting_id = :meeting_id
                ORDER BY mt.due_date ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':meeting_id', $meeting_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTasksByUser($user_id) {
        $sql = "SELECT mt.*, m.title as meeting_title, p.title as project_title
                FROM meeting_tasks mt
                JOIN meetings m ON mt.meeting_id = m.id
                JOIN projects p ON m.project_id = p.id
                WHERE mt.assigned_to = :user_id AND mt.status = 'pending'
                ORDER BY mt.due_date ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateTaskStatus($task_id, $status) {
        $sql = "UPDATE meeting_tasks SET status = :status WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':status', $status);
        $stmt->bindValue(':id', $task_id);
        return $stmt->execute();
    }

    public function getUpcomingMeetings($days = 7) {
        $sql = "SELECT m.*, p.title as project_title, 
                s.name as supervisor_name, st.name as student_name
                FROM meetings m
                JOIN projects p ON m.project_id = p.id
                JOIN users s ON m.supervisor_id = s.id
                JOIN users st ON m.student_id = st.id
                WHERE m.meeting_date BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL :days DAY)
                AND m.status = 'scheduled'
                ORDER BY m.meeting_date ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':days', $days, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
