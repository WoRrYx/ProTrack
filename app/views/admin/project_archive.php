<?php require_once '../app/views/inc/header.php'; ?>

<div class="pagetitle">
  <h1>أرشيف المشاريع</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>">الرئيسية</a></li>
      <li class="breadcrumb-item active">الأرشيف</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">

      <div class="card">
        <div class="card-body">
          <h5 class="card-title">سجل المشاريع المكتملة</h5>
          
          <form method="GET" action="<?php echo URLROOT; ?>/admin/project_archive">
              <div class="row mb-3">
                <div class="col-md-6">
                  <input type="text" name="search" class="form-control" placeholder="بحث عن طريق العنوان، الطالب، أو المشرف..." value="<?php echo $data['search']; ?>">
                </div>
                <div class="col-md-3">
                  <select name="year" class="form-select">
                    <option value="">كل السنوات</option>
                    <?php 
                        $currentYear = date('Y');
                        for($i = $currentYear; $i >= 2020; $i--) {
                            $selected = ($data['year'] == $i) ? 'selected' : '';
                            echo "<option value='$i' $selected>$i</option>";
                        }
                    ?>
                  </select>
                </div>
                <div class="col-md-3">
                  <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> بحث
                  </button>
                </div>
              </div>
          </form>

          <?php if(empty($data['projects'])): ?>
            <div class="alert alert-info">
                لا توجد مشاريع مكتملة في الأرشيف تطابق شروط البحث.
            </div>
          <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>العنوان</th>
                            <th>الطالب</th>
                            <th>المشرف</th>
                            <th>السنة</th>
                            <th>الدرجة</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data['projects'] as $project): ?>
                            <tr>
                                <td>
                                    <strong><?php echo $project['title']; ?></strong>
                                    <p class="text-muted small mb-0"><?php echo substr($project['description'], 0, 50) . '...'; ?></p>
                                </td>
                                <td><?php echo $project['student_name']; ?></td>
                                <td><?php echo $project['supervisor_name']; ?></td>
                                <td><?php echo date('Y', strtotime($project['created_at'])); ?></td>
                                <td>
                                    <?php if($project['score']): ?>
                                        <span class="badge bg-success"><?php echo $project['score']; ?>%</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">--</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" onclick="alert('خاصية عرض التفاصيل قادمة قريباً...')">
                                        <i class="bi bi-eye"></i> عرض
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
          <?php endif; ?>

        </div>
      </div>

    </div>
  </div>
</section>

<?php require_once '../app/views/inc/footer.php'; ?>
