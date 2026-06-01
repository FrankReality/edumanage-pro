<?php $errors=Session::get("form_errors")??[]; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 class="mb-0 fw-bold">Students</h4>
    <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 small"><li class="breadcrumb-item"><a href="<?=Helpers::url('dashboard/admin')?>">Dashboard</a></li><li class="breadcrumb-item active">Students</li></ol></nav></div>
    <div class="d-flex gap-2">
        <a href="<?=Helpers::url('students/import')?>" class="btn btn-outline-primary"><i class="bi bi-upload me-1"></i>Import</a>
        <a href="<?=Helpers::url('students/create')?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Student</a>
    </div>
</div>
<div class="card">
    <div class="card-header d-flex gap-2 flex-wrap">
        <form class="d-flex gap-2 flex-wrap flex-grow-1" method="GET" action="<?=Helpers::url('students')?>">
            <input type="text" name="search" value="<?=Helpers::e($search)?>" class="form-control" style="max-width:240px" placeholder="Search name/ID/email...">
            <select name="class_id" class="form-select" style="max-width:180px">
                <option value="">All Classes</option>
                <?php foreach($classes as $cls): ?>
                <option value="<?=$cls->id?>" <?=$classId==$cls->id?'selected':''?>><?=Helpers::e($cls->class_name.' '.$cls->section)?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-outline-secondary btn-sm px-3">Filter</button>
            <?php if($search||$classId): ?><a href="<?=Helpers::url('students')?>" class="btn btn-outline-danger btn-sm">Clear</a><?php endif; ?>
        </form>
        <span class="ms-auto text-muted small align-self-center"><?=$pagination['total']?> student(s)</span>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>#</th><th>Student ID</th><th>Full Name</th><th>Class</th><th>Phone</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if(empty($students)): ?>
            <tr><td colspan="7" class="text-center py-4 text-muted">No students found.</td></tr>
            <?php else: $i=($pagination['current_page']-1)*$pagination['per_page']+1; foreach($students as $s): ?>
            <tr>
                <td><?=$i++?></td>
                <td><span class="badge bg-light text-dark border"><?=Helpers::e($s->student_id)?></span></td>
                <td><strong><?=Helpers::e($s->full_name)?></strong><br><small class="text-muted"><?=Helpers::e($s->email)?></small></td>
                <td><?=Helpers::e($s->class_name.' '.$s->section)?></td>
                <td><?=Helpers::e($s->phone)?></td>
                <td><span class="badge bg-<?=$s->status==='active'?'success':'danger'?>"><?=ucfirst($s->status)?></span></td>
                <td>
                    <a href="<?=Helpers::url('students/show/'.$s->id)?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                    <a href="<?=Helpers::url('students/edit/'.$s->id)?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="<?=Helpers::url('students/delete/'.$s->id)?>" class="d-inline" onsubmit="return confirm('Delete this student?')">
                        <?=Helpers::csrfField()?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($pagination['total_pages']>1): ?>
    <div class="card-footer d-flex justify-content-between align-items-center">
        <small class="text-muted">Page <?=$pagination['current_page']?> of <?=$pagination['total_pages']?></small>
        <nav><ul class="pagination mb-0">
            <?php for($p=1;$p<=$pagination['total_pages'];$p++): ?>
            <li class="page-item <?=$p==$pagination['current_page']?'active':''?>"><a class="page-link" href="?page=<?=$p?>&search=<?=urlencode($search)?>&class_id=<?=$classId?>"><?=$p?></a></li>
            <?php endfor; ?>
        </ul></nav>
    </div>
    <?php endif; ?>
</div>
