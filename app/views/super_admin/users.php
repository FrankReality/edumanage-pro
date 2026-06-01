<?php $pageTitle = 'All Users'; ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1e293b;">All Users</h4>
        <p class="text-muted mb-0" style="font-size:.87rem;"><?= $total ?> user<?= $total !== 1 ? 's' : '' ?> platform-wide</p>
    </div>
    <form class="d-flex gap-2 flex-wrap" method="get">
        <select name="role" class="form-select form-select-sm" style="width:140px;" onchange="this.form.submit()">
            <option value="">All Roles</option>
            <?php foreach (['admin','teacher','student','parent'] as $r): ?>
            <option value="<?= $r ?>" <?= $roleFilter === $r ? 'selected' : '' ?>><?= ucfirst($r) ?>s</option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Search name or email…" value="<?= Helpers::e($search) ?>" style="width:220px;">
        <button class="btn btn-sm btn-primary">Search</button>
        <?php if ($search || $roleFilter): ?><a href="?" class="btn btn-sm btn-outline-secondary">Clear</a><?php endif; ?>
    </form>
</div>

<!-- Role summary chips -->
<div class="d-flex gap-2 mb-3 flex-wrap">
    <?php
    $roleColors = ['admin'=>'#eff6ff:#1d4ed8','teacher'=>'#fff7ed:#ea580c','student'=>'#f5f3ff:#7c3aed','parent'=>'#fdf2f8:#db2777'];
    foreach ($roleCounts as $role => $cnt):
        [$bg, $col] = explode(':', $roleColors[$role] ?? '#f8fafc:#475569');
    ?>
    <a href="?role=<?= $role ?>" class="text-decoration-none">
        <span style="background:<?= $bg ?>;color:<?= $col ?>;padding:4px 12px;border-radius:20px;font-size:.78rem;font-weight:600;">
            <?= ucfirst($role) ?>s: <?= $cnt ?>
        </span>
    </a>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>User</th><th>Role</th><th>School</th><th>Phone</th><th>Status</th><th>Joined</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
            <?php
                $roleChipBg  = ['admin'=>'#eff6ff','teacher'=>'#fff7ed','student'=>'#f5f3ff','parent'=>'#fdf2f8'][$u->role] ?? '#f1f5f9';
                $roleChipCol = ['admin'=>'#1d4ed8','teacher'=>'#ea580c','student'=>'#7c3aed','parent'=>'#db2777'][$u->role] ?? '#475569';
            ?>
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:32px;height:32px;background:<?= $roleChipBg ?>;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:<?= $roleChipCol ?>;font-size:.85rem;flex-shrink:0;">
                            <?= strtoupper(substr($u->full_name, 0, 1)) ?>
                        </div>
                        <div>
                            <div class="fw-semibold" style="font-size:.87rem;"><?= Helpers::e($u->full_name) ?></div>
                            <small class="text-muted"><?= Helpers::e($u->email) ?></small>
                        </div>
                    </div>
                </td>
                <td>
                    <span style="background:<?= $roleChipBg ?>;color:<?= $roleChipCol ?>;padding:3px 9px;border-radius:20px;font-size:.73rem;font-weight:600;">
                        <?= ucfirst($u->role) ?>
                    </span>
                </td>
                <td style="font-size:.83rem;"><?= Helpers::e($u->school_name ?? '—') ?></td>
                <td style="font-size:.83rem;"><?= Helpers::e($u->phone ?? '—') ?></td>
                <td><span class="badge bg-<?= $u->status === 'active' ? 'success' : 'secondary' ?>"><?= ucfirst($u->status) ?></span></td>
                <td style="font-size:.82rem;color:#64748b;"><?= Helpers::formatDate($u->created_at ?? '') ?></td>
                <td>
                    <?php if ($u->role !== 'superadmin'): ?>
                    <form method="POST" action="<?= Helpers::url('superadmin/users/toggle/' . $u->id) ?>">
                        <?= Helpers::csrfField() ?>
                        <input type="hidden" name="_from" value="<?= Helpers::e($_SERVER['REQUEST_URI'] ?? '/superadmin/users') ?>">
                        <button class="btn btn-sm btn-outline-<?= $u->status === 'active' ? 'warning' : 'success' ?>"
                                style="font-size:.72rem;padding:3px 9px;"
                                title="<?= $u->status === 'active' ? 'Deactivate' : 'Activate' ?>"
                                onclick="return confirm('<?= $u->status === 'active' ? 'Deactivate' : 'Activate' ?> this account?')">
                            <i class="bi bi-<?= $u->status === 'active' ? 'slash-circle' : 'check-circle' ?>"></i>
                            <?= $u->status === 'active' ? 'Deactivate' : 'Activate' ?>
                        </button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($users)): ?>
            <tr><td colspan="7" class="text-center py-4 text-muted">No users found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($totalPages > 1): ?>
    <div class="card-footer bg-white d-flex align-items-center justify-content-between" style="border-radius:0 0 14px 14px;">
        <small class="text-muted">Showing <?= count($users) ?> of <?= $total ?></small>
        <nav><ul class="pagination pagination-sm mb-0">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>&role=<?= urlencode($roleFilter) ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
            </li>
            <?php endfor; ?>
        </ul></nav>
    </div>
    <?php endif; ?>
</div>
