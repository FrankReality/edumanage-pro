<?php
$statusBadge = [
    'paid'    => 'success',
    'pending' => 'warning',
    'failed'  => 'danger',
];
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-1">Billing History</h5>
        <p class="text-muted mb-0 small">All subscription payments made by your school.</p>
    </div>
    <a href="<?= Helpers::url('billing/plans') ?>" class="btn btn-sm btn-primary">
        <i class="bi bi-arrow-left me-1"></i> Back to Plans
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Plan</th>
                    <th>Duration</th>
                    <th>Amount</th>
                    <th>Reference</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($payments)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No billing records found.</td></tr>
            <?php else: ?>
                <?php foreach ($payments as $p): ?>
                <tr>
                    <td><?= Helpers::formatDate($p->created_at) ?></td>
                    <td><span class="fw-semibold"><?= Helpers::e($p->plan_name) ?></span></td>
                    <td><?= $p->months ?> month<?= $p->months > 1 ? 's' : '' ?></td>
                    <td class="fw-semibold"><?= Helpers::money((float)$p->amount, $p->currency ?? 'GH₵') ?></td>
                    <td><code class="small text-muted"><?= Helpers::e($p->paystack_ref) ?></code></td>
                    <td>
                        <span class="badge bg-<?= $statusBadge[$p->status] ?? 'secondary' ?>">
                            <?= ucfirst($p->status) ?>
                        </span>
                        <?php if ($p->status === 'paid' && $p->paid_at): ?>
                        <div class="text-muted" style="font-size:.7rem;"><?= Helpers::formatDatetime($p->paid_at) ?></div>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
