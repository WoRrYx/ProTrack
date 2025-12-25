<?php require_once '../app/views/inc/header.php'; ?>

<div class="pagetitle">
    <h1>إدارة لجان المناقشة</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>">الرئيسية</a></li>
            <li class="breadcrumb-item active">اللجان</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        لجان المناقشة
                        <button class="btn btn-primary btn-sm float-end" data-bs-toggle="modal"
                            data-bs-target="#createCommitteeModal">
                            <i class="bi bi-plus-circle"></i> تشكيل لجنة جديدة
                        </button>
                    </h5>

                    <?php if (empty($data['committees'])): ?>
                        <div class="alert alert-info">
                            لم يتم تشكيل أي لجان مناقشة بعد.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped datatable">
                                <thead>
                                    <tr>
                                        <th class="col-title">المشروع</th>
                                        <th class="col-name">الطالب</th>
                                        <th class="col-date">التاريخ والوقت</th>
                                        <th class="col-name">المكان</th>
                                        <th class="col-members">الأعضاء</th>
                                        <th class="col-status">الدرجة النهائية</th>
                                        <th class="col-status">الحالة</th>
                                        <th class="col-actions">إجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($data['committees'] as $committee): ?>
                                        <tr>
                                            <td class="text-start"><?php echo $committee['project_title']; ?></td>
                                            <td><?php echo $committee['student_name']; ?></td>
                                            <td class="cell-multi-line">
                                                <?php if ($committee['defense_date']): ?>
                                                    <small class="text-muted">📅
                                                        <?php echo date('Y/m/d', strtotime($committee['defense_date'])); ?></small>
                                                    <small class="text-muted">🕐
                                                        <?php echo date('H:i', strtotime($committee['defense_date'])); ?></small>
                                                <?php else: ?>
                                                    <span class="badge bg-warning text-dark">غير مجدول</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($committee['defense_location'])): ?>
                                                    <small>📍 <?php echo $committee['defense_location']; ?></small>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="cell-multi-line">
                                                <?php if (!empty($committee['members'])): ?>
                                                    <?php foreach ($committee['members'] as $member): ?>
                                                        <span class="badge bg-secondary mb-1" title="<?php echo $member['role']; ?>">
                                                            <?php echo $member['name']; ?>
                                                            <small>(<?php
                                                            $roles = [
                                                                'supervisor' => 'مشرف',
                                                                'internal_examiner' => 'ممتحن داخلي',
                                                                'external_examiner' => 'ممتحن خارجي',
                                                                'chair' => 'رئيس'
                                                            ];
                                                            echo $roles[$member['role']] ?? $member['role'];
                                                            ?>)</small>
                                                        </span>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <span class="text-muted small">لا يوجد أعضاء</span>
                                                <?php endif; ?>
                                                <br>
                                                <a href="#" class="btn btn-sm btn-outline-primary mt-1"
                                                    onclick="openAddMemberModal(<?php echo $committee['id']; ?>)">
                                                    <i class="bi bi-plus-circle"></i> إضافة عضو
                                                </a>
                                            </td>
                                            <td>
                                                <?php if ($committee['final_grade']): ?>
                                                    <strong class="text-primary"><?php echo $committee['final_grade']; ?>%</strong>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php
                                                $statuses = [
                                                    'scheduled' => 'مجدول',
                                                    'completed' => 'مكتمل',
                                                    'cancelled' => 'ملغي'
                                                ];
                                                $statusClass = 'bg-secondary';
                                                if ($committee['status'] == 'scheduled')
                                                    $statusClass = 'bg-info text-dark';
                                                if ($committee['status'] == 'completed')
                                                    $statusClass = 'bg-success';
                                                if ($committee['status'] == 'cancelled')
                                                    $statusClass = 'bg-danger';
                                                ?>
                                                <span
                                                    class="badge <?php echo $statusClass; ?>"><?php echo $statuses[$committee['status']] ?? ucfirst($committee['status']); ?></span>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-sm btn-light"
                                                        data-bs-toggle="dropdown">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="#"
                                                                onclick="openScheduleModal(<?php echo $committee['id']; ?>, '<?php echo $committee['defense_date']; ?>', '<?php echo $committee['defense_location']; ?>')">
                                                                <i class="bi bi-calendar-event"></i> جدولة / تعديل
                                                            </a></li>
                                                        <li>
                                                            <hr class="dropdown-divider">
                                                        </li>
                                                        <li><a class="dropdown-item text-danger" href="#"
                                                                onclick="deleteCommittee(<?php echo $committee['id']; ?>)">
                                                                <i class="bi bi-trash"></i> حذف
                                                            </a></li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- Create Committee Modal -->
