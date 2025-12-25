<?php require_once '../app/views/inc/header.php'; ?>

<div class="pagetitle">
    <h1>Assigned Projects</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Projects</h5>

                    <table class="table table-striped datatable">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Student</th>
                                <th>Members</th>
                                <th>Proposal</th>
                                <th>Status</th>
                                <th>Score</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($data['projects'])): ?>
                                <tr>
                                    <td colspan="7">No projects assigned yet.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($data['projects'] as $project): ?>
                                    <tr>
                                        <td><?php echo $project['title']; ?></td>
                                        <td><?php echo $project['student_name']; ?></td>
                                        <td>
                                            <?php
                                            if (!empty($project['members'])) {
                                                $names = array_column($project['members'], 'name');
                                                echo implode(', ', $names);
                                            } else {
                                                echo '<span class="text-muted">None</span>';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($project['attachment_path'])): ?>
                                                <a href="<?php echo URLROOT . '/' . $project['attachment_path']; ?>" target="_blank"
                                                    class="btn btn-sm btn-outline-primary">
                                                    View File
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">No File</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge <?php
                                            echo match ($project['status']) {
                                                'approved' => 'bg-success',
                                                'rejected' => 'bg-danger',
                                                'completed' => 'bg-info',
                                                default => 'bg-warning'
                                            };
                                            ?>">
                                                <?php echo ucfirst($project['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo $project['score'] ? $project['score'] : '-'; ?></td>
                                        <td>
                                            <?php if ($project['status'] == 'approved' || $project['status'] == 'completed'): ?>
                                                <button class="btn btn-warning btn-sm evaluate-btn"
                                                    data-id="<?php echo $project['id']; ?>"
                                                    data-title="<?php echo $project['title']; ?>" data-bs-toggle="modal"
                                                    data-bs-target="#evaluateModal">
                                                    Evaluate
                                                </button>
                                            <?php endif; ?>

                                            <?php if ($project['status'] == 'pending'): ?>
                                                <button class="btn btn-success btn-sm"
                                                    onclick="acceptProject(<?php echo $project['id']; ?>)">
                                                    Accept
                                                </button>
                                                <button class="btn btn-danger btn-sm request-changes-btn"
                                                    data-id="<?php echo $project['id']; ?>" data-bs-toggle="modal"
                                                    data-bs-target="#requestChangesModal">
                                                    Request Changes
                                                </button>
                                                <button class="btn btn-dark btn-sm"
                                                    onclick="rejectProject(<?php echo $project['id']; ?>)">
                                                    Reject
                                                </button>
                                            <?php endif; ?>

                                            <button class="btn btn-secondary btn-sm edit-btn"
                                                data-id="<?php echo $project['id']; ?>" data-bs-toggle="modal"
                                                data-bs-target="#editProjectModal">
                                                Edit
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Request Changes Modal -->
<div class="modal fade" id="requestChangesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Request Changes</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="request-changes-form">
                    <input type="hidden" name="project_id" id="req_project_id">
                    <div class="mb-3">
                        <label for="req_feedback" class="form-label">Feedback (Required)</label>
                        <textarea class="form-control" id="req_feedback" name="feedback" rows="3" required
                            placeholder="Explain what needs to be changed..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger">Submit Request</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Evaluate Modal -->
<div class="modal fade" id="evaluateModal" tabindex="-1" aria-labelledby="evaluateModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="evaluateModalLabel">Evaluate Project</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="evaluate-form">
                    <input type="hidden" name="project_id" id="eval_project_id">
                    <input type="hidden" name="supervisor_id" value="<?php echo $_SESSION['user_id']; ?>">
                    <div class="mb-3">
                        <label for="score" class="form-label">Score (0-100)</label>
                        <input type="number" class="form-control" id="score" name="score" min="0" max="100" required>
                    </div>
                    <div class="mb-3">
                        <label for="comments" class="form-label">Comments</label>
                        <textarea class="form-control" id="comments" name="comments" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Evaluation</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Project Modal -->
<div class="modal fade" id="editProjectModal" tabindex="-1" aria-labelledby="editProjectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editProjectModalLabel">Edit Project Proposal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="edit-project-form">
                    <input type="hidden" name="project_id" id="edit_project_id">
                    <div class="mb-3">
                        <label for="edit_title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="edit_title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Description</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="3"
                            required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="edit_feedback" class="form-label">Feedback (to Student)</label>
                        <textarea class="form-control" id="edit_feedback" name="feedback" rows="3"
                            placeholder="Add comments for the student to see..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Project</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const evaluateModal = document.getElementById('evaluateModal');
    evaluateModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const projectId = button.getAttribute('data-id');
        const modalInput = evaluateModal.querySelector('#eval_project_id');
        modalInput.value = projectId;
    });

    document.getElementById('evaluate-form').addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>جاري الحفظ...';

        fetch('<?php echo URLROOT; ?>/supervisor/evaluateProject', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Save Evaluation';
                if (data.status === 'success') {
                    showToast('تم حفظ التقييم بنجاح', 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast(data.message || 'فشل حفظ التقييم', 'error');
                }
            })
            .catch(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Save Evaluation';
                showToast('حدث خطأ غير متوقع', 'error');
            });
    });

    // Edit Modal Logic
    const editModal = document.getElementById('editProjectModal');
    editModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const projectId = button.getAttribute('data-id');

        // Fetch project details with error handling
        fetch('<?php echo URLROOT; ?>/supervisor/getProject/' + projectId)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                document.getElementById('edit_project_id').value = data.id;
                document.getElementById('edit_title').value = data.title;
                document.getElementById('edit_description').value = data.description;
                document.getElementById('edit_feedback').value = data.feedback || '';
            })
            .catch(err => {
                console.error('Failed to load project:', err);
                showToast('فشل تحميل بيانات المشروع', 'error');
            });
    });

    document.getElementById('edit-project-form').addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>جاري التحديث...';

        fetch('<?php echo URLROOT; ?>/supervisor/updateProject', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Update Project';
                if (data.status === 'success') {
                    showToast('تم تحديث المشروع بنجاح', 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast(data.message || 'فشل تحديث المشروع', 'error');
                }
            })
            .catch(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Update Project';
                showToast('حدث خطأ غير متوقع', 'error');
            });
    });

    // Request Changes Logic
    const reqModal = document.getElementById('requestChangesModal');
    reqModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const projectId = button.getAttribute('data-id');
        document.getElementById('req_project_id').value = projectId;
    });

    document.getElementById('request-changes-form').addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>جاري الإرسال...';

        fetch('<?php echo URLROOT; ?>/supervisor/requestChanges', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Submit Request';
                if (data.status === 'success') {
                    showToast('تم طلب التعديلات بنجاح', 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast(data.message || 'فشل طلب التعديلات', 'error');
                }
            })
            .catch(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Submit Request';
                showToast('حدث خطأ غير متوقع', 'error');
            });
    });

    function acceptProject(id) {
        if (confirm('هل أنت متأكد من قبول هذا المشروع؟')) {
            const formData = new FormData();
            formData.append('project_id', id);

            fetch('<?php echo URLROOT; ?>/supervisor/acceptProject', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        showToast('تم قبول المشروع بنجاح', 'success');
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        showToast('خطأ: ' + (data.message || 'خطأ غير معروف'), 'error');
                    }
                })
                .catch(() => showToast('حدث خطأ غير متوقع', 'error'));
        }
    }

    function rejectProject(id) {
        if (confirm('هل أنت متأكد من رفض هذا المشروع؟')) {
            const formData = new FormData();
            formData.append('project_id', id);

            fetch('<?php echo URLROOT; ?>/supervisor/rejectProject', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        showToast('تم رفض المشروع', 'warning');
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        showToast('خطأ: ' + (data.message || 'خطأ غير معروف'), 'error');
                    }
                })
                .catch(() => showToast('حدث خطأ غير متوقع', 'error'));
        }
    }
</script>

<?php require_once '../app/views/inc/footer.php'; ?>