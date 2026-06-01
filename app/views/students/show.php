<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 class="mb-0 fw-bold"><?=Helpers::e($student->full_name)?></h4><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 small"><li class="breadcrumb-item"><a href="<?=Helpers::url('students')?>">Students</a></li><li class="breadcrumb-item active">Profile</li></ol></nav></div>
    <div class="d-flex gap-2">
        <a href="<?=Helpers::url('students/id-card/'.$student->id)?>" target="_blank" class="btn btn-outline-primary"><i class="bi bi-person-badge me-1"></i>ID Card</a>
        <a href="<?=Helpers::url('students/edit/'.$student->id)?>" class="btn btn-outline-secondary"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="<?=Helpers::url('students')?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>
</div>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card text-center p-4">
            <?php if (!empty($student->photo)): ?>
        <img src="<?=Helpers::imgUrl($student->photo)?>" alt="<?=Helpers::e($student->full_name)?>"
             class="mx-auto mb-3" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid #ede9fe;display:block;">
        <?php else: ?>
        <div class="mx-auto mb-3" style="width:80px;height:80px;background:#ede9fe;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2rem;color:#4f46e5;font-weight:700"><?=strtoupper(substr($student->full_name,0,1))?></div>
        <?php endif; ?>
            <h5 class="fw-bold mb-1"><?=Helpers::e($student->full_name)?></h5>
            <span class="badge bg-light text-dark border mb-2"><?=Helpers::e($student->student_id)?></span><br>
            <span class="badge bg-<?=$student->status==='active'?'success':'danger'?>"><?=ucfirst($student->status)?></span>
            <hr>
            <div class="text-start small">
                <div class="mb-1"><i class="bi bi-envelope me-2 text-muted"></i><?=Helpers::e($student->email)?></div>
                <div class="mb-1"><i class="bi bi-telephone me-2 text-muted"></i><?=Helpers::e($student->phone?:'N/A')?></div>
                <div class="mb-1"><i class="bi bi-building me-2 text-muted"></i><?=Helpers::e($student->class_name.' '.$student->section)?></div>
                <div class="mb-1"><i class="bi bi-calendar me-2 text-muted"></i>Admitted: <?=Helpers::formatDate($student->admission_date??'')?></div>
                <?php if(!empty($student->guardian_name)): ?><div class="mb-1"><i class="bi bi-person me-2 text-muted"></i>Guardian: <?=Helpers::e($student->guardian_name)?></div><?php endif; ?>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-header">Attendance Summary</div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4"><div class="fw-bold text-success fs-5"><?=$attSummary['present']?></div><small>Present</small></div>
                    <div class="col-4"><div class="fw-bold text-danger fs-5"><?=$attSummary['absent']?></div><small>Absent</small></div>
                    <div class="col-4"><div class="fw-bold text-warning fs-5"><?=$attSummary['late']?></div><small>Late</small></div>
                </div>
                <div class="text-center mt-2"><small class="text-muted"><?=Helpers::attendancePercent($attSummary['present'],$attSummary['total'])?> attendance rate</small></div>
                <a href="<?=Helpers::url('attendance/student/'.$student->id)?>" class="btn btn-sm btn-outline-primary w-100 mt-2">Full Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center"><span>Fees</span><a href="<?=Helpers::url('fees/student/'.$student->id)?>" class="btn btn-sm btn-outline-primary">View All</a></div>
            <div class="table-responsive"><table class="table mb-0">
                <thead><tr><th>Fee Type</th><th>Due</th><th>Paid</th><th>Balance</th><th>Status</th></tr></thead>
                <tbody>
                <?php if(empty($fees)): ?><tr><td colspan="5" class="text-center text-muted py-3">No fees.</td></tr>
                <?php else: foreach(array_slice($fees,0,4) as $f): ?>
                <tr><td><?=Helpers::e($f->fee_type)?></td><td><?=Helpers::money($f->amount_due)?></td><td><?=Helpers::money($f->amount_paid)?></td><td><?=Helpers::money($f->balance)?></td>
                <td><span class="badge bg-<?=$f->status==='paid'?'success':($f->status==='overdue'?'danger':'warning')?>"><?=ucfirst($f->status)?></span></td></tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table></div>
        </div>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center"><span>Results</span><a href="<?=Helpers::url('results/student/'.$student->id)?>" class="btn btn-sm btn-outline-primary">View All</a></div>
            <div class="table-responsive"><table class="table mb-0">
                <thead><tr><th>Exam</th><th>Subject</th><th>Marks</th><th>Grade</th><th>Date</th></tr></thead>
                <tbody>
                <?php if(empty($results)): ?><tr><td colspan="5" class="text-center text-muted py-3">No results.</td></tr>
                <?php else: foreach(array_slice($results,0,5) as $r): ?>
                <tr><td><?=Helpers::e($r->exam_name)?></td><td><?=Helpers::e($r->subject_name)?></td><td><?=$r->marks?>/<?=$r->total_marks?></td><td><span class="badge bg-<?=$r->grade==='F'?'danger':'success'?>"><?=$r->grade?></span></td><td><?=Helpers::formatDate($r->exam_date)?></td></tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table></div>
        </div>
    </div>
</div>
