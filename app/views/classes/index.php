<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 class="mb-0 fw-bold">Classes</h4></div>
    <a href="<?=Helpers::url('classes/create')?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Class</a>
</div>
<div class="card"><div class="table-responsive"><table class="table mb-0">
    <thead><tr><th>#</th><th>Class</th><th>Section</th><th>Academic Year</th><th>Students</th><th>Capacity</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if(empty($classes)): ?>
    <tr><td colspan="7" class="text-center py-4 text-muted">No classes found.</td></tr>
    <?php else: $i=1; foreach($classes as $c): ?>
    <tr>
        <td><?=$i++?></td>
        <td><strong><?=Helpers::e($c->class_name)?></strong></td>
        <td><?=Helpers::e($c->section??'—')?></td>
        <td><span class="badge bg-light text-dark border"><?=Helpers::e($c->year_label)?></span></td>
        <td><?=$c->student_count?></td>
        <td><?=$c->capacity??'—'?></td>
        <td>
            <a href="<?=Helpers::url('classes/edit/'.$c->id)?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
            <form method="POST" action="<?=Helpers::url('classes/delete/'.$c->id)?>" class="d-inline" onsubmit="return confirm('Delete this class?')">
                <?=Helpers::csrfField()?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
            </form>
        </td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
</table></div></div>
