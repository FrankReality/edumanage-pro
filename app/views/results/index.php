<?php
$title = 'Results';
require VIEW_PATH . '/layouts/header.php';
?>
<div class="container-fluid py-4">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="mb-1 fw-bold"><i class="bi bi-bar-chart-line me-2 text-primary"></i>Exam Results</h4>
      <small class="text-muted">Select an exam to view or enter results</small>
    </div>
  </div>

  <?= Helpers::flashAlert() ?>

  <!-- Filter by term/year if needed -->
  <?php if (empty($exams)): ?>
    <div class="card border-0 shadow-sm">
      <div class="card-body text-center py-5">
        <i class="bi bi-clipboard-x fs-1 text-muted"></i>
        <p class="mt-3 text-muted">No exams available. Create an exam first.</p>
        <?php if (Session::get('user_role') === 'admin'): ?>
          <a href="<?= Helpers::url('exams/create') ?>" class="btn btn-primary">Create Exam</a>
        <?php endif; ?>
      </div>
    </div>
  <?php else: ?>
    <div class="row g-3">
      <?php foreach ($exams as $exam): ?>
        <?php
          $badge = ['upcoming'=>'info','ongoing'=>'warning','completed'=>'success','cancelled'=>'secondary'];
          $bc = $badge[$exam->status] ?? 'secondary';
        ?>
        <div class="col-md-6 col-xl-4">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start mb-3">
                <h6 class="fw-bold mb-0"><?= Helpers::e($exam->name) ?></h6>
                <span class="badge bg-<?= $bc ?>"><?= ucfirst($exam->status) ?></span>
              </div>
              <div class="row g-1 small text-muted mb-3">
                <div class="col-6"><i class="bi bi-building me-1"></i><?= Helpers::e($exam->class_name ?? 'All') ?></div>
                <div class="col-6"><i class="bi bi-book me-1"></i><?= Helpers::e($exam->subject_name ?? 'All') ?></div>
                <div class="col-6"><i class="bi bi-calendar me-1"></i><?= Helpers::e($exam->academic_year) ?></div>
                <div class="col-6"><i class="bi bi-collection me-1"></i><?= Helpers::e($exam->term) ?></div>
                <?php if ($exam->exam_date): ?>
                  <div class="col-6"><i class="bi bi-clock me-1"></i><?= date('d M Y', strtotime($exam->exam_date)) ?></div>
                <?php endif; ?>
                <div class="col-6"><i class="bi bi-123 me-1"></i>Max: <?= Helpers::e($exam->total_marks) ?></div>
              </div>
              <?php if (isset($exam->result_count) && $exam->result_count > 0): ?>
                <div class="d-flex gap-2 small mb-3">
                  <span class="badge bg-light text-dark border"><?= $exam->result_count ?> results</span>
                  <?php if (isset($exam->avg_marks)): ?>
                    <span class="badge bg-light text-dark border">Avg: <?= number_format($exam->avg_marks, 1) ?></span>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </div>
            <div class="card-footer bg-white border-0 pt-0 pb-3">
              <div class="d-flex gap-2">
                <a href="<?= Helpers::url('results/view/' . $exam->id) ?>" class="btn btn-sm btn-outline-primary flex-fill">
                  <i class="bi bi-bar-chart me-1"></i>View Results
                </a>
                <a href="<?= Helpers::url('results/enter/' . $exam->id) ?>" class="btn btn-sm btn-success flex-fill">
                  <i class="bi bi-pencil-square me-1"></i>Enter Marks
                </a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</div>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>
