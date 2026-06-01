<?php $pageTitle = 'Subscription Plans'; ?>

<div class="mb-4">
    <h4 class="fw-bold mb-1" style="color:#1e293b;">Subscription Plans</h4>
    <p class="text-muted mb-0" style="font-size:.87rem;">Platform-wide plan offerings</p>
</div>

<div class="row g-3">
<?php foreach ($plans as $p): ?>
<div class="col-md-4">
    <div class="card h-100">
        <div class="card-body p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold mb-0"><?= Helpers::e($p->name) ?></h5>
                <span class="badge bg-<?= ($p->is_active ?? 1) ? 'success' : 'secondary' ?>"><?= ($p->is_active ?? 1) ? 'Active' : 'Inactive' ?></span>
            </div>
            <div class="mb-3">
                <div class="fs-4 fw-bold text-primary"><?= Helpers::money($p->price_monthly) ?><small class="text-muted fs-6">/mo</small></div>
                <div class="text-muted" style="font-size:.83rem;"><?= Helpers::money($p->price_yearly ?? ($p->price_monthly * 12)) ?>/yr</div>
            </div>
            <table class="table table-sm mb-0" style="font-size:.83rem;">
                <tr><td class="text-muted">Max Students</td><td class="fw-semibold"><?= $p->max_students < 999999 ? $p->max_students : 'Unlimited' ?></td></tr>
                <tr><td class="text-muted">Max Teachers</td><td class="fw-semibold"><?= $p->max_teachers < 999999 ? $p->max_teachers : 'Unlimited' ?></td></tr>
                <tr><td class="text-muted">Max Classes</td><td class="fw-semibold"><?= $p->max_classes < 999999 ? $p->max_classes : 'Unlimited' ?></td></tr>
                <tr><td class="text-muted">Schools on plan</td><td class="fw-semibold"><?= $p->school_count ?? '—' ?></td></tr>
            </table>
        </div>
    </div>
</div>
<?php endforeach; ?>
</div>
