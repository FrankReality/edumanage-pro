<?php
$days   = ['Monday','Tuesday','Wednesday','Thursday','Friday'];
$colors = ['#4f46e5','#0891b2','#059669','#d97706','#dc2626','#7c3aed'];
$colorMap = [];
$ci = 0;
// Build consistent subject → color mapping
foreach ($byDay as $slots) {
    foreach ($slots as $slot) {
        if (!isset($colorMap[$slot->subject_name])) {
            $colorMap[$slot->subject_name] = $colors[$ci % count($colors)];
            $ci++;
        }
    }
}
?>
<!-- Child switcher -->
<?php if (count($children) > 1): ?>
<div class="d-flex gap-2 flex-wrap mb-4">
<?php foreach ($children as $child): ?>
    <a href="<?= Helpers::url('parent/timetable/' . $child->id) ?>"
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
        <i class="bi bi-calendar3 text-primary"></i>
    </div>
    <div>
        <h5 class="fw-bold mb-0"><?= Helpers::e($student->full_name) ?></h5>
        <div class="text-muted small"><?= Helpers::e($student->class_name . ($student->section ? ' ' . $student->section : '')) ?></div>
    </div>
</div>

<?php if (empty($byDay)): ?>
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-calendar3 fs-1 d-block mb-3 opacity-25"></i>
        No timetable has been set up for this class yet.
    </div>
</div>
<?php else: ?>
<div class="row g-3">
<?php foreach ($days as $day):
    $slots = $byDay[$day] ?? [];
    if (empty($slots)) continue;
?>
<div class="col-12 col-md-6 col-xl-4">
    <div class="card h-100">
        <div class="card-header fw-semibold">
            <i class="bi bi-calendar-day me-2 text-primary"></i><?= $day ?>
        </div>
        <div class="card-body p-3">
            <?php foreach ($slots as $slot): $clr = $colorMap[$slot->subject_name] ?? '#4f46e5'; ?>
            <div class="d-flex gap-2 mb-2">
                <div style="width:4px;background:<?= $clr ?>;border-radius:4px;flex-shrink:0;"></div>
                <div class="flex-grow-1 p-2 rounded" style="background:<?= $clr ?>18;border:1px solid <?= $clr ?>30;">
                    <div class="fw-semibold small"><?= Helpers::e($slot->subject_name) ?></div>
                    <div class="text-muted" style="font-size:.75rem;">
                        <?= date('g:i A', strtotime($slot->start_time)) ?> – <?= date('g:i A', strtotime($slot->end_time)) ?>
                        <?php if ($slot->teacher_name): ?>
                        &middot; <?= Helpers::e($slot->teacher_name) ?>
                        <?php endif; ?>
                        <?php if ($slot->room): ?>
                        &middot; Room <?= Helpers::e($slot->room) ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endforeach; ?>
</div>
<?php endif; ?>
