<?php require_once '../app/views/inc/header.php'; ?>

<div class="pagetitle">
  <h1>Report an Issue</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>">Home</a></li>
      <li class="breadcrumb-item active">Issues</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">

    <!-- Report Issue Form -->
    <div class="col-lg-6">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Report New Issue</h5>
          
          <form id="issue-form">
            <div class="mb-3">
              <label class="form-label">Issue Type</label>
              <select class="form-select" name="issue_type" required>
                <option value="">Select type...</option>
                <option value="technical">Technical</option>
                <option value="academic">Academic</option>
                <option value="administrative">Administrative</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Priority</label>
              <select class="form-select" name="priority" required>
                <option value="low">Low</option>
                <option value="medium" selected>Medium</option>
                <option value="high">High</option>
                <option value="critical">Critical</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Title</label>
              <input type="text" class="form-control" name="title" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Description</label>
              <textarea class="form-control" name="description" rows="4" required></textarea>
            </div>

            <button type="button" class="btn btn-primary" onclick="alert('Issue reporting feature coming soon!')">
              <i class="bi bi-send"></i> Submit Issue
            </button>
          </form>

        </div>
      </div>
    </div>

    <!-- My Issues -->
    <div class="col-lg-6">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">My Issues</h5>
          
          <div id="issues-list">
            <p class="text-muted">No issues reported yet.</p>
          </div>

        </div>
      </div>
    </div>

  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
  console.log('Issues page loaded - awaiting backend integration');
});
</script>

<?php require_once '../app/views/inc/footer.php'; ?>
