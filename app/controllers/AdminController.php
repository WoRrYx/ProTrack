<?php
// app/controllers/AdminController.php
namespace App\Controllers;

use App\Core\Controller;

class AdminController extends Controller {
    private $userModel;

    public function __construct() {
        // Check if logged in and is admin
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
            header('Location: ' . URLROOT . '/auth/login');
            exit;
        }
        $this->userModel = $this->model('User');
    }

    public function dashboard() {
        $data = [
            'title' => 'Admin Dashboard'
        ];
        $this->view('admin/dashboard', $data);
    }

    public function manageUsers() {
        $role = isset($_GET['role']) ? $_GET['role'] : null;
        $users = $this->userModel->getUsers($role);
        $data = [
            'users' => $users,
            'current_role' => $role
        ];
        $this->view('admin/manage_users', $data);
    }

    public function deleteUser($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->userModel->deleteUser($id)) {
                $this->jsonResponse(['status' => 'success', 'message' => 'User removed']);
            } else {
                 $this->jsonResponse(['status' => 'error', 'message' => 'Something went wrong']);
            }
        }
    }

    public function addUser() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);
            
            // Re-using logic or calling model directly. Ideally validating.
            $data = [
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'role' => trim($_POST['role']),
            ];

             // Simple server-side validation for admin
            if (empty($data['email']) || empty($data['password']) || empty($data['name'])) {
                 $this->jsonResponse(['status' => 'error', 'message' => 'Please fill all fields']);
                 return;
            }

            // Check email
            if ($this->userModel->findUserByEmail($data['email'])) {
                 $this->jsonResponse(['status' => 'error', 'message' => 'Email already exists']);
                 return;
            }

            // Hash
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

            if ($this->userModel->register($data)) {
                 $this->jsonResponse(['status' => 'success', 'message' => 'User Added']);
            } else {
                 $this->jsonResponse(['status' => 'error', 'message' => 'Something went wrong']);
            }
        }
    }

    public function manageProjects() {
        $projectModel = $this->model('Project');
        $projects = $projectModel->getAllProjects();

        // Enrich with members
        foreach($projects as &$project) {
            $project['members'] = $projectModel->getProjectMembers($project['id']);
        }
        unset($project); // Break reference
        
        // Get Supervisors for dropdown
        $supervisors = [];
        $users = $this->userModel->getUsers();
        foreach($users as $user) {
            if($user['role'] == 'supervisor') {
                $supervisors[] = $user;
            }
        }

        $data = [
            'projects' => $projects,
            'supervisors' => $supervisors
        ];
        $this->view('admin/manage_projects', $data);
    }

    public function assignSupervisor() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
             $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);
             $projectModel = $this->model('Project');
             
             $project_id = $_POST['project_id'];
             $supervisor_id = $_POST['supervisor_id'];

             if($projectModel->assignSupervisor($project_id, $supervisor_id)) {
                 $this->jsonResponse(['status' => 'success', 'message' => 'Supervisor Assigned']);
             } else {
                 $this->jsonResponse(['status' => 'error', 'message' => 'Failed to assign']);
             }
        }
    }

    public function rejectProject() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
             $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);
             $projectModel = $this->model('Project');
             
             $project_id = $_POST['project_id'];
             
             if($projectModel->updateStatus($project_id, 'rejected')) {
                 $this->jsonResponse(['status' => 'success', 'message' => 'Project Rejected']);
             } else {
                 $this->jsonResponse(['status' => 'error', 'message' => 'Failed to reject project']);
             }
        }
    }

    // Committee Management Page
    public function committee_management() {
        $committeeModel = $this->model('DefenseCommittee');
        $projectModel = $this->model('Project');
        
        // Get all committees
        $committees = $committeeModel->getAllCommittees();
        
        // Enrich with members
        foreach($committees as &$committee) {
            $committee['members'] = $committeeModel->getCommitteeMembers($committee['id']);
        }
        unset($committee);

        // Get Projects eligible for committee (assuming all for now, or filter by approved)
        // Ideally filter out those that already have committees, but let's just get all for the dropdown
        $projects = $projectModel->getAllProjects();
        
        // List of existing committee project IDs
        $existing_project_ids = array_column($committees, 'project_id');
        
        // Filter projects: Only approved projects that don't have a committee yet
        $available_projects = array_filter($projects, function($p) use ($existing_project_ids) {
            return !in_array($p['id'], $existing_project_ids) && ($p['status'] == 'approved' || $p['status'] == 'completed');
        });

        // Get Supervisors for member selection
        $supervisors = $this->userModel->getUsers('supervisor');

        $data = [
            'committees' => $committees,
            'available_projects' => $available_projects,
            'supervisors' => $supervisors
        ];

        $this->view('admin/committee_management', $data);
    }

    public function createCommittee() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
             $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);
             $committeeModel = $this->model('DefenseCommittee');
             
             $data = [
                 'project_id' => $_POST['project_id'],
                 'defense_date' => $_POST['defense_date'],
                 'defense_location' => $_POST['defense_location']
             ];

             if($committeeModel->createCommittee($data)) {
                 $this->jsonResponse(['status' => 'success', 'message' => 'Committee Created']);
             } else {
                 $this->jsonResponse(['status' => 'error', 'message' => 'Failed to create committee']);
             }
        }
    }

    public function addCommitteeMember() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
             $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);
             $committeeModel = $this->model('DefenseCommittee');
             
             $committee_id = $_POST['committee_id'];
             $member_id = $_POST['member_id'];
             $role = $_POST['role'];

             try {
                if($committeeModel->addCommitteeMember($committee_id, $member_id, $role)) {
                    $this->jsonResponse(['status' => 'success', 'message' => 'Member Added']);
                } else {
                    $this->jsonResponse(['status' => 'error', 'message' => 'Failed to add member']);
                }
             } catch (\Exception $e) {
                // handle duplicate entry or other errors
                $this->jsonResponse(['status' => 'error', 'message' => 'Error: Member might already be in the committee']);
             }
        }
    }

    public function scheduleDefense() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
             $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);
             $committeeModel = $this->model('DefenseCommittee');
             
             $committee_id = $_POST['committee_id'];
             $date = $_POST['defense_date'];
             $location = $_POST['defense_location'];

             if($committeeModel->scheduleDefense($committee_id, $date, $location)) {
                 $this->jsonResponse(['status' => 'success', 'message' => 'Defense Rescheduled']);
             } else {
                 $this->jsonResponse(['status' => 'error', 'message' => 'Failed to update schedule']);
             }
        }
    }

    public function deleteCommittee($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
             $committeeModel = $this->model('DefenseCommittee');
             if($committeeModel->deleteCommittee($id)) {
                 $this->jsonResponse(['status' => 'success', 'message' => 'Committee Deleted']);
             } else {
                 $this->jsonResponse(['status' => 'error', 'message' => 'Failed to delete committee']);
             }
        }
    }

    public function project_archive() {
        $year = isset($_GET['year']) ? $_GET['year'] : null;
        $search = isset($_GET['search']) ? $_GET['search'] : null;
        
        $projectModel = $this->model('Project');
        $projects = $projectModel->getArchivedProjects($year, $search);

        $data = [
            'projects' => $projects,
            'year' => $year,
            'search' => $search
        ];

        $this->view('admin/project_archive', $data);
    }

    public function analytics() {
        $this->view('admin/analytics', []);
    }

    public function issues_management() {
        $this->view('admin/issues_management', []);
    }
}
