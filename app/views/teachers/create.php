<?php
$title = 'Add Teacher';
$errors = Session::get('form_errors') ?? [];
$old = Session::getOld();
require VIEW_PATH . '/layouts/header.php';
?>
<div class="container-fluid py-4">
  <div class="row justify-content-center">
    <div class="col-lg-8">

      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?= Helpers::url('teachers') ?>">Teachers</a></li>
          <li class="breadcrumb-item active">Add</li>
        </ol>
      </nav>

      <?= Helpers::flashAlert() ?>

      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
          <h5 class="mb-0 fw-bold"><i class="bi bi-person-plus me-2 text-primary"></i>Add Teacher</h5>
        </div>
        <div class="card-body p-4">
          <form method="POST" action="<?= Helpers::url('teachers/store') ?>">
            <?= Helpers::csrfField() ?>
            <div class="row g-3">

              <div class="col-12">
                <h6 class="text-muted fw-semibold border-bottom pb-2 mb-3">Personal Details</h6>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                <input type="text" name="full_name"
                  class="form-control <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>"
                  value="<?= Helpers::e($old['full_name'] ?? '') ?>" required>
                <?php if (isset($errors['full_name'])): ?>
                  <div class="invalid-feedback"><?= Helpers::e($errors['full_name']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Phone</label>
                <input type="text" name="phone" class="form-control"
                  value="<?= Helpers::e($old['phone'] ?? '') ?>" placeholder="e.g. 0244123456">
              </div>

              <div class="col-12">
                <h6 class="text-muted fw-semibold border-bottom pb-2 mb-3">Account Credentials</h6>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                <input type="text" name="username"
                  class="form-control <?= isset($errors['username']) ? 'is-invalid' : '' ?>"
                  value="<?= Helpers::e($old['username'] ?? '') ?>" required>
                <?php if (isset($errors['username'])): ?>
                  <div class="invalid-feedback"><?= Helpers::e($errors['username']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                <input type="email" name="email"
                  class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                  value="<?= Helpers::e($old['email'] ?? '') ?>" required>
                <?php if (isset($errors['email'])): ?>
                  <div class="invalid-feedback"><?= Helpers::e($errors['email']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                <input type="password" name="password"
                  class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                  placeholder="Min 6 characters" required>
                <?php if (isset($errors['password'])): ?>
                  <div class="invalid-feedback"><?= Helpers::e($errors['password']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-12">
                <h6 class="text-muted fw-semibold border-bottom pb-2 mb-3">Professional Details</h6>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Qualification</label>
                <input type="text" name="qualification" class="form-control"
                  value="<?= Helpers::e($old['qualification'] ?? '') ?>"
                  placeholder="e.g. B.Ed Mathematics">
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Specialization</label>
                <input type="text" name="specialization" class="form-control"
                  value="<?= Helpers::e($old['specialization'] ?? '') ?>"
                  placeholder="e.g. Mathematics, Sciences">
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Join Date</label>
                <input type="date" name="join_date" class="form-control"
                  value="<?= Helpers::e($old['join_date'] ?? date('Y-m-d')) ?>">
              </div>

            </div>

            <div class="d-flex gap-2 mt-4">
              <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-check-lg me-1"></i>Add Teacher
              </button>
              <a href="<?= Helpers::url('teachers') ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>
