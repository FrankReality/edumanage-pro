<?php
$title = 'Results — ' . Helpers::e($exam->name);
require VIEW_PATH . '/layouts/header.php';
?>
<div class="container-fluid py-4">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
          <li class="breadcrumb-item"><a href="<?= Helpers::url('results') ?>">Results</a></li>
          <li class="breadcrumb-item active">View</li>
        </ol>
      </nav>
      <h4 class="mb-0 fw-bold"><i class="bi bi-bar-chart me-2 text-primary"></i><?= Helpers::e($exam->name) ?></h4>
      <small class="text-muted">
        <?= Helpers::e($exam->class_name ?? 'All Classes') ?> &bull;
        <?= Helpers::e($exam->subject_name ?? 'All Subjects') ?> &bull;
        <?= Helpers::e($exam->term) ?>, <?= Helpers::e($exam->academic_year) ?>
      </small>
    </div>
    <div class="d-flex gap-2">
      <a href="<?= Helpers::url('results/enter/' . $exam->id) ?>" class="btn btn-success">
        <i class="bi bi-pencil-square me-1"></i>Enter Marks
      </a>
    </div>
  </div>

  <?= Helpers::flashAlert() ?>

  <!-- Stats Cards -->
  <?php if (!empty($stats)): ?>
  <div class="row g-3 mb-4">
    <div class="col-sm-2">
      <div class="card border-0 shadow-sm text-center">
        <div class="card-body py-3">
          <div class="fs-4 fw-bold text-primary"><?= $stats['total'] ?? 0 ?></div>
          <small class="text-muted">Total Students</small>
        </div>
      </div>
    </div>
    <div class="col-sm-2">
      <div class="card border-0 shadow-sm text-center">
        <div class="card-body py-3">
          <div class="fs-4 fw-bold text-success"><?= $stats['passed'] ?? 0 ?></div>
          <small class="text-muted">Passed</small>
        </div>
      </div>
    </div>
    <div class="col-sm-2">
      <div class="card border-0 shadow-sm text-center">
        <div class="card-body py-3">
          <div class="fs-4 fw-bold text-danger"><?= $stats['failed'] ?? 0 ?></div>
          <small class="text-muted">Failed</small>
        </div>
      </div>
    </div>
    <div class="col-sm-2">
      <div class="card border-0 shadow-sm text-center">
        <div class="card-body py-3">
          <div class="fs-4 fw-bold text-info"><?= number_format($stats['average'] ?? 0, 1) ?></div>
          <small class="text-muted">Average</small>
        </div>
      </div>
    </div>
    <div class="col-sm-2">
      <div class="card border-0 shadow-sm text-center">
        <div class="card-body py-3">
          <div class="fs-4 fw-bold text-warning"><?= number_format($stats['highest'] ?? 0, 1) ?></div>
          <small class="text-muted">Highest</small>
        </div>
      </div>
    </div>
    <div class="col-sm-2">
      <div class="card border-0 shadow-sm text-center">
        <div class="card-body py-3">
          <div class="fs-4 fw-bold text-secondary"><?= number_format($stats['lowest'] ?? 0, 1) ?></div>
          <small class="text-muted">Lowest</small>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Results Table -->
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
      <h6 class="mb-0 fw-semibold">Result Sheet</h6>
    </div>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Rank</th>
            <th>Student</th>
            <th>ID</th>
            <th class="text-center">Marks</th>
            <th class="text-center">Percentage</th>
            <th class="text-center">Grade</th>
            <th class="text-center">Status</th>
            <th>Remarks</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($results)): ?>
            <tr>
              <td colspan="9" class="text-center py-4 text-muted">
                No results entered yet. <a href="<?= Helpers::url('results/enter/' . $exam->id) ?>">Enter marks</a>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($results as $i => $r):
              $pct = $exam->total_marks > 0 ? round(($r->marks_obtained / $exam->total_marks) * 100, 1) : 0;
              $pass = $exam->pass_marks ? $r->marks_obtained >= $exam->pass_marks : $pct >= 40;
              $gradeColors = ['A+'=>'success','A'=>'success','B'=>'primary','C'=>'info','D'=>'warning','F'=>'danger'];
              $gc = $gradeColors[$r->grade] ?? 'secondary';
            ?>
            <tr>
              <td class="fw-bold text-muted"><?= $i + 1 ?></td>
              <td class="fw-semibold"><?= Helpers::e($r->first_name . ' ' . $r->last_name) ?></td>
              <td class="text-muted small"><?= Helpers::e($r->student_id_no) ?></td>
              <td class="text-center"><?= Helpers::e($r->marks_obtained) ?> / <?= $exam->total_marks ?></td>
              <td class="text-center"><?= $pct ?>%</td>
              <td class="text-center"><span class="badge bg-<?= $gc ?>"><?= Helpers::e($r->grade) ?></span></td>
              <td class="text-center">
                <span class="badge <?= $pass ? 'bg-success' : 'bg-danger' ?>">
                  <?= $pass ? 'Pass' : 'Fail' ?>
                </span>
              </td>
              <td class="text-muted small"><?= Helpers::e($r->remarks ?? '') ?></td>
              <td>
                <a href="<?= Helpers::url('results/student/' . $r->student_id) ?>" class="btn btn-sm btn-outline-primary">
                  <i class="bi bi-person"></i>
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>
