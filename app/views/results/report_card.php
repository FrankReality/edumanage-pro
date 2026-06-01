<?php
$title = 'Report Card — ' . Helpers::e($student->first_name . ' ' . $student->last_name);
require VIEW_PATH . '/layouts/header.php';
?>
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-8">

      <!-- Print/Back buttons -->
      <div class="d-flex gap-2 mb-4 d-print-none">
        <button onclick="window.print()" class="btn btn-primary">
          <i class="bi bi-printer me-1"></i>Print Report Card
        </button>
        <a href="<?= Helpers::url('results/student/' . $student->id) ?>" class="btn btn-outline-secondary">
          <i class="bi bi-arrow-left me-1"></i>Back to Results
        </a>
      </div>

      <!-- Report Card -->
      <div class="card border shadow" id="report-card">
        <div class="card-body p-5">

          <!-- School Header -->
          <div class="text-center mb-4 border-bottom pb-4">
            <h2 class="fw-bold mb-1"><?= APP_NAME ?></h2>
            <p class="text-muted mb-0">Student Progress Report Card</p>
          </div>

          <!-- Student Info -->
          <div class="row mb-4">
            <div class="col-8">
              <table class="table table-borderless table-sm mb-0">
                <tr>
                  <th class="ps-0" style="width:130px">Student Name:</th>
                  <td><?= Helpers::e($student->first_name . ' ' . $student->last_name) ?></td>
                </tr>
                <tr>
                  <th class="ps-0">Student ID:</th>
                  <td><?= Helpers::e($student->student_id_no) ?></td>
                </tr>
                <tr>
                  <th class="ps-0">Class:</th>
                  <td><?= Helpers::e($student->class_name ?? 'N/A') ?></td>
                </tr>
                <tr>
                  <th class="ps-0">Academic Year:</th>
                  <td><?= Helpers::e($academicYear ?? 'N/A') ?></td>
                </tr>
                <?php if (!empty($term)): ?>
                <tr>
                  <th class="ps-0">Term:</th>
                  <td><?= Helpers::e($term) ?></td>
                </tr>
                <?php endif; ?>
              </table>
            </div>
            <div class="col-4 text-center">
              <div class="bg-light rounded d-flex align-items-center justify-content-center"
                   style="height:100px;width:100px;margin:0 auto">
                <i class="bi bi-person-circle fs-1 text-secondary"></i>
              </div>
            </div>
          </div>

          <!-- Results Table -->
          <h6 class="fw-bold border-bottom pb-2 mb-3">Academic Performance</h6>
          <table class="table table-bordered mb-4">
            <thead class="table-dark">
              <tr>
                <th>Subject / Exam</th>
                <th class="text-center">Max</th>
                <th class="text-center">Obtained</th>
                <th class="text-center">%</th>
                <th class="text-center">Grade</th>
                <th class="text-center">Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($results)): ?>
                <tr><td colspan="6" class="text-center text-muted">No results available.</td></tr>
              <?php else: ?>
                <?php
                  $totalMax = 0; $totalObtained = 0;
                  foreach ($results as $r):
                    $pct = $r->total_marks > 0 ? round(($r->marks_obtained / $r->total_marks) * 100, 1) : 0;
                    $pass = $r->pass_marks ? $r->marks_obtained >= $r->pass_marks : $pct >= 40;
                    $totalMax += $r->total_marks;
                    $totalObtained += $r->marks_obtained;
                ?>
                <tr>
                  <td>
                    <?= Helpers::e($r->subject_name ?? $r->exam_name) ?>
                    <small class="text-muted d-block"><?= Helpers::e($r->exam_name) ?></small>
                  </td>
                  <td class="text-center"><?= $r->total_marks ?></td>
                  <td class="text-center"><?= Helpers::e($r->marks_obtained) ?></td>
                  <td class="text-center"><?= $pct ?>%</td>
                  <td class="text-center"><strong><?= Helpers::e($r->grade) ?></strong></td>
                  <td class="text-center">
                    <span class="<?= $pass ? 'text-success' : 'text-danger' ?> fw-semibold">
                      <?= $pass ? 'Pass' : 'Fail' ?>
                    </span>
                  </td>
                </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
            <?php if (!empty($results)): ?>
            <tfoot>
              <tr class="table-light fw-bold">
                <td>TOTAL</td>
                <td class="text-center"><?= $totalMax ?></td>
                <td class="text-center"><?= $totalObtained ?></td>
                <td class="text-center">
                  <?= $totalMax > 0 ? round(($totalObtained / $totalMax) * 100, 1) : 0 ?>%
                </td>
                <td colspan="2"></td>
              </tr>
            </tfoot>
            <?php endif; ?>
          </table>

          <!-- Grading Key -->
          <h6 class="fw-bold border-bottom pb-2 mb-3">Grading Scale</h6>
          <div class="row g-1 mb-4">
            <?php foreach (['A+'=>'80-100%','A'=>'70-79%','B'=>'60-69%','C'=>'50-59%','D'=>'40-49%','F'=>'Below 40%'] as $g => $range): ?>
              <div class="col-auto">
                <span class="badge bg-light text-dark border"><?= $g ?>: <?= $range ?></span>
              </div>
            <?php endforeach; ?>
          </div>

          <!-- Remarks & Signatures -->
          <div class="row mt-4">
            <div class="col-12 mb-3">
              <label class="fw-semibold">Class Teacher Remarks:</label>
              <div class="border-bottom mt-4 mb-1"></div>
              <div class="border-bottom mt-4 mb-1"></div>
            </div>
          </div>
          <div class="row mt-4">
            <div class="col-4 text-center">
              <div class="border-top pt-2 mt-5 mx-3">
                <small>Class Teacher</small>
              </div>
            </div>
            <div class="col-4 text-center">
              <div class="border-top pt-2 mt-5 mx-3">
                <small>Head Teacher</small>
              </div>
            </div>
            <div class="col-4 text-center">
              <div class="border-top pt-2 mt-5 mx-3">
                <small>Parent / Guardian</small>
              </div>
            </div>
          </div>

          <p class="text-center text-muted small mt-4 mb-0">
            Generated on <?= date('d F Y') ?> &mdash; <?= APP_NAME ?>
          </p>

        </div>
      </div>

    </div>
  </div>
</div>

<style>
@media print {
  .d-print-none { display: none !important; }
  .card { box-shadow: none !important; border: 1px solid #333 !important; }
  body { background: white !important; }
  .container { max-width: 100% !important; }
}
</style>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
