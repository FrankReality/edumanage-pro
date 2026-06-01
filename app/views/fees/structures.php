<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 class="mb-0 fw-bold">Fee Structures</h4></div>
    <div class="d-flex gap-2">
        <a href="<?=Helpers::url('fees/structures/create')?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Create Structure</a>
        <a href="<?=Helpers::url('fees')?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>
</div>
<div class="card"><div class="table-responsive"><table class="table mb-0">
    <thead><tr><th>#</th><th>Fee Type</th><th>Amount</th><th>Academic Year</th><th>Class</th><th>Due Date</th><th>Description</th></tr></thead>
    <tbody>
    <?php if(empty($structures)): ?><tr><td colspan="7" class="text-center py-4 text-muted">No fee structures yet.</td></tr>
    <?php else: $i=1; foreach($structures as $s): ?>
    <tr>
        <td><?=$i++?></td>
        <td><strong><?=Helpers::e($s->fee_type)?></strong></td>
        <td><?=Helpers::money($s->amount)?></td>
        <td><span class="badge bg-light text-dark border"><?=Helpers::e($s->year_label)?></span></td>
        <td><?=Helpers::e($s->class_name??'All Classes')?></td>
        <td><?=Helpers::formatDate($s->due_date)?></td>
        <td><?=Helpers::e(Helpers::truncate($s->description??'',50))?></td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
</table></div></div>
