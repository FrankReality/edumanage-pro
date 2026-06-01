<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 fw-bold">Bursar Dashboard</h4>
        <p class="text-muted mb-0 small">Fee collection overview for <?= Helpers::e(Tenant::name()) ?></p>
    </div>
    <a href="<?= Helpers::url('fees') ?>" class="btn btn-primary"><i class="bi bi-wallet2 me-1"></i>Manage Fees</a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dcfce7;color:#16a34a;"><i class="bi bi-cash-stack"></i></div>
            <div>
                <div class="stat-value"><?= Helpers::money($stats['total_collected'] ?? 0) ?></div>
                <div class="stat-label">Total Collected</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef9c3;color:#ca8a04;"><i class="bi bi-hourglass-split"></i></div>
            <div>
                <div class="stat-value"><?= Helpers::money($stats['total_outstanding'] ?? 0) ?></div>
                <div class="stat-label">Outstanding</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fee2e2;color:#dc2626;"><i class="bi bi-exclamation-triangle"></i></div>
            <div>
                <div class="stat-value"><?= $overdueCount ?></div>
                <div class="stat-label">Overdue Fees</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dbeafe;color:#2563eb;"><i class="bi bi-people"></i></div>
            <div>
                <div class="stat-value"><?= $stats['total_students'] ?? 0 ?></div>
                <div class="stat-label">Students with Fees</div>
            </div>
        </div>
    </div>
</div>

<!-- Quick actions + Recent payments -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2"></i>Recent Payments</span>
                <a href="<?= Helpers::url('fees') ?>" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Student</th><th>Fee Type</th><th>Amount</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php if (empty($recentPayments)): ?>
                    <tr><td colspan="4" class="text-center py-4 text-muted">No payments recorded yet.</td></tr>
                    <?php else: foreach ($recentPayments as $p): ?>
                    <tr>
                        <td class="fw-semibold"><?= Helpers::e($p->student_name) ?></td>
                        <td><?= Helpers::e($p->fee_type) ?></td>
                        <td class="text-success fw-semibold"><?= Helpers::money($p->amount_paid) ?></td>
                        <td style="font-size:.82rem;"><?= Helpers::formatDate($p->created_at) ?></td>
                    </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-lightning-charge me-2"></i>Quick Actions</div>
            <div class="card-body d-grid gap-2">
                <a href="<?= Helpers::url('fees') ?>" class="btn btn-outline-primary text-start">
                    <i class="bi bi-wallet2 me-2"></i>View All Fees
                </a>
                <a href="<?= Helpers::url('fees/structures') ?>" class="btn btn-outline-secondary text-start">
                    <i class="bi bi-list-ul me-2"></i>Fee Structures
                </a>
                <a href="<?= Helpers::url('students') ?>" class="btn btn-outline-secondary text-start">
                    <i class="bi bi-people me-2"></i>Browse Students
                </a>
                <a href="<?= Helpers::url('notifications/send') ?>" class="btn btn-outline-warning text-start">
                    <i class="bi bi-megaphone me-2"></i>Send Fee Reminder
                </a>
            </div>
        </div>
    </div>
</div>
