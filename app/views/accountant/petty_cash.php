<?php $errors = Session::get('form_errors') ?? []; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 fw-bold">Petty Cash Book</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="<?= Helpers::url('accountant/dashboard') ?>">Dashboard</a></li>
            <li class="breadcrumb-item active">Petty Cash</li>
        </ol></nav>
    </div>
</div>

<!-- Summary cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dcfce7;color:#16a34a;"><i class="bi bi-arrow-down-circle"></i></div>
            <div>
                <div class="stat-value"><?= Helpers::money($summary->total_income) ?></div>
                <div class="stat-label">Total Income</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fee2e2;color:#dc2626;"><i class="bi bi-arrow-up-circle"></i></div>
            <div>
                <div class="stat-value"><?= Helpers::money($summary->total_expense) ?></div>
                <div class="stat-label">Total Expenses</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:<?= $summary->balance >= 0 ? '#dbeafe;color:#2563eb' : '#fef9c3;color:#ca8a04' ?>;"><i class="bi bi-journal-bookmark"></i></div>
            <div>
                <div class="stat-value"><?= Helpers::money(abs($summary->balance)) ?></div>
                <div class="stat-label">Balance (<?= $summary->balance >= 0 ? 'Surplus' : 'Deficit' ?>)</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Transaction log -->
    <div class="col-lg-8">
        <!-- Filters -->
        <div class="card mb-3">
            <div class="card-body py-2">
                <form method="GET" class="d-flex flex-wrap gap-2 align-items-center">
                    <input type="month" name="month" value="<?= Helpers::e($month) ?>" class="form-control" style="width:160px;">
                    <select name="type" class="form-select" style="width:140px;">
                        <option value="">All Types</option>
                        <option value="income"  <?= $type === 'income'  ? 'selected' : '' ?>>Income</option>
                        <option value="expense" <?= $type === 'expense' ? 'selected' : '' ?>>Expense</option>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Date</th><th>Description</th><th>Category</th><th>Type</th><th>Amount</th><th></th></tr></thead>
                    <tbody>
                    <?php if (empty($entries)): ?>
                    <tr><td colspan="6" class="text-center py-4 text-muted">No entries for this period.</td></tr>
                    <?php else: foreach ($entries as $e): ?>
                    <tr>
                        <td style="font-size:.82rem;white-space:nowrap;"><?= Helpers::formatDate($e->date) ?></td>
                        <td>
                            <?= Helpers::e($e->description) ?>
                            <?php if (!empty($e->reference)): ?>
                            <div style="font-size:.73rem;color:#94a3b8;">Ref: <?= Helpers::e($e->reference) ?></div>
                            <?php endif; ?>
                        </td>
                        <td style="font-size:.82rem;"><?= Helpers::e($e->category ?? '—') ?></td>
                        <td><span class="badge bg-<?= $e->type === 'income' ? 'success' : 'danger' ?>"><?= ucfirst($e->type) ?></span></td>
                        <td class="fw-semibold text-<?= $e->type === 'income' ? 'success' : 'danger' ?>">
                            <?= $e->type === 'income' ? '+' : '−' ?><?= Helpers::money($e->amount) ?>
                        </td>
                        <td>
                            <form method="POST" action="<?= Helpers::url('accountant/petty-cash/delete/'.$e->id) ?>" onsubmit="return confirm('Delete this entry?')">
                                <?= Helpers::csrfField() ?>
                                <button class="btn btn-outline-danger btn-sm" style="padding:2px 8px;font-size:.73rem;">Del</button>
                            </form>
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
                        <a class="page-link" href="?page=<?= $i ?>&month=<?= urlencode($month) ?>&type=<?= urlencode($type) ?>"><?= $i ?></a>
                    </li>
                    <?php endfor; ?>
                </ul></nav>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Add transaction form -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header fw-semibold"><i class="bi bi-plus-circle me-2"></i>Record Transaction</div>
            <div class="card-body p-4">
                <form method="POST" action="<?= Helpers::url('accountant/petty-cash/store') ?>">
                    <?= Helpers::csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.83rem;">Type *</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="type" value="income" id="ti" required>
                                <label class="form-check-label text-success fw-semibold" for="ti">Income</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="type" value="expense" id="te">
                                <label class="form-check-label text-danger fw-semibold" for="te">Expense</label>
                            </div>
                        </div>
                        <?php if (!empty($errors['type'])): ?>
                        <div class="text-danger small"><?= $errors['type'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.83rem;">Date *</label>
                        <input type="date" name="date" class="form-control <?= isset($errors['date']) ? 'is-invalid' : '' ?>"
                               value="<?= date('Y-m-d') ?>" required>
                        <div class="invalid-feedback"><?= $errors['date'] ?? '' ?></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.83rem;">Description *</label>
                        <input type="text" name="description" class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"
                               placeholder="What was this for?" required>
                        <div class="invalid-feedback"><?= $errors['description'] ?? '' ?></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.83rem;">Amount (GH₵) *</label>
                        <input type="number" name="amount" class="form-control <?= isset($errors['amount']) ? 'is-invalid' : '' ?>"
                               step="0.01" min="0.01" placeholder="0.00" required>
                        <div class="invalid-feedback"><?= $errors['amount'] ?? '' ?></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.83rem;">Category</label>
                        <input type="text" name="category" class="form-control"
                               placeholder="e.g. Stationery, Utilities" list="categories">
                        <datalist id="categories">
                            <option value="Stationery">
                            <option value="Utilities">
                            <option value="Cleaning">
                            <option value="Transport">
                            <option value="Repairs">
                            <option value="Food & Catering">
                            <option value="Security">
                            <option value="Miscellaneous">
                        </datalist>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.83rem;">Reference / Receipt No.</label>
                        <input type="text" name="reference" class="form-control" placeholder="Optional">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-save me-1"></i>Save Transaction
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
