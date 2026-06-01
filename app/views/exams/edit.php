<?php
$title = 'Edit Exam — ' . Helpers::e($exam->name);
require VIEW_PATH . '/layouts/header.php';
?>
<div class="container-fluid py-4">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?= Helpers::url('exams') ?>">Exams</a></li>
          <li class="breadcrumb-item active">Edit</li>
        </ol>
      </nav>
      <?= Helpers::flashAlert() ?>
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
          <h5 class="mb-0 fw-bold"><i class="bi bi-pencil me-2 text-warning"></i>Edit Exam</h5>
        </div>
        <div class="card-body p-4">
          <form method="POST" action="<?= Helpers::url('exams/update/' . $exam->id) ?>">
            <?= Helpers::csrfField() ?>
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label fw-semibold">Exam Name <span class="text-danger">*</span></label>
                <input type="text" name="name"
                  class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                  value="<?= Helpers::e($old['name'] ?? $exam->name) ?>" required>
                <?php if (isset($errors['name'])): ?>
                  <div class="invalid-feedback"><?= Helpers::e($errors['name']) ?></div>
                <?php endif; ?>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Class</label>
                <select name="class_id" class="form-select">
                  <option value="">All Classes</option>
                  <?php foreach ($classes as $class): ?>
                    <option value="<?= $class->id ?>"
                      <?= ($old['class_id'] ?? $exam->class_id) == $class->id ? 'selected' : '' ?>>
                      <?= Helpers::e($class->name . ' — ' . $class->academic_year) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Subject</label>
                <select name="subject_id" class="form-select">
                  <option value="">All Subjects</option>
                  <?php foreach ($subjects as $subject): ?>
                    <option value="<?= $subject->id ?>"
                      <?= ($old['subject_id'] ?? $exam->subject_id) == $subject->id ? 'selected' : '' ?>>
                      <?= Helpers::e($subject->name . ' (' . $subject->subject_code . ')') ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Academic Year <span class="text-danger">*</span></label>
                <input type="text" name="academic_year"
                  class="form-control <?= isset($errors['academic_year']) ? 'is-invalid' : '' ?>"
                  value="<?= Helpers::e($old['academic_year'] ?? $exam->academic_year) ?>"
                  placeholder="2024/2025" required>
                <?php if (isset($errors['academic_year'])): ?>
                  <div class="invalid-feedback"><?= Helpers::e($errors['academic_year']) ?></div>
                <?php endif; ?>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Term <span class="text-danger">*</span></label>
                <select name="term" class="form-select <?= isset($errors['term']) ? 'is-invalid' : '' ?>" required>
                  <option value="">Select term...</option>
                  <?php foreach (['Term 1','Term 2','Term 3','Semester 1','Semester 2'] as $t): ?>
                    <option value="<?= $t ?>" <?= ($old['term'] ?? $exam->term) === $t ? 'selected' : '' ?>><?= $t ?></option>
                  <?php endforeach; ?>
                </select>
                <?php if (isset($errors['term'])): ?>
                  <div class="invalid-feedback"><?= Helpers::e($errors['term']) ?></div>
                <?php endif; ?>
              </div>
              <div class="col-md-4">
                <label class="form-label fw-semibold">Total Marks <span class="text-danger">*</span></label>
                <input type="number" name="total_marks"
                  class="form-control <?= isset($errors['total_marks']) ? 'is-invalid' : '' ?>"
                  value="<?= Helpers::e($old['total_marks'] ?? $exam->total_marks) ?>"
                  min="1" max="9999" required>
                <?php if (isset($errors['total_marks'])): ?>
                  <div class="invalid-feedback"><?= Helpers::e($errors['total_marks']) ?></div>
                <?php endif; ?>
              </div>
              <div class="col-md-4">
                <label class="form-label fw-semibold">Pass Marks</label>
                <input type="number" name="pass_marks" class="form-control"
                  value="<?= Helpers::e($old['pass_marks'] ?? $exam->pass_marks) ?>" min="0" max="9999">
              </div>
              <div class="col-md-4">
                <label class="form-label fw-semibold">Exam Date</label>
                <input type="date" name="exam_date" class="form-control"
                  value="<?= Helpers::e($old['exam_date'] ?? $exam->exam_date) ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Start Time</label>
                <input type="time" name="start_time" class="form-control"
                  value="<?= Helpers::e($old['start_time'] ?? $exam->start_time) ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">End Time</label>
                <input type="time" name="end_time" class="form-control"
                  value="<?= Helpers::e($old['end_time'] ?? $exam->end_time) ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                  <?php
                    $statusOpts = ['upcoming'=>'Upcoming','ongoing'=>'Ongoing','completed'=>'Completed','cancelled'=>'Cancelled'];
                    foreach ($statusOpts as $sv => $sl):
                  ?>
                    <option value="<?= $sv ?>" <?= ($old['status'] ?? $exam->status) === $sv ? 'selected' : '' ?>><?= $sl ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" class="form-control" rows="3"><?= Helpers::e($old['description'] ?? $exam->description) ?></textarea>
              </div>
            </div>
            <div class="d-flex gap-2 mt-4">
              <button type="submit" class="btn btn-warning px-4">
                <i class="bi bi-check-lg me-1"></i>Save Changes
              </button>
              <a href="<?= Helpers::url('exams') ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>
