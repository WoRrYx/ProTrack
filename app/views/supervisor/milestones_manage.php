<?php require_once '../app/views/inc/header.php'; ?>

<div class="pagetitle">
  <h1>Manage Milestones</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>">Home</a></li>
      <li class="breadcrumb-item active">Milestones Management</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">

      <div class="card">
        <div class="card-body">
          <h5 class="card-title">
            Project Milestones
            <button class="btn btn-primary btn-sm float-end" onclick="alert('Create milestone feature coming soon!')">
              <i class="bi bi-plus-circle"></i> Create Milestone
            </button>
          </h5>
          
          <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> Create and manage project milestones, set deadlines, and evaluate student deliverables.
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<?php require_once '../app/views/inc/footer.php'; ?>
