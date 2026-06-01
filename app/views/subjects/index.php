<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 class="mb-0 fw-bold">Subjects</h4></div>
    <a href="<?=Helpers::url('subjects/create')?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Subject</a>
</div>
<div class="card"><div class="table-responsive"><table class="table mb-0">
    <thead><tr><th>#</th><th>Subject Name</th><th>Code</th><th>Credit Hours</th><th>Classes</th><th>Teachers</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if(empty($subjects)): ?>
    <tr><td colspan="7" class="text-center py-4 text-muted">No subjects found.</td></tr>
    <?php else: $i=1; foreach($subjects as $s): ?>
    <tr>
        <td><?=$i++?></td>
        <td><strong><?=Helpers::e($s->subject_name)?></strong><br><small class="text-muted"><?=Helpers::e($s->description??'')?></small></td>
        <td><span class="badge bg-primary bg-opacity-10 text-primary"><?=Helpers::e($s->subject_code)?></span></td>
        <td><?=$s->credit_hours??'—'?></td>
        <td><?=$s->class_count?></td>
        <td><?=$s->teacher_count?></td>
        <td>
            <a href="<?=Helpers::url('subjects/edit/'.$s->id)?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
            <form method="POST" action="<?=Helpers::url('subjects/delete/'.$s->id)?>" class="d-inline" onsubmit="return confirm('Delete this subject?')">
                <?=Helpers::csrfField()?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
            </form>
        </td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
</table></div></div>
