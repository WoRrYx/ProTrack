<?php require_once '../app/views/inc/header.php'; ?>

<div class="pagetitle">
  <h1>Project Meetings</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>">Home</a></li>
      <li class="breadcrumb-item active">Meetings</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">

      <!-- Upcoming Meetings -->
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Upcoming Meetings</h5>
          
          <div id="meetings-list">
            <div class="alert alert-info">
              <i class="bi bi-info-circle"></i> No meetings scheduled yet.
            </div>
          </div>

        </div>
      </div>

      <!-- Past Meetings -->
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Past Meetings</h5>
          
          <div id="past-meetings-list">
            <p class="text-muted">No past meetings found.</p>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<script>
// Placeholder - will be implemented when backend is ready
document.addEventListener('DOMContentLoaded', function() {
  console.log('Meetings page loaded - awaiting backend integration');
});
</script>

<?php require_once '../app/views/inc/footer.php'; ?>
