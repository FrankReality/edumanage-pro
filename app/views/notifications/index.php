<?php $pageTitle = 'Notifications'; ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="mb-1 fw-bold" style="color:#1e293b;">Notifications</h4>
        <p class="text-muted mb-0" style="font-size:.87rem;">
            <?= $unread ?> unread message<?= $unread !== 1 ? 's' : '' ?>
        </p>
    </div>
    <div class="d-flex gap-2">
        <?php if (in_array(Auth::role(), ['admin','superadmin'])): ?>
        <a href="<?= Helpers::url('notifications/send') ?>" class="btn btn-sm btn-primary">
            <i class="bi bi-send me-1"></i>Send Notification
        </a>
        <?php endif; ?>
        <?php if (!empty($notifications)): ?>
        <form method="post" action="<?= Helpers::url('notifications/read-all') ?>">
            <?= Helpers::csrfField() ?>
            <button class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-check2-all me-1"></i>Mark All Read
            </button>
        </form>
        <?php endif; ?>
    </div>
</div>

<?php if (empty($notifications)): ?>
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-bell-slash" style="font-size:3rem;color:#cbd5e1;"></i>
        <h5 class="mt-3 text-muted">No notifications yet</h5>
    </div>
</div>
<?php else: ?>
<div class="card">
    <div class="list-group list-group-flush" style="border-radius:14px;">
        <?php foreach ($notifications as $n): ?>
        <?php
            $iconMap = ['info'=>'info-circle','warning'=>'exclamation-triangle','success'=>'check-circle','danger'=>'x-circle'];
            $colorMap = ['info'=>'#3b82f6','warning'=>'#f59e0b','success'=>'#16a34a','danger'=>'#dc2626'];
            $icon  = $iconMap[$n->type]  ?? 'bell';
            $color = $colorMap[$n->type] ?? '#64748b';
        ?>
        <div class="list-group-item list-group-item-action d-flex gap-3 py-3 px-4 <?= !$n->is_read ? '' : '' ?>"
             style="<?= !$n->is_read ? 'background:#f8fafc;' : '' ?>border:none;border-bottom:1px solid #f1f5f9;">
            <div style="width:40px;height:40px;background:<?= $color ?>22;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi bi-<?= $icon ?>" style="color:<?= $color ?>;font-size:1.1rem;"></i>
            </div>
            <div class="flex-grow-1 min-w-0">
                <div class="d-flex align-items-start justify-content-between gap-2">
                    <div>
                        <div class="fw-semibold" style="font-size:.875rem;color:#1e293b;">
                            <?= Helpers::e($n->title) ?>
                            <?php if (!$n->is_read): ?>
                            <span class="badge ms-1" style="background:#3b82f6;font-size:.65rem;">New</span>
                            <?php endif; ?>
                        </div>
                        <div class="text-muted" style="font-size:.82rem;margin-top:2px;">
                            <?= Helpers::e($n->message) ?>
                        </div>
                    </div>
                    <?php if (!$n->is_read): ?>
                    <form method="post" action="<?= Helpers::url('notifications/read/' . $n->id) ?>" class="flex-shrink-0">
                        <?= Helpers::csrfField() ?>
                        <button class="btn btn-sm" style="background:none;border:none;color:#94a3b8;padding:2px 6px;" title="Mark read">
                            <i class="bi bi-check2"></i>
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
                <div class="d-flex align-items-center gap-2 mt-1">
                    <span style="font-size:.72rem;color:#94a3b8;">
                        <i class="bi bi-person me-1"></i><?= Helpers::e($n->sender_name) ?>
                    </span>
                    <span style="font-size:.72rem;color:#94a3b8;">·</span>
                    <span style="font-size:.72rem;color:#94a3b8;"><?= Helpers::formatDatetime($n->created_at) ?></span>
                    <?php if ($n->role_target): ?>
                    <span class="badge" style="background:#f1f5f9;color:#475569;font-size:.65rem;">
                        <?= ucfirst($n->role_target) ?>
                    </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>
