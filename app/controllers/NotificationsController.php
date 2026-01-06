<?php
namespace App\Controllers;

use App\Core\Controller;

class NotificationsController extends Controller { // Class name matches file name (mapped by router usually, but standard is NotificationController. Let's use Notifications to match URL /notifications/...)
    private $notificationModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
             // header('Location: ' . URLROOT . '/auth/login');
             // For AJAX, better to return 401
             http_response_code(401);
             exit;
        }
        $this->notificationModel = $this->model('Notification');
    }

    public function getUnread() {
        $notifications = $this->notificationModel->getUnreadNotifications($_SESSION['user_id']);
        $this->jsonResponse([
            'status' => 'success',
            'count' => count($notifications),
            'notifications' => $notifications
        ]);
    }
    
    public function markAllRead() {
        if($this->notificationModel->markAllAsRead($_SESSION['user_id'])) {
            $this->jsonResponse(['status' => 'success']);
        } else {
             $this->jsonResponse(['status' => 'error']);
        }
    }
}
