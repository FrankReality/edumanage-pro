<?php
$title = 'Student Fees — ' . Helpers::e($student->first_name . ' ' . $student->last_name);
require VIEW_PATH . '/layouts/header.php';
?>
<div class="container-fluid py-4">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
          <li class="breadcrumb-item"><a href="<?= Helpers::url('fees') ?>">Fees</a></li>
          <li class="breadcrumb-item active">Student Fees</li>
        </ol>
      </nav>
      <h4 class="mb-0 fw-bold">
        <i class="bi bi-person-badge me-2 text-primary"></i>
        <?= Helpers::e($student->first_name . ' ' . $student->last_name) ?>
      </h4>
      <small class="text-muted"><?= Helpers::e($student->student_id_no) ?> &bull; <?= Helpers::e($student->class_name ?? 'No Class') ?></small>
    </div>
    <a href="<?= Helpers::url('students/show/' . $student->id) ?>" class="btn btn-outline-secondary">
      <i class="bi bi-arrow-left me-1"></i>Back to Profile
    </a>
  </div>

  <?= Helpers::flashAlert() ?>

  <!-- Summary Cards -->
  <div class="row g-3 mb-4">
    <div class="col-sm-3">
      <div class="card border-0 shadow-sm text-center">
        <div class="card-body py-3">
          <div class="fs-4 fw-bold text-primary"><?= Helpers::money($summary['total_billed'] ?? 0) ?></div>
          <small class="text-muted">Total Billed</small>
        </div>
      </div>
    </div>
    <div class="col-sm-3">
      <div class="card border-0 shadow-sm text-center">
        <div class="card-body py-3">
          <div class="fs-4 fw-bold text-success"><?= Helpers::money($summary['total_paid'] ?? 0) ?></div>
          <small class="text-muted">Total Paid</small>
        </div>
      </div>
    </div>
    <div class="col-sm-3">
      <div class="card border-0 shadow-sm text-center">
        <div class="card-body py-3">
          <div class="fs-4 fw-bold text-danger"><?= Helpers::money(($summary['total_billed'] ?? 0) - ($summary['total_paid'] ?? 0)) ?></div>
          <small class="text-muted">Outstanding</small>
        </div>
      </div>
    </div>
    <div class="col-sm-3">
      <div class="card border-0 shadow-sm text-center">
        <div class="card-body py-3">
          <div class="fs-4 fw-bold text-warning"><?= $summary['overdue_count'] ?? 0 ?></div>
          <small class="text-muted">Overdue</small>
        </div>
      </div>
    </div>
  </div>

  <!-- Fees Table -->
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
      <h6 class="mb-0 fw-semibold">Fee Records</h6>
    </div>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Fee</th>
            <th>Academic Year</th>
            <th>Term</th>
            <th class="text-end">Amount</th>
            <th class="text-end">Paid</th>
            <th class="text-end">Balance</th>
            <th>Due Date</th>
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($fees)): ?>
            <tr><td colspan="9" class="text-center py-4 text-muted">No fee records found.</td></tr>
          <?php else: ?>
            <?php foreach ($fees as $f): ?>
              <?php
                $balance = $f->amount - $f->paid_amount;
                $overdue = $f->due_date && strtotime($f->due_date) < time() && $f->status !== 'paid';
              ?>
              <tr>
                <td class="fw-semibold"><?= Helpers::e($f->fee_name) ?></td>
                <td><?= Helpers::e($f->academic_year ?? '—') ?></td>
                <td><?= Helpers::e($f->term ?? '—') ?></td>
                <td class="text-end"><?= Helpers::money($f->amount) ?></td>
                <td class="text-end text-success"><?= Helpers::money($f->paid_amount) ?></td>
                <td class="text-end <?= $balance > 0 ? 'text-danger fw-semibold' : '' ?>"><?= Helpers::money($balance) ?></td>
                <td class="<?= $overdue ? 'text-danger fw-semibold' : '' ?>">
                  <?= $f->due_date ? date('d M Y', strtotime($f->due_date)) : '—' ?>
                  <?php if ($overdue): ?><i class="bi bi-exclamation-circle ms-1"></i><?php endif; ?>
                </td>
                <td>
                  <?php $badge = ['paid' => 'success', 'partial' => 'warning', 'unpaid' => 'danger', 'waived' => 'secondary']; ?>
                  <span class="badge bg-<?= $badge[$f->status] ?? 'secondary' ?>"><?= ucfirst($f->status) ?></span>
                </td>
                <td>
                  <a href="<?= Helpers::url('fees/invoice/' . $f->id) ?>" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-file-earmark-text"></i>
                  </a>
                  <?php if ($f->status !== 'paid' && $f->status !== 'waived'): ?>
                    <a href="<?= Helpers::url('fees/pay/' . $f->id) ?>" class="btn btn-sm btn-outline-success">
                      <i class="bi bi-cash-coin"></i>
                    </a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>
