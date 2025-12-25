<?php require_once '../app/views/inc/header.php'; ?>

<div class="pagetitle">
  <h1>System Analytics</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>">Home</a></li>
      <li class="breadcrumb-item active">Analytics</li>
    </ol>
  </nav>
</div>

<section class="section dashboard">
  <div class="row">

    <!-- Project Statistics Cards -->
    <div class="col-lg-3 col-md-6">
      <div class="card info-card">
        <div class="card-body">
          <h5 class="card-title">Total Projects</h5>
          <div class="d-flex align-items-center">
            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center" style="background: #e0f7fa;">
              <i class="bi bi-journal-text" style="color: #0097a7;"></i>
            </div>
            <div class="ps-3">
              <h6 id="total-projects">0</h6>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-6">
      <div class="card info-card">
        <div class="card-body">
          <h5 class="card-title">Approved</h5>
          <div class="d-flex align-items-center">
            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center" style="background: #e8f5e9;">
              <i class="bi bi-check-circle" style="color: #4caf50;"></i>
            </div>
            <div class="ps-3">
              <h6 id="approved-projects">0</h6>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-6">
      <div class="card info-card">
        <div class="card-body">
          <h5 class="card-title">Pending</h5>
          <div class="d-flex align-items-center">
            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center" style="background: #fff3e0;">
              <i class="bi bi-clock-history" style="color: #ff9800;"></i>
            </div>
            <div class="ps-3">
              <h6 id="pending-projects">0</h6>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-6">
      <div class="card info-card">
        <div class="card-body">
          <h5 class="card-title">Completed</h5>
          <div class="d-flex align-items-center">
            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center" style="background: #e1f5fe;">
              <i class="bi bi-trophy" style="color: #03a9f4;"></i>
            </div>
            <div class="ps-3">
              <h6 id="completed-projects">0</h6>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

  <div class="row">

    <!-- Completion Rate Chart -->
    <div class="col-lg-8">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Monthly Completion Rates</h5>
          <canvas id="completionChart" style="max-height: 400px;"></canvas>
        </div>
      </div>
    </div>

    <!-- Top Students -->
    <div class="col-lg-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Top Performing Students</h5>
          <div id="top-students-list">
            <!-- Dynamic content -->
          </div>
        </div>
      </div>
    </div>

  </div>

  <div class="row">

    <!-- Supervisor Performance -->
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Supervisor Performance</h5>
          <table class="table table-striped datatable">
            <thead>
              <tr>
                <th>Supervisor Name</th>
                <th>Total Projects</th>
                <th>Completed Projects</th>
                <th>Average Grade</th>
              </tr>
            </thead>
            <tbody id="supervisor-performance">
              <!-- Dynamic content -->
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>

  <!-- Recent Activity -->
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Recent Activity</h5>
          <div class="activity" id="recent-activity">
            <!-- Dynamic content -->
          </div>
        </div>
      </div>
    </div>
  </div>

</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let completionChart = null;

document.addEventListener('DOMContentLoaded', function() {
  loadProjectStats();
  loadCompletionRates();
  loadTopStudents();
  loadSupervisorPerformance();
  loadRecentActivity();
});

function loadProjectStats() {
  fetch('<?php echo URLROOT; ?>/analytics/getProjectStats')
  .then(response => response.json())
  .then(data => {
    document.getElementById('total-projects').textContent = data.total_projects;
    document.getElementById('approved-projects').textContent = data.approved_projects;
    document.getElementById('pending-projects').textContent = data.pending_projects;
    document.getElementById('completed-projects').textContent = data.completed_projects;
  });
}

function loadCompletionRates() {
  fetch('<?php echo URLROOT; ?>/analytics/getCompletionRates')
  .then(response => response.json())
  .then(data => {
    const labels = data.map(item => item.month);
    const completionRates = data.map(item => item.completion_rate);
    const totalProjects = data.map(item => item.total_projects);

    const ctx = document.getElementById('completionChart').getContext('2d');
    
    if (completionChart) {
      completionChart.destroy();
    }

    completionChart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: labels,
        datasets: [{
          label: 'Completion Rate (%)',
          data: completionRates,
          borderColor: '#4caf50',
          backgroundColor: 'rgba(76, 175, 80, 0.1)',
          tension: 0.4,
          fill: true
        }, {
          label: 'Total Projects',
          data: totalProjects,
          borderColor: '#2196f3',
          backgroundColor: 'rgba(33, 150, 243, 0.1)',
          tension: 0.4,
          fill: true,
          yAxisID: 'y1'
        }]
      },
      options: {
        responsive: true,
        interaction: {
          mode: 'index',
          intersect: false
        },
        scales: {
          y: {
            type: 'linear',
            display: true,
            position: 'left',
            title: {
              display: true,
              text: 'Completion Rate (%)'
            }
          },
          y1: {
            type: 'linear',
            display: true,
            position: 'right',
            title: {
              display: true,
              text: 'Number of Projects'
            },
            grid: {
              drawOnChartArea: false
            }
          }
        }
      }
    });
  });
}

function loadTopStudents() {
  fetch('<?php echo URLROOT; ?>/analytics/getStudentRankings')
  .then(response => response.json())
  .then(data => {
    const container = document.getElementById('top-students-list');
    
    if (data.length === 0) {
      container.innerHTML = '<p class="text-muted">No data available</p>';
      return;
    }

    let html = '<ul class="list-group">';
    data.forEach((student, index) => {
      const medal = index === 0 ? '🥇' : index === 1 ? '🥈' : index === 2 ? '🥉' : '';
      const grade = student.final_grade || student.score;
      html += `
        <li class="list-group-item d-flex justify-content-between align-items-center">
          <div>
            ${medal} <strong>${student.name}</strong>
            <br><small class="text-muted">${student.project_title}</small>
          </div>
          <span class="badge bg-primary rounded-pill">${grade ? grade.toFixed(2) : 'N/A'}</span>
        </li>
      `;
    });
    html += '</ul>';
    container.innerHTML = html;
  });
}

function loadSupervisorPerformance() {
  fetch('<?php echo URLROOT; ?>/analytics/getSupervisorPerformance')
  .then(response => response.json())
  .then(data => {
    const tbody = document.getElementById('supervisor-performance');
    
    let html = '';
    data.forEach(supervisor => {
      html += `
        <tr>
          <td>${supervisor.name}</td>
          <td>${supervisor.total_projects}</td>
          <td>${supervisor.completed_projects}</td>
          <td>${supervisor.average_grade ? parseFloat(supervisor.average_grade).toFixed(2) : 'N/A'}</td>
        </tr>
      `;
    });
    tbody.innerHTML = html;
  });
}

function loadRecentActivity() {
  fetch('<?php echo URLROOT; ?>/analytics/getRecentActivity')
  .then(response => response.json())
  .then(data => {
    const container = document.getElementById('recent-activity');
    
    let html = '';
    data.forEach(activity => {
      const icon = activity.type === 'project' ? 'bi-journal-text' :
                  activity.type === 'meeting' ? 'bi-calendar-event' :
                  'bi-file-earmark-text';
      
      html += `
        <div class="activity-item d-flex">
          <div class="activite-label">${new Date(activity.activity_date).toLocaleDateString()}</div>
          <i class="bi ${icon} activity-badge text-primary align-self-start"></i>
          <div class="activity-content">
            ${activity.description}
            <br><small class="text-muted">by ${activity.user_name}</small>
          </div>
        </div>
      `;
    });
    
    container.innerHTML = html;
  });
}
</script>

<?php require_once '../app/views/inc/footer.php'; ?>
