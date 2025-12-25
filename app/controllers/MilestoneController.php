<?php
// app/controllers/MilestoneController.php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Milestone;
use App\Models\Project;
use App\Models\Notification;

class MilestoneController extends Controller {
    private $milestoneModel;
    private $projectModel;
    private $notificationModel;

    public function __construct() {
        $this->milestoneModel = new Milestone();
        $this->projectModel = new Project();
        $this->notificationModel = new Notification();
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'project_id' => $_POST['project_id'],
                'title' => htmlspecialchars($_POST['title']),
                'description' => htmlspecialchars($_POST['description']),
                'deadline' => $_POST['deadline'],
                'created_by' => $_SESSION['user_id']
            ];

            $milestone_id = $this->milestoneModel->createMilestone($data);
            
            if ($milestone_id) {
                // Get project details for notification
                $project = $this->projectModel->getProjectById($data['project_id']);
                
                // Notify student
                $this->notificationModel->create([
                    'user_id' => $project['student_id'],
                    'message' => "New milestone created: {$data['title']}",
                    'link' => '/student/milestones'
                ]);

                $this->jsonResponse(['status' => 'success', 'message' => 'Milestone created successfully']);
            } else {
                $this->jsonResponse(['status' => 'error', 'message' => 'Failed to create milestone']);
            }
        }
    }

    public function getByProject($project_id) {
        $milestones = $this->milestoneModel->getMilestonesByProject($project_id);
        $this->jsonResponse(['status' => 'success', 'milestones' => $milestones]);
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'id' => $_POST['milestone_id'],
                'title' => htmlspecialchars($_POST['title']),
                'description' => htmlspecialchars($_POST['description']),
                'deadline' => $_POST['deadline']
            ];

            if ($this->milestoneModel->updateMilestone($data)) {
                $this->jsonResponse(['status' => 'success', 'message' => 'Milestone updated successfully']);
            } else {
                $this->jsonResponse(['status' => 'error', 'message' => 'Failed to update milestone']);
            }
        }
    }

    public function updateStatus() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $milestone_id = $_POST['milestone_id'];
            $status = $_POST['status'];

            if ($this->milestoneModel->updateMilestoneStatus($milestone_id, $status)) {
                $this->jsonResponse(['status' => 'success', 'message' => 'Status updated successfully']);
            } else {
                $this->jsonResponse(['status' => 'error', 'message' => 'Failed to update status']);
            }
        }
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $milestone_id = $_POST['milestone_id'];

            if ($this->milestoneModel->deleteMilestone($milestone_id)) {
                $this->jsonResponse(['status' => 'success', 'message' => 'Milestone deleted successfully']);
            } else {
                $this->jsonResponse(['status' => 'error', 'message' => 'Failed to delete milestone']);
            }
        }
    }

    public function submitDeliverable() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Handle file upload
            $file_path = null;
            if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
                $allowed_types = ['pdf', 'doc', 'docx', 'zip', 'rar'];
                $file_ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
                
                if (in_array($file_ext, $allowed_types)) {
                    $upload_dir = 'uploads/deliverables/';
                    if (!file_exists($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    
                    $new_filename = time() . '_' . uniqid() . '.' . $file_ext;
                    $file_path = $upload_dir . $new_filename;
                    
                    if (!move_uploaded_file($_FILES['file']['tmp_name'], $file_path)) {
                        $this->jsonResponse(['status' => 'error', 'message' => 'File upload failed']);
                        return;
                    }
                } else {
                    $this->jsonResponse(['status' => 'error', 'message' => 'Invalid file type']);
                    return;
                }
            }

            $data = [
                'milestone_id' => $_POST['milestone_id'],
                'submitted_by' => $_SESSION['user_id'],
                'file_path' => $file_path,
                'submission_notes' => htmlspecialchars($_POST['notes'] ?? '')
            ];

            if ($this->milestoneModel->submitDeliverable($data)) {
                // Get milestone and project info for notification
                $milestone = $this->milestoneModel->getMilestoneById($data['milestone_id']);
                $project = $this->projectModel->getProjectById($milestone['project_id']);
                
                if ($project['supervisor_id']) {
                    $this->notificationModel->create([
                        'user_id' => $project['supervisor_id'],
                        'message' => "New deliverable submitted for: {$milestone['title']}",
                        'link' => '/supervisor/milestones_manage'
                    ]);
                }

                $this->jsonResponse(['status' => 'success', 'message' => 'Deliverable submitted successfully']);
            } else {
                $this->jsonResponse(['status' => 'error', 'message' => 'Failed to submit deliverable']);
            }
        }
    }

    public function getDeliverables($milestone_id) {
        $deliverables = $this->milestoneModel->getDeliverablesByMilestone($milestone_id);
        $this->jsonResponse(['status' => 'success', 'deliverables' => $deliverables]);
    }

    public function evaluateDeliverable() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $deliverable_id = $_POST['deliverable_id'];
            $score = $_POST['score'];
            $comments = htmlspecialchars($_POST['comments']);

            if ($this->milestoneModel->evaluateDeliverable($deliverable_id, $score, $comments)) {
                $this->jsonResponse(['status' => 'success', 'message' => 'Deliverable evaluated successfully']);
            } else {
                $this->jsonResponse(['status' => 'error', 'message' => 'Failed to evaluate deliverable']);
            }
        }
    }
}
