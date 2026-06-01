<?php
$title = 'Edit Period';
$errors = Session::get('form_errors') ?? [];
require VIEW_PATH . '/layouts/header.php';
$days = ['monday','tuesday','wednesday','thursday','friday','saturday'];
?>
<div class="container-fluid py-4">
  <div class="row justify-content-center">
    <div class="col-lg-7">

      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?= Helpers::url('timetable') ?>">Timetable</a></li>
          <li class="breadcrumb-item active">Edit Period</li>
        </ol>
      </nav>

      <?= Helpers::flashAlert() ?>

      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
          <h5 class="mb-0 fw-bold"><i class="bi bi-pencil me-2 text-warning"></i>Edit Period</h5>
        </div>
        <div class="card-body p-4">
          <form method="POST" action="<?= Helpers::url('timetable/update/' . $slot->id) ?>">
            <?= Helpers::csrfField() ?>
            <div class="row g-3">

              <div class="col-md-6">
                <label class="form-label fw-semibold">Class <span class="text-danger">*</span></label>
                <select name="class_id" class="form-select" required>
                  <?php foreach ($classes as $c): ?>
                    <option value="<?= $c->id ?>" <?= $c->id == $slot->class_id ? 'selected' : '' ?>>
                      <?= Helpers::e($c->class_name . ($c->section ? ' ' . $c->section : '') . ' — ' . ($c->year_label ?? '')) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Subject <span class="text-danger">*</span></label>
                <select name="subject_id" class="form-select" required>
                  <?php foreach ($subjects as $s): ?>
                    <option value="<?= $s->id ?>" <?= $s->id == $slot->subject_id ? 'selected' : '' ?>>
                      <?= Helpers::e($s->subject_name . ' (' . $s->subject_code . ')') ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-12">
                <label class="form-label fw-semibold">Teacher <span class="text-danger">*</span></label>
                <select name="teacher_id" class="form-select" required>
                  <?php foreach ($teachers as $t): ?>
                    <option value="<?= $t->id ?>" <?= $t->id == $slot->teacher_id ? 'selected' : '' ?>>
                      <?= Helpers::e($t->full_name . ' — ' . ($t->specialization ?? $t->employee_id)) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-md-4">
                <label class="form-label fw-semibold">Day <span class="text-danger">*</span></label>
                <select name="day_of_week" class="form-select" required>
                  <?php foreach ($days as $d): ?>
                    <option value="<?= $d ?>" <?= $slot->day_of_week === $d ? 'selected' : '' ?>><?= ucfirst($d) ?></option>
                  <?php endforeach; ?>
                </select>
                <?php if (isset($errors['day_of_week'])): ?>
                  <div class="text-danger small mt-1"><?= Helpers::e($errors['day_of_week']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-4">
                <label class="form-label fw-semibold">Start Time <span class="text-danger">*</span></label>
                <input type="time" name="start_time" class="form-control <?= isset($errors['start_time']) ? 'is-invalid' : '' ?>"
                  value="<?= Helpers::e($slot->start_time) ?>" required>
                <?php if (isset($errors['start_time'])): ?>
                  <div class="invalid-feedback"><?= Helpers::e($errors['start_time']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-4">
                <label class="form-label fw-semibold">End Time <span class="text-danger">*</span></label>
                <input type="time" name="end_time" class="form-control <?= isset($errors['end_time']) ? 'is-invalid' : '' ?>"
                  value="<?= Helpers::e($slot->end_time) ?>" required>
                <?php if (isset($errors['end_time'])): ?>
                  <div class="invalid-feedback"><?= Helpers::e($errors['end_time']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Room / Venue</label>
                <input type="text" name="room" class="form-control"
                  value="<?= Helpers::e($slot->room ?? '') ?>" placeholder="e.g. Room 101">
              </div>

            </div>

            <div class="d-flex gap-2 mt-4">
              <button type="submit" class="btn btn-warning px-4">
                <i class="bi bi-check-lg me-1"></i>Save Changes
              </button>
              <a href="<?= Helpers::url('timetable') ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>
