<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 fw-bold">Accountant Dashboard</h4>
        <p class="text-muted mb-0 small"><?= $currentMonth ?> — <?= Helpers::e(Tenant::name()) ?></p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= Helpers::url('accountant/salary/create') ?>" class="btn btn-outline-primary"><i class="bi bi-plus me-1"></i>Add Payroll</a>
        <a href="<?= Helpers::url('accountant/petty-cash') ?>" class="btn btn-primary"><i class="bi bi-journal-plus me-1"></i>Petty Cash</a>
    </div>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dcfce7;color:#16a34a;"><i class="bi bi-cash-stack"></i></div>
            <div>
                <div class="stat-value"><?= Helpers::money($salaryStats->total_payroll) ?></div>
                <div class="stat-label">Total Payroll (<?= $currentMonth ?>)</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dbeafe;color:#2563eb;"><i class="bi bi-check-circle"></i></div>
            <div>
                <div class="stat-value"><?= $salaryStats->paid_count ?></div>
                <div class="stat-label">Salaries Paid</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef9c3;color:#ca8a04;"><i class="bi bi-hourglass-split"></i></div>
            <div>
                <div class="stat-value"><?= $salaryStats->pending_count ?></div>
                <div class="stat-label">Pending Salaries</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:<?= $pcSummary->balance >= 0 ? '#dcfce7;color:#16a34a' : '#fee2e2;color:#dc2626' ?>;"><i class="bi bi-journal-bookmark"></i></div>
            <div>
                <div class="stat-value"><?= Helpers::money(abs($pcSummary->balance)) ?></div>
                <div class="stat-label">Cash Balance (<?= $pcSummary->balance >= 0 ? 'Surplus' : 'Deficit' ?>)</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent petty cash -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-journal-text me-2"></i>Recent Petty Cash Entries</span>
                <a href="<?= Helpers::url('accountant/petty-cash') ?>" class="btn btn-sm btn-outline-primary">Full Book</a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Date</th><th>Description</th><th>Type</th><th>Amount</th></tr></thead>
                    <tbody>
                    <?php if (empty($recentPc)): ?>
                    <tr><td colspan="4" class="text-center py-4 text-muted">No entries yet.</td></tr>
                    <?php else: foreach ($recentPc as $e): ?>
                    <tr>
                        <td style="font-size:.82rem;"><?= Helpers::formatDate($e->date) ?></td>
                        <td><?= Helpers::e($e->description) ?></td>
                        <td><span class="badge bg-<?= $e->type === 'income' ? 'success' : 'danger' ?>"><?= ucfirst($e->type) ?></span></td>
                        <td class="fw-semibold text-<?= $e->type === 'income' ? 'success' : 'danger' ?>"><?= Helpers::money($e->amount) ?></td>
                    </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Petty cash this month summary + quick actions -->
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-pie-chart me-2"></i>This Month</div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-muted">Income</span>
                    <span class="fw-semibold text-success"><?= Helpers::money($pcSummary->total_income) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-muted">Expenses</span>
                    <span class="fw-semibold text-danger"><?= Helpers::money($pcSummary->total_expense) ?></span>
                </div>
                <hr class="my-2">
                <div class="d-flex justify-content-between small fw-bold">
                    <span>Net Balance</span>
                    <span class="text-<?= $pcSummary->balance >= 0 ? 'success' : 'danger' ?>"><?= Helpers::money($pcSummary->balance) ?></span>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><i class="bi bi-lightning-charge me-2"></i>Quick Actions</div>
            <div class="card-body d-grid gap-2">
                <a href="<?= Helpers::url('accountant/salary') ?>" class="btn btn-outline-primary text-start">
                    <i class="bi bi-cash-stack me-2"></i>View Salary Records
                </a>
                <a href="<?= Helpers::url('accountant/salary/create') ?>" class="btn btn-outline-secondary text-start">
                    <i class="bi bi-plus-circle me-2"></i>Add Payroll Entry
                </a>
                <a href="<?= Helpers::url('accountant/petty-cash') ?>" class="btn btn-outline-secondary text-start">
                    <i class="bi bi-journal-plus me-2"></i>Record Transaction
                </a>
            </div>
        </div>
    </div>
</div>
