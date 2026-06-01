<?php $pageTitle = 'Create Account'; ?>

<h2><?= Auth::hasRole('admin') ? 'Add New User' : 'Create Account' ?></h2>
<p class="subtitle">Fill in the details below to register</p>

<form method="POST" action="<?= Helpers::url('auth/register') ?>" novalidate>
    <?= Helpers::csrfField() ?>

    <!-- Full Name -->
    <div class="mb-3">
        <label class="form-label" for="full_name">Full Name <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
            <input type="text" class="form-control" id="full_name" name="full_name"
                   placeholder="Enter full name"
                   value="<?= Session::old('full_name') ?>" required>
        </div>
    </div>

    <!-- Username & Email row -->
    <div class="row g-2 mb-3">
        <div class="col-md-6">
            <label class="form-label" for="username">Username <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-at"></i></span>
                <input type="text" class="form-control" id="username" name="username"
                       placeholder="username"
                       value="<?= Session::old('username') ?>" required>
            </div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" class="form-control" id="email" name="email"
                       placeholder="email@example.com"
                       value="<?= Session::old('email') ?>" required>
            </div>
        </div>
    </div>

    <!-- Phone & Role row -->
    <div class="row g-2 mb-3">
        <div class="col-md-6">
            <label class="form-label" for="phone">Phone</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                <input type="tel" class="form-control" id="phone" name="phone"
                       placeholder="+233 xx xxx xxxx"
                       value="<?= Session::old('phone') ?>">
            </div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="role">Role <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-shield-check"></i></span>
                <select class="form-select" id="role" name="role" required>
                    <option value="">Select role...</option>
                    <option value="admin"   <?= Session::old('role') === 'admin'   ? 'selected' : '' ?>>Admin</option>
                    <option value="teacher" <?= Session::old('role') === 'teacher' ? 'selected' : '' ?>>Teacher</option>
                    <option value="student" <?= Session::old('role') === 'student' ? 'selected' : '' ?>>Student</option>
                    <option value="parent"  <?= Session::old('role') === 'parent'  ? 'selected' : '' ?>>Parent</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Class (shown only when role=student) -->
    <div class="mb-3" id="class-field" style="display:none;">
        <label class="form-label" for="class_id">Assign to Class <span class="text-danger">*</span></label>
        <select class="form-select" id="class_id" name="class_id">
            <option value="">Select class...</option>
            <?php foreach (($classes ?? []) as $cls): ?>
                <option value="<?= $cls->id ?>"
                    <?= Session::old('class_id') == $cls->id ? 'selected' : '' ?>>
                    <?= Helpers::e($cls->class_name) ?> <?= Helpers::e($cls->section) ?>
                    (<?= Helpers::e($cls->year_label) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Password row -->
    <div class="row g-2 mb-4">
        <div class="col-md-6">
            <label class="form-label" for="password">Password <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" class="form-control" id="password"
                       name="password" placeholder="Min. 8 characters"
                       autocomplete="new-password">
                <button type="button" class="btn btn-outline-secondary toggle-password" data-target="password" tabindex="-1">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="password_confirm">Confirm Password <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input type="password" class="form-control" id="password_confirm"
                       name="password_confirm" placeholder="Repeat password"
                       autocomplete="new-password">
            </div>
        </div>
    </div>

    <!-- Submit -->
    <button type="submit" class="btn btn-auth">
        <i class="bi bi-person-plus me-2"></i>
        <?= Auth::hasRole('admin') ? 'Create Account' : 'Register' ?>
    </button>

    <hr class="my-4">

    <p class="text-center text-muted mb-0" style="font-size:.85rem;">
        Already have an account?
        <a href="<?= Helpers::url('auth/login') ?>" class="text-decoration-none fw-semibold" style="color:var(--primary);">
            Sign in
        </a>
    </p>
</form>

<script>
    // Show class field only for student role
    document.getElementById('role').addEventListener('change', function() {
        const classField = document.getElementById('class-field');
        classField.style.display = this.value === 'student' ? 'block' : 'none';
    });
    // Trigger on page load for old() repopulation
    document.getElementById('role').dispatchEvent(new Event('change'));
</script>
