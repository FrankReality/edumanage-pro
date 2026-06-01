<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 class="mb-0 fw-bold">Fees & Payments</h4></div>
    <a href="<?=Helpers::url('fees/structures')?>" class="btn btn-primary"><i class="bi bi-gear me-1"></i>Fee Structures</a>
</div>

<?php if($stats): ?>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="stat-card"><div class="stat-icon bg-primary bg-opacity-10"><i class="bi bi-cash-stack text-primary fs-3"></i></div><div><div class="stat-value"><?=Helpers::money($stats->total_due??0)?></div><div class="stat-label">Total Billed</div></div></div></div>
    <div class="col-md-4"><div class="stat-card"><div class="stat-icon bg-success bg-opacity-10"><i class="bi bi-check-circle text-success fs-3"></i></div><div><div class="stat-value text-success"><?=Helpers::money($stats->total_paid??0)?></div><div class="stat-label">Total Collected</div></div></div></div>
    <div class="col-md-4"><div class="stat-card"><div class="stat-icon bg-danger bg-opacity-10"><i class="bi bi-exclamation-circle text-danger fs-3"></i></div><div><div class="stat-value text-danger"><?=Helpers::money($stats->total_balance??0)?></div><div class="stat-label">Outstanding Balance</div></div></div></div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex gap-2">
        <form class="d-flex gap-2 flex-grow-1" method="GET" action="<?=Helpers::url('fees')?>">
            <input type="text" name="search" value="<?=Helpers::e($search)?>" class="form-control" style="max-width:260px" placeholder="Search student/fee type...">
            <button class="btn btn-outline-secondary btn-sm px-3">Search</button>
            <?php if($search): ?><a href="<?=Helpers::url('fees')?>" class="btn btn-outline-danger btn-sm">Clear</a><?php endif; ?>
        </form>
        <span class="ms-auto text-muted small align-self-center"><?=$pagination['total']?> record(s)</span>
    </div>
    <div class="table-responsive"><table class="table mb-0">
        <thead><tr><th>Student</th><th>Class</th><th>Fee Type</th><th>Due</th><th>Paid</th><th>Balance</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if(empty($fees)): ?><tr><td colspan="8" class="text-center py-4 text-muted">No fee records.</td></tr>
        <?php else: foreach($fees as $f): ?>
        <tr>
            <td><strong><?=Helpers::e($f->student_name)?></strong><br><small class="text-muted"><?=Helpers::e($f->student_code)?></small></td>
            <td><?=Helpers::e($f->class_name.' '.$f->section)?></td>
            <td><?=Helpers::e($f->fee_type)?></td>
            <td><?=Helpers::money($f->amount_due)?></td>
            <td><?=Helpers::money($f->amount_paid)?></td>
            <td><?=Helpers::money($f->balance)?></td>
            <td><span class="badge bg-<?=$f->status==='paid'?'success':($f->status==='overdue'?'danger':'warning text-dark')?>"><?=ucfirst($f->status)?></span></td>
            <td>
                <a href="<?=Helpers::url('fees/invoice/'.$f->id)?>" class="btn btn-sm btn-outline-primary" title="Invoice"><i class="bi bi-receipt"></i></a>
                <?php if($f->status!=='paid'): ?><a href="<?=Helpers::url('fees/pay/'.$f->id)?>" class="btn btn-sm btn-outline-success" title="Pay"><i class="bi bi-credit-card"></i></a><?php endif; ?>
            </td>
        </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table></div>
    <?php if($pagination['total_pages']>1): ?>
    <div class="card-footer d-flex justify-content-between align-items-center">
        <small class="text-muted">Page <?=$pagination['current_page']?> of <?=$pagination['total_pages']?></small>
        <nav><ul class="pagination mb-0">
            <?php for($p=1;$p<=$pagination['total_pages'];$p++): ?>
            <li class="page-item <?=$p==$pagination['current_page']?'active':''?>"><a class="page-link" href="?page=<?=$p?>&search=<?=urlencode($search)?>"><?=$p?></a></li>
            <?php endfor; ?>
        </ul></nav>
    </div>
    <?php endif; ?>
</div>
