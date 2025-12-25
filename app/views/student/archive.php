<?php require APPROOT . '/views/inc/header.php'; ?>
<div class="container-fluid">
    <div class="row">
        <?php require APPROOT . '/views/inc/sidebar_student.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Project Archive</h1>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <input type="text" id="searchArchive" class="form-control" placeholder="Search projects...">
                </div>
                <div class="col-md-3">
                    <select id="yearFilter" class="form-select">
                        <option value="">All Years</option>
                        <option value="2025">2025</option>
                        <option value="2024">2024</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100" onclick="loadArchive()">Filter</button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Student</th>
                            <th>Supervisor</th>
                            <th>Year</th>
                            <th>Score</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="archiveTableBody">
                        <!-- Loaded via AJAX -->
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', loadArchive);

function loadArchive() {
    // Implement AJAX to fetch archived projects
    // For now, static placeholder or fetch from StudentController::getArchived
}
</script>
<?php require APPROOT . '/views/inc/footer.php'; ?>
