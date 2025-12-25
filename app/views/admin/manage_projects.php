<?php require_once '../app/views/inc/header.php'; ?>

<div class="pagetitle">
    <h1>Manage Projects</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>/admin/dashboard">Dashboard</a></li>
            <li class="breadcrumb-item active">Projects</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">All Projects</h5>

                    <div class="table-responsive">
                        <table class="table table-striped datatable">
                            <thead>
                                <tr>
                                    <th class="col-title">العنوان</th>
                                    <th class="col-name">الطالب</th>
                                    <th class="col-members">الأعضاء</th>
                                    <th class="col-name">المشرف</th>
                                    <th class="col-status">المقترح</th>
                                    <th class="col-status">الحالة</th>
                                    <th class="col-actions">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($data['projects'] as $project): ?>
                                    <tr>
                                        <td class="text-start"><?php echo $project['title']; ?></td>
                                        <td><?php echo $project['student_name']; ?></td>
                                        <td class="cell-multi-line">
                                            <?php
                                            if (!empty($project['members'])) {
                                                $names = array_column($project['members'], 'name');
                                                foreach ($names as $name) {
                                                    echo '<span class="badge bg-secondary mb-1">' . $name . '</span> ';
                                                }
                                            } else {
                                                echo '<span class="text-muted small">لا يوجد</span>';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php if ($project['supervisor_name']): ?>
                                                <span
                                                    class="badge bg-info text-dark"><?php echo $project['supervisor_name']; ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">غير محدد</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($project['attachment_path'])): ?>
                                                <a href="<?php echo URLROOT . '/' . $project['attachment_path']; ?>"
                                                    target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-file-earmark-pdf"></i> عرض
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">لا يوجد ملف</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge <?php
                                            echo match ($project['status']) {
                                                'approved' => 'bg-success',
                                                'rejected' => 'bg-danger',
                                                'completed' => 'bg-info',
                                                default => 'bg-warning text-dark'
                                            };
                                            ?>">
                                                <?php
                                                $statuses = [
                                                    'pending' => 'قيد الانتظار',
                                                    'approved' => 'موافق عليه',
                                                    'rejected' => 'مرفوض',
                                                    'completed' => 'مكتمل'
                                                ];
                                                echo $statuses[$project['status']] ?? ucfirst($project['status']);
                                                ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($project['status'] == 'pending'): ?>
                                                <button class="btn btn-success btn-sm assign-btn"
                                                    data-id="<?php echo $project['id']; ?>" data-bs-toggle="modal"
                                                    data-bs-target="#assignModal">
                                                    <i class="bi bi-person-check"></i> تعيين
                                                </button>
                                                <button class="btn btn-danger btn-sm reject-btn"
                                                    onclick="rejectProject(<?php echo $project['id']; ?>)">
                                                    <i class="bi bi-x-circle"></i> رفض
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

<!-- Assign Modal -->
<div class="modal fade" id="assignModal" tabindex="-1" aria-labelledby="assignModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignModalLabel">Assign Supervisor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="assign-form">
                    <input type="hidden" name="project_id" id="project_id">
                    <div class="mb-3">
                        <label for="supervisor_id" class="form-label">Select Supervisor</label>
                        <select class="form-select" id="supervisor_id" name="supervisor_id">
                            <?php foreach ($data['supervisors'] as $supervisor): ?>
                                <option value="<?php echo $supervisor['id']; ?>"><?php echo $supervisor['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Assign</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const assignModal = document.getElementById('assignModal');
    assignModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const projectId = button.getAttribute('data-id');
        const modalInput = assignModal.querySelector('#project_id');
        modalInput.value = projectId;
    });

    document.getElementById('assign-form').addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>جاري التعيين...';

        fetch('<?php echo URLROOT; ?>/admin/assignSupervisor', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Assign';
                if (data.status === 'success') {
                    showToast('تم تعيين المشرف بنجاح', 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast(data.message || 'فشل تعيين المشرف', 'error');
                }
            })
            .catch(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Assign';
                showToast('حدث خطأ غير متوقع', 'error');
            });
    });

    function rejectProject(id) {
        if (confirm('هل أنت متأكد من رفض هذا المشروع؟')) {
            const formData = new FormData();
            formData.append('project_id', id);

            fetch('<?php echo URLROOT; ?>/admin/rejectProject', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        showToast('تم رفض المشروع', 'warning');
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        showToast(data.message || 'فشل رفض المشروع', 'error');
                    }
                })
                .catch(() => showToast('حدث خطأ غير متوقع', 'error'));
        }
    }
</script>

<?php require_once '../app/views/inc/footer.php'; ?>