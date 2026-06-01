<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 class="mb-0 fw-bold">Attendance Report</h4></div>
    <a href="<?=Helpers::url('attendance')?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>
<div class="card mb-4"><div class="card-body">
<form method="GET" action="<?=Helpers::url('attendance/report')?>" class="row g-3 align-items-end">
    <div class="col-md-4"><label class="form-label fw-semibold">Class</label>
        <select name="class_id" class="form-select">
            <option value="">Select class</option>
            <?php foreach($classes as $cls): ?><option value="<?=$cls->id?>" <?=$classId==$cls->id?'selected':''?>><?=Helpers::e($cls->class_name.' '.$cls->section)?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3"><label class="form-label fw-semibold">From</label><input type="date" name="from" class="form-control" value="<?=Helpers::e($from)?>"></div>
    <div class="col-md-3"><label class="form-label fw-semibold">To</label><input type="date" name="to" class="form-control" value="<?=Helpers::e($to)?>"></div>
    <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Generate</button></div>
</form>
</div></div>

<?php if($classId>0 && !empty($report)): ?>
<div class="card">
    <div class="card-header fw-semibold">Daily Summary</div>
    <div class="table-responsive"><table class="table mb-0">
        <thead><tr><th>Date</th><th>Present</th><th>Absent</th><th>Late</th><th>Total</th><th>Rate</th></tr></thead>
        <tbody>
        <?php foreach($report as $r): ?>
        <tr>
            <td><?=Helpers::formatDate($r->date)?></td>
            <td><span class="text-success fw-bold"><?=$r->present?></span></td>
            <td><span class="text-danger fw-bold"><?=$r->absent?></span></td>
            <td><span class="text-warning fw-bold"><?=$r->late?></span></td>
            <td><?=$r->total?></td>
            <td><?=Helpers::attendancePercent($r->present,$r->total)?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</div>
<?php elseif($classId>0): ?>
<div class="alert alert-info">No attendance records found for the selected period.</div>
<?php endif; ?>
