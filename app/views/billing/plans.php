<?php
$sub = $currentSub ?? null;
$planColors = ['trial'=>'secondary','starter'=>'info','standard'=>'primary','premium'=>'warning'];
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-1">Subscription Plans</h5>
        <p class="text-muted mb-0 small">Upgrade your plan to unlock more students, teachers and features.</p>
    </div>
    <a href="<?= Helpers::url('billing/history') ?>" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-receipt me-1"></i> Billing History
    </a>
</div>

<?php if ($sub): ?>
<div class="card mb-4 border-0" style="background:linear-gradient(135deg,#4f46e5,#7c3aed);color:#fff;border-radius:16px;">
    <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <div class="opacity-75 small mb-1">Current Plan</div>
                <h4 class="fw-bold mb-1"><?= Helpers::e($sub->plan_name ?? 'Unknown') ?></h4>
                <div class="small opacity-80">
                    Expires: <strong><?= Helpers::formatDate($sub->end_date) ?></strong>
                    &nbsp;|&nbsp;
                    Status:
                    <span class="badge bg-<?= $sub->status === 'active' ? 'success' : ($sub->status === 'trial' ? 'warning' : 'danger') ?>">
                        <?= ucfirst($sub->status) ?>
                    </span>
                </div>
            </div>
            <div class="text-end">
                <div class="small opacity-75 mb-1">Limits</div>
                <div class="small">
                    <?= (int)($sub->max_students ?? 0) ?> students &middot;
                    <?= (int)($sub->max_teachers ?? 0) ?> teachers &middot;
                    <?= (int)($sub->max_classes ?? 0) ?> classes
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="row g-4 mb-4">
<?php foreach ($plans as $plan):
    $color  = $planColors[$plan->slug] ?? 'primary';
    $active = $sub && $sub->plan_slug === $plan->slug;
?>
<div class="col-md-6 col-lg-3">
    <div class="card h-100 <?= $active ? 'border border-2 border-primary' : '' ?>">
        <?php if ($active): ?>
        <div class="text-center py-1 bg-primary text-white rounded-top" style="font-size:.72rem;font-weight:700;letter-spacing:.05em;">CURRENT PLAN</div>
        <?php elseif ($plan->slug === 'standard'): ?>
        <div class="text-center py-1 bg-warning text-dark rounded-top" style="font-size:.72rem;font-weight:700;letter-spacing:.05em;">MOST POPULAR</div>
        <?php endif; ?>
        <div class="card-body d-flex flex-column p-4">
            <h5 class="fw-bold mb-1"><?= Helpers::e($plan->name) ?></h5>
            <div class="mb-3">
                <span class="display-6 fw-bold text-<?= $color ?>">
                    <?= $plan->price_monthly > 0 ? Helpers::money((float)$plan->price_monthly) : 'Free' ?>
                </span>
                <?php if ($plan->price_monthly > 0): ?>
                <span class="text-muted small">/month</span>
                <?php endif; ?>
            </div>
            <ul class="list-unstyled small text-muted mb-4 flex-grow-1">
                <li class="mb-1"><i class="bi bi-people me-2 text-<?= $color ?>"></i>Up to <?= $plan->max_students ?> students</li>
                <li class="mb-1"><i class="bi bi-person-badge me-2 text-<?= $color ?>"></i>Up to <?= $plan->max_teachers ?> teachers</li>
                <li class="mb-1"><i class="bi bi-building me-2 text-<?= $color ?>"></i>Up to <?= $plan->max_classes ?> classes</li>
                <?php
                $features = is_string($plan->features) ? json_decode($plan->features, true) : [];
                $featureLabels = ['attendance'=>'Attendance','fees'=>'Fee Management','exams'=>'Exams & Results','reports'=>'Report Cards','api'=>'API Access'];
                foreach ($featureLabels as $key => $label):
                    $has = !empty($features[$key]);
                ?>
                <li class="mb-1 <?= $has ? '' : 'text-decoration-line-through opacity-40' ?>">
                    <i class="bi bi-<?= $has ? 'check-circle-fill text-success' : 'x-circle text-muted' ?> me-2"></i><?= $label ?>
                </li>
                <?php endforeach; ?>
            </ul>

            <?php if ($plan->price_monthly <= 0 || $active): ?>
                <button class="btn btn-outline-secondary btn-sm" disabled>
                    <?= $active ? 'Current Plan' : 'Free' ?>
                </button>
            <?php else: ?>
                <button class="btn btn-<?= $color ?> btn-sm" data-bs-toggle="modal"
                        data-bs-target="#upgradeModal"
                        data-plan-id="<?= $plan->id ?>"
                        data-plan-name="<?= Helpers::e($plan->name) ?>"
                        data-monthly="<?= $plan->price_monthly ?>"
                        data-yearly="<?= $plan->price_yearly ?>">
                    Upgrade to <?= Helpers::e($plan->name) ?>
                </button>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endforeach; ?>
</div>

<?php if (!empty($recentPaid)): ?>
<div class="card">
    <div class="card-header">Recent Payments</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Plan</th><th>Amount</th><th>Months</th><th>Date</th><th>Ref</th></tr></thead>
            <tbody>
            <?php foreach ($recentPaid as $p): ?>
            <tr>
                <td><?= Helpers::e($p->plan_name) ?></td>
                <td><?= Helpers::money((float)$p->amount) ?></td>
                <td><?= $p->months ?></td>
                <td><?= Helpers::formatDate($p->paid_at ?? $p->created_at) ?></td>
                <td><code class="small"><?= Helpers::e($p->paystack_ref) ?></code></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- Upgrade Modal -->
<div class="modal fade" id="upgradeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Upgrade Plan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= Helpers::url('billing/checkout') ?>">
                <?= Helpers::csrfField() ?>
                <input type="hidden" name="plan_id" id="modal-plan-id">
                <div class="modal-body">
                    <p class="text-muted mb-3">You are upgrading to <strong id="modal-plan-name"></strong>.</p>
                    <label class="fw-semibold mb-2">Select billing period:</label>
                    <div class="d-flex gap-3">
                        <div class="flex-fill">
                            <input type="radio" class="btn-check" name="months" id="opt-monthly" value="1" checked>
                            <label class="btn btn-outline-primary w-100" for="opt-monthly">
                                <div class="fw-bold" id="lbl-monthly"></div>
                                <div class="small text-muted">Monthly</div>
                            </label>
                        </div>
                        <div class="flex-fill">
                            <input type="radio" class="btn-check" name="months" id="opt-yearly" value="12">
                            <label class="btn btn-outline-success w-100" for="opt-yearly">
                                <div class="fw-bold" id="lbl-yearly"></div>
                                <div class="small text-muted">Yearly <span class="badge bg-success">Save ~17%</span></div>
                            </label>
                        </div>
                    </div>
                    <p class="small text-muted mt-3 mb-0">
                        <i class="bi bi-shield-lock me-1"></i>Secured by Paystack. Supports card &amp; Ghana MoMo (MTN, Vodafone, AirtelTigo).
                    </p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-credit-card me-1"></i>Proceed to Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.getElementById('upgradeModal').addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    document.getElementById('modal-plan-id').value   = btn.dataset.planId;
    document.getElementById('modal-plan-name').textContent = btn.dataset.planName;
    const sym = 'GH₵ ';
    document.getElementById('lbl-monthly').textContent = sym + parseFloat(btn.dataset.monthly).toFixed(2);
    document.getElementById('lbl-yearly').textContent  = sym + parseFloat(btn.dataset.yearly).toFixed(2);
});
</script>
