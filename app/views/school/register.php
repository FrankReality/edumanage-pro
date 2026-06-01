<?php $errors = Session::get('form_errors') ?? []; $old = Session::getOld(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Register Your School — <?= APP_NAME ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
body { background: linear-gradient(135deg,#4f46e5 0%,#7c3aed 100%); min-height:100vh; }
.card { border-radius:16px; }
</style>
</head>
<body class="py-5">
<div class="container">
  <div class="text-center text-white mb-4">
    <h2 class="fw-bold"><i class="bi bi-mortarboard me-2"></i><?= APP_NAME ?></h2>
    <p class="opacity-75">Start your free 30-day trial — no credit card required</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-8">
      <?= Helpers::flashAlert() ?>
      <div class="card shadow-lg border-0">
        <div class="card-body p-4 p-md-5">
          <h4 class="fw-bold mb-4">Register Your School</h4>
          <form method="POST" action="<?= Helpers::url('school/register') ?>">
            <?= Helpers::csrfField() ?>

            <h6 class="text-muted fw-semibold border-bottom pb-2 mb-3">School Information</h6>
            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <label class="form-label fw-semibold">School Name <span class="text-danger">*</span></label>
                <input type="text" name="school_name" class="form-control <?= isset($errors['school_name']) ? 'is-invalid' : '' ?>"
                  value="<?= Helpers::e($old['school_name'] ?? '') ?>" placeholder="e.g. Greenfield Academy" required>
                <?php if (isset($errors['school_name'])): ?>
                  <div class="invalid-feedback"><?= Helpers::e($errors['school_name']) ?></div>
                <?php endif; ?>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">School Email <span class="text-danger">*</span></label>
                <input type="email" name="school_email" class="form-control <?= isset($errors['school_email']) ? 'is-invalid' : '' ?>"
                  value="<?= Helpers::e($old['school_email'] ?? '') ?>" placeholder="info@yourschool.com" required>
                <?php if (isset($errors['school_email'])): ?>
                  <div class="invalid-feedback"><?= Helpers::e($errors['school_email']) ?></div>
                <?php endif; ?>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Phone</label>
                <input type="text" name="school_phone" class="form-control"
                  value="<?= Helpers::e($old['school_phone'] ?? '') ?>" placeholder="0244 000 000">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Address</label>
                <input type="text" name="school_address" class="form-control"
                  value="<?= Helpers::e($old['school_addr'] ?? '') ?>" placeholder="City, Region">
              </div>
            </div>

            <h6 class="text-muted fw-semibold border-bottom pb-2 mb-3">Admin Account</h6>
            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Your Full Name <span class="text-danger">*</span></label>
                <input type="text" name="admin_name" class="form-control"
                  value="<?= Helpers::e($old['admin_name'] ?? '') ?>" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                <input type="text" name="admin_username" class="form-control <?= isset($errors['admin_user']) ? 'is-invalid' : '' ?>"
                  value="<?= Helpers::e($old['admin_user'] ?? '') ?>" required>
                <?php if (isset($errors['admin_user'])): ?>
                  <div class="invalid-feedback"><?= Helpers::e($errors['admin_user']) ?></div>
                <?php endif; ?>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Admin Email <span class="text-danger">*</span></label>
                <input type="email" name="admin_email" class="form-control <?= isset($errors['admin_email']) ? 'is-invalid' : '' ?>"
                  value="<?= Helpers::e($old['admin_email'] ?? '') ?>" required>
                <?php if (isset($errors['admin_email'])): ?>
                  <div class="invalid-feedback"><?= Helpers::e($errors['admin_email']) ?></div>
                <?php endif; ?>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                <input type="password" name="admin_password" class="form-control <?= isset($errors['admin_pass']) ? 'is-invalid' : '' ?>"
                  placeholder="Min 6 characters" required>
                <?php if (isset($errors['admin_pass'])): ?>
                  <div class="invalid-feedback"><?= Helpers::e($errors['admin_pass']) ?></div>
                <?php endif; ?>
              </div>
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-rocket-takeoff me-2"></i>Register &amp; Start Free Trial
              </button>
            </div>
            <p class="text-center text-muted small mt-3">
              Already have an account? <a href="<?= Helpers::url('auth/login') ?>">Log in</a>
            </p>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
