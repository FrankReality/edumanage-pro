<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 class="mb-0 fw-bold">Mark Attendance</h4></div>
    <a href="<?=Helpers::url('attendance')?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>
<div class="card mb-4"><div class="card-body">
    <form method="GET" action="<?=Helpers::url('attendance/mark')?>" class="row g-3 align-items-end">
        <div class="col-md-5"><label class="form-label fw-semibold">Class *</label>
            <select name="class_id" class="form-select" required>
                <option value="">Select class</option>
                <?php foreach($classes as $cls): ?><option value="<?=$cls->id?>" <?=$classId==$cls->id?'selected':''?>><?=Helpers::e($cls->class_name.' '.$cls->section)?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4"><label class="form-label fw-semibold">Date *</label><input type="date" name="date" class="form-control" value="<?=Helpers::e($date)?>" max="<?=date('Y-m-d')?>"></div>
        <div class="col-md-3"><button type="submit" class="btn btn-primary w-100">Load Students</button></div>
    </form>
</div></div>

<?php if($classId>0 && !empty($students)): ?>
<?php if($already): ?><div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-2"></i>Attendance already marked for this date. Submitting will overwrite it.</div><?php endif; ?>
<form method="POST" action="<?=Helpers::url('attendance/mark')?>">
<?=Helpers::csrfField()?>
<input type="hidden" name="class_id" value="<?=$classId?>">
<input type="hidden" name="date" value="<?=Helpers::e($date)?>">
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Students — <?=date('d M Y', strtotime($date))?></span>
        <div class="btn-group btn-group-sm">
            <button type="button" class="btn btn-outline-success" onclick="setAll('present')">All Present</button>
            <button type="button" class="btn btn-outline-danger" onclick="setAll('absent')">All Absent</button>
        </div>
    </div>
    <div class="table-responsive"><table class="table mb-0">
        <thead><tr><th>#</th><th>Student</th><th>ID</th><th>Status</th><th>Remarks</th></tr></thead>
        <tbody>
        <?php $i=1; foreach($students as $s): $cur=$existingMap[$s->id]??'present'; ?>
        <tr>
            <td><?=$i++?></td>
            <td><?=Helpers::e($s->full_name)?></td>
            <td><span class="badge bg-light text-dark border"><?=Helpers::e($s->student_id??'')?></span></td>
            <td>
                <div class="btn-group btn-group-sm att-group" data-id="<?=$s->id?>">
                    <input type="radio" class="btn-check" name="status[<?=$s->id?>]" id="p<?=$s->id?>" value="present" <?=$cur==='present'?'checked':''?>>
                    <label class="btn btn-outline-success" for="p<?=$s->id?>">Present</label>
                    <input type="radio" class="btn-check" name="status[<?=$s->id?>]" id="a<?=$s->id?>" value="absent" <?=$cur==='absent'?'checked':''?>>
                    <label class="btn btn-outline-danger" for="a<?=$s->id?>">Absent</label>
                    <input type="radio" class="btn-check" name="status[<?=$s->id?>]" id="l<?=$s->id?>" value="late" <?=$cur==='late'?'checked':''?>>
                    <label class="btn btn-outline-warning" for="l<?=$s->id?>">Late</label>
                </div>
            </td>
            <td><input type="text" name="remarks[<?=$s->id?>]" class="form-control form-control-sm" placeholder="Optional note"></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <div class="card-footer"><button type="submit" class="btn btn-primary px-5"><i class="bi bi-save me-1"></i>Save Attendance</button></div>
</div>
</form>
<script>
function setAll(status) {
    document.querySelectorAll('input[type=radio][value='+status+']').forEach(r=>r.checked=true);
}
</script>
<?php elseif($classId>0): ?>
<div class="alert alert-info">No students found in this class.</div>
<?php endif; ?>
