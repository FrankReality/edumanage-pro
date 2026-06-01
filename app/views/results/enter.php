<?php
$title = 'Enter Marks — ' . Helpers::e($exam->name);
require VIEW_PATH . '/layouts/header.php';
?>
<div class="container-fluid py-4">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
          <li class="breadcrumb-item"><a href="<?= Helpers::url('results') ?>">Results</a></li>
          <li class="breadcrumb-item active">Enter Marks</li>
        </ol>
      </nav>
      <h4 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2 text-success"></i><?= Helpers::e($exam->name) ?></h4>
      <small class="text-muted">
        <?= Helpers::e($exam->class_name ?? 'All Classes') ?> &bull;
        <?= Helpers::e($exam->subject_name ?? 'All Subjects') ?> &bull;
        <?= Helpers::e($exam->term) ?>, <?= Helpers::e($exam->academic_year) ?> &bull;
        Total Marks: <?= Helpers::e($exam->total_marks) ?>
      </small>
    </div>
    <a href="<?= Helpers::url('results/view/' . $exam->id) ?>" class="btn btn-outline-secondary">
      <i class="bi bi-bar-chart me-1"></i>View Results
    </a>
  </div>

  <?= Helpers::flashAlert() ?>

  <?php if (empty($students)): ?>
    <div class="card border-0 shadow-sm">
      <div class="card-body text-center py-5">
        <i class="bi bi-people fs-1 text-muted"></i>
        <p class="mt-3 text-muted">No students found for this exam's class.</p>
      </div>
    </div>
  <?php else: ?>
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-semibold">Student Mark Sheet (<?= count($students) ?> students)</h6>
        <small class="text-muted">Pass Marks: <?= Helpers::e($exam->pass_marks ?? 'N/A') ?></small>
      </div>
      <div class="card-body p-0">
        <form method="POST" action="<?= Helpers::url('results/save/' . $exam->id) ?>">
          <?= Helpers::csrfField() ?>
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>#</th>
                  <th>Student</th>
                  <th>ID</th>
                  <th style="width:160px">Marks Obtained <span class="text-danger">*</span></th>
                  <th style="width:140px">Grade</th>
                  <th>Remarks</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($students as $i => $student):
                  $existing = $existingResults[$student->id] ?? null;
                ?>
                <tr>
                  <td class="text-muted"><?= $i + 1 ?></td>
                  <td class="fw-semibold"><?= Helpers::e($student->first_name . ' ' . $student->last_name) ?></td>
                  <td class="text-muted small"><?= Helpers::e($student->student_id_no) ?></td>
                  <td>
                    <input type="hidden" name="student_id[]" value="<?= $student->id ?>">
                    <input type="number" name="marks_obtained[]"
                      class="form-control form-control-sm marks-input"
                      step="0.5" min="0" max="<?= $exam->total_marks ?>"
                      value="<?= $existing ? Helpers::e($existing->marks_obtained) : '' ?>"
                      data-max="<?= $exam->total_marks ?>"
                      placeholder="/ <?= $exam->total_marks ?>">
                  </td>
                  <td>
                    <span class="grade-display badge bg-secondary">
                      <?= $existing ? Helpers::e($existing->grade) : '—' ?>
                    </span>
                  </td>
                  <td>
                    <input type="text" name="remarks[]" class="form-control form-control-sm"
                      value="<?= $existing ? Helpers::e($existing->remarks) : '' ?>"
                      placeholder="Optional">
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <div class="p-3 border-top d-flex gap-2">
            <button type="submit" class="btn btn-success px-4">
              <i class="bi bi-save me-1"></i>Save All Marks
            </button>
            <a href="<?= Helpers::url('results') ?>" class="btn btn-outline-secondary">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  <?php endif; ?>

</div>

<script>
document.querySelectorAll('.marks-input').forEach(function(input) {
  input.addEventListener('input', function() {
    var max = parseFloat(this.dataset.max);
    var val = parseFloat(this.value);
    var row = this.closest('tr');
    var gradeEl = row.querySelector('.grade-display');
    if (isNaN(val) || this.value === '') { gradeEl.textContent = '—'; gradeEl.className = 'grade-display badge bg-secondary'; return; }
    if (val > max) { this.value = max; val = max; }
    var pct = (val / max) * 100;
    var grade, cls;
    if (pct >= 80)      { grade = 'A+'; cls = 'bg-success'; }
    else if (pct >= 70) { grade = 'A';  cls = 'bg-success'; }
    else if (pct >= 60) { grade = 'B';  cls = 'bg-primary'; }
    else if (pct >= 50) { grade = 'C';  cls = 'bg-info';    }
    else if (pct >= 40) { grade = 'D';  cls = 'bg-warning'; }
    else                { grade = 'F';  cls = 'bg-danger';  }
    gradeEl.textContent = grade;
    gradeEl.className = 'grade-display badge ' + cls;
  });
});
</script>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
