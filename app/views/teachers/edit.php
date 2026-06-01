<?php
$title = 'Edit Teacher — ' . Helpers::e($teacher->full_name);
$errors = Session::get('form_errors') ?? [];
require VIEW_PATH . '/layouts/header.php';
?>
<div class="container-fluid py-4">
  <div class="row justify-content-center">
    <div class="col-lg-8">

      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?= Helpers::url('teachers') ?>">Teachers</a></li>
          <li class="breadcrumb-item">
            <a href="<?= Helpers::url('teachers/show/' . $teacher->id) ?>">
              <?= Helpers::e($teacher->full_name) ?>
            </a>
          </li>
          <li class="breadcrumb-item active">Edit</li>
        </ol>
      </nav>

      <?= Helpers::flashAlert() ?>

      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
          <h5 class="mb-0 fw-bold"><i class="bi bi-pencil me-2 text-warning"></i>Edit Teacher</h5>
        </div>
        <div class="card-body p-4">
          <form method="POST" action="<?= Helpers::url('teachers/update/' . $teacher->id) ?>">
            <?= Helpers::csrfField() ?>
            <div class="row g-3">

              <div class="col-md-6">
                <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                <input type="text" name="full_name"
                  class="form-control <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>"
                  value="<?= Helpers::e($teacher->full_name) ?>" required>
                <?php if (isset($errors['full_name'])): ?>
                  <div class="invalid-feedback"><?= Helpers::e($errors['full_name']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Phone</label>
                <input type="text" name="phone" class="form-control"
                  value="<?= Helpers::e($teacher->phone ?? '') ?>">
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Qualification</label>
                <input type="text" name="qualification" class="form-control"
                  value="<?= Helpers::e($teacher->qualification ?? '') ?>">
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Specialization</label>
                <input type="text" name="specialization" class="form-control"
                  value="<?= Helpers::e($teacher->specialization ?? '') ?>">
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Join Date</label>
                <input type="date" name="join_date" class="form-control"
                  value="<?= Helpers::e($teacher->join_date ?? '') ?>">
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                  <?php foreach (['active' => 'Active', 'inactive' => 'Inactive'] as $sv => $sl): ?>
                    <option value="<?= $sv ?>" <?= $teacher->status === $sv ? 'selected' : '' ?>><?= $sl ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

            </div>

            <div class="d-flex gap-2 mt-4">
              <button type="submit" class="btn btn-warning px-4">
                <i class="bi bi-check-lg me-1"></i>Save Changes
              </button>
              <a href="<?= Helpers::url('teachers/show/' . $teacher->id) ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>