<div class="modal fade" id="createCommitteeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تشكيل لجنة مناقشة جديدة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="createCommitteeForm">
                    <div class="mb-3">
                        <label class="form-label">اختر المشروع</label>
                        <select class="form-select" name="project_id" required>
                            <?php if (empty($data['available_projects'])): ?>
                                <option value="" disabled selected>لا توجد مشاريع مؤهلة حالياً</option>
                            <?php else: ?>
                                <option value="">اختر...</option>
                                <?php foreach ($data['available_projects'] as $proj): ?>
                                    <option value="<?php echo $proj['id']; ?>"><?php echo $proj['title']; ?>
                                        (<?php echo $proj['student_name']; ?>)</option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <div class="form-text">القائمة تعرض المشاريع المعتمدة التي ليس لها لجنة.</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label">تاريخ المناقشة</label>
                            <input type="datetime-local" class="form-control" name="defense_date">
                        </div>
                        <div class="col-6">
                            <label class="form-label">المكان</label>
                            <input type="text" class="form-control" name="defense_location"
                                placeholder="مثال: القاعة الرئيسية">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-primary" onclick="createCommittee()">إنشاء اللجنة</button>
            </div>
        </div>
    </div>
</div>

<!-- Add Member Modal -->
<div class="modal fade" id="addMemberModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">إضافة عضو للجنة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addMemberForm">
                    <input type="hidden" name="committee_id" id="member_committee_id">
                    <div class="mb-3">
                        <label class="form-label">اختر العضو</label>
                        <select class="form-select" name="member_id" required>
                            <option value="">اختر...</option>
                            <?php foreach ($data['supervisors'] as $sup): ?>
                                <option value="<?php echo $sup['id']; ?>"><?php echo $sup['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الدور</label>
                        <select class="form-select" name="role" required>
                            <option value="internal_examiner">ممتحن داخلي</option>
                            <option value="external_examiner">ممتحن خارجي</option>
                            <option value="chair">رئيس اللجنة</option>
                            <option value="supervisor">مشرف</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-primary" onclick="addMember()">إضافة</button>
            </div>
        </div>
    </div>
</div>

<!-- Schedule Defense Modal -->
<div class="modal fade" id="scheduleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">جدولة المناقشة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="scheduleForm">
                    <input type="hidden" name="committee_id" id="schedule_committee_id">
                    <div class="mb-3">
                        <label class="form-label">تاريخ ووقت المناقشة</label>
                        <input type="datetime-local" class="form-control" name="defense_date" id="schedule_date"
                            required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">المكان</label>
                        <input type="text" class="form-control" name="defense_location" id="schedule_location" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-primary" onclick="saveSchedule()">حفظ الموعد</button>
            </div>
        </div>
    </div>
</div>

<script>
    function createCommittee() {
        const form = document.getElementById('createCommitteeForm');
        const formData = new FormData(form);
        const submitBtn = document.querySelector('#createCommitteeModal .btn-primary');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>جاري الإنشاء...';

        fetch('<?php echo URLROOT; ?>/admin/createCommittee', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'إنشاء اللجنة';
                if (data.status === 'success') {
                    showToast('تم إنشاء اللجنة بنجاح', 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast(data.message || 'فشل إنشاء اللجنة', 'error');
                }
            })
            .catch(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'إنشاء اللجنة';
                showToast('حدث خطأ غير متوقع', 'error');
            });
    }

    function openAddMemberModal(committeeId) {
        document.getElementById('member_committee_id').value = committeeId;
        new bootstrap.Modal(document.getElementById('addMemberModal')).show();
    }

    function addMember() {
        const form = document.getElementById('addMemberForm');
        const formData = new FormData(form);
        const submitBtn = document.querySelector('#addMemberModal .btn-primary');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>جاري الإضافة...';

        fetch('<?php echo URLROOT; ?>/admin/addCommitteeMember', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'إضافة';
                if (data.status === 'success') {
                    showToast('تم إضافة العضو بنجاح', 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast(data.message || 'فشل إضافة العضو', 'error');
                }
            })
            .catch(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'إضافة';
                showToast('حدث خطأ غير متوقع', 'error');
            });
    }

    function openScheduleModal(id, date, location) {
        document.getElementById('schedule_committee_id').value = id;
        if (date) document.getElementById('schedule_date').value = date.replace(' ', 'T');
        if (location) document.getElementById('schedule_location').value = location;
        new bootstrap.Modal(document.getElementById('scheduleModal')).show();
    }

    function saveSchedule() {
        const form = document.getElementById('scheduleForm');
        const formData = new FormData(form);
        const submitBtn = document.querySelector('#scheduleModal .btn-primary');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>جاري الحفظ...';

        fetch('<?php echo URLROOT; ?>/admin/scheduleDefense', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'حفظ الموعد';
                if (data.status === 'success') {
                    showToast('تم حفظ الموعد بنجاح', 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast(data.message || 'فشل حفظ الموعد', 'error');
                }
            })
            .catch(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'حفظ الموعد';
                showToast('حدث خطأ غير متوقع', 'error');
            });
    }

    function deleteCommittee(id) {
        if (confirm('هل أنت متأكد من حذف هذه اللجنة؟')) {
            fetch('<?php echo URLROOT; ?>/admin/deleteCommittee/' + id, {
                method: 'POST'
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        showToast('تم حذف اللجنة بنجاح', 'success');
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        showToast(data.message || 'فشل حذف اللجنة', 'error');
                    }
                })
                .catch(() => showToast('حدث خطأ غير متوقع', 'error'));
        }
    }
</script>

<?php require_once '../app/views/inc/footer.php'; ?>