<?php require_once '../app/views/inc/header.php'; ?>

<div class="pagetitle">
  <h1>Project Milestones</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>">Home</a></li>
      <li class="breadcrumb-item active">Milestones</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">

      <!-- Milestones Timeline -->
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Project Milestones Timeline</h5>

          <div id="milestones-container">
            <!-- Dynamic milestones will be loaded here -->
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<!-- Submit Deliverable Modal -->
<div class="modal fade" id="submitDeliverableModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Submit Deliverable</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="submit-deliverable-form" enctype="multipart/form-data">
          <input type="hidden" name="milestone_id" id="deliverable_milestone_id">

          <div class="mb-3">
            <label for="deliverable_file" class="form-label">Upload File *</label>
            <input type="file" class="form-control" id="deliverable_file" name="file" required>
            <small class="text-muted">Accepted: PDF, DOC, DOCX, ZIP (Max 10MB)</small>
          </div>

          <div class="mb-3">
            <label for="submission_notes" class="form-label">Notes</label>
            <textarea class="form-control" id="submission_notes" name="notes" rows="3"></textarea>
          </div>

          <button type="submit" class="btn btn-primary">Submit Deliverable</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- View Deliverables Modal -->
<div class="modal fade" id="viewDeliverablesModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Submitted Deliverables</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="deliverables-list">
          <!-- Dynamic content -->
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  let projectId = null;

  // Fetch user's projects and milestones
  document.addEventListener('DOMContentLoaded', function () {
    fetchProjects();
  });

  function fetchProjects() {
    fetch('<?php echo URLROOT; ?>/student/getProjects')
      .then(response => response.json())
      .then(data => {
        if (data.status === 'success' && data.projects.length > 0) {
          // Get first approved/active project
          const project = data.projects.find(p => p.status === 'approved') || data.projects[0];
          projectId = project.id;
          fetchMilestones(projectId);
        } else {
          document.getElementById('milestones-container').innerHTML =
            '<div class="alert alert-info">No active project found. Please propose a project first.</div>';
        }
      });
  }

  function fetchMilestones(projectId) {
    fetch(`<?php echo URLROOT; ?>/milestone/getByProject/${projectId}`)
      .then(response => response.json())
      .then(data => {
        if (data.status === 'success') {
          displayMilestones(data.milestones);
        }
      });
  }

  function displayMilestones(milestones) {
    const container = document.getElementById('milestones-container');

    if (milestones.length === 0) {
      container.innerHTML = '<div class="alert alert-info">No milestones created yet by your supervisor.</div>';
      return;
    }

    let html = '<div class="timeline">';

    milestones.forEach(milestone => {
      const statusBadge = milestone.status === 'completed' ? 'success' :
        milestone.status === 'in_progress' ? 'warning' : 'secondary';

      const isOverdue = new Date(milestone.deadline) < new Date() && milestone.status !== 'completed';

      html += `
        <div class="card mb-3 ${isOverdue ? 'border-danger' : ''}">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <h5 class="card-title">
                  <i class="bi bi-flag-fill text-primary"></i> ${milestone.title}
                  <span class="badge bg-${statusBadge} ms-2">${milestone.status}</span>
                  ${isOverdue ? '<span class="badge bg-danger ms-1">Overdue</span>' : ''}
                </h5>
                <p class="card-text">${milestone.description || 'No description'}</p>
                <p class="mb-0">
                  <i class="bi bi-calendar"></i> <strong>Deadline:</strong> ${new Date(milestone.deadline).toLocaleDateString()}
                  <br>
                  <i class="bi bi-file-earmark"></i> <strong>Deliverables:</strong> ${milestone.deliverables_count} submitted
                </p>
              </div>
              <div class="btn-group" role="group">
                <button class="btn btn-primary btn-sm" onclick="openSubmitModal(${milestone.id})">
                  <i class="bi bi-upload"></i> Submit
                </button>
                <button class="btn btn-info btn-sm" onclick="viewDeliverables(${milestone.id})">
                  <i class="bi bi-eye"></i> View
                </button>
              </div>
            </div>
          </div>
        </div>
      `;
    });

    html += '</div>';
    container.innerHTML = html;
  }

  function openSubmitModal(milestoneId) {
    document.getElementById('deliverable_milestone_id').value = milestoneId;
    const modal = new bootstrap.Modal(document.getElementById('submitDeliverableModal'));
    modal.show();
  }

  function viewDeliverables(milestoneId) {
    fetch(`<?php echo URLROOT; ?>/milestone/getDeliverables/${milestoneId}`)
      .then(response => response.json())
      .then(data => {
        if (data.status === 'success') {
          displayDeliverables(data.deliverables);
          const modal = new bootstrap.Modal(document.getElementById('viewDeliverablesModal'));
          modal.show();
        }
      });
  }

  function displayDeliverables(deliverables) {
    const container = document.getElementById('deliverables-list');

    if (deliverables.length === 0) {
      container.innerHTML = '<p class="text-muted">No deliverables submitted yet.</p>';
      return;
    }

    let html = '<div class="list-group">';
    deliverables.forEach(d => {
      const evaluated = d.evaluation_score !== null;
      html += `
        <div class="list-group-item">
          <div class="d-flex justify-content-between">
            <div>
              <h6>${d.submitted_by_name} - ${new Date(d.submitted_at).toLocaleString()}</h6>
              <p class="mb-1">${d.submission_notes || 'No notes'}</p>
              <a href="<?php echo URLROOT; ?>/${d.file_path}" target="_blank" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-download"></i> Download
              </a>
            </div>
            <div>
              ${evaluated ? `
                <span class="badge bg-success">Score: ${d.evaluation_score}/100</span>
                <p class="mt-2"><small>${d.evaluation_comments}</small></p>
              ` : '<span class="badge bg-warning">Pending Evaluation</span>'}
            </div>
          </div>
        </div>
      `;
    });
    html += '</div>';
    container.innerHTML = html;
  }

  // Submit deliverable form
  document.getElementById('submit-deliverable-form').addEventListener('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>جاري الرفع...';

    fetch('<?php echo URLROOT; ?>/milestone/submitDeliverable', {
      method: 'POST',
      body: formData
    })
      .then(response => response.json())
      .then(data => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Submit Deliverable';
        if (data.status === 'success') {
          showToast(data.message || 'تم تسليم الملف بنجاح', 'success');
          bootstrap.Modal.getInstance(document.getElementById('submitDeliverableModal')).hide();
          this.reset();
          fetchMilestones(projectId);
        } else {
          showToast(data.message || 'فشل التسليم', 'error');
        }
      })
      .catch(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Submit Deliverable';
        showToast('حدث خطأ غير متوقع', 'error');
      });
  });
</script>

<?php require_once '../app/views/inc/footer.php'; ?>