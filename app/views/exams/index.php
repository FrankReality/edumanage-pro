<?php
$title = 'Exams';
require VIEW_PATH . '/layouts/header.php';
?>
<div class="container-fluid py-4">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="mb-1 fw-bold"><i class="bi bi-journal-check me-2 text-primary"></i>Exams</h4>
      <small class="text-muted">Manage examination schedules</small>
    </div>
    <?php if (Session::get('user_role') === 'admin'): ?>
      <a href="<?= Helpers::url('exams/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Create Exam
      </a>
    <?php endif; ?>
  </div>

  <?= Helpers::flashAlert() ?>

  <!-- Exams Grid -->
  <?php if (empty($exams)): ?>
    <div class="card border-0 shadow-sm">
      <div class="card-body text-center py-5">
        <i class="bi bi-journal-x fs-1 text-muted"></i>
        <p class="mt-3 text-muted">No exams found.</p>
        <?php if (Session::get('user_role') === 'admin'): ?>
          <a href="<?= Helpers::url('exams/create') ?>" class="btn btn-primary">Create First Exam</a>
        <?php endif; ?>
      </div>
    </div>
  <?php else: ?>
    <div class="row g-3">
      <?php foreach ($exams as $exam): ?>
        <?php
          $statusColors = [
            'upcoming'   => ['bg' => 'bg-info',    'text' => 'text-white'],
            'ongoing'    => ['bg' => 'bg-warning',  'text' => 'text-dark'],
            'completed'  => ['bg' => 'bg-success',  'text' => 'text-white'],
            'cancelled'  => ['bg' => 'bg-secondary','text' => 'text-white'],
          ];
          $sc = $statusColors[$exam->status] ?? ['bg' => 'bg-light', 'text' => 'text-dark'];
        ?>
        <div class="col-md-6 col-xl-4">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-header border-0 <?= $sc['bg'] ?> <?= $sc['text'] ?> py-3">
              <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><?= Helpers::e($exam->name) ?></h6>
                <span class="badge bg-white text-dark"><?= ucfirst($exam->status) ?></span>
              </div>
            </div>
            <div class="card-body">
              <div class="row g-2 mb-3">
                <div class="col-6">
                  <small class="text-muted d-block">Class</small>
                  <span class="fw-semibold"><?= Helpers::e($exam->class_name ?? 'All Classes') ?></span>
                </div>
                <div class="col-6">
                  <small class="text-muted d-block">Subject</small>
                  <span class="fw-semibold"><?= Helpers::e($exam->subject_name ?? 'All Subjects') ?></span>
                </div>
                <div class="col-6">
                  <small class="text-muted d-block">Academic Year</small>
                  <span><?= Helpers::e($exam->academic_year) ?></span>
                </div>
                <div class="col-6">
                  <small class="text-muted d-block">Term</small>
                  <span><?= Helpers::e($exam->term) ?></span>
                </div>
                <div class="col-6">
                  <small class="text-muted d-block">Date</small>
                  <span><?= $exam->exam_date ? date('d M Y', strtotime($exam->exam_date)) : '—' ?></span>
                </div>
                <div class="col-6">
                  <small class="text-muted d-block">Max Marks</small>
                  <span><?= Helpers::e($exam->total_marks) ?></span>
                </div>
              </div>
              <?php if ($exam->description): ?>
                <p class="small text-muted mb-3"><?= Helpers::e($exam->description) ?></p>
              <?php endif; ?>
            </div>
            <div class="card-footer bg-white border-0 pt-0 pb-3">
              <div class="d-flex gap-2">
                <a href="<?= Helpers::url('results/view/' . $exam->id) ?>" class="btn btn-sm btn-outline-primary flex-fill">
                  <i class="bi bi-bar-chart me-1"></i>Results
                </a>
                <a href="<?= Helpers::url('results/enter/' . $exam->id) ?>" class="btn btn-sm btn-outline-success flex-fill">
                  <i class="bi bi-pencil-square me-1"></i>Enter Marks
                </a>
                <?php if (Session::get('user_role') === 'admin'): ?>
                  <a href="<?= Helpers::url('exams/edit/' . $exam->id) ?>" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-gear"></i>
                  </a>
                  <form method="POST" action="<?= Helpers::url('exams/delete/' . $exam->id) ?>"
                        onsubmit="return confirm('Delete this exam? All results will also be deleted.')">
                    <?= Helpers::csrfField() ?>
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</div>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>
