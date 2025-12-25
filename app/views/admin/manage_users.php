<?php require_once '../app/views/inc/header.php'; ?>

<div class="pagetitle">
  <h1>إدارة المستخدمين</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>">الرئيسية</a></li>
      <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>/admin/dashboard">لوحة التحكم</a></li>
      <li class="breadcrumb-item active">المستخدمون</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section">
  <div class="row">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title">كل المستخدمين</h5>
                    <div class="d-flex gap-2">
                        <select id="role-filter" class="form-select w-auto">
                            <option value="all" <?php echo ($data['current_role'] == 'all' || !$data['current_role']) ? 'selected' : ''; ?>>كل الأدوار</option>
                            <option value="student" <?php echo ($data['current_role'] == 'student') ? 'selected' : ''; ?>>طالب</option>
                            <option value="supervisor" <?php echo ($data['current_role'] == 'supervisor') ? 'selected' : ''; ?>>مشرف</option>
                            <option value="admin" <?php echo ($data['current_role'] == 'admin') ? 'selected' : ''; ?>>مسؤول</option>
                        </select>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                            إضافة مستخدم
                        </button>
                    </div>
                </div>
                
                <div id="alert-box"></div>

                <div class="table-responsive">
                    <table class="table table-striped datatable">
                        <thead>
                            <tr>
                                <th class="col-name">الاسم</th>
                                <th class="col-name">البريد الإلكتروني</th>
                                <th class="col-status">الدور</th>
                                <th class="col-actions">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody id="users-table-body">
                            <?php foreach($data['users'] as $user): ?>
                            <tr id="user-row-<?php echo $user['id']; ?>">
                                <td class="text-start"><?php echo $user['name']; ?></td>
                                <td><?php echo $user['email']; ?></td>
                                <td>
                                    <span class="badge <?php 
                                        echo match($user['role']) {
                                            'admin' => 'bg-danger',
                                            'supervisor' => 'bg-info text-dark',
                                            'student' => 'bg-primary',
                                            default => 'bg-secondary'
                                        };
                                    ?>">
                                        <?php 
                                            $roles = [
                                                'admin' => 'مسؤول',
                                                'supervisor' => 'مشرف',
                                                'student' => 'طالب'
                                            ];
                                            echo $roles[$user['role']] ?? ucfirst($user['role']);
                                        ?>
                                    </span>
                                </td>
                                <td>
                                     <?php if($user['role'] !== 'admin'): ?>
                                    <button class="btn btn-danger btn-sm delete-user" data-id="<?php echo $user['id']; ?>">
                                        <i class="bi bi-trash"></i> حذف
                                    </button>
                                     <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
  </div>
</section>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addUserModalLabel">إضافة مستخدم جديد</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="add-user-form">
          <div class="mb-3">
            <label for="name" class="form-label">الاسم</label>
            <input type="text" class="form-control" id="name" name="name" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">البريد الإلكتروني</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">كلمة المرور</label>
            <input type="password" class="form-control" id="password" name="password" required>
          </div>
          <div class="mb-3">
            <label for="role" class="form-label">الدور</label>
            <select class="form-select" id="role" name="role">
                <option value="student">طالب</option>
                <option value="supervisor">مشرف</option>
                <option value="admin">مسؤول</option>
            </select>
          </div>
          <button type="submit" class="btn btn-primary">حفظ المستخدم</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
    // Add User AJAX
    document.getElementById('add-user-form').addEventListener('submit', function(e){
        e.preventDefault();
        const formData = new FormData(this);
        
        fetch('<?php echo URLROOT; ?>/admin/addUser', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                showToast('تمت إضافة المستخدم بنجاح!', 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                showToast(data.message || 'فشل إضافة المستخدم', 'error');
            }
        });
    });

    // Delete User AJAX
    document.querySelectorAll('.delete-user').forEach(btn => {
        btn.addEventListener('click', function(){
            const id = this.getAttribute('data-id');
            if(confirm('هل أنت متأكد من حذف هذا المستخدم؟')) {
                fetch('<?php echo URLROOT; ?>/admin/deleteUser/' + id, {
                    method: 'POST'
                })
                .then(response => response.json())
                .then(data => {
                    if(data.status === 'success') {
                        showToast('تم حذف المستخدم بنجاح', 'success');
                        document.getElementById('user-row-' + id).remove();
                    } else {
                        showToast('فشل حذف المستخدم', 'error');
                    }
                });
            }
        });
    });
    // Role Filter
    // Role Filter (Server-Side)
    document.getElementById('role-filter').addEventListener('change', function() {
        const filterValue = this.value;
        const url = new URL(window.location.href);
        url.searchParams.set('role', filterValue);
        window.location.href = url.toString();
    });
</script>

<?php require_once '../app/views/inc/footer.php'; ?>
