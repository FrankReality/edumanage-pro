<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 class="mb-0 fw-bold"><?=Helpers::e($student->full_name)?> — Attendance</h4></div>
    <a href="<?=Helpers::url('students/show/'.$student->id)?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon bg-primary bg-opacity-10"><i class="bi bi-calendar-check text-primary"></i></div><div><div class="stat-value"><?=$summary['total']?></div><div class="stat-label">Total Days</div></div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon bg-success bg-opacity-10"><i class="bi bi-check-circle text-success"></i></div><div><div class="stat-value text-success"><?=$summary['present']?></div><div class="stat-label">Present</div></div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon bg-danger bg-opacity-10"><i class="bi bi-x-circle text-danger"></i></div><div><div class="stat-value text-danger"><?=$summary['absent']?></div><div class="stat-label">Absent</div></div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon bg-warning bg-opacity-10"><i class="bi bi-clock text-warning"></i></div><div><div class="stat-value text-warning"><?=$summary['late']?></div><div class="stat-label">Late</div></div></div></div>
</div>
<div class="card">
    <div class="card-header fw-semibold">Attendance Rate: <?=Helpers::attendancePercent($summary['present'],$summary['total'])?></div>
    <div class="table-responsive"><table class="table mb-0">
        <thead><tr><th>Date</th><th>Status</th><th>Remarks</th></tr></thead>
        <tbody>
        <?php if(empty($records)): ?><tr><td colspan="3" class="text-center text-muted py-3">No records.</td></tr>
        <?php else: foreach($records as $r): ?>
        <tr>
            <td><?=Helpers::formatDate($r->date)?></td>
            <td><span class="badge bg-<?=$r->status==='present'?'success':($r->status==='late'?'warning text-dark':'danger')?>"><?=ucfirst($r->status)?></span></td>
            <td><?=Helpers::e($r->remarks??'')?></td>
        </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table></div>
</div>
