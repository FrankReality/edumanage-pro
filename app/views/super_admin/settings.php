<?php
$activeTab = $_GET['tab'] ?? 'system';
$tabs = ['system' => ['bi-cpu','System Info'], 'plans' => ['bi-receipt','Subscription Plans'], 'security' => ['bi-shield-lock','Security']];
?>

<div class="mb-4">
    <h4 class="mb-1 fw-bold">Platform Settings</h4>
    <p class="text-muted mb-0 small">Manage plans, system configuration, and superadmin account</p>
</div>

<!-- Tab Nav -->
<ul class="nav nav-pills mb-4 gap-1 flex-wrap">
    <?php foreach ($tabs as $key => [$icon, $label]): ?>
    <li class="nav-item">
        <a href="?tab=<?= $key ?>" class="nav-link <?= $activeTab === $key ? 'active' : '' ?>" style="font-size:.85rem;border-radius:8px;">
            <i class="bi bi-<?= $icon ?> me-1"></i><?= $label ?>
        </a>
    </li>
    <?php endforeach; ?>
</ul>

<?php if ($activeTab === 'system'): ?>
<!-- ══════════════════════════════════
     SYSTEM INFO
══════════════════════════════════ -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-server me-2"></i>Platform Statistics</div>
            <div class="card-body p-4">
                <table class="table table-sm mb-0" style="font-size:.87rem;">
                    <tr><td class="text-muted" style="width:45%;">Total Schools</td><td class="fw-semibold"><?= $totalSchools ?></td></tr>
                    <tr><td class="text-muted">Total Users</td><td class="fw-semibold"><?= number_format($totalUsers) ?></td></tr>
                    <tr><td class="text-muted">Active Plans</td><td class="fw-semibold"><?= count(array_filter($allPlans, fn($p) => $p->is_active)) ?></td></tr>
                    <tr><td class="text-muted">Storage Used</td><td class="fw-semibold"><?= $totalStorage > 0 ? round($totalStorage / 1048576, 1) . ' MB' : 'N/A' ?></td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-info-circle me-2"></i>Application Info</div>
            <div class="card-body p-4">
                <table class="table table-sm mb-0" style="font-size:.87rem;">
                    <tr><td class="text-muted" style="width:45%;">App Name</td><td class="fw-semibold"><?= APP_NAME ?></td></tr>
                    <tr><td class="text-muted">Version</td><td class="fw-semibold"><?= APP_VERSION ?></td></tr>
                    <tr><td class="text-muted">Environment</td><td><span class="badge bg-<?= APP_ENV === 'production' ? 'success' : 'warning text-dark' ?>"><?= APP_ENV ?></span></td></tr>
                    <tr><td class="text-muted">PHP Version</td><td class="fw-semibold"><?= PHP_VERSION ?></td></tr>
                    <tr><td class="text-muted">Timezone</td><td class="fw-semibold"><?= date_default_timezone_get() ?></td></tr>
                    <tr><td class="text-muted">Currency</td><td class="fw-semibold"><?= defined('PAYSTACK_CURRENCY') ? PAYSTACK_CURRENCY : 'GHS' ?></td></tr>
                    <tr><td class="text-muted">Max Upload</td><td class="fw-semibold"><?= round(MAX_UPLOAD_SIZE / 1048576) ?> MB</td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-credit-card me-2 text-success"></i>Paystack Integration</div>
            <div class="card-body p-4">
                <table class="table table-sm mb-0" style="font-size:.84rem;">
                    <tr><td class="text-muted" style="width:45%;">Secret Key</td><td><code><?= substr(PAYSTACK_SECRET_KEY, 0, 10) ?>••••••••••</code></td></tr>
                    <tr><td class="text-muted">Public Key</td><td><code><?= substr(PAYSTACK_PUBLIC_KEY, 0, 10) ?>••••••••••</code></td></tr>
                    <tr><td class="text-muted">Mode</td><td><span class="badge bg-<?= str_starts_with(PAYSTACK_SECRET_KEY,'sk_live') ? 'danger' : 'warning text-dark' ?>"><?= str_starts_with(PAYSTACK_SECRET_KEY,'sk_live') ? 'Live' : 'Test' ?></span></td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-whatsapp me-2 text-success"></i>Twilio WhatsApp</div>
            <div class="card-body p-4">
                <table class="table table-sm mb-0" style="font-size:.84rem;">
                    <tr><td class="text-muted" style="width:45%;">Account SID</td><td><code><?= substr(TWILIO_ACCOUNT_SID, 0, 10) ?>••••••</code></td></tr>
                    <tr><td class="text-muted">From Number</td><td class="fw-semibold"><?= Helpers::e(TWILIO_WHATSAPP_FROM) ?></td></tr>
                    <tr><td class="text-muted">Status</td><td><span class="badge bg-<?= str_contains(TWILIO_WHATSAPP_FROM,'14155238886') ? 'warning text-dark' : 'success' ?>"><?= str_contains(TWILIO_WHATSAPP_FROM,'14155238886') ? 'Sandbox' : 'Production' ?></span></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

