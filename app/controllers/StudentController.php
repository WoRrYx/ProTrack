<?php
// app/controllers/StudentController.php
namespace App\Controllers;

use App\Core\Controller;

class StudentController extends Controller
{
    private $projectModel;
    private $notificationModel;

    public function __construct()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'student') {
            header('Location: ' . URLROOT . '/auth/login');
            exit;
        }
        $this->projectModel = $this->model('Project');
        $this->notificationModel = $this->model('Notification');
    }

    public function dashboard()
    {
        $projects = $this->projectModel->getProjectsByStudent($_SESSION['user_id']);
        $hasApproved = $this->projectModel->hasApprovedProject($_SESSION['user_id']);

        $data = [
            'projects' => $projects,
            'hasApproved' => $hasApproved
        ];
        $this->view('student/dashboard', $data);
    }

    public function proposeProject()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->projectModel->hasApprovedProject($_SESSION['user_id'])) {
                $this->jsonResponse(['status' => 'error', 'message' => 'You already have an approved project.']);
                return;
            }

            // Check file upload first to fail early
            $attachment_path = null;
            if (isset($_FILES['proposal_file']) && $_FILES['proposal_file']['error'] === UPLOAD_ERR_OK) {
                $uploadResult = \App\Core\FileUploader::upload($_FILES['proposal_file'], 'uploads/proposals/');

                if (!$uploadResult['success']) {
                    $this->jsonResponse(['status' => 'error', 'message' => $uploadResult['message']]);
                    return;
                }
                $attachment_path = $uploadResult['path'];
            }

            // Capture members before filter_input_array potentially messes up arrays
            $raw_member_names = $_POST['member_name'] ?? [];
            $raw_member_ids = $_POST['member_id'] ?? [];

            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            $data = [
                'title' => trim($_POST['title']),
                'description' => trim($_POST['description']),
                'student_id' => $_SESSION['user_id'],
                'attachment_path' => $attachment_path
            ];

            if (empty($data['title']) || empty($data['description'])) {
                $this->jsonResponse(['status' => 'error', 'message' => 'Please fill all fields']);
                return;
            }

            // Create Project
            $projectId = $this->projectModel->addProject($data);

            if ($projectId) {
                \App\Core\AuditLogger::log('create_project', 'project', $projectId, ['title' => $data['title']]);

                // Handle Team Members
                if (!empty($raw_member_names) && !empty($raw_member_ids)) {
                    $members = [];
                    $names = $raw_member_names;
                    $ids = $raw_member_ids;

                    for ($i = 0; $i < count($names); $i++) {
                        if (!empty(trim($names[$i])) && !empty(trim($ids[$i]))) {
                            $members[] = [
                                'name' => htmlspecialchars(trim($names[$i])),
                                'id_number' => htmlspecialchars(trim($ids[$i]))
                            ];
                        }
                    }

                    if (!empty($members)) {
                        $this->projectModel->addProjectMembers($projectId, $members);
                    }
                }

                $this->jsonResponse(['status' => 'success', 'message' => 'Project Proposed Successfully']);
            } else {
                $this->jsonResponse(['status' => 'error', 'message' => 'Something went wrong']);
            }
        }
    }
    public function getProject($id)
    {
        $project = $this->projectModel->getProjectById($id);

        if ($project && $project['student_id'] == $_SESSION['user_id']) {
            $project['members'] = $this->projectModel->getProjectMembers($id);
            $this->jsonResponse($project);
        } else {
            $this->jsonResponse(['status' => 'error', 'message' => 'Not Found']);
        }
    }

    public function updateProject()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // File Upload logic (Copied & adapted from propose)
            // File Upload logic
            $attachment_path = null;
            if (isset($_FILES['proposal_file']) && $_FILES['proposal_file']['error'] === UPLOAD_ERR_OK) {
                $uploadResult = \App\Core\FileUploader::upload($_FILES['proposal_file'], 'uploads/proposals/');

                if (!$uploadResult['success']) {
                    $this->jsonResponse(['status' => 'error', 'message' => $uploadResult['message']]);
                    return;
                }
                $attachment_path = $uploadResult['path'];
            }

            // Capture members before filter_input_array
            $raw_member_names = $_POST['member_name'] ?? [];
            $raw_member_ids = $_POST['member_id'] ?? [];

            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            $data = [
                'id' => $_POST['project_id'],
                'title' => trim($_POST['title']),
                'description' => trim($_POST['description']),
                'student_id' => $_SESSION['user_id'],
                'attachment_path' => $attachment_path
            ];

            // Members
            $members = [];
            if (!empty($raw_member_names) && !empty($raw_member_ids)) {
                $names = $raw_member_names;
                $ids = $raw_member_ids;
                for ($i = 0; $i < count($names); $i++) {
                    if (!empty(trim($names[$i]))) {
                        $members[] = [
                            'name' => htmlspecialchars(trim($names[$i])),
                            'id_number' => htmlspecialchars(trim($ids[$i]))
                        ];
                    }
                }
            }

            if ($this->projectModel->updateProjectByStudent($data, $members)) {
                $project = $this->projectModel->getProjectById($data['id']);
                if ($project && !empty($project['supervisor_id'])) {
                    $msg = "الطالب حدّث مقترح المشروع: " . $project['title'];
                    $this->notificationModel->createNotification($project['supervisor_id'], $msg, '/supervisor/dashboard');
                }
                $this->jsonResponse(['status' => 'success', 'message' => 'Project Updated Successfully']);
            } else {
                $this->jsonResponse(['status' => 'error', 'message' => 'Something went wrong']);
            }
        }
    }

    // New Advanced Features Methods

    public function milestones()
    {
        $this->view('student/milestones', []);
    }

    public function meetings()
    {
        $this->view('student/meetings', []);
    }

    public function progress_reports()
    {
        $this->view('student/progress_reports', []);
    }

    public function documents()
    {
        $this->view('student/documents', []);
    }

    public function messages()
    {
        $this->view('student/messages', []);
    }

    public function issues()
    {
        $this->view('student/issues', []);
    }

    public function topics()
    {
        // Redirect to dashboard for now, or create a topics view
        header('Location: ' . URLROOT . '/student/dashboard');
        exit;
    }

    // Helper method for AJAX calls
    // ... previous methods

    public function joinProject()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'project_id' => $_POST['project_id'],
                'user_id' => $_SESSION['user_id'],
                'type' => 'join_request'
            ];

            // Basic validation
            if ($this->projectModel->hasApprovedProject($_SESSION['user_id'])) {
                $this->jsonResponse(['status' => 'error', 'message' => 'You are already in an approved project.']);
                return;
            }

            if ($this->projectModel->createRequest($data)) {
                \App\Core\AuditLogger::log('join_request', 'project', $_POST['project_id'], ['type' => 'join_request']);
                $this->jsonResponse(['status' => 'success', 'message' => 'Join request sent successfully.']);
            } else {
                $this->jsonResponse(['status' => 'error', 'message' => 'Request already pending or failed.']);
            }
        }
    }

    public function getProjects()
    {
        $projects = $this->projectModel->getProjectsByStudent($_SESSION['user_id']);
        $this->jsonResponse(['status' => 'success', 'projects' => $projects]);
    }
}
