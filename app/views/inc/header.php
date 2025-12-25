<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title><?php echo SITENAME; ?></title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="<?php echo URLROOT; ?>/assets/img/favicon.png" rel="icon">
  <link href="<?php echo URLROOT; ?>/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts - Arabic -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?php echo URLROOT; ?>/assets/vendor/bootstrap/css/bootstrap.rtl.min.css" rel="stylesheet">
  <link href="<?php echo URLROOT; ?>/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="<?php echo URLROOT; ?>/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="<?php echo URLROOT; ?>/assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="<?php echo URLROOT; ?>/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="<?php echo URLROOT; ?>/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="<?php echo URLROOT; ?>/assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="<?php echo URLROOT; ?>/assets/css/style.css" rel="stylesheet">
  
  <!-- RTL Custom CSS -->
  <style>
    * {
      font-family: 'Cairo', sans-serif !important;
    }
    body {
      text-align: right;
    }
    .sidebar {
      right: 0;
      left: auto;
    }
    #main {
      margin-right: 300px;
      margin-left: 0;
    }
    .toggle-sidebar #main {
      margin-right: 0;
    }
    .header .header-nav {
      margin-right: auto;
      margin-left: 0;
    }
    .breadcrumb {
      direction: rtl;
    }
    .pagetitle h1 {
      text-align: right;
    }

    /* ========== Professional Table Styling ========== */
    
    /* Main table container */
    .table-responsive {
      border-radius: 8px;
      overflow-x: auto;
      box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    /* Table base styles */
    .table {
      border-collapse: separate !important;
      border-spacing: 0;
      margin-bottom: 0;
      font-size: 0.95rem;
    }

    /* Table headers */
    .table thead th {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      font-weight: 600;
      padding: 14px 16px;
      border-bottom: 2px solid #dee2e6;
      white-space: nowrap;
      vertical-align: middle;
      text-align: center;
      color: #495057;
      font-size: 0.9rem;
      letter-spacing: 0.3px;
      position: sticky;
      top: 0;
      z-index: 10;
    }

    .table thead th:first-child {
      border-top-right-radius: 8px;
    }

    .table thead th:last-child {
      border-top-left-radius: 8px;
    }

    /* Table body cells */
    .table tbody td {
      padding: 12px 16px;
      vertical-align: middle;
      border-bottom: 1px solid #f0f0f0;
      text-align: center;
    }

    .table tbody tr {
      transition: background-color 0.2s ease;
    }

    .table tbody tr:hover {
      background-color: #f8f9fa;
    }

    .table tbody tr:last-child td {
      border-bottom: none;
    }

    .table tbody tr:last-child td:first-child {
      border-bottom-right-radius: 8px;
    }

    .table tbody tr:last-child td:last-child {
      border-bottom-left-radius: 8px;
    }

    /* Striped tables */
    .table-striped tbody tr:nth-of-type(odd) {
      background-color: rgba(0, 0, 0, 0.02);
    }

    .table-striped tbody tr:nth-of-type(odd):hover {
      background-color: #f1f3f5;
    }

    /* Column width management */
    .table .col-actions {
      width: 100px;
      min-width: 100px;
      text-align: center;
    }

    .table .col-status {
      width: 120px;
      min-width: 120px;
      text-align: center;
    }

    .table .col-date {
      min-width: 150px;
      white-space: nowrap;
    }

    .table .col-title {
      min-width: 200px;
      max-width: 300px;
      text-align: right;
    }

    .table .col-members {
      min-width: 180px;
    }

    .table .col-name {
      min-width: 140px;
      text-align: right;
    }

    /* Badge improvements */
    .badge {
      font-size: 0.8rem;
      padding: 0.4em 0.75em;
      font-weight: 500;
      border-radius: 6px;
      letter-spacing: 0.2px;
      display: inline-block;
      margin: 2px;
    }

    /* Multi-line cell content */
    .cell-multi-line small {
      display: block;
      line-height: 1.5;
      margin-bottom: 3px;
      color: #6c757d;
    }

    .cell-multi-line small:last-child {
      margin-bottom: 0;
    }

    .cell-multi-line small.text-muted {
      font-size: 0.85rem;
    }

    /* Button groups in tables */
    .table .btn-group {
      display: inline-flex;
    }

    .table .btn-sm {
      padding: 0.25rem 0.6rem;
      font-size: 0.85rem;
      border-radius: 4px;
    }

    /* Dropdown in table */
    .table .dropdown-menu {
      font-size: 0.9rem;
      border-radius: 6px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    /* Text alignment helpers for RTL */
    .table td.text-start,
    .table th.text-start {
      text-align: right !important;
    }

    .table td.text-end,
    .table th.text-end {
      text-align: left !important;
    }

    /* DataTables compatibility */
    .datatable-table {
      width: 100% !important;
    }

    .datatable-container {
      border-radius: 8px;
      overflow: hidden;
    }

    /* Responsive improvements */
    @media (max-width: 768px) {
      .table {
        font-size: 0.85rem;
      }

      .table thead th,
      .table tbody td {
        padding: 10px 12px;
      }

      .badge {
        font-size: 0.75rem;
        padding: 0.3em 0.6em;
      }
    }

    /* Status-specific badge colors */
    .badge.bg-warning {
      background-color: #ffc107 !important;
      color: #000 !important;
    }

    .badge.bg-success {
      background-color: #198754 !important;
    }

    .badge.bg-danger {
      background-color: #dc3545 !important;
    }

    .badge.bg-info {
      background-color: #0dcaf0 !important;
      color: #000 !important;
    }

    .badge.bg-secondary {
      background-color: #6c757d !important;
    }

    .badge.bg-primary {
      background-color: #0d6efd !important;
    }

    /* Empty state in tables */
    .table tbody tr.empty-state td {
      text-align: center;
      padding: 40px 20px;
      color: #6c757d;
      font-style: italic;
    }
    
    /* ========== RTL Sidebar Toggle Fix ========== */
    /* Fix sidebar position for RTL layout */
    .sidebar {
      right: 0 !important;
      left: auto !important;
    }
    
    /* When sidebar is toggled (hidden) */
    body.toggle-sidebar .sidebar {
      right: -300px !important;
      left: auto !important;
    }
    
    /* Adjust main content margin for RTL */
    @media (min-width: 1200px) {
      #main, #footer {
        margin-right: 300px !important;
        margin-left: 0 !important;
      }
      
      body.toggle-sidebar #main,
      body.toggle-sidebar #footer {
        margin-right: 0 !important;
        margin-left: 0 !important;
      }
    }
    
    /* Mobile: sidebar starts hidden on right */
    @media (max-width: 1199px) {
      .sidebar {
        right: -300px !important;
      }
      
      /* When toggled on mobile, show sidebar */
      body.toggle-sidebar .sidebar {
        right: 0 !important;
      }
    }
  </style>

