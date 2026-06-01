<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 fw-bold">Salary Records</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="<?= Helpers::url('accountant/dashboard') ?>">Dashboard</a></li>
            <li class="breadcrumb-item active">Payroll</li>
        </ol></nav>
    </div>
    <a href="<?= Helpers::url('accountant/salary/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Record</a>
</div>

<!-- Month stats -->
<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dcfce7;color:#16a34a;"><i class="bi bi-cash"></i></div>
            <div><div class="stat-value"><?= Helpers::money($stats->total_payroll) ?></div><div class="stat-label">Total Payroll</div></div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dbeafe;color:#2563eb;"><i class="bi bi-check-circle"></i></div>
            <div><div class="stat-value"><?= $stats->paid_count ?> paid</div><div class="stat-label"><?= Helpers::money($stats->paid_amount) ?> disbursed</div></div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef9c3;color:#ca8a04;"><i class="bi bi-hourglass-split"></i></div>
            <div><div class="stat-value"><?= $stats->pending_count ?> pending</div><div class="stat-label">Awaiting payment</div></div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <select name="month" class="form-select" style="width:auto;">
                <?php foreach (range(1,12) as $m): ?>
                <option value="<?= $m ?>" <?= $m == $month ? 'selected' : '' ?>><?= date('F', mktime(0,0,0,$m,1)) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="number" name="year" value="<?= $year ?>" min="2020" max="2099" class="form-control" style="width:100px;">
            <input type="text" name="search" value="<?= Helpers::e($search) ?>" placeholder="Search staff name..." class="form-control" style="max-width:220px;">
            <button type="submit" class="btn btn-primary">Filter</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Staff Member</th><th>Role</th><th>Month/Year</th><th>Basic</th><th>Allowances</th><th>Deductions</th><th>Net Pay</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php if (empty($salaries)): ?>
            <tr><td colspan="9" class="text-center py-4 text-muted">No records for this period.</td></tr>
            <?php else: foreach ($salaries as $s): ?>
            <tr>
                <td class="fw-semibold"><?= Helpers::e($s->full_name) ?></td>
                <td><span class="badge bg-light text-dark border" style="font-size:.72rem;"><?= ucfirst($s->user_role) ?></span></td>
                <td><?= date('F', mktime(0,0,0,$s->month,1)) ?> <?= $s->year ?></td>
                <td><?= Helpers::money($s->basic_salary) ?></td>
                <td class="text-success"><?= Helpers::money($s->allowances) ?></td>
                <td class="text-danger"><?= Helpers::money($s->deductions) ?></td>
                <td class="fw-bold"><?= Helpers::money($s->net_salary) ?></td>
                <td><span class="badge bg-<?= $s->status === 'paid' ? 'success' : 'warning text-dark' ?>"><?= ucfirst($s->status) ?></span></td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="<?= Helpers::url('accountant/salary/edit/'.$s->id) ?>" class="btn btn-xs btn-outline-secondary" style="padding:2px 8px;font-size:.75rem;">Edit</a>
                        <a href="<?= Helpers::url('accountant/salary/payslip/'.$s->id) ?>" target="_blank" class="btn btn-xs btn-outline-primary" style="padding:2px 8px;font-size:.75rem;">Payslip</a>
                        <form method="POST" action="<?= Helpers::url('accountant/salary/delete/'.$s->id) ?>" onsubmit="return confirm('Delete this record?')">
                            <?= Helpers::csrfField() ?>
                            <button class="btn btn-xs btn-outline-danger" style="padding:2px 8px;font-size:.75rem;">Del</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
    <?php if (($pagination['total_pages'] ?? 1) > 1): ?>
    <div class="card-footer d-flex justify-content-center">
        <nav><ul class="pagination mb-0">
            <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
            <li class="page-item <?= $i == $pagination['current_page'] ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>&month=<?= $month ?>&year=<?= $year ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
            </li>
            <?php endfor; ?>
        </ul></nav>
    </div>
    <?php endif; ?>
</div>
