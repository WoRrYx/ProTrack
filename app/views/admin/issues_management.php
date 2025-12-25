<?php require_once '../app/views/inc/header.php'; ?>

<div class="pagetitle">
  <h1>Issues Management</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>">Home</a></li>
      <li class="breadcrumb-item active">Issues</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">

    <!-- Statistics Cards -->
    <div class="col-lg-3 col-md-6">
      <div class="card info-card">
        <div class="card-body">
          <h5 class="card-title">Open Issues</h5>
          <div class="d-flex align-items-center">
            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center" style="background: #ffebee;">
              <i class="bi bi-exclamation-circle" style="color: #f44336;"></i>
            </div>
            <div class="ps-3">
              <h6>0</h6>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-6">
      <div class="card info-card">
        <div class="card-body">
          <h5 class="card-title">In Progress</h5>
          <div class="d-flex align-items-center">
            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center" style="background: #fff3e0;">
              <i class="bi bi-clock-history" style="color: #ff9800;"></i>
            </div>
            <div class="ps-3">
              <h6>0</h6>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-6">
      <div class="card info-card">
        <div class="card-body">
          <h5 class="card-title">Resolved</h5>
          <div class="d-flex align-items-center">
            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center" style="background: #e8f5e9;">
              <i class="bi bi-check-circle" style="color: #4caf50;"></i>
            </div>
            <div class="ps-3">
              <h6>0</h6>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-6">
      <div class="card info-card">
        <div class="card-body">
          <h5 class="card-title">Critical</h5>
          <div class="d-flex align-items-center">
            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center" style="background: #fce4ec;">
              <i class="bi bi-exclamation-triangle-fill" style="color: #e91e63;"></i>
            </div>
            <div class="ps-3">
              <h6>0</h6>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

  <div class="row">
    <div class="col-lg-12">

      <div class="card">
        <div class="card-body">
          <h5 class="card-title">All Issues</h5>
          
          <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> Monitor and resolve reported issues. Assign issues to supervisors and track resolution progress.
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<?php require_once '../app/views/inc/footer.php'; ?>
