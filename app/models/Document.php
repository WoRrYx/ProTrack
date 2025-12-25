<?php
// app/models/Document.php
namespace App\Models;

use App\Core\Database;
use PDO;

class Document {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function createDocument($data) {
        try {
            $this->db->beginTransaction();
            
            // Create document record
            $sql = "INSERT INTO project_documents (project_id, document_name, document_type, uploaded_by) 
                    VALUES (:project_id, :document_name, :document_type, :uploaded_by)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':project_id', $data['project_id']);
            $stmt->bindValue(':document_name', $data['document_name']);
            $stmt->bindValue(':document_type', $data['document_type']);
            $stmt->bindValue(':uploaded_by', $data['uploaded_by']);
            $stmt->execute();
            
            $document_id = $this->db->lastInsertId();
            
            // Create first version
            $sql = "INSERT INTO document_versions (document_id, version_number, file_path, file_size, change_notes, uploaded_by) 
                    VALUES (:document_id, 1, :file_path, :file_size, :change_notes, :uploaded_by)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':document_id', $document_id);
            $stmt->bindValue(':file_path', $data['file_path']);
            $stmt->bindValue(':file_size', $data['file_size'] ?? null);
            $stmt->bindValue(':change_notes', $data['change_notes'] ?? 'Initial version');
            $stmt->bindValue(':uploaded_by', $data['uploaded_by']);
            $stmt->execute();
            
            $this->db->commit();
            return $document_id;
            
        } catch(\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function addVersion($data) {
        try {
            $this->db->beginTransaction();
            
            // Get current version
            $sql = "SELECT current_version FROM project_documents WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id', $data['document_id']);
            $stmt->execute();
            $current_version = $stmt->fetch(PDO::FETCH_ASSOC)['current_version'];
            $new_version = $current_version + 1;
            
            // Add new version
            $sql = "INSERT INTO document_versions (document_id, version_number, file_path, file_size, change_notes, uploaded_by) 
                    VALUES (:document_id, :version_number, :file_path, :file_size, :change_notes, :uploaded_by)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':document_id', $data['document_id']);
            $stmt->bindValue(':version_number', $new_version);
            $stmt->bindValue(':file_path', $data['file_path']);
            $stmt->bindValue(':file_size', $data['file_size'] ?? null);
            $stmt->bindValue(':change_notes', $data['change_notes']);
            $stmt->bindValue(':uploaded_by', $data['uploaded_by']);
            $stmt->execute();
            
            // Update document current version
            $sql = "UPDATE project_documents SET current_version = :version WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':version', $new_version);
            $stmt->bindValue(':id', $data['document_id']);
            $stmt->execute();
            
            $this->db->commit();
            return true;
            
        } catch(\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function getDocumentsByProject($project_id) {
        $sql = "SELECT d.*, u.name as uploaded_by_name,
                (SELECT COUNT(*) FROM document_versions WHERE document_id = d.id) as version_count
                FROM project_documents d
                JOIN users u ON d.uploaded_by = u.id
                WHERE d.project_id = :project_id
                ORDER BY d.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':project_id', $project_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDocumentVersions($document_id) {
        $sql = "SELECT dv.*, u.name as uploaded_by_name
                FROM document_versions dv
                JOIN users u ON dv.uploaded_by = u.id
                WHERE dv.document_id = :document_id
                ORDER BY dv.version_number DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':document_id', $document_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDocumentById($id) {
        $sql = "SELECT * FROM project_documents WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function addComment($data) {
        $sql = "INSERT INTO document_comments (document_id, user_id, comment) 
                VALUES (:document_id, :user_id, :comment)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':document_id', $data['document_id']);
        $stmt->bindValue(':user_id', $data['user_id']);
        $stmt->bindValue(':comment', $data['comment']);
        return $stmt->execute();
    }

    public function getComments($document_id) {
        $sql = "SELECT dc.*, u.name as user_name, u.role as user_role
                FROM document_comments dc
                JOIN users u ON dc.user_id = u.id
                WHERE dc.document_id = :document_id
                ORDER BY dc.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':document_id', $document_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteDocument($id) {
        $sql = "DELETE FROM project_documents WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    public function getCurrentVersion($document_id) {
        $sql = "SELECT dv.* FROM document_versions dv
                JOIN project_documents d ON dv.document_id = d.id
                WHERE dv.document_id = :document_id AND dv.version_number = d.current_version";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':document_id', $document_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
