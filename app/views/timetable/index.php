<?php
$title = 'Timetable';
require VIEW_PATH . '/layouts/header.php';
$days = ['monday','tuesday','wednesday','thursday','friday','saturday'];

// Group slots by day
$grid = [];
foreach ($days as $d) $grid[$d] = [];
foreach ($slots as $s) $grid[$s->day_of_week][] = $s;
?>

<div class="container-fluid py-4">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="mb-1 fw-bold"><i class="bi bi-calendar-week me-2 text-primary"></i>Timetable</h4>
      <small class="text-muted">Weekly class schedule</small>
    </div>
    <?php if (Session::get('user_role') === 'admin'): ?>
      <a href="<?= Helpers::url('timetable/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Add Period
      </a>
    <?php endif; ?>
  </div>

  <?= Helpers::flashAlert() ?>

  <!-- Class selector -->
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
      <form method="GET" action="<?= Helpers::url('timetable') ?>" class="row g-2 align-items-center">
        <div class="col-auto">
          <label class="form-label mb-0 fw-semibold">Select Class:</label>
        </div>
        <div class="col-md-4">
          <select name="class_id" class="form-select" onchange="this.form.submit()">
            <?php foreach ($classes as $c): ?>
              <option value="<?= $c->id ?>" <?= $c->id == $classId ? 'selected' : '' ?>>
                <?= Helpers::e($c->class_name . ($c->section ? ' ' . $c->section : '') . ' — ' . ($c->year_label ?? '')) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </form>
    </div>
  </div>

  <?php if (empty($classes)): ?>
    <div class="alert alert-info">No classes found. <a href="<?= Helpers::url('classes/create') ?>">Create a class first.</a></div>
  <?php elseif (empty($slots)): ?>
    <div class="card border-0 shadow-sm">
      <div class="card-body text-center py-5">
        <i class="bi bi-calendar-x fs-1 text-muted"></i>
        <p class="mt-3 text-muted">No periods scheduled for this class yet.</p>
        <?php if (Session::get('user_role') === 'admin'): ?>
          <a href="<?= Helpers::url('timetable/create') ?>" class="btn btn-primary">Add First Period</a>
        <?php endif; ?>
      </div>
    </div>
  <?php else: ?>

    <!-- Weekly grid — one column per day -->
    <div class="row g-3">
      <?php foreach ($days as $day): ?>
        <?php if (empty($grid[$day])) continue; ?>
        <div class="col-md-4 col-xl-2">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-primary text-white text-center py-2">
              <strong><?= ucfirst($day) ?></strong>
            </div>
            <div class="card-body p-2">
              <?php foreach ($grid[$day] as $slot): ?>
                <div class="bg-light rounded p-2 mb-2 position-relative">
                  <div class="fw-semibold small"><?= Helpers::e($slot->subject_name) ?></div>
                  <div class="text-muted" style="font-size:.78rem">
                    <?= date('g:i A', strtotime($slot->start_time)) ?> – <?= date('g:i A', strtotime($slot->end_time)) ?>
                  </div>
                  <div class="text-muted" style="font-size:.78rem">
                    <i class="bi bi-person me-1"></i><?= Helpers::e($slot->teacher_name) ?>
                  </div>
                  <?php if ($slot->room): ?>
                    <div class="text-muted" style="font-size:.78rem">
                      <i class="bi bi-door-open me-1"></i><?= Helpers::e($slot->room) ?>
                    </div>
                  <?php endif; ?>
                  <?php if (Session::get('user_role') === 'admin'): ?>
                    <div class="d-flex gap-1 mt-1">
                      <a href="<?= Helpers::url('timetable/edit/' . $slot->id) ?>"
                         class="btn btn-xs btn-outline-secondary py-0 px-1" style="font-size:.72rem">
                        <i class="bi bi-pencil"></i>
                      </a>
                      <form method="POST" action="<?= Helpers::url('timetable/delete/' . $slot->id) ?>"
                            onsubmit="return confirm('Delete this period?')">
                        <?= Helpers::csrfField() ?>
                        <button class="btn btn-xs btn-outline-danger py-0 px-1" style="font-size:.72rem">
                          <i class="bi bi-trash"></i>
                        </button>
                      </form>
                    </div>
                  <?php endif; ?>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- List view as fallback / print-friendly table -->
    <div class="card border-0 shadow-sm mt-4">
      <div class="card-header bg-white py-2">
        <h6 class="mb-0 fw-semibold">Full Schedule Table</h6>
      </div>
      <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Day</th><th>Time</th><th>Subject</th><th>Teacher</th><th>Room</th>
              <?php if (Session::get('user_role') === 'admin'): ?><th></th><?php endif; ?>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($slots as $s): ?>
              <tr>
                <td class="text-capitalize"><?= Helpers::e($s->day_of_week) ?></td>
                <td><?= date('g:i A', strtotime($s->start_time)) ?> – <?= date('g:i A', strtotime($s->end_time)) ?></td>
                <td class="fw-semibold"><?= Helpers::e($s->subject_name) ?></td>
                <td><?= Helpers::e($s->teacher_name) ?></td>
                <td><?= Helpers::e($s->room ?? '—') ?></td>
                <?php if (Session::get('user_role') === 'admin'): ?>
                  <td>
                    <a href="<?= Helpers::url('timetable/edit/' . $s->id) ?>" class="btn btn-sm btn-outline-secondary py-0">
                      <i class="bi bi-pencil"></i>
                    </a>
                  </td>
                <?php endif; ?>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

  <?php endif; ?>

</div>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
