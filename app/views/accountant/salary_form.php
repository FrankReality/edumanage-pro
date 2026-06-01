<?php
$errors = Session::get('form_errors') ?? [];
$isEdit = !empty($salary);
$months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 fw-bold"><?= $isEdit ? 'Edit Payroll Record' : 'Add Payroll Record' ?></h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="<?= Helpers::url('accountant/salary') ?>">Salary Records</a></li>
            <li class="breadcrumb-item active"><?= $isEdit ? 'Edit' : 'Add' ?></li>
        </ol></nav>
    </div>
    <a href="<?= Helpers::url('accountant/salary') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card">
    <div class="card-header fw-semibold"><i class="bi bi-cash-stack me-2"></i><?= $isEdit ? 'Edit' : 'New' ?> Salary Entry</div>
    <div class="card-body p-4">
        <form method="POST" action="<?= $isEdit ? Helpers::url('accountant/salary/update/'.$salary->id) : Helpers::url('accountant/salary/store') ?>">
            <?= Helpers::csrfField() ?>
            <div class="row g-3">

                <?php if (!$isEdit): ?>
                <div class="col-12">
                    <label class="form-label fw-semibold">Staff Member *</label>
                    <select name="user_id" class="form-select <?= isset($errors['user_id']) ? 'is-invalid' : '' ?>" required>
                        <option value="">— Select staff —</option>
                        <?php foreach ($staff as $s): ?>
                        <option value="<?= $s->id ?>"><?= Helpers::e($s->full_name) ?> (<?= ucfirst($s->role) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= $errors['user_id'] ?? '' ?></div>
                </div>
                <?php else: ?>
                <div class="col-12">
                    <label class="form-label fw-semibold">Staff Member</label>
                    <input type="text" class="form-control" value="<?= Helpers::e($salary->full_name) ?> (<?= ucfirst($salary->user_role) ?>)" disabled>
                </div>
                <?php endif; ?>

                <div class="col-sm-6">
                    <label class="form-label fw-semibold">Month *</label>
                    <select name="month" class="form-select <?= isset($errors['month']) ? 'is-invalid' : '' ?>" <?= $isEdit ? 'disabled' : 'required' ?>>
                        <?php foreach ($months as $i => $m): ?>
                        <option value="<?= $i+1 ?>" <?= ($isEdit ? $salary->month : (int)date('n')) == $i+1 ? 'selected' : '' ?>><?= $m ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-sm-6">
                    <label class="form-label fw-semibold">Year *</label>
                    <input type="number" name="year" class="form-control <?= isset($errors['year']) ? 'is-invalid' : '' ?>"
                           value="<?= $isEdit ? $salary->year : date('Y') ?>" min="2020" max="2099" <?= $isEdit ? 'readonly' : 'required' ?>>
                </div>

                <div class="col-sm-4">
                    <label class="form-label fw-semibold">Basic Salary *</label>
                    <div class="input-group">
                        <span class="input-group-text">GH₵</span>
                        <input type="number" name="basic_salary" class="form-control" step="0.01" min="0"
                               value="<?= $isEdit ? $salary->basic_salary : '' ?>" required id="basic">
                    </div>
                </div>

                <div class="col-sm-4">
                    <label class="form-label fw-semibold">Allowances</label>
                    <div class="input-group">
                        <span class="input-group-text">GH₵</span>
                        <input type="number" name="allowances" class="form-control" step="0.01" min="0"
                               value="<?= $isEdit ? $salary->allowances : '0.00' ?>" id="allow">
                    </div>
                </div>

                <div class="col-sm-4">
                    <label class="form-label fw-semibold">Deductions</label>
                    <div class="input-group">
                        <span class="input-group-text">GH₵</span>
                        <input type="number" name="deductions" class="form-control" step="0.01" min="0"
                               value="<?= $isEdit ? $salary->deductions : '0.00' ?>" id="deduct">
                    </div>
                </div>

                <!-- Live net pay display -->
                <div class="col-12">
                    <div class="rounded-3 p-3 d-flex justify-content-between align-items-center"
                         style="background:#f0fdf4;border:1.5px solid #bbf7d0;">
                        <span class="fw-semibold text-success">Net Pay</span>
                        <span class="fw-bold fs-5 text-success" id="netDisplay">GH₵ 0.00</span>
                    </div>
                </div>

                <div class="col-sm-6">
                    <label class="form-label fw-semibold">Payment Status</label>
                    <select name="status" class="form-select">
                        <option value="pending" <?= (!$isEdit || $salary->status === 'pending') ? 'selected' : '' ?>>Pending</option>
                        <option value="paid"    <?= ($isEdit && $salary->status === 'paid') ? 'selected' : '' ?>>Paid</option>
                    </select>
                </div>

                <div class="col-sm-6">
                    <label class="form-label fw-semibold">Payment Date</label>
                    <input type="date" name="payment_date" class="form-control"
                           value="<?= Helpers::e($salary->payment_date ?? '') ?>">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Payment Method</label>
                    <select name="payment_method" class="form-select">
                        <option value="">— Select —</option>
                        <option value="cash"          <?= ($isEdit && $salary->payment_method === 'cash') ? 'selected' : '' ?>>Cash</option>
                        <option value="bank_transfer" <?= ($isEdit && $salary->payment_method === 'bank_transfer') ? 'selected' : '' ?>>Bank Transfer</option>
                        <option value="mobile_money"  <?= ($isEdit && $salary->payment_method === 'mobile_money') ? 'selected' : '' ?>>Mobile Money</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Notes</label>
                    <textarea name="notes" class="form-control" rows="2"><?= Helpers::e($salary->notes ?? '') ?></textarea>
                </div>

                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-primary px-5">
                        <i class="bi bi-save me-1"></i><?= $isEdit ? 'Update Record' : 'Save Record' ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
</div>
</div>

<script>
(function(){
    const basic  = document.getElementById('basic');
    const allow  = document.getElementById('allow');
    const deduct = document.getElementById('deduct');
    const disp   = document.getElementById('netDisplay');
    function calc(){
        const n = (parseFloat(basic.value)||0) + (parseFloat(allow.value)||0) - (parseFloat(deduct.value)||0);
        disp.textContent = 'GH₵ ' + n.toFixed(2);
        disp.style.color = n >= 0 ? '#16a34a' : '#dc2626';
    }
    [basic, allow, deduct].forEach(el => el.addEventListener('input', calc));
    calc();
})();
</script>
