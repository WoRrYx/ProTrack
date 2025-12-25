<?php require_once '../app/views/inc/header.php'; ?>

<div class="pagetitle">
  <h1>Progress Reports</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>">Home</a></li>
      <li class="breadcrumb-item active">Progress Reports</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">

      <div class="card">
        <div class="card-body">
          <h5 class="card-title">
            My Progress Reports
            <button class="btn btn-primary btn-sm float-end" onclick="alert('Submit report feature coming soon!')">
              <i class="bi bi-plus-circle"></i> Submit New Report
            </button>
          </h5>
          
          <div id="reports-list">
            <div class="alert alert-info">
              <i class="bi bi-info-circle"></i> No progress reports submitted yet. Submit your first report to track your project progress!
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
  console.log('Progress Reports page loaded - awaiting backend integration');
});
</script>

<?php require_once '../app/views/inc/footer.php'; ?>
