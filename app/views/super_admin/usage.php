<?php $pageTitle = 'Usage Monitor'; ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1e293b;">Usage Monitor</h4>
        <p class="text-muted mb-0" style="font-size:.87rem;">Per-school resource usage and subscription status</p>
    </div>
    <form class="d-flex gap-2" method="get">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Search school…"
               value="<?= Helpers::e($search ?? '') ?>" style="width:200px;">
        <button class="btn btn-sm btn-primary">Search</button>
        <?php if (!empty($search)): ?><a href="?" class="btn btn-sm btn-outline-secondary">Clear</a><?php endif; ?>
    </form>
</div>

<!-- Summary Stats -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eff6ff;color:#1d4ed8;"><i class="bi bi-buildings"></i></div>
            <div>
                <div class="stat-value"><?= count($schools ?? []) ?></div>
                <div class="stat-label">Total Schools</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#f0fdf4;color:#16a34a;"><i class="bi bi-mortarboard"></i></div>
            <div>
                <div class="stat-value"><?= number_format(array_sum(array_column((array)($schools ?? []), 'student_count'))) ?></div>
                <div class="stat-label">Total Students</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fff7ed;color:#ea580c;"><i class="bi bi-person-video3"></i></div>
            <div>
                <div class="stat-value"><?= number_format(array_sum(array_column((array)($schools ?? []), 'teacher_count'))) ?></div>
                <div class="stat-label">Total Teachers</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fdf2f8;color:#db2777;"><i class="bi bi-check-circle"></i></div>
            <div>
                <div class="stat-value"><?= count(array_filter((array)($schools ?? []), fn($s) => ($s->sub_status ?? '') === 'active')) ?></div>
                <div class="stat-label">Active Subscriptions</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>School</th>
                    <th>Plan</th>
                    <th>Students</th>
                    <th>Teachers</th>
                    <th>Parents</th>
                    <th>Classes</th>
                    <th>Subscription</th>
                    <th>Expires</th>
                    <th>Last Activity</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($schools)): ?>
            <tr><td colspan="9" class="text-center py-4 text-muted">No schools found.</td></tr>
            <?php else: foreach ($schools as $s):
                $expired  = $s->end_date && $s->end_date < date('Y-m-d');
                $expiring = $s->end_date && !$expired && $s->end_date <= date('Y-m-d', strtotime('+14 days'));

                // Capacity usage colours
                $planMaxStudents = (int)($s->max_students ?? 0);
                $studentUsePct   = ($planMaxStudents > 0) ? min(100, round(($s->student_count / $planMaxStudents) * 100)) : null;
                $stuColor = $studentUsePct === null ? '' : ($studentUsePct >= 90 ? 'text-danger fw-bold' : ($studentUsePct >= 70 ? 'text-warning fw-semibold' : ''));
            ?>
            <tr>
                <td>
                    <div class="fw-semibold"><?= Helpers::e($s->name) ?></div>
                    <small class="text-muted"><?= Helpers::e($s->slug) ?></small>
                </td>
                <td style="font-size:.82rem;"><?= Helpers::e($s->plan_name ?? '<span class="text-muted">—</span>') ?></td>
                <td>
                    <span class="<?= $stuColor ?>">
                        <?= number_format($s->student_count) ?>
                        <?php if ($studentUsePct !== null): ?>
                        <span class="text-muted fw-normal" style="font-size:.72rem;">/ <?= number_format($planMaxStudents) ?></span>
                        <?php endif; ?>
                    </span>
                    <?php if ($studentUsePct !== null): ?>
                    <div class="progress mt-1" style="height:3px;border-radius:4px;width:60px;">
                        <div class="progress-bar bg-<?= $studentUsePct >= 90 ? 'danger' : ($studentUsePct >= 70 ? 'warning' : 'success') ?>" style="width:<?= $studentUsePct ?>%"></div>
                    </div>
                    <?php endif; ?>
                </td>
                <td><?= number_format($s->teacher_count) ?>
                    <?php if (($s->max_teachers ?? 0) > 0): ?>
                    <span class="text-muted" style="font-size:.72rem;">/ <?= number_format($s->max_teachers) ?></span>
                    <?php endif; ?>
                </td>
                <td><?= number_format($s->parent_count) ?></td>
                <td><?= number_format($s->class_count) ?>
                    <?php if (($s->max_classes ?? 0) > 0): ?>
                    <span class="text-muted" style="font-size:.72rem;">/ <?= number_format($s->max_classes) ?></span>
                    <?php endif; ?>
                </td>
                <td>
                    <span class="badge bg-<?= $s->sub_status === 'active' ? 'success' : ($s->sub_status === 'trial' ? 'warning text-dark' : 'danger') ?>">
                        <?= ucfirst($s->sub_status ?? 'none') ?>
                    </span>
                </td>
                <td class="small <?= $expired ? 'text-danger' : ($expiring ? 'text-warning fw-semibold' : '') ?>">
                    <?= $s->end_date ? Helpers::formatDate($s->end_date) : '<span class="text-muted">—</span>' ?>
                    <?php if ($expiring): ?><div style="font-size:.7rem;">⚠ Expiring soon</div><?php endif; ?>
                    <?php if ($expired):  ?><div style="font-size:.7rem;">✗ Expired</div><?php endif; ?>
                </td>
                <td style="font-size:.78rem;color:#64748b;">
                    <?= $s->last_activity ? Helpers::formatDate($s->last_activity) : '<span class="text-muted">—</span>' ?>
                </td>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