<?php elseif ($activeTab === 'plans'): ?>
<!-- ══════════════════════════════════
     SUBSCRIPTION PLANS CRUD
══════════════════════════════════ -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Subscription Plans</h5>
    <a href="<?= Helpers::url('superadmin/plans/create') ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>New Plan
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Plan Name</th><th>Monthly</th><th>Yearly</th><th>Max Students</th><th>Max Teachers</th><th>Max Classes</th><th>Status</th><th>Schools</th><th></th></tr></thead>
            <tbody>
            <?php if (empty($allPlans)): ?>
            <tr><td colspan="8" class="text-center py-4 text-muted">No plans yet. Create one.</td></tr>
            <?php else: foreach ($allPlans as $p): ?>
            <?php
                $schoolCount = 0;
                try {
                    $sc = Database::getInstance()->selectOne('SELECT COUNT(*) AS n FROM subscriptions WHERE plan_id=? AND status IN ("active","trial")', [$p->id]);
                    $schoolCount = (int)($sc->n ?? 0);
                } catch (\Exception $e) {}
            ?>
            <tr>
                <td>
                    <div class="fw-semibold"><?= Helpers::e($p->name) ?></div>
                    <div class="text-muted small"><?= Helpers::e(Helpers::truncate($p->description ?? '', 60)) ?></div>
                </td>
                <td class="fw-bold"><?= Helpers::money($p->price_monthly ?? 0) ?></td>
                <td class="fw-bold"><?= Helpers::money($p->price_yearly ?? 0) ?></td>
                <td><?= $p->max_students > 0 ? number_format($p->max_students) : '∞' ?></td>
                <td><?= $p->max_teachers > 0 ? number_format($p->max_teachers) : '∞' ?></td>
                <td><?= $p->max_classes  > 0 ? number_format($p->max_classes)  : '∞' ?></td>
                <td>
                    <span class="badge bg-<?= ($p->is_active ?? 1) ? 'success' : 'secondary' ?>">
                        <?= ($p->is_active ?? 1) ? 'Active' : 'Inactive' ?>
                    </span>
                </td>
                <td><span class="badge bg-light text-dark border"><?= $schoolCount ?> school(s)</span></td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="<?= Helpers::url('superadmin/plans/edit/'.$p->id) ?>" class="btn btn-sm btn-outline-secondary" style="font-size:.73rem;padding:3px 9px;">Edit</a>
                        <form method="POST" action="<?= Helpers::url('superadmin/plans/toggle/'.$p->id) ?>">
                            <?= Helpers::csrfField() ?>
                            <button class="btn btn-sm btn-outline-<?= ($p->is_active ?? 1) ? 'warning' : 'success' ?>" style="font-size:.73rem;padding:3px 9px;" title="<?= ($p->is_active ?? 1) ? 'Deactivate' : 'Activate' ?>">
                                <i class="bi bi-<?= ($p->is_active ?? 1) ? 'pause' : 'play' ?>"></i>
                            </button>
                        </form>
                        <?php if ($schoolCount === 0): ?>
                        <form method="POST" action="<?= Helpers::url('superadmin/plans/delete/'.$p->id) ?>" onsubmit="return confirm('Delete this plan? This cannot be undone.')">
                            <?= Helpers::csrfField() ?>
                            <button class="btn btn-sm btn-outline-danger" style="font-size:.73rem;padding:3px 9px;">Del</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($activeTab === 'security'): ?>
<!-- ══════════════════════════════════
     SECURITY / CHANGE PASSWORD
══════════════════════════════════ -->
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><i class="bi bi-shield-lock me-2"></i>Change Password</div>
            <div class="card-body p-4">
                <form method="POST" action="<?= Helpers::url('superadmin/change-password') ?>">
                    <?= Helpers::csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.83rem;">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.83rem;">New Password</label>
                        <input type="password" name="new_password" class="form-control" required minlength="8">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size:.83rem;">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-shield-check me-1"></i>Update Password</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><i class="bi bi-person-badge me-2"></i>Superadmin Account</div>
            <div class="card-body p-4">
                <table class="table table-sm mb-0" style="font-size:.87rem;">
                    <tr><td class="text-muted" style="width:35%;">Full Name</td><td class="fw-semibold"><?= Helpers::e(Auth::name()) ?></td></tr>
                    <tr><td class="text-muted">Email</td><td><?= Helpers::e(Auth::email()) ?></td></tr>
                    <tr><td class="text-muted">Role</td><td><span class="badge" style="background:#1d4ed8;">Superadmin</span></td></tr>
                    <tr><td class="text-muted">Password Hashing</td><td>bcrypt (cost <?= BCRYPT_COST ?>)</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
