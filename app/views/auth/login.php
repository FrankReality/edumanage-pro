<?php $pageTitle = 'Login'; ?>

<h2>Welcome Back</h2>
<p class="subtitle">Sign in to your account to continue</p>

<form method="POST" action="<?= Helpers::url('auth/login') ?>" novalidate>
    <?= Helpers::csrfField() ?>

    <!-- Username or Email -->
    <div class="mb-3">
        <label class="form-label" for="credential">Username or Email</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input
                type="text"
                class="form-control"
                id="credential"
                name="credential"
                placeholder="Enter username or email"
                value="<?= Session::old('credential') ?>"
                autocomplete="username"
                required
            >
        </div>
    </div>

    <!-- Password -->
    <div class="mb-3">
        <label class="form-label" for="password">Password</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input
                type="password"
                class="form-control"
                id="password"
                name="password"
                placeholder="Enter your password"
                autocomplete="current-password"
                required
            >
            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="password" tabindex="-1">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <!-- Remember me row -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="remember" name="remember">
            <label class="form-check-label text-muted" style="font-size:.85rem;" for="remember">
                Remember me
            </label>
        </div>
    </div>

    <!-- Submit -->
    <button type="submit" class="btn btn-auth">
        <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
    </button>

    <hr class="my-4">

    <p class="text-center text-muted mb-0" style="font-size:.85rem;">
        Need access?
        <a href="<?= Helpers::url('auth/register') ?>" class="text-decoration-none fw-semibold" style="color:var(--primary);">
            Create an account
        </a>
    </p>
</form>

<div class="mt-4 p-3 rounded-3" style="background:#f8fafc; font-size:.78rem; color:#64748b;">
    <strong><i class="bi bi-info-circle me-1"></i>Demo Credentials:</strong><br>
    Username: <code>admin</code> &nbsp;|&nbsp; Password: <code>Admin@1234</code><br>
    <span class="text-danger">Change this immediately after first login.</span>
</div>
