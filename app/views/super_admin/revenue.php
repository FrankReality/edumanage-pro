<?php $pageTitle = 'Revenue Overview'; ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1e293b;">Revenue Overview</h4>
        <p class="text-muted mb-0" style="font-size:.87rem;">Platform-wide income from subscriptions and student fee payments</p>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eff6ff;color:#1d4ed8;"><i class="bi bi-graph-up-arrow"></i></div>
            <div>
                <div class="stat-value"><?= Helpers::money($totalRevenue ?? 0) ?></div>
                <div class="stat-label">Total Revenue</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#f0fdf4;color:#16a34a;"><i class="bi bi-receipt"></i></div>
            <div>
                <div class="stat-value"><?= Helpers::money($subscriptionRevenue ?? 0) ?></div>
                <div class="stat-label">Subscription Revenue</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fff7ed;color:#ea580c;"><i class="bi bi-wallet2"></i></div>
            <div>
                <div class="stat-value"><?= Helpers::money($feeRevenue ?? 0) ?></div>
                <div class="stat-label">Fee Payments</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fdf2f8;color:#db2777;"><i class="bi bi-buildings"></i></div>
            <div>
                <div class="stat-value"><?= count($schoolBreakdown ?? []) ?></div>
                <div class="stat-label">Schools Contributing</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Monthly Subscription Revenue -->
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-bar-chart me-2"></i>Monthly Subscription Revenue</span>
                <span class="badge bg-primary"><?= date('Y') ?></span>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Month</th><th>Transactions</th><th>Amount</th></tr></thead>
                    <tbody>
                    <?php if (empty($monthlyRevenue)): ?>
                    <tr><td colspan="3" class="text-center py-4 text-muted">No subscription payments recorded yet.</td></tr>
                    <?php else: foreach ($monthlyRevenue as $row): ?>
                    <tr>
                        <td class="fw-semibold"><?= date('F Y', mktime(0,0,0,(int)$row->month,1,(int)$row->year)) ?></td>
                        <td><span class="badge bg-light text-dark border"><?= $row->txn_count ?></span></td>
                        <td class="fw-bold text-success"><?= Helpers::money($row->total) ?></td>
                    </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Per-School Breakdown -->
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><i class="bi bi-building me-2"></i>Revenue by School</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>School</th><th>Plan</th><th>Paid</th></tr></thead>
                    <tbody>
                    <?php if (empty($schoolBreakdown)): ?>
                    <tr><td colspan="3" class="text-center py-4 text-muted">No data yet.</td></tr>
                    <?php else: foreach ($schoolBreakdown as $row): ?>
                    <tr>
                        <td>
                            <div class="fw-semibold" style="font-size:.83rem;"><?= Helpers::e($row->school_name) ?></div>
                        </td>
                        <td style="font-size:.8rem;color:#64748b;"><?= Helpers::e($row->plan_name ?? '—') ?></td>
                        <td class="fw-bold text-success" style="font-size:.83rem;"><?= Helpers::money($row->total_paid) ?></td>
                    </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="col-12">
        <div class="card">
            <div class="card-header"><i class="bi bi-clock-history me-2"></i>Recent Subscription Payments</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Date</th><th>School</th><th>Plan</th><th>Months</th><th>Amount</th><th>Reference</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php if (empty($recentPayments)): ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">No recent payments.</td></tr>
                    <?php else: foreach ($recentPayments as $p): ?>
                    <tr>
                        <td style="font-size:.82rem;"><?= Helpers::formatDate($p->created_at ?? '') ?></td>
                        <td class="fw-semibold" style="font-size:.83rem;"><?= Helpers::e($p->school_name) ?></td>
                        <td style="font-size:.8rem;"><?= Helpers::e($p->plan_name ?? '—') ?></td>
                        <td><?= $p->months ?? 1 ?> mo</td>
                        <td class="fw-bold"><?= Helpers::money($p->amount) ?></td>
                        <td><code style="font-size:.73rem;"><?= Helpers::e(substr($p->paystack_ref ?? '', 0, 20)) ?>…</code></td>
                        <td>
                            <span class="badge bg-<?= ($p->status ?? '') === 'paid' ? 'success' : (($p->status ?? '') === 'pending' ? 'warning text-dark' : 'secondary') ?>">
                                <?= ucfirst($p->status ?? 'unknown') ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
