-- COMPLETE DATABASE SCHEMA FOR PROTRACK
-- Reconstructed from all available project files to ensure 100% compatibility

DROP DATABASE IF EXISTS protrack_db;
CREATE DATABASE protrack_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE protrack_db;

-- 1. USERS TABLE
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student', 'supervisor') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. PROJECTS TABLE
CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    feedback TEXT DEFAULT NULL,
    student_id INT NOT NULL,
    supervisor_id INT DEFAULT NULL,
    status ENUM('pending', 'approved', 'rejected', 'completed') DEFAULT 'pending',
    file_path VARCHAR(255) DEFAULT NULL,
    attachment_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (supervisor_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. PROJECT MEMBERS (For multi-student projects)
CREATE TABLE project_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    student_id_number VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. EVALUATIONS (Supervisor evaluations)
CREATE TABLE evaluations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    supervisor_id INT NOT NULL,
    comments TEXT,
    score INT CHECK (score BETWEEN 0 AND 100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
    FOREIGN KEY (supervisor_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. MILESTONES & DELIVERABLES
CREATE TABLE milestones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    deadline DATE NOT NULL,
    status ENUM('pending', 'in_progress', 'completed') DEFAULT 'pending',
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE deliverables (
    id INT AUTO_INCREMENT PRIMARY KEY,
    milestone_id INT NOT NULL,
    submitted_by INT NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    submission_notes TEXT,
    evaluation_score INT CHECK (evaluation_score BETWEEN 0 AND 100),
    evaluation_comments TEXT,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    evaluated_at TIMESTAMP NULL,
    FOREIGN KEY (milestone_id) REFERENCES milestones(id) ON DELETE CASCADE,
    FOREIGN KEY (submitted_by) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. MEETINGS MANAGEMENT
CREATE TABLE meetings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    supervisor_id INT NOT NULL,
    student_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    meeting_date DATETIME NOT NULL,
    location VARCHAR(255),
    meeting_type ENUM('online', 'in_person') DEFAULT 'in_person',
    status ENUM('scheduled', 'completed', 'cancelled') DEFAULT 'scheduled',
    minutes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
    FOREIGN KEY (supervisor_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE meeting_tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    meeting_id INT NOT NULL,
    task_description TEXT NOT NULL,
    assigned_to INT NOT NULL,
    due_date DATE,
    status ENUM('pending', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (meeting_id) REFERENCES meetings(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. PROGRESS REPORTS
CREATE TABLE progress_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    student_id INT NOT NULL,
    report_period VARCHAR(50) NOT NULL,
    work_completed TEXT NOT NULL,
    challenges_faced TEXT,
    next_steps TEXT,
    completion_percentage INT CHECK (completion_percentage BETWEEN 0 AND 100),
    attachment_path VARCHAR(255),
    supervisor_comments TEXT,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reviewed_at TIMESTAMP NULL,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. DOCUMENT MANAGEMENT
CREATE TABLE project_documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    document_name VARCHAR(255) NOT NULL,
    document_type ENUM('proposal', 'design', 'code', 'report', 'presentation', 'other') DEFAULT 'other',
    current_version INT DEFAULT 1,
    uploaded_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE document_versions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    document_id INT NOT NULL,
    version_number INT NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    file_size INT,
    change_notes TEXT,
    uploaded_by INT NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (document_id) REFERENCES project_documents(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE document_comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    document_id INT NOT NULL,
    user_id INT NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (document_id) REFERENCES project_documents(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 9. MESSAGING SYSTEM
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    project_id INT,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    attachment_path VARCHAR(255),
    is_read TINYINT(1) DEFAULT 0,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 10. NOTIFICATIONS
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    link VARCHAR(255),
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 11. DEFENSE COMMITTEE
CREATE TABLE defense_committees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL UNIQUE,
    defense_date DATETIME,
    defense_location VARCHAR(255),
    status ENUM('scheduled', 'completed', 'cancelled') DEFAULT 'scheduled',
    final_grade DECIMAL(5,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE committee_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    committee_id INT NOT NULL,
    member_id INT NOT NULL,
    role ENUM('chair', 'internal_examiner', 'external_examiner', 'supervisor') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (committee_id) REFERENCES defense_committees(id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_member_role (committee_id, member_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE committee_evaluations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    committee_id INT NOT NULL,
    evaluator_id INT NOT NULL,
    criteria VARCHAR(255) NOT NULL,
    score DECIMAL(5,2) NOT NULL,
    comments TEXT,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (committee_id) REFERENCES defense_committees(id) ON DELETE CASCADE,
    FOREIGN KEY (evaluator_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 12. ISSUES TRACKING
CREATE TABLE project_issues (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT,
    reported_by INT NOT NULL,
    issue_type ENUM('technical', 'academic', 'administrative', 'other') DEFAULT 'other',
    priority ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    status ENUM('open', 'in_progress', 'resolved', 'closed') DEFAULT 'open',
    assigned_to INT,
    resolution TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    resolved_at TIMESTAMP NULL,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
    FOREIGN KEY (reported_by) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE issue_comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    issue_id INT NOT NULL,
    user_id INT NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (issue_id) REFERENCES project_issues(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 13. INDEXES FOR PERFORMANCE
CREATE INDEX idx_milestones_project ON milestones(project_id);
CREATE INDEX idx_milestones_deadline ON milestones(deadline);
CREATE INDEX idx_meetings_date ON meetings(meeting_date);
CREATE INDEX idx_messages_receiver ON messages(receiver_id, is_read);
CREATE INDEX idx_messages_sender ON messages(sender_id);
CREATE INDEX idx_progress_reports_project ON progress_reports(project_id);
CREATE INDEX idx_documents_project ON project_documents(project_id);
CREATE INDEX idx_issues_status ON project_issues(status);
CREATE INDEX idx_issues_priority ON project_issues(priority);

-- 14. SAMPLE DATA (Password: admin123)
-- Hash for 'admin123': $2y$10$5K4xlBTDRE0jW7HNOIDtMeGpGeXVjWPZAqJ9y7W.1D2f4vlrIKEyO

INSERT INTO users (id, name, email, password, role) VALUES 
(1, 'المدير العام', 'admin@protrack.com', '$2y$10$5K4xlBTDRE0jW7HNOIDtMeGpGeXVjWPZAqJ9y7W.1D2f4vlrIKEyO', 'admin'),
(2, 'د. أحمد', 'ahmed@protrack.com', '$2y$10$5K4xlBTDRE0jW7HNOIDtMeGpGeXVjWPZAqJ9y7W.1D2f4vlrIKEyO', 'supervisor'),
(3, 'د. سارة', 'sara@protrack.com', '$2y$10$5K4xlBTDRE0jW7HNOIDtMeGpGeXVjWPZAqJ9y7W.1D2f4vlrIKEyO', 'supervisor'),
(4, 'علي حسن', 'ali@student.com', '$2y$10$5K4xlBTDRE0jW7HNOIDtMeGpGeXVjWPZAqJ9y7W.1D2f4vlrIKEyO', 'student'),
(5, 'فاطمة عمر', 'fatima@student.com', '$2y$10$5K4xlBTDRE0jW7HNOIDtMeGpGeXVjWPZAqJ9y7W.1D2f4vlrIKEyO', 'student'),
(6, 'عمر خالد', 'omar@student.com', '$2y$10$5K4xlBTDRE0jW7HNOIDtMeGpGeXVjWPZAqJ9y7W.1D2f4vlrIKEyO', 'student');

INSERT INTO projects (id, title, description, student_id, supervisor_id, status, feedback, created_at) VALUES 
(1, 'نظام التحكم المروري بالذكاء الاصطناعي', 'استخدام الرؤية الحاسوبية لتحسين توقيت إشارات المرور.', 4, 2, 'approved', 'مقترح ممتاز، ركز على خوارزمية YOLO.', '2025-01-10 10:00:00'),
(2, 'منصة تعليم إلكتروني للأطفال', 'تطبيق ويب تفاعلي للتعليم الابتدائي.', 5, NULL, 'pending', NULL, '2025-01-12 14:00:00'),
(3, 'نظام أتمتة المنزل الذكي', 'التحكم في المنزل القائم على الـ IoT باستخدام الأردوينو وتطبيق الجوال.', 6, 3, 'completed', 'عمل ممتاز في تكامل الأجهزة.', '2025-01-05 09:00:00'),
(4, 'نظام إدارة المكتبات', 'نظام قائم على الويب لإدارة موارد مكتبة الجامعة.', 4, 2, 'completed', 'موثق بشكل جيد ويعمل بكفاءة.', '2024-05-15 10:30:00'),
(5, 'نظام حجز المواعيد الطبية', 'تطبيق جوال لحجز مواعيد الأطباء.', 5, 3, 'completed', 'تصميم واجهة مستخدم رائع.', '2024-06-20 11:45:00'),
(6, 'نظام التصويت الإلكتروني', 'تطبيق تصويت آمن قائم على البلوك تشين.', 6, 2, 'completed', 'استخدام مبتكر للبلوك تشين.', '2023-05-10 09:15:00'),
(7, 'بوت تداول العملات الرقمية', 'بوت تداول آلي لأسواق العملات الرقمية.', 4, 3, 'completed', 'تم إثبات ربحية الخوارزمية.', '2023-12-01 16:20:00');

INSERT INTO project_members (project_id, name, student_id_number) VALUES 
(1, 'خالد إبراهيم', '2021001'),
(3, 'منى أحمد', '2021005'),
(4, 'سامح علي', '2020002'),
(5, 'هدى نبيل', '2020004'),
(6, 'رامي سعيد', '2019003');

INSERT INTO evaluations (project_id, supervisor_id, score, comments) VALUES 
(3, 3, 95, 'تنفيذ متميز للأجهزة والتوثيق.'),
(4, 2, 88, 'تنفيذ قوي، بعض الأخطاء البرمجية البسيطة في التقارير.'),
(5, 3, 92, 'تجربة مستخدم رائعة وواجهة خلفية قوية.'),
(6, 2, 96, 'ميزات أمان ممتازة.'),
(7, 3, 90, 'شرح الخوارزمية المعقدة بشكل جيد.');

INSERT INTO milestones (id, project_id, title, description, deadline, created_by, status) VALUES
(1, 1, 'مرحلة تصميم المشروع', 'إكمال تصميم النظام والهندسة المعمارية', '2025-01-15', 2, 'completed'),
(2, 1, 'مرحلة التنفيذ', 'تطوير الميزات الأساسية', '2025-02-28', 2, 'in_progress'),
(3, 1, 'مرحلة الاختبار', 'إكمال اختبار النظام', '2025-03-15', 2, 'pending');

INSERT INTO deliverables (milestone_id, submitted_by, file_path, submission_notes, evaluation_score, evaluation_comments) VALUES 
(1, 4, 'uploads/deliverables/design_v1.pdf', 'مرفق وثيقة التصميم الأولية.', 90, 'تصميم منظم بشكل جيد.'),
(2, 4, 'uploads/deliverables/code_alpha.zip', 'إصدار ألفا من خوارزمية التحكم المروري.', NULL, NULL);

INSERT INTO meetings (id, project_id, supervisor_id, student_id, title, meeting_date, location, meeting_type, status) VALUES
(1, 1, 2, 4, 'اجتماع بدء المشروع', '2025-12-20 10:00:00', 'المكتب 101', 'in_person', 'completed'),
(2, 1, 2, 4, 'المزامنة الأسبوعية', '2025-12-27 11:00:00', 'Zoom', 'online', 'scheduled');

INSERT INTO meeting_tasks (meeting_id, task_description, assigned_to, due_date, status) VALUES 
(1, 'إعداد مراجعة الأدبيات', 4, '2025-12-25', 'completed'),
(1, 'إعداد بيئة التطوير', 4, '2025-12-22', 'completed');

INSERT INTO progress_reports (project_id, student_id, report_period, work_completed, completion_percentage) VALUES
(1, 4, 'الأسبوع 1 - ديسمبر 2025', 'أكملت البحث الأولي ونماذج التصميم', 25);

INSERT INTO project_documents (id, project_id, document_name, document_type, current_version, uploaded_by) VALUES 
(1, 1, 'هندسة النظام', 'design', 1, 4);

INSERT INTO document_versions (document_id, version_number, file_path, file_size, change_notes, uploaded_by) VALUES 
(1, 1, 'uploads/documents/arch_v1.pdf', 1024, 'الهندسة الأولية', 4);

INSERT INTO document_comments (document_id, user_id, comment) VALUES 
(1, 2, 'يرجى توضيح قسم مخطط قاعدة البيانات.');

INSERT INTO messages (sender_id, receiver_id, project_id, subject, message) VALUES 
(4, 2, 1, 'سؤال حول YOLO', 'د. أحمد، أي إصدار من YOLO يجب أن أستخدم؟'),
(2, 4, 1, 'رد: سؤال حول YOLO', 'استخدم YOLOv8 لأداء أفضل.');

INSERT INTO notifications (user_id, message, link) VALUES 
(4, 'تمت الموافقة على مقترح مشروعك!', 'student/dashboard.php'),
(2, 'تم تقديم تقرير تقدم جديد.', 'supervisor/reports.php');

INSERT INTO defense_committees (id, project_id, defense_date, defense_location, status, final_grade) VALUES
(1, 1, '2025-04-15 14:00:00', 'القاعة الرئيسية', 'scheduled', NULL),
(2, 3, '2025-12-10 09:00:00', 'قاعة الندوات 2', 'completed', 96.50);

INSERT INTO committee_members (committee_id, member_id, role) VALUES
(1, 2, 'supervisor'),
(1, 3, 'internal_examiner'),
(2, 3, 'supervisor'),
(2, 2, 'internal_examiner');

INSERT INTO project_issues (id, project_id, reported_by, issue_type, priority, title, description, status) VALUES 
(1, 1, 4, 'technical', 'high', 'فشل الاتصال بقاعدة البيانات', 'لا أستطيع الاتصال بقاعدة البيانات المحلية.', 'open');

INSERT INTO issue_comments (issue_id, user_id, comment) VALUES 
(1, 2, 'تحقق من بيانات الاعتماد في ملف config/config.php.');
