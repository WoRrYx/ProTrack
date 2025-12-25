<?php require_once '../app/views/inc/header.php'; ?>

<div class="pagetitle">
  <h1>Manage Meetings</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>">Home</a></li>
      <li class="breadcrumb-item active">Meetings Management</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">

      <div class="card">
        <div class="card-body">
          <h5 class="card-title">
            Schedule Meetings
            <button class="btn btn-primary btn-sm float-end" onclick="alert('Schedule meeting feature coming soon!')">
              <i class="bi bi-calendar-plus"></i> Schedule Meeting
            </button>
          </h5>
          
          <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> Schedule meetings with students, record minutes, and assign action items.
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<?php require_once '../app/views/inc/footer.php'; ?>
