<?php
$title = 'Payment Receipt #' . $payment->id;
require VIEW_PATH . '/layouts/header.php';
?>
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-7">

      <!-- Print/Back buttons -->
      <div class="d-flex gap-2 mb-4 d-print-none">
        <button onclick="window.print()" class="btn btn-primary">
          <i class="bi bi-printer me-1"></i>Print Receipt
        </button>
        <a href="<?= Helpers::url('fees/invoice/' . $payment->student_fee_id) ?>" class="btn btn-outline-secondary">
          <i class="bi bi-arrow-left me-1"></i>Back to Invoice
        </a>
      </div>

      <!-- Receipt -->
      <div class="card border-0 shadow-sm" id="receipt">
        <div class="card-body p-5">

          <!-- School Header -->
          <div class="text-center mb-4">
            <h3 class="fw-bold mb-0"><?= APP_NAME ?></h3>
            <p class="text-muted mb-0">Official Payment Receipt</p>
            <hr class="my-3">
          </div>

          <!-- Receipt Meta -->
          <div class="row mb-4">
            <div class="col-6">
              <small class="text-muted d-block">Receipt No.</small>
              <strong>#<?= str_pad($payment->id, 6, '0', STR_PAD_LEFT) ?></strong>
            </div>
            <div class="col-6 text-end">
              <small class="text-muted d-block">Date</small>
              <strong><?= date('d F Y', strtotime($payment->payment_date)) ?></strong>
            </div>
          </div>

          <!-- Student Info -->
          <div class="bg-light rounded p-3 mb-4">
            <div class="row">
              <div class="col-6">
                <small class="text-muted d-block">Student Name</small>
                <strong><?= Helpers::e($payment->first_name . ' ' . $payment->last_name) ?></strong>
              </div>
              <div class="col-6">
                <small class="text-muted d-block">Student ID</small>
                <strong><?= Helpers::e($payment->student_id_no) ?></strong>
              </div>
              <div class="col-6 mt-2">
                <small class="text-muted d-block">Class</small>
                <strong><?= Helpers::e($payment->class_name ?? 'N/A') ?></strong>
              </div>
              <div class="col-6 mt-2">
                <small class="text-muted d-block">Academic Year</small>
                <strong><?= Helpers::e($payment->academic_year ?? 'N/A') ?></strong>
              </div>
            </div>
          </div>

          <!-- Payment Details -->
          <table class="table table-bordered mb-4">
            <thead class="table-dark">
              <tr>
                <th>Description</th>
                <th class="text-end">Amount</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>
                  <?= Helpers::e($payment->fee_name) ?>
                  <?php if ($payment->term): ?>
                    <small class="text-muted d-block"><?= Helpers::e($payment->term) ?></small>
                  <?php endif; ?>
                </td>
                <td class="text-end"><?= Helpers::money($payment->amount_paid) ?></td>
              </tr>
            </tbody>
            <tfoot>
              <tr class="table-success">
                <th>Amount Received</th>
                <th class="text-end fs-5"><?= Helpers::money($payment->amount_paid) ?></th>
              </tr>
            </tfoot>
          </table>

          <!-- Payment Method -->
          <div class="row mb-4">
            <div class="col-6">
              <small class="text-muted d-block">Payment Method</small>
              <strong><?= ucwords(str_replace('_', ' ', $payment->payment_method)) ?></strong>
            </div>
            <?php if ($payment->reference): ?>
            <div class="col-6">
              <small class="text-muted d-block">Reference</small>
              <strong><?= Helpers::e($payment->reference) ?></strong>
            </div>
            <?php endif; ?>
          </div>

          <!-- Balance Info -->
          <div class="alert alert-<?= $payment->remaining_balance <= 0 ? 'success' : 'warning' ?> mb-4">
            <?php if ($payment->remaining_balance <= 0): ?>
              <i class="bi bi-check-circle-fill me-2"></i>
              <strong>Fully Paid</strong> — No outstanding balance.
            <?php else: ?>
              <i class="bi bi-info-circle-fill me-2"></i>
              Remaining Balance: <strong><?= Helpers::money($payment->remaining_balance) ?></strong>
            <?php endif; ?>
          </div>

          <!-- Footer -->
          <hr>
          <div class="row text-center">
            <div class="col-6">
              <div class="border-top pt-2 mt-5 mx-4">
                <small class="text-muted">Received By</small>
              </div>
            </div>
            <div class="col-6">
              <div class="border-top pt-2 mt-5 mx-4">
                <small class="text-muted">Authorized Signature</small>
              </div>
            </div>
          </div>
          <p class="text-center text-muted small mt-4 mb-0">
            This is a computer-generated receipt. Thank you for your payment.
          </p>

        </div>
      </div>

    </div>
  </div>
</div>

<style>
@media print {
  .d-print-none { display: none !important; }
  .card { box-shadow: none !important; border: 1px solid #dee2e6 !important; }
  body { background: white !important; }
}
</style>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