</head>

<body>

  <?php if(isset($_SESSION['user_id'])): ?>
  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="<?php echo URLROOT; ?>" class="logo d-flex align-items-center">
        <img src="<?php echo URLROOT; ?>/assets/img/logo.jpg" alt="" style="max-height: 40px;">
        <span style="color: #ca2a2aff;" class="d-none d-lg-block"><?php echo SITENAME; ?></span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item dropdown">

          <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-bell"></i>
            <span class="badge bg-primary badge-number" id="notif-count"></span>
          </a><!-- End Notification Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications" id="notif-list">
            <li class="dropdown-header">
              لديك <span id="notif-count-text">0</span> إشعارات جديدة
              <a href="#" onclick="markAllRead()"><span class="badge rounded-pill bg-primary p-2 ms-2">وضع علامة كمقروء</span></a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <!-- Dynamic Items -->
          </ul><!-- End Notification Dropdown Items -->

        </li><!-- End Notification Nav -->
        
        <script>
            function fetchNotifications() {
                fetch('<?php echo URLROOT; ?>/notifications/getUnread')
                .then(response => response.json())
                .then(data => {
                    if(data.status === 'success') {
                        const count = data.count;
                        const notifs = data.notifications;
                        
                        document.getElementById('notif-count').innerText = count > 0 ? count : '';
                        document.getElementById('notif-count-text').innerText = count;
                        
                        const list = document.getElementById('notif-list');
                        // Keep header and divider
                        const header = list.querySelector('.dropdown-header').outerHTML;
                        const divider = '<li><hr class="dropdown-divider"></li>';
                        
                        let html = header + divider;
                        
                        if(notifs.length === 0) {
                             html += '<li class="notification-item"><div><h4>لا توجد إشعارات جديدة</h4></div></li>';
                        } else {
                            notifs.forEach(n => {
                                const link = n.link || '#';
                                html += `
                                <li class="notification-item" style="cursor: pointer;" onclick="window.location.href='<?php echo URLROOT; ?>${link}'">
                                  <i class="bi bi-info-circle text-primary"></i>
                                  <div>
                                    <h4>إشعار جديد</h4>
                                    <p>${n.message}</p>
                                    <p class="text-muted small">${new Date(n.created_at).toLocaleString('ar-EG')}</p>
                                  </div>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                `;
                            });
                        }
                        list.innerHTML = html;
                    }
                });
            }

            function markAllRead() {
                 fetch('<?php echo URLROOT; ?>/notifications/markAllRead')
                 .then(() => fetchNotifications());
            }

            // Fetch on load and every 30 seconds
            document.addEventListener('DOMContentLoaded', fetchNotifications);
            setInterval(fetchNotifications, 30000);
        </script>

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <!-- <img src="assets/img/profile-img.jpg" alt="Profile" class="rounded-circle"> -->
            <span class="d-none d-md-block dropdown-toggle ps-2"><?php echo $_SESSION['user_name']; ?></span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6><?php echo $_SESSION['user_name']; ?></h6>
              <span><?php echo $_SESSION['user_role']; ?></span>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="<?php echo URLROOT; ?>/auth/logout">
                <i class="bi bi-box-arrow-right"></i>
                <span>تسجيل الخروج</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <!-- Admin Links -->
      <?php if($_SESSION['user_role'] == 'admin'): ?>
      <li class="nav-item">
        <a class="nav-link " href="<?php echo URLROOT; ?>/admin/dashboard">
          <i class="bi bi-grid"></i>
          <span>لوحة التحكم</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="<?php echo URLROOT; ?>/admin/manageUsers">
          <i class="bi bi-people"></i><span>إدارة المستخدمين</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="<?php echo URLROOT; ?>/admin/manageProjects">
          <i class="bi bi-journal-text"></i><span>إدارة المشاريع</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="<?php echo URLROOT; ?>/admin/committee_management">
          <i class="bi bi-people"></i><span>لجان المناقشة</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="<?php echo URLROOT; ?>/admin/project_archive">
          <i class="bi bi-archive"></i><span>أرشيف المشاريع</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="<?php echo URLROOT; ?>/admin/analytics">
          <i class="bi bi-bar-chart"></i><span>الإحصائيات</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="<?php echo URLROOT; ?>/admin/issues_management">
          <i class="bi bi-exclamation-circle"></i><span>إدارة المشاكل</span>
        </a>
      </li>
      <?php endif; ?>

      <!-- Student Links -->
      <?php if($_SESSION['user_role'] == 'student'): ?>
      <li class="nav-item">
         <a class="nav-link " href="<?php echo URLROOT; ?>/student/dashboard">
          <i class="bi bi-grid"></i>
          <span>لوحة التحكم</span>
        </a>
      </li>
      <li class="nav-item">
         <a class="nav-link collapsed" href="<?php echo URLROOT; ?>/student/milestones">
          <i class="bi bi-flag"></i>
          <span>المراحل</span>
        </a>
      </li>
      <li class="nav-item">
         <a class="nav-link collapsed" href="<?php echo URLROOT; ?>/student/meetings">
          <i class="bi bi-calendar-event"></i>
          <span>الاجتماعات</span>
        </a>
      </li>
      <li class="nav-item">
         <a class="nav-link collapsed" href="<?php echo URLROOT; ?>/student/progress_reports">
          <i class="bi bi-graph-up"></i>
          <span>تقارير التقدم</span>
        </a>
      </li>
      <li class="nav-item">
         <a class="nav-link collapsed" href="<?php echo URLROOT; ?>/student/documents">
          <i class="bi bi-folder"></i>
          <span>المستندات</span>
        </a>
      </li>
      <li class="nav-item">
         <a class="nav-link collapsed" href="<?php echo URLROOT; ?>/student/messages">
          <i class="bi bi-chat-dots"></i>
          <span>الرسائل</span>
        </a>
      </li>
      <li class="nav-item">
         <a class="nav-link collapsed" href="<?php echo URLROOT; ?>/student/issues">
          <i class="bi bi-exclamation-triangle"></i>
          <span>الإبلاغ عن مشكلة</span>
        </a>
      </li>
      <?php endif; ?>

       <!-- Supervisor Links -->
      <?php if($_SESSION['user_role'] == 'supervisor'): ?>
      <li class="nav-item">
         <a class="nav-link " href="<?php echo URLROOT; ?>/supervisor/dashboard">
          <i class="bi bi-grid"></i>
          <span>لوحة التحكم</span>
        </a>
      </li>
      <li class="nav-item">
         <a class="nav-link collapsed" href="<?php echo URLROOT; ?>/supervisor/milestones_manage">
          <i class="bi bi-flag"></i>
          <span>إدارة المراحل</span>
        </a>
      </li>
      <li class="nav-item">
         <a class="nav-link collapsed" href="<?php echo URLROOT; ?>/supervisor/meetings_manage">
          <i class="bi bi-calendar-event"></i>
          <span>إدارة الاجتماعات</span>
        </a>
      </li>
      <li class="nav-item">
         <a class="nav-link collapsed" href="<?php echo URLROOT; ?>/supervisor/progress_review">
          <i class="bi bi-graph-up"></i>
          <span>مراجعة التقدم</span>
        </a>
      </li>
      <li class="nav-item">
         <a class="nav-link collapsed" href="<?php echo URLROOT; ?>/supervisor/documents_review">
          <i class="bi bi-folder"></i>
          <span>مراجعة المستندات</span>
        </a>
      </li>
      <li class="nav-item">
         <a class="nav-link collapsed" href="<?php echo URLROOT; ?>/supervisor/messages">
          <i class="bi bi-chat-dots"></i>
          <span>الرسائل</span>
        </a>
      </li>
      <li class="nav-item">
         <a class="nav-link collapsed" href="<?php echo URLROOT; ?>/supervisor/committee">
          <i class="bi bi-people"></i>
          <span>لجنة المناقشة</span>
        </a>
      </li>
      <?php endif; ?>

    </ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">
  <?php else: ?>
  <main>
  <?php endif; ?>
