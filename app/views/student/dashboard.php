<?php require_once '../app/views/inc/header.php'; ?>

<div class="pagetitle">
  <h1>My Projects</h1>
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
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title">Projects List</h5>
            <?php if (!$data['hasApproved']): ?>
              <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#proposeProjectModal">
                Propose New Project
              </button>
            <?php else: ?>
              <button type="button" class="btn btn-success" disabled>
                Project Approved (Locked)
              </button>
            <?php endif; ?>
          </div>

          <?php if (empty($data['projects'])): ?>
            <p class="text-center">No projects found. Propose one now!</p>
          <?php else: ?>
            <table class="table table-striped datatable">
              <thead>
                <tr>
                  <th>Title</th>
                  <th>Description</th>
                  <th>Supervisor</th>
                  <th>Status</th>
                  <th>Feedback</th>
                  <th>Date</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($data['projects'] as $project): ?>
                  <tr>
                    <td><?php echo $project['title']; ?></td>
                    <td><?php echo $project['description']; ?></td>
                    <td><?php echo $project['supervisor_name'] ? $project['supervisor_name'] : 'Not Assigned'; ?></td>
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
                    <td>
                      <?php if (!empty($project['feedback'])): ?>
                        <button class="btn btn-info btn-sm" data-bs-toggle="modal"
                          data-bs-target="#feedbackModal<?php echo $project['id']; ?>">
                          View Feedback
                        </button>

                        <!-- Feedback Modal -->
                        <div class="modal fade" id="feedbackModal<?php echo $project['id']; ?>" tabindex="-1"
                          aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title">Supervisor Feedback</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                <p><?php echo nl2br($project['feedback']); ?></p>
                              </div>
                            </div>
                          </div>
                        </div>
                      <?php else: ?>
                        <span class="text-muted">No feedback</span>
                      <?php endif; ?>

                      <?php if ($project['status'] == 'pending' || $project['status'] == 'changes_requested' || $project['status'] == 'approved'): ?>
                        <button class="btn btn-secondary btn-sm edit-btn" data-id="<?php echo $project['id']; ?>"
                          data-bs-toggle="modal" data-bs-target="#editProjectModal">
                          Edit
                        </button>
                      <?php endif; ?>
                    </td>
                    <td><?php echo $project['created_at']; ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Propose Project Modal -->
<div class="modal fade" id="proposeProjectModal" tabindex="-1" aria-labelledby="proposeProjectModalLabel"
  aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="proposeProjectModalLabel">Propose Project</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="propose-project-form" enctype="multipart/form-data">
          <div class="mb-3">
            <label for="title" class="form-label">Project Title</label>
            <input type="text" class="form-control" id="title" name="title" required>
          </div>
          <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
          </div>

          <div class="mb-3">
            <label for="proposal_file" class="form-label">Proposal File (PDF/DOC/DOCX)</label>
            <input type="file" class="form-control" id="proposal_file" name="proposal_file">
          </div>

          <div class="mb-3">
            <label class="form-label">Team Members</label>
            <div id="team-members-container">
              <!-- Dynamic Items -->
            </div>
            <button type="button" class="btn btn-secondary btn-sm mt-2" onclick="addTeamMember()">+ Add Member</button>
          </div>

          <button type="submit" class="btn btn-primary">Submit Proposal</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Edit Project Modal -->
<div class="modal fade" id="editProjectModal" tabindex="-1" aria-labelledby="editProjectModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editProjectModalLabel">Edit Project</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="edit-project-form" enctype="multipart/form-data">
          <input type="hidden" name="project_id" id="edit_project_id">

          <div class="mb-3">
            <label for="edit_title" class="form-label">Project Title</label>
            <input type="text" class="form-control" id="edit_title" name="title" required>
          </div>
          <div class="mb-3">
            <label for="edit_description" class="form-label">Description</label>
            <textarea class="form-control" id="edit_description" name="description" rows="3" required></textarea>
          </div>

          <div class="mb-3">
            <label for="edit_proposal_file" class="form-label">Proposal File (Optional - Leave empty to keep
              current)</label>
            <input type="file" class="form-control" id="edit_proposal_file" name="proposal_file">
            <small class="text-muted">Current file will be replaced if you upload a new one.</small>
          </div>

          <div class="mb-3">
            <label class="form-label">Team Members</label>
            <div id="edit-team-members-container">
              <!-- Dynamic Items -->
            </div>
            <button type="button" class="btn btn-secondary btn-sm mt-2" onclick="addEditTeamMember()">+ Add
              Member</button>
          </div>

          <button type="submit" class="btn btn-primary">Update Project</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  function addTeamMember() {
    const container = document.getElementById('team-members-container');
    const div = document.createElement('div');
    div.className = 'row mb-2';
    div.innerHTML = `
            <div class="col">
                <input type="text" class="form-control" name="member_name[]" placeholder="Student Name" required>
            </div>
            <div class="col">
                <input type="text" class="form-control" name="member_id[]" placeholder="Student ID" required>
            </div>
            <div class="col-auto">
                <button type="button" class="btn btn-danger" onclick="this.parentElement.parentElement.remove()">X</button>
            </div>
        `;
    container.appendChild(div);
  }

  function addEditTeamMember(name = '', id = '') {
    const container = document.getElementById('edit-team-members-container');
    const div = document.createElement('div');
    div.className = 'row mb-2';
    div.innerHTML = `
            <div class="col">
                <input type="text" class="form-control" name="member_name[]" placeholder="Student Name" value="${name}" required>
            </div>
            <div class="col">
                <input type="text" class="form-control" name="member_id[]" placeholder="Student ID" value="${id}" required>
            </div>
            <div class="col-auto">
                <button type="button" class="btn btn-danger" onclick="this.parentElement.parentElement.remove()">X</button>
            </div>
        `;
    container.appendChild(div);
  }

  document.getElementById('propose-project-form').addEventListener('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>جاري الإرسال...';

    fetch('<?php echo URLROOT; ?>/student/proposeProject', {
      method: 'POST',
      body: formData
    })
      .then(response => response.json())
      .then(data => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
        if (data.status === 'success') {
          showToast(data.message || 'تم تقديم المقترح بنجاح!', 'success');
          setTimeout(() => location.reload(), 1500);
        } else {
          showToast(data.message || 'فشل تقديم المقترح', 'error');
        }
      })
      .catch(err => {
        console.error(err);
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
        showToast('حدث خطأ غير متوقع', 'error');
      });
  });

  // Edit Modal Logic
  const editModal = document.getElementById('editProjectModal');
  editModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const projectId = button.getAttribute('data-id');

    // Fetch project details
    fetch('<?php echo URLROOT; ?>/student/getProject/' + projectId)
      .then(response => {
        if (!response.ok) throw new Error('Network response was not ok');
        return response.json();
      })
      .then(data => {
        if (data.status === 'error') {
          showToast(data.message || 'فشل تحميل بيانات المشروع', 'error');
          return;
        }
        document.getElementById('edit_project_id').value = data.id;
        document.getElementById('edit_title').value = data.title;
        document.getElementById('edit_description').value = data.description;

        // Clear and populate members
        const container = document.getElementById('edit-team-members-container');
        container.innerHTML = '';
        if (data.members && data.members.length > 0) {
          data.members.forEach(member => {
            addEditTeamMember(member.name, member.student_id_number);
          });
        }
      })
      .catch(err => {
        console.error('Error fetching project:', err);
        showToast('فشل تحميل بيانات المشروع', 'error');
      });
  });

  document.getElementById('edit-project-form').addEventListener('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>جاري الحفظ...';

    fetch('<?php echo URLROOT; ?>/student/updateProject', {
      method: 'POST',
      body: formData
    })
      .then(response => response.json())
      .then(data => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
        if (data.status === 'success') {
          showToast(data.message || 'تم تحديث المشروع بنجاح!', 'success');
          setTimeout(() => location.reload(), 1500);
        } else {
          showToast(data.message || 'فشل تحديث المشروع', 'error');
        }
      })
      .catch(err => {
        console.error(err);
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
        showToast('حدث خطأ غير متوقع', 'error');
      });
  });
</script>

<?php require_once '../app/views/inc/footer.php'; ?>