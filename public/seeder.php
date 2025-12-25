<?php
require_once '../app/core/Database.php';
require_once '../config/config.php';

use App\Core\Database;

$db = Database::getInstance()->getConnection();

echo "Seeding Database...<br>";

// 1. Create Supervisors
$supervisors = [
    ['name' => 'Dr. Ahmed', 'email' => 'ahmed@protrack.com', 'password' => '123456'],
    ['name' => 'Dr. Sara', 'email' => 'sara@protrack.com', 'password' => '123456']
];

foreach ($supervisors as $sup) {
    if (!userExists($db, $sup['email'])) {
        insertUser($db, $sup, 'supervisor');
        echo "Created Supervisor: {$sup['name']} ({$sup['email']})<br>";
    }
}

// 2. Create Students
$students = [
    ['name' => 'Ali Hassan', 'email' => 'ali@student.com', 'password' => '123456'],
    ['name' => 'Fatima Omar', 'email' => 'fatima@student.com', 'password' => '123456'],
    ['name' => 'Omar Khaled', 'email' => 'omar@student.com', 'password' => '123456']
];

foreach ($students as $stu) {
    if (!userExists($db, $stu['email'])) {
        insertUser($db, $stu, 'student');
        echo "Created Student: {$stu['name']} ({$stu['email']})<br>";
    }
}

// 3. Create Projects
// Need IDs
$sup1 = getUserId($db, 'ahmed@protrack.com');
$sup2 = getUserId($db, 'sara@protrack.com');
$stu1 = getUserId($db, 'ali@student.com');
$stu2 = getUserId($db, 'fatima@student.com');
$stu3 = getUserId($db, 'omar@student.com');

$projects = [
    [
        'title' => 'AI Traffic Control System',
        'description' => 'Using computer vision to optimize traffic light timing.',
        'student_id' => $stu1,
        'supervisor_id' => $sup1,
        'status' => 'approved',
        'feedback' => 'Great proposal, focus on the YOLO algorithm.'
    ],
    [
        'title' => 'E-Learning Platform for Kids',
        'description' => 'Interactive web application for primary school education.',
        'student_id' => $stu2,
        'supervisor_id' => null,
        'status' => 'pending',
        'feedback' => null
    ],
    [
        'title' => 'Smart Home Automation',
        'description' => 'IoT based home control using Arduino and Mobile App.',
        'student_id' => $stu3,
        'supervisor_id' => $sup2,
        'status' => 'completed',
        'feedback' => 'Excellent work on the hardware integration.'
    ]
];

foreach ($projects as $proj) {
    insertProject($db, $proj);
    echo "Created Project: {$proj['title']}<br>";
}

echo "Seeding Completed!<br>";
echo "<strong>Default Password for everyone: 123456</strong>";

// Helper Functions
function userExists($db, $email) {
    $stmt = $db->prepare("SELECT id FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    return $stmt->rowCount() > 0;
}

function insertUser($db, $data, $role) {
    $sql = "INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':name' => $data['name'],
        ':email' => $data['email'],
        ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
        ':role' => $role
    ]);
}

function getUserId($db, $email) {
    $stmt = $db->prepare("SELECT id FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    return $stmt->fetchColumn();
}

function insertProject($db, $data) {
    // Check duplication
    $stmt = $db->prepare("SELECT id FROM projects WHERE title = :title");
    $stmt->execute([':title' => $data['title']]);
    if ($stmt->rowCount() > 0) return;

    $sql = "INSERT INTO projects (title, description, student_id, supervisor_id, status, feedback) VALUES (:title, :description, :student_id, :supervisor_id, :status, :feedback)";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':title' => $data['title'],
        ':description' => $data['description'],
        ':student_id' => $data['student_id'],
        ':supervisor_id' => $data['supervisor_id'],
        ':status' => $data['status'],
        ':feedback' => $data['feedback']
    ]);
}
