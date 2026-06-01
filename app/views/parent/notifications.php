<?php
$typeIcon = [
    'info'    => ['icon'=>'info-circle-fill',     'color'=>'#3b82f6'],
    'success' => ['icon'=>'check-circle-fill',     'color'=>'#16a34a'],
    'warning' => ['icon'=>'exclamation-triangle-fill','color'=>'#d97706'],
    'error'   => ['icon'=>'x-circle-fill',         'color'=>'#dc2626'],
];
?>
<div class="mb-4">
    <h5 class="fw-bold mb-1">Notifications</h5>
    <p class="text-muted small mb-0">Messages from your school.</p>
</div>

<?php if (empty($notifications)): ?>
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-bell-slash fs-1 d-block mb-3 opacity-25"></i>
        No notifications yet.
    </div>
</div>
<?php else: ?>
<div class="d-flex flex-column gap-2">
<?php foreach ($notifications as $n):
    $t = $typeIcon[$n->type ?? 'info'] ?? $typeIcon['info'];
    $isNew = !(int)($n->is_read ?? 1);
?>
<div class="card border-0 <?= $isNew ? 'border-start border-4 border-primary' : '' ?>"
     style="<?= $isNew ? 'background:#f8faff;' : '' ?>">
    <div class="card-body d-flex gap-3 py-3 px-4">
        <div class="flex-shrink-0 mt-1">
            <i class="bi bi-<?= $t['icon'] ?> fs-5" style="color:<?= $t['color'] ?>;"></i>
        </div>
        <div class="flex-grow-1">
            <?php if (!empty($n->title)): ?>
            <div class="fw-semibold small mb-1"><?= Helpers::e($n->title) ?></div>
            <?php endif; ?>
            <div class="small text-secondary"><?= Helpers::e($n->message) ?></div>
            <div class="text-muted mt-1" style="font-size:.72rem;">
                <?= Helpers::formatDatetime($n->created_at) ?>
                <?php if ($isNew): ?>
                <span class="badge bg-primary ms-2" style="font-size:.65rem;">New</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>
</div>
<?php endif; ?>
