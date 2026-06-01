<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 class="mb-0 fw-bold">Attendance Overview</h4><p class="text-muted small mb-0">Today: <?=date('d M Y')?></p></div>
    <a href="<?=Helpers::url('attendance/mark')?>" class="btn btn-primary"><i class="bi bi-clipboard-check me-1"></i>Mark Attendance</a>
</div>
<div class="row g-3">
<?php foreach($classes as $cls): $s=$summary[$cls->id]??[]; $marked=$s['marked']??false; ?>
<div class="col-md-4 col-lg-3">
    <div class="card h-100">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h6 class="fw-bold mb-0"><?=Helpers::e($cls->class_name.' '.$cls->section)?></h6>
                <?php if($marked): ?><span class="badge bg-success">Marked</span><?php else: ?><span class="badge bg-warning text-dark">Pending</span><?php endif; ?>
            </div>
            <?php if($marked): ?>
            <div class="row text-center g-1 small">
                <div class="col-4"><div class="text-success fw-bold"><?=$s['present']??0?></div><div class="text-muted">Present</div></div>
                <div class="col-4"><div class="text-danger fw-bold"><?=$s['absent']??0?></div><div class="text-muted">Absent</div></div>
                <div class="col-4"><div class="text-warning fw-bold"><?=$s['late']??0?></div><div class="text-muted">Late</div></div>
            </div>
            <?php else: ?>
            <p class="text-muted small mb-0">Not marked yet for today.</p>
            <?php endif; ?>
        </div>
        <div class="card-footer bg-transparent p-2">
            <a href="<?=Helpers::url('attendance/mark?class_id='.$cls->id.'&date='.$today)?>" class="btn btn-sm btn-outline-primary w-100">
                <?=$marked?'Update':'Mark Now'?>
            </a>
        </div>
    </div>
</div>
<?php endforeach; ?>
</div>
<div class="mt-4">
    <a href="<?=Helpers::url('attendance/report')?>" class="btn btn-outline-secondary"><i class="bi bi-bar-chart me-1"></i>View Attendance Reports</a>
</div>
