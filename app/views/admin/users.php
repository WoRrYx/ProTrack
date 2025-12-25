<!-- app/views/admin/users.php -->
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Users / Admin - ProTrack</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="<?= '/assets/img/favicon.png' ?>" rel="icon">
  <link href="<?= '/assets/img/apple-touch-icon.png' ?>" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="/assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="/assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="/assets/css/style.css" rel="stylesheet">

  <!-- jQuery (Required for AJAX) -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="index.html" class="logo d-flex align-items-center">
        <span class="d-none d-lg-block">ProTrack</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">
        <li class="nav-item dropdown pe-3">
          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <span class="d-none d-md-block dropdown-toggle ps-2">Admin</span>
          </a>
        </li>
      </ul>
    </nav>
  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">
      <li class="nav-item">
        <a class="nav-link " href="/admin/manageUsers">
          <i class="bi bi-people"></i>
          <span>Manage Users</span>
        </a>
      </li>
      <!-- Add other links here -->
    </ul>
  </aside><!-- End Sidebar-->

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Manage Users</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/">Home</a></li>
          <li class="breadcrumb-item active">Users</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Users List
                  <button type="button" class="btn btn-primary float-end" data-bs-toggle="modal" data-bs-target="#addUserModal">
                      <i class="bi bi-person-plus"></i> Add New User
                  </button>
              </h5>
              
              <!-- Table with stripped rows -->
              <table class="table datatable" id="usersTable">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Role</th>
                    <th scope="col">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <!-- Data loaded via AJAX -->
                </tbody>
              </table>
              <!-- End Table with stripped rows -->

            </div>
          </div>

        </div>
      </div>
    </section>

  </main><!-- End #main -->

  <!-- Add User Modal -->
  <div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add New User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addUserForm">
            <div class="mb-3">
              <label for="name" class="form-label">Full Name</label>
              <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email address</label>
              <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
               <label for="role" class="form-label">Role</label>
               <select class="form-select" id="role" name="role">
                   <option value="student">Student</option>
                   <option value="supervisor">Supervisor</option>
                   <!-- Admin creation restricted usually, but allowed here if needed -->
               </select>
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div id="formAlert" class="alert d-none"></div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" id="saveUserBtn">Save User</button>
        </div>
      </div>
    </div>
  </div><!-- End Add User Modal -->

  <!-- Vendor JS Files -->
  <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- Template Main JS File -->
  <script src="/assets/js/main.js"></script>

  <!-- Custom AJAX Logic -->
  <script>
    $(document).ready(function() {
        loadUsers();

        // Load Users
        function loadUsers() {
            $.ajax({
                url: '/admin/getUsers',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        let rows = '';
                        response.data.forEach(function(user, index) {
                            rows += `
                                <tr>
                                    <th scope="row">${user.id}</th>
                                    <td>${user.name}</td>
                                    <td>${user.email}</td>
                                    <td>${user.role}</td>
                                    <td>
                                        <button class="btn btn-sm btn-danger delete-btn" data-id="${user.id}">Delete</button>
                                    </td>
                                </tr>
                            `;
                        });
                        $('#usersTable tbody').html(rows);
                    }
                },
                error: function(xhr) {
                    console.error('Error fetching users:', xhr);
                }
            });
        }

        // Add User
        $('#saveUserBtn').click(function() {
            const formData = $('#addUserForm').serialize();
            $.ajax({
                url: '/admin/createUser',
                method: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        $('#formAlert').removeClass('d-none alert-danger').addClass('alert-success').text(response.message);
                        loadUsers(); // Refresh table
                        $('#addUserForm')[0].reset();
                        setTimeout(() => {
                           $('#addUserModal').modal('hide'); 
                           $('#formAlert').addClass('d-none');
                        }, 1500);
                    } else {
                        $('#formAlert').removeClass('d-none alert-success').addClass('alert-danger').text(response.message);
                    }
                },
                error: function(xhr) {
                     let msg = 'An error occurred.';
                     if(xhr.responseJSON && xhr.responseJSON.message) {
                         msg = xhr.responseJSON.message;
                     }
                     $('#formAlert').removeClass('d-none alert-success').addClass('alert-danger').text(msg);
                }
            });
        });

        // Delete User
        $(document).on('click', '.delete-btn', function() {
            if(!confirm('Are you sure you want to delete this user?')) return;
            
            const userId = $(this).data('id');
            $.ajax({
                url: '/admin/deleteUser/' + userId, // Using ID in URL as simpler param or POST data
                method: 'POST',
                data: {},
                success: function(response) {
                    if (response.status === 'success') {
                         loadUsers();
                    } else {
                        alert(response.message);
                    }
                },
                error: function() {
                    alert('Error deleting user.');
                }
            });
        });
    });
  </script>

</body>
</html>
