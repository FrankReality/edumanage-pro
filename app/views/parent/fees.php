<?php
$statusBadge = [
    'paid'    => ['bg'=>'success', 'icon'=>'check-circle-fill'],
    'partial' => ['bg'=>'warning',  'icon'=>'slash-circle'],
    'pending' => ['bg'=>'secondary','icon'=>'clock'],
    'overdue' => ['bg'=>'danger',   'icon'=>'exclamation-triangle-fill'],
];
?>
<div class="mb-4">
    <h5 class="fw-bold mb-1">Fees &amp; Payments</h5>
    <p class="text-muted small mb-0">View outstanding fees and pay online via card or mobile money.</p>
</div>

<?php if (empty($feesByChild)): ?>
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-credit-card fs-1 d-block mb-3 opacity-25"></i>
        No fee records found. Contact the school admin if you believe this is an error.
    </div>
</div>
<?php else: ?>
<?php foreach ($feesByChild as $studentName => $fees): ?>
<div class="card mb-4">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="bi bi-person-circle text-primary"></i>
        <span><?= Helpers::e($studentName) ?></span>
        <?php
        $childFee = $fees[0];
        echo '<span class="badge bg-light text-dark border ms-1">' . Helpers::e($childFee->class_name . ($childFee->section ? ' ' . $childFee->section : '')) . '</span>';
        $totalBalance = array_sum(array_map(fn($f) => max(0, (float)$f->balance), $fees));
        if ($totalBalance > 0):
        ?>
        <span class="ms-auto badge bg-danger"><?= Helpers::money($totalBalance) ?> outstanding</span>
        <?php else: ?>
        <span class="ms-auto badge bg-success">All paid</span>
        <?php endif; ?>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Fee Type</th>
                    <th>Due Date</th>
                    <th>Amount Due</th>
                    <th>Paid</th>
                    <th>Balance</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($fees as $fee):
                $badge   = $statusBadge[$fee->status] ?? ['bg'=>'secondary','icon'=>'dash'];
                $balance = max(0, (float)$fee->balance);
            ?>
            <tr>
                <td class="fw-semibold"><?= Helpers::e($fee->fee_type) ?></td>
                <td><?= $fee->fee_due_date ? Helpers::formatDate($fee->fee_due_date) : '—' ?></td>
                <td><?= Helpers::money((float)$fee->amount_due) ?></td>
                <td><?= Helpers::money((float)$fee->amount_paid) ?></td>
                <td class="<?= $balance > 0 ? 'text-danger fw-semibold' : 'text-success' ?>">
                    <?= Helpers::money($balance) ?>
                </td>
                <td>
                    <span class="badge bg-<?= $badge['bg'] ?>">
                        <i class="bi bi-<?= $badge['icon'] ?> me-1"></i><?= ucfirst($fee->status) ?>
                    </span>
                </td>
                <td>
                    <?php if ($balance > 0): ?>
                    <a href="<?= Helpers::url('parent/fees/pay/' . $fee->id) ?>"
                       class="btn btn-sm btn-primary"
                       onclick="return confirm('Pay <?= Helpers::e(Helpers::money($balance)) ?> for <?= Helpers::e($fee->fee_type) ?>?')">
                        <i class="bi bi-phone me-1"></i>Pay Now
                    </a>
                    <?php else: ?>
                    <span class="text-success small"><i class="bi bi-check-circle-fill me-1"></i>Paid</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<div class="card bg-light border-0 mt-2">
    <div class="card-body py-3 px-4 d-flex align-items-center gap-2 small text-muted">
        <i class="bi bi-shield-lock-fill text-success fs-5"></i>
        Payments are processed securely by <strong>Paystack</strong>.
        Supports <strong>MTN MoMo</strong>, <strong>Vodafone Cash</strong>, <strong>AirtelTigo Money</strong> and debit/credit cards.
    </div>
</div>
