<?php
// app/controllers/MessageController.php  
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Message;
use App\Models\User;
use App\Models\Notification;

class MessageController extends Controller {
    private $messageModel;
    private $userModel;
    private $notificationModel;

    public function __construct() {
        if (!defined('URLROOT')) {
            echo "<pre style='color:red'>URLROOT is not defined</pre>";
            exit;
        }
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . URLROOT . '/auth/login');
            exit;
        }
        $this->messageModel = new Message();
        $this->userModel = new User();
        $this->notificationModel = new Notification();
    }

    public function send() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Handle file upload if present
            $attachment_path = null;
            if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {
                $allowed_types = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'zip'];
                $file_ext = strtolower(pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION));
                
                if (in_array($file_ext, $allowed_types)) {
                    $upload_dir = 'uploads/messages/';
                    if (!file_exists($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    
                    $new_filename = time() . '_' . uniqid() . '.' . $file_ext;
                    $attachment_path = $upload_dir . $new_filename;
                    move_uploaded_file($_FILES['attachment']['tmp_name'], $attachment_path);
                }
            }

            $data = [
                'sender_id' => $_SESSION['user_id'],
                'receiver_id' => $_POST['receiver_id'],
                'project_id' => $_POST['project_id'] ?? null,
                'subject' => htmlspecialchars($_POST['subject'] ?? ''),
                'message' => htmlspecialchars($_POST['message']),
                'attachment_path' => $attachment_path
            ];

            $message_id = $this->messageModel->sendMessage($data);
            
            if ($message_id) {
                // Get receiver info to determine correct link
                $receiver = $this->userModel->getUserById($data['receiver_id']);
                
                // Determine notification link based on receiver's role
                $notificationLink = '/auth/login'; // fallback
                if ($receiver) {
                    switch($receiver['role']) {
                        case 'student':
                            $notificationLink = '/student/messages';
                            break;
                        case 'supervisor':
                            $notificationLink = '/supervisor/messages';
                            break;
                        case 'admin':
                            $notificationLink = '/admin/messages';
                            break;
                    }
                }
                
                // Notify receiver
                $this->notificationModel->addNotification(
                    $data['receiver_id'],
                    "رسالة جديدة من {$_SESSION['user_name']}",
                    $notificationLink
                );

                $this->jsonResponse(['status' => 'success', 'message' => 'Message sent successfully']);
            } else {
                $this->jsonResponse(['status' => 'error', 'message' => 'Failed to send message']);
            }
        }
    }

    public function getConversation() {
        $user1_id = $_SESSION['user_id'];
        $user2_id = $_GET['user_id'];
        $project_id = $_GET['project_id'] ?? null;

        $messages = $this->messageModel->getConversation($user1_id, $user2_id, $project_id);
        
        // Mark as read
        $this->messageModel->markConversationAsRead($user1_id, $user2_id);
        
        $this->jsonResponse(['status' => 'success', 'messages' => $messages]);
    }

    public function getInbox() {
        $messages = $this->messageModel->getInbox($_SESSION['user_id']);
        $this->jsonResponse(['status' => 'success', 'messages' => $messages]);
    }

    public function getContacts() {
        $contacts = $this->messageModel->getRecentContacts($_SESSION['user_id']);
        $this->jsonResponse(['status' => 'success', 'contacts' => $contacts]);
    }

    public function getUnreadCount() {
        $count = $this->messageModel->getUnreadCount($_SESSION['user_id']);
        $this->jsonResponse(['status' => 'success', 'count' => $count]);
    }

    public function markAsRead() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $message_id = $_POST['message_id'];
            if ($this->messageModel->markAsRead($message_id)) {
                $this->jsonResponse(['status' => 'success']);
            } else {
                $this->jsonResponse(['status' => 'error']);
            }
        }
    }
}
