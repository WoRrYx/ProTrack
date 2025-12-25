<?php
// app/controllers/MeetingController.php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Meeting;
use App\Models\Notification;

class MeetingController extends Controller {
    private $meetingModel;
    private $notificationModel;

    public function __construct() {
        $this->meetingModel = new Meeting();
        $this->notificationModel = new Notification();
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'project_id' => $_POST['project_id'],
                'supervisor_id' => $_POST['supervisor_id'],
                'student_id' => $_POST['student_id'],
                'title' => htmlspecialchars($_POST['title']),
                'meeting_date' => $_POST['meeting_date'],
                'location' => htmlspecialchars($_POST['location'] ?? ''),
                'meeting_type' => $_POST['meeting_type'] ?? 'in_person'
            ];

            $meeting_id = $this->meetingModel->createMeeting($data);
            
            if ($meeting_id) {
                // Notify both supervisor and student
                $message = "New meeting scheduled: {$data['title']} on " . date('d M Y', strtotime($data['meeting_date']));
                
                $this->notificationModel->create([
                    'user_id' => $data['student_id'],
                    'message' => $message,
                    'link' => '/student/meetings'
                ]);

                $this->jsonResponse(['status' => 'success', 'message' => 'Meeting scheduled successfully', 'meeting_id' => $meeting_id]);
            } else {
                $this->jsonResponse(['status' => 'error', 'message' => 'Failed to schedule meeting']);
            }
        }
    }

    public function getByProject($project_id) {
        $meetings = $this->meetingModel->getMeetingsByProject($project_id);
        $this->jsonResponse(['status' => 'success', 'meetings' => $meetings]);
    }

    public function getByUser() {
        $meetings = $this->meetingModel->getMeetingsByUser($_SESSION['user_id']);
        $this->jsonResponse(['status' => 'success', 'meetings' => $meetings]);
    }

    public function saveMeetingMinutes() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $meeting_id = $_POST['meeting_id'];
            $minutes = htmlspecialchars($_POST['minutes']);

            if ($this->meetingModel->updateMeetingMinutes($meeting_id, $minutes)) {
                $this->jsonResponse(['status' => 'success', 'message' => 'Meeting minutes saved successfully']);
            } else {
                $this->jsonResponse(['status' => 'error', 'message' => 'Failed to save minutes']);
            }
        }
    }

    public function addTask() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'meeting_id' => $_POST['meeting_id'],
                'task_description' => htmlspecialchars($_POST['task_description']),
                'assigned_to' => $_POST['assigned_to'],
                'due_date' => $_POST['due_date'] ?? null
            ];

            if ($this->meetingModel->addMeetingTask($data)) {
                // Notify assigned user
                $this->notificationModel->create([
                    'user_id' => $data['assigned_to'],
                    'message' => "New task assigned: {$data['task_description']}",
                    'link' => '/student/meetings'
                ]);

                $this->jsonResponse(['status' => 'success', 'message' => 'Task added successfully']);
            } else {
                $this->jsonResponse(['status' => 'error', 'message' => 'Failed to add task']);
            }
        }
    }

    public function getTasks($meeting_id) {
        $tasks = $this->meetingModel->getMeetingTasks($meeting_id);
        $this->jsonResponse(['status' => 'success', 'tasks' => $tasks]);
    }

    public function updateTaskStatus() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $task_id = $_POST['task_id'];
            $status = $_POST['status'];

            if ($this->meetingModel->updateTaskStatus($task_id, $status)) {
                $this->jsonResponse(['status' => 'success', 'message' => 'Task status updated']);
            } else {
                $this->jsonResponse(['status' => 'error', 'message' => 'Failed to update task']);
            }
        }
    }
}
