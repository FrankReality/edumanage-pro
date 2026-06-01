<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 class="mb-0 fw-bold">Fee Invoice</h4></div>
    <div class="d-flex gap-2">
        <?php if($fee->status!=='paid'): ?><a href="<?=Helpers::url('fees/pay/'.$fee->id)?>" class="btn btn-success"><i class="bi bi-credit-card me-1"></i>Record Payment</a><?php endif; ?>
        <a href="<?=Helpers::url('fees')?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>
</div>
<div class="card" style="max-width:700px">
    <div class="card-body p-4">
        <div class="row mb-4">
            <div class="col-6">
                <h5 class="fw-bold text-primary">EduManage Pro</h5>
                <p class="text-muted small mb-0">School Management System</p>
            </div>
            <div class="col-6 text-end">
                <h5 class="fw-bold">INVOICE</h5>
                <span class="badge bg-<?=$fee->status==='paid'?'success':($fee->status==='overdue'?'danger':'warning text-dark')?> fs-6"><?=strtoupper($fee->status)?></span>
            </div>
        </div>
        <hr>
        <div class="row mb-4">
            <div class="col-6">
                <div class="fw-semibold mb-1">Bill To:</div>
                <div><?=Helpers::e($fee->student_name)?></div>
                <div class="text-muted small"><?=Helpers::e($fee->student_code)?></div>
                <div class="text-muted small"><?=Helpers::e($fee->class_name.' '.$fee->section)?></div>
            </div>
            <div class="col-6 text-end">
                <div class="text-muted small">Due Date:</div>
                <div class="fw-semibold"><?=Helpers::formatDate($fee->due_date)?></div>
            </div>
        </div>
        <table class="table table-bordered">
            <thead class="table-light"><tr><th>Description</th><th class="text-end">Amount</th></tr></thead>
            <tbody>
                <tr><td><?=Helpers::e($fee->fee_type)?><?php if($fee->description): ?><br><small class="text-muted"><?=Helpers::e($fee->description)?></small><?php endif; ?></td><td class="text-end"><?=Helpers::money($fee->amount_due)?></td></tr>
            </tbody>
            <tfoot class="table-light">
                <tr><td class="text-end fw-bold">Total Due:</td><td class="text-end fw-bold"><?=Helpers::money($fee->amount_due)?></td></tr>
                <tr><td class="text-end text-success">Amount Paid:</td><td class="text-end text-success"><?=Helpers::money($fee->amount_paid)?></td></tr>
                <tr><td class="text-end fw-bold text-danger">Balance:</td><td class="text-end fw-bold text-danger"><?=Helpers::money($fee->balance)?></td></tr>
            </tfoot>
        </table>
        <?php if(!empty($payments)): ?>
        <h6 class="fw-bold mt-4">Payment History</h6>
        <table class="table table-sm">
            <thead><tr><th>Date</th><th>Amount</th><th>Method</th><th>Reference</th></tr></thead>
            <tbody>
            <?php foreach($payments as $p): ?>
            <tr><td><?=Helpers::formatDate($p->payment_date)?></td><td><?=Helpers::money($p->amount)?></td><td><?=ucfirst(str_replace('_',' ',$p->payment_method))?></td><td><?=Helpers::e($p->reference_no??'—')?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
