<?php $pageTitle = 'Subscription Payments'; ?>

<div class="mb-4">
    <h4 class="fw-bold mb-1" style="color:#1e293b;">Subscription Payments</h4>
    <p class="text-muted mb-0" style="font-size:.87rem;">All SaaS subscription payments platform-wide</p>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>School</th><th>Plan</th><th>Amount</th><th>Reference</th><th>Status</th><th>Months</th><th>Date</th></tr></thead>
            <tbody>
            <?php foreach ($payments as $p): ?>
            <tr>
                <td class="fw-semibold"><?= Helpers::e($p->school_name) ?></td>
                <td><?= Helpers::e($p->plan_name) ?></td>
                <td><?= Helpers::money($p->amount) ?></td>
                <td><code style="font-size:.78rem;"><?= Helpers::e($p->paystack_ref) ?></code></td>
                <td>
                    <span class="badge bg-<?= $p->status === 'paid' ? 'success' : ($p->status === 'pending' ? 'warning text-dark' : 'danger') ?>">
                        <?= ucfirst($p->status) ?>
                    </span>
                </td>
                <td><?= $p->months ?>mo</td>
                <td style="font-size:.82rem;"><?= Helpers::formatDatetime($p->created_at) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($payments)): ?>
            <tr><td colspan="7" class="text-center py-4 text-muted">No subscription payments yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
