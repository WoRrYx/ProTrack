<?php require_once '../app/views/inc/header.php'; ?>

<div class="pagetitle">
  <h1>Project Documents</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>">Home</a></li>
      <li class="breadcrumb-item active">Documents</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">

      <div class="card">
        <div class="card-body">
          <h5 class="card-title">
            Document Library
            <button class="btn btn-primary btn-sm float-end" onclick="alert('Upload feature coming soon!')">
              <i class="bi bi-upload"></i> Upload Document
            </button>
          </h5>
          
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>Document Name</th>
                  <th>Version</th>
                  <th>Upload Date</th>
                  <th>Size</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody id="documents-table">
                <tr>
                  <td colspan="5" class="text-center text-muted">No documents uploaded yet</td>
                </tr>
              </tbody>
            </table>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
  console.log('Documents page loaded - awaiting backend integration');
});
</script>

<?php require_once '../app/views/inc/footer.php'; ?>
