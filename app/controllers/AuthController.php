<?php
// app/controllers/AuthController.php
namespace App\Controllers;

use App\Core\Controller;

class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model('User');
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Process form
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            $data = [
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'email_err' => '',
                'password_err' => ''
            ];

            // Validation
            if (empty($data['email'])) $data['email_err'] = 'Please enter email';
            if (empty($data['password'])) $data['password_err'] = 'Please enter password';

            // Check for user/email
            if ($this->userModel->findUserByEmail($data['email'])) {
                // User found
            } else {
                $data['email_err'] = 'No user found';
            }

            if (empty($data['email_err']) && empty($data['password_err'])) {
                $loggedInUser = $this->userModel->login($data['email'], $data['password']);
                if ($loggedInUser) {
                    // Create Session
                    $this->createUserSession($loggedInUser);
                    \App\Core\AuditLogger::log('login', 'user', $loggedInUser['id'], ['email' => $data['email']]);
                    $this->jsonResponse(['status' => 'success', 'redirect' => $this->getRedirectUrl($loggedInUser['role'])]);
                } else {
                    $data['password_err'] = 'Password incorrect';
                    $this->jsonResponse(['status' => 'error', 'errors' => $data]);
                }
            } else {
                $this->jsonResponse(['status' => 'error', 'errors' => $data]);
            }

        } else {
            // Display login view
            $data = [
                'email' => '',
                'password' => '',
                'email_err' => '',
                'password_err' => ''
            ];
            $this->view('auth/login', $data);
        }
    }

    public function register() {
         if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // ... (setup data)
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            $data = [
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'confirm_password' => trim($_POST['confirm_password']),
                'role' => 'student', 
                'name_err' => '',
                'email_err' => '',
                'password_err' => '',
                'confirm_password_err' => ''
            ];

            // ... (validation)
            if (empty($data['email'])) {
                $data['email_err'] = 'Please enter email';
            } else {
                if ($this->userModel->findUserByEmail($data['email'])) {
                    $data['email_err'] = 'Email is already taken';
                }
            }
            if (empty($data['name'])) $data['name_err'] = 'Please enter name';
            if (empty($data['password'])) $data['password_err'] = 'Please enter password';
            if ($data['password'] != $data['confirm_password']) $data['confirm_password_err'] = 'Passwords do not match';

            if (empty($data['email_err']) && empty($data['name_err']) && empty($data['password_err']) && empty($data['confirm_password_err'])) {
                // Hash Password
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

                if ($this->userModel->register($data)) {
                    // Log registration (user_id might need to be fetched or we just log the email)
                    // Since it's a static call and session might not be set for new user, we can pass null user_id if logger allows, 
                    // or maybe we skip logging registration if we require session. 
                    // But wait, the requirements say "Secure Login/Logout". Registers are important too.
                    // Ideally we get the ID of the new user. 
                    // For now, let's assume register returns ID or true. It returns execute result (bool).
                    // We can log as system or just assume successful register.
                    // But AuditLogger uses $_SESSION['user_id']. We can't log as anonymous yet with current AuditLogger implementation.
                    // Modifying AuditLogger to accept user_id param would be best, but for now let's skip or login immediately.
                    
                    $this->jsonResponse(['status' => 'success', 'message' => 'Registered successfully! Please login.']);
                } else {
                    $this->jsonResponse(['status' => 'error', 'message' => 'Something went wrong']);
                }
            } else {
                $this->jsonResponse(['status' => 'error', 'errors' => $data]);
            }
         } else {
             // Display register view
             $data = [
                 'name' => '',
                 'email' => '',
                 'password' => '',
                 'confirm_password' => '',
                 'name_err' => '',
                 'email_err' => '',
                 'password_err' => '',
                 'confirm_password_err' => ''
             ];
             $this->view('auth/register', $data);
         }
    }
    // ...

    public function logout() {
        if(isset($_SESSION['user_id'])) {
            \App\Core\AuditLogger::log('logout', 'user', $_SESSION['user_id']);
        }
        unset($_SESSION['user_id']);
        unset($_SESSION['user_email']);
        unset($_SESSION['user_name']);
        unset($_SESSION['user_role']);
        session_destroy();
        header('Location: ' . URLROOT . '/auth/login');
    }

    private function createUserSession($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
    }

    private function getRedirectUrl($role) {
        switch($role) {
            case 'admin': return URLROOT . '/admin/dashboard';
            case 'student': return URLROOT . '/student/dashboard';
            case 'supervisor': return URLROOT . '/supervisor/dashboard';
            default: return URLROOT;
        }
    }
}
