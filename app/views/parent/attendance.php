<?php
$statusBadge = [
    'present' => ['bg'=>'success', 'icon'=>'check-circle-fill'],
    'absent'  => ['bg'=>'danger',  'icon'=>'x-circle-fill'],
    'late'    => ['bg'=>'warning', 'icon'=>'clock-fill'],
    'excused' => ['bg'=>'info',    'icon'=>'info-circle-fill'],
];
?>
<!-- Child switcher -->
<?php if (count($children) > 1): ?>
<div class="d-flex gap-2 flex-wrap mb-4">
<?php foreach ($children as $child): ?>
    <a href="<?= Helpers::url('parent/attendance/' . $child->id) ?>"
       class="btn btn-sm <?= $child->id == $student->id ? 'btn-primary' : 'btn-outline-secondary' ?>">
        <?= Helpers::e($child->full_name) ?>
        <span class="opacity-75 small">(<?= Helpers::e($child->class_name) ?>)</span>
    </a>
<?php endforeach; ?>
</div>
<?php endif; ?>

<div class="d-flex align-items-center gap-3 mb-4">
    <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center"
         style="width:50px;height:50px;font-size:1.4rem;">
        <i class="bi bi-calendar-check text-primary"></i>
    </div>
    <div>
        <h5 class="fw-bold mb-0"><?= Helpers::e($student->full_name) ?></h5>
        <div class="text-muted small"><?= Helpers::e($student->class_name . ($student->section ? ' ' . $student->section : '')) ?> &mdash; Last 90 days</div>
    </div>
</div>

<!-- Summary stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card text-center border-0" style="background:#f0fdf4;">
            <div class="card-body py-3">
                <div class="fw-bold fs-4 text-success"><?= $totals['present'] ?></div>
                <div class="small text-muted">Present</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center border-0" style="background:#fef2f2;">
            <div class="card-body py-3">
                <div class="fw-bold fs-4 text-danger"><?= $totals['absent'] ?></div>
                <div class="small text-muted">Absent</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center border-0" style="background:#fffbeb;">
            <div class="card-body py-3">
                <div class="fw-bold fs-4 text-warning"><?= $totals['late'] ?></div>
                <div class="small text-muted">Late</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center border-0" style="background:#eff6ff;">
            <div class="card-body py-3">
                <div class="fw-bold fs-4 text-primary"><?= $percent ?>%</div>
                <div class="small text-muted">Attendance Rate</div>
            </div>
        </div>
    </div>
</div>

<!-- Progress bar -->
<div class="card mb-4">
    <div class="card-body py-3">
        <div class="d-flex justify-content-between mb-1 small">
            <span class="fw-semibold">Overall Attendance</span>
            <span class="<?= $percent >= 75 ? 'text-success' : ($percent >= 60 ? 'text-warning' : 'text-danger') ?> fw-bold"><?= $percent ?>%</span>
        </div>
        <div class="progress" style="height:10px;border-radius:6px;">
            <div class="progress-bar bg-<?= $percent >= 75 ? 'success' : ($percent >= 60 ? 'warning' : 'danger') ?>"
                 style="width:<?= $percent ?>%;border-radius:6px;"></div>
        </div>
        <div class="text-muted small mt-1"><?= $total ?> school days recorded</div>
    </div>
</div>

<!-- Daily log -->
<div class="card">
    <div class="card-header">Daily Attendance Log</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Date</th><th>Day</th><th>Status</th><th>Remarks</th></tr></thead>
            <tbody>
            <?php if (empty($records)): ?>
            <tr><td colspan="4" class="text-center text-muted py-4">No records found.</td></tr>
            <?php else: ?>
            <?php foreach ($records as $rec):
                $b = $statusBadge[$rec->status] ?? ['bg'=>'secondary','icon'=>'dash'];
            ?>
            <tr>
                <td class="fw-semibold"><?= Helpers::formatDate($rec->date, 'd M Y') ?></td>
                <td class="text-muted"><?= date('l', strtotime($rec->date)) ?></td>
                <td>
                    <span class="badge bg-<?= $b['bg'] ?>">
                        <i class="bi bi-<?= $b['icon'] ?> me-1"></i><?= ucfirst($rec->status) ?>
                    </span>
                </td>
                <td class="text-muted small"><?= Helpers::e($rec->remarks ?? '') ?></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
