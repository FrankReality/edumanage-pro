<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 class="mb-0 fw-bold"><?=Helpers::e($teacher->full_name)?></h4></div>
    <div class="d-flex gap-2">
        <a href="<?=Helpers::url('teachers/edit/'.$teacher->id)?>" class="btn btn-outline-secondary"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="<?=Helpers::url('teachers')?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>
</div>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card text-center p-4">
            <div class="mx-auto mb-3" style="width:80px;height:80px;background:#dcfce7;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2rem;color:#16a34a;font-weight:700"><?=strtoupper(substr($teacher->full_name,0,1))?></div>
            <h5 class="fw-bold mb-1"><?=Helpers::e($teacher->full_name)?></h5>
            <span class="badge bg-light text-dark border mb-2"><?=Helpers::e($teacher->employee_id)?></span><br>
            <span class="badge bg-<?=$teacher->status==='active'?'success':'danger'?>"><?=ucfirst($teacher->status)?></span>
            <hr>
            <div class="text-start small">
                <div class="mb-1"><i class="bi bi-envelope me-2 text-muted"></i><?=Helpers::e($teacher->email)?></div>
                <div class="mb-1"><i class="bi bi-telephone me-2 text-muted"></i><?=Helpers::e($teacher->phone??'N/A')?></div>
                <div class="mb-1"><i class="bi bi-mortarboard me-2 text-muted"></i><?=Helpers::e($teacher->qualification??'N/A')?></div>
                <div class="mb-1"><i class="bi bi-book me-2 text-muted"></i><?=Helpers::e($teacher->specialization??'N/A')?></div>
                <div class="mb-1"><i class="bi bi-calendar me-2 text-muted"></i>Joined: <?=Helpers::formatDate($teacher->join_date??'')?></div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Subjects and Classes Assigned</div>
            <div class="table-responsive"><table class="table mb-0">
                <thead><tr><th>Subject</th><th>Class</th></tr></thead>
                <tbody>
                <?php if(empty($subjects)): ?><tr><td colspan="2" class="text-center text-muted py-3">No subjects assigned yet.</td></tr>
                <?php else: foreach($subjects as $s): ?>
                <tr><td><?=Helpers::e($s->subject_name)?></td><td><?=Helpers::e($s->class_name.' '.$s->section)?></td></tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table></div>
        </div>
    </div>
</div>
