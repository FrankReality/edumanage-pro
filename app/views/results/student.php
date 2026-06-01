<?php
$title = 'Results — ' . Helpers::e($student->first_name . ' ' . $student->last_name);
require VIEW_PATH . '/layouts/header.php';
?>
<div class="container-fluid py-4">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
          <li class="breadcrumb-item"><a href="<?= Helpers::url('results') ?>">Results</a></li>
          <li class="breadcrumb-item active">Student Results</li>
        </ol>
      </nav>
      <h4 class="mb-0 fw-bold">
        <i class="bi bi-person-badge me-2 text-primary"></i>
        <?= Helpers::e($student->first_name . ' ' . $student->last_name) ?>
      </h4>
      <small class="text-muted"><?= Helpers::e($student->student_id_no) ?> &bull; <?= Helpers::e($student->class_name ?? 'No Class') ?></small>
    </div>
    <div class="d-flex gap-2">
      <a href="<?= Helpers::url('results/report/' . $student->id) ?>" class="btn btn-outline-primary">
        <i class="bi bi-file-earmark-text me-1"></i>Report Card
      </a>
      <a href="<?= Helpers::url('students/show/' . $student->id) ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Profile
      </a>
    </div>
  </div>

  <?= Helpers::flashAlert() ?>

  <!-- Performance Summary -->
  <?php if (!empty($summary)): ?>
  <div class="row g-3 mb-4">
    <div class="col-sm-3">
      <div class="card border-0 shadow-sm text-center">
        <div class="card-body py-3">
          <div class="fs-4 fw-bold text-primary"><?= $summary['total_exams'] ?? 0 ?></div>
          <small class="text-muted">Exams Taken</small>
        </div>
      </div>
    </div>
    <div class="col-sm-3">
      <div class="card border-0 shadow-sm text-center">
        <div class="card-body py-3">
          <div class="fs-4 fw-bold text-success"><?= $summary['passed'] ?? 0 ?></div>
          <small class="text-muted">Passed</small>
        </div>
      </div>
    </div>
    <div class="col-sm-3">
      <div class="card border-0 shadow-sm text-center">
        <div class="card-body py-3">
          <div class="fs-4 fw-bold text-danger"><?= $summary['failed'] ?? 0 ?></div>
          <small class="text-muted">Failed</small>
        </div>
      </div>
    </div>
    <div class="col-sm-3">
      <div class="card border-0 shadow-sm text-center">
        <div class="card-body py-3">
          <div class="fs-4 fw-bold text-info"><?= number_format($summary['avg_percentage'] ?? 0, 1) ?>%</div>
          <small class="text-muted">Average</small>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Results Table -->
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
      <h6 class="mb-0 fw-semibold">Exam History</h6>
    </div>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Exam</th>
            <th>Subject</th>
            <th>Term</th>
            <th>Year</th>
            <th class="text-center">Marks</th>
            <th class="text-center">%</th>
            <th class="text-center">Grade</th>
            <th class="text-center">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($results)): ?>
            <tr><td colspan="8" class="text-center py-4 text-muted">No results found.</td></tr>
          <?php else: ?>
            <?php foreach ($results as $r):
              $pct = $r->total_marks > 0 ? round(($r->marks_obtained / $r->total_marks) * 100, 1) : 0;
              $pass = $r->pass_marks ? $r->marks_obtained >= $r->pass_marks : $pct >= 40;
              $gradeColors = ['A+'=>'success','A'=>'success','B'=>'primary','C'=>'info','D'=>'warning','F'=>'danger'];
              $gc = $gradeColors[$r->grade] ?? 'secondary';
            ?>
            <tr>
              <td class="fw-semibold"><?= Helpers::e($r->exam_name) ?></td>
              <td><?= Helpers::e($r->subject_name ?? '—') ?></td>
              <td><?= Helpers::e($r->term) ?></td>
              <td><?= Helpers::e($r->academic_year) ?></td>
              <td class="text-center"><?= Helpers::e($r->marks_obtained) ?> / <?= $r->total_marks ?></td>
              <td class="text-center"><?= $pct ?>%</td>
              <td class="text-center"><span class="badge bg-<?= $gc ?>"><?= Helpers::e($r->grade) ?></span></td>
              <td class="text-center">
                <span class="badge <?= $pass ? 'bg-success' : 'bg-danger' ?>">
                  <?= $pass ? 'Pass' : 'Fail' ?>
                </span>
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
