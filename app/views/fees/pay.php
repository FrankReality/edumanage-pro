<?php
$title = 'Record Payment';
require VIEW_PATH . '/layouts/header.php';
?>
<div class="container-fluid py-4">
  <div class="row justify-content-center">
    <div class="col-lg-7">

      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?= Helpers::url('fees') ?>">Fees</a></li>
          <li class="breadcrumb-item"><a href="<?= Helpers::url('fees/invoice/' . $fee->id) ?>">Invoice</a></li>
          <li class="breadcrumb-item active">Record Payment</li>
        </ol>
      </nav>

      <?= Helpers::flashAlert() ?>

      <!-- Fee Summary Card -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <h6 class="text-muted mb-1">Student</h6>
              <h5 class="mb-0"><?= Helpers::e($fee->first_name . ' ' . $fee->last_name) ?></h5>
              <small class="text-muted"><?= Helpers::e($fee->student_id_no) ?></small>
            </div>
            <div class="text-end">
              <h6 class="text-muted mb-1">Balance Due</h6>
              <h4 class="text-danger mb-0"><?= Helpers::money($fee->amount - $fee->paid_amount) ?></h4>
              <small class="text-muted">of <?= Helpers::money($fee->amount) ?> total</small>
            </div>
          </div>
          <hr>
          <div class="row g-2 text-center">
            <div class="col-4">
              <div class="fw-semibold"><?= Helpers::e($fee->fee_name) ?></div>
              <small class="text-muted">Fee Type</small>
            </div>
            <div class="col-4">
              <div class="fw-semibold"><?= Helpers::money($fee->paid_amount) ?></div>
              <small class="text-muted">Already Paid</small>
            </div>
            <div class="col-4">
              <?php
                $due = $fee->due_date ? date('d M Y', strtotime($fee->due_date)) : 'N/A';
                $overdue = $fee->due_date && strtotime($fee->due_date) < time() && $fee->status !== 'paid';
              ?>
              <div class="fw-semibold <?= $overdue ? 'text-danger' : '' ?>"><?= $due ?></div>
              <small class="text-muted">Due Date</small>
            </div>
          </div>
        </div>
      </div>

      <!-- Payment Form -->
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
          <h5 class="mb-0"><i class="bi bi-cash-coin me-2 text-success"></i>Record Payment</h5>
        </div>
        <div class="card-body p-4">
          <form method="POST" action="<?= Helpers::url('fees/pay/' . $fee->id) ?>">
            <?= Helpers::csrfField() ?>

            <div class="mb-3">
              <label class="form-label fw-semibold">Amount Paid <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text">GH₵</span>
                <input type="number" name="amount_paid" class="form-control form-control-lg <?= isset($errors['amount_paid']) ? 'is-invalid' : '' ?>"
                       step="0.01" min="0.01" max="<?= $fee->amount - $fee->paid_amount ?>"
                       value="<?= Helpers::e($old['amount_paid'] ?? number_format($fee->amount - $fee->paid_amount, 2)) ?>"
                       placeholder="0.00" required>
                <?php if (isset($errors['amount_paid'])): ?>
                  <div class="invalid-feedback"><?= Helpers::e($errors['amount_paid']) ?></div>
                <?php endif; ?>
              </div>
              <div class="form-text">Maximum: <?= Helpers::money($fee->amount - $fee->paid_amount) ?></div>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Payment Method <span class="text-danger">*</span></label>
              <select name="payment_method" class="form-select <?= isset($errors['payment_method']) ? 'is-invalid' : '' ?>" required>
                <option value="">Select method...</option>
                <?php foreach (['cash' => 'Cash', 'bank_transfer' => 'Bank Transfer', 'mobile_money' => 'Mobile Money', 'cheque' => 'Cheque', 'online' => 'Online'] as $val => $label): ?>
                  <option value="<?= $val ?>" <?= ($old['payment_method'] ?? '') === $val ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
              </select>
              <?php if (isset($errors['payment_method'])): ?>
                <div class="invalid-feedback"><?= Helpers::e($errors['payment_method']) ?></div>
              <?php endif; ?>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Reference / Receipt No.</label>
              <input type="text" name="reference" class="form-control"
                     value="<?= Helpers::e($old['reference'] ?? '') ?>"
                     placeholder="Bank reference, transaction ID, etc.">
            </div>

            <div class="mb-4">
              <label class="form-label fw-semibold">Payment Date <span class="text-danger">*</span></label>
              <input type="date" name="payment_date" class="form-control <?= isset($errors['payment_date']) ? 'is-invalid' : '' ?>"
                     value="<?= Helpers::e($old['payment_date'] ?? date('Y-m-d')) ?>" required>
              <?php if (isset($errors['payment_date'])): ?>
                <div class="invalid-feedback"><?= Helpers::e($errors['payment_date']) ?></div>
              <?php endif; ?>
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-success btn-lg px-4">
                <i class="bi bi-check-circle me-1"></i>Record Payment
              </button>
              <a href="<?= Helpers::url('fees/invoice/' . $fee->id) ?>" class="btn btn-outline-secondary btn-lg">Cancel</a>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>
