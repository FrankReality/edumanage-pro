<?php $pageTitle = 'Change Password'; ?>

<h2>Change Password</h2>
<p class="subtitle">Update your account password</p>

<form method="POST" action="<?= Helpers::url('auth/change-password') ?>" novalidate>
    <?= Helpers::csrfField() ?>

    <div class="mb-3">
        <label class="form-label" for="current_password">Current Password <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control" id="current_password"
                   name="current_password" placeholder="Your current password" required>
            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="current_password" tabindex="-1">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label" for="new_password">New Password <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
            <input type="password" class="form-control" id="new_password"
                   name="new_password" placeholder="Min. 8 characters" required>
            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="new_password" tabindex="-1">
                <i class="bi bi-eye"></i>
            </button>
        </div>
        <!-- Password strength indicator -->
        <div class="mt-1" id="strength-bar" style="height:4px;border-radius:4px;background:#e2e8f0;overflow:hidden;">
            <div id="strength-fill" style="height:100%;width:0;transition:width .3s,background .3s;"></div>
        </div>
        <small id="strength-label" class="text-muted"></small>
    </div>

    <div class="mb-4">
        <label class="form-label" for="confirm_password">Confirm New Password <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-check-circle"></i></span>
            <input type="password" class="form-control" id="confirm_password"
                   name="confirm_password" placeholder="Repeat new password" required>
        </div>
        <div id="match-msg" class="mt-1" style="font-size:.8rem;"></div>
    </div>

    <button type="submit" class="btn btn-auth">
        <i class="bi bi-shield-lock me-2"></i>Update Password
    </button>

    <hr class="my-4">
    <p class="text-center mb-0" style="font-size:.85rem;">
        <a href="<?= Auth::dashboardUrl() ?>" class="text-decoration-none" style="color:var(--primary);">
            <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
        </a>
    </p>
</form>

<script>
(function() {
    const newPw  = document.getElementById('new_password');
    const confPw = document.getElementById('confirm_password');
    const fill   = document.getElementById('strength-fill');
    const label  = document.getElementById('strength-label');
    const matchM = document.getElementById('match-msg');

    newPw.addEventListener('input', function() {
        const v = this.value;
        let score = 0;
        if (v.length >= 8)                      score++;
        if (/[A-Z]/.test(v))                    score++;
        if (/[0-9]/.test(v))                    score++;
        if (/[^A-Za-z0-9]/.test(v))             score++;

        const widths = ['0%','25%','50%','75%','100%'];
        const colors = ['','#dc3545','#fd7e14','#ffc107','#198754'];
        const labels = ['','Weak','Fair','Good','Strong'];

        fill.style.width      = widths[score];
        fill.style.background = colors[score];
        label.textContent     = score > 0 ? labels[score] : '';
        label.style.color     = colors[score];
    });

    function checkMatch() {
        if (!confPw.value) { matchM.textContent = ''; return; }
        if (newPw.value === confPw.value) {
            matchM.innerHTML = '<span style="color:#198754"><i class="bi bi-check-circle"></i> Passwords match</span>';
        } else {
            matchM.innerHTML = '<span style="color:#dc3545"><i class="bi bi-x-circle"></i> Passwords do not match</span>';
        }
    }
    newPw.addEventListener('input', checkMatch);
    confPw.addEventListener('input', checkMatch);
})();
</script>
