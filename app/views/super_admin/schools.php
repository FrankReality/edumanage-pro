<?php $pageTitle = 'All Schools'; ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1e293b;">All Schools</h4>
        <p class="text-muted mb-0" style="font-size:.87rem;"><?= count($schools) ?> school<?= count($schools) !== 1 ? 's' : '' ?> on the platform</p>
    </div>
    <a href="<?= Helpers::url('school/register') ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-building-add me-1"></i>Add School
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>School</th><th>Contact</th><th>Plan</th><th>Expires</th><th>Students</th><th>Teachers</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php foreach ($schools as $s):
                $expired = $s->end_date && $s->end_date < date('Y-m-d');
                $expiring = $s->end_date && !$expired && $s->end_date <= date('Y-m-d', strtotime('+14 days'));
            ?>
            <tr>
                <td>
                    <div class="fw-semibold"><?= Helpers::e($s->name) ?></div>
                    <small class="text-muted"><?= Helpers::e($s->slug) ?></small>
                </td>
                <td>
                    <div style="font-size:.83rem;"><?= Helpers::e($s->email) ?></div>
                    <small class="text-muted"><?= Helpers::e($s->phone ?? '—') ?></small>
                </td>
                <td>
                    <span class="badge bg-<?= $s->sub_status === 'active' ? 'success' : ($s->sub_status === 'trial' ? 'warning text-dark' : 'danger') ?>">
                        <?= ucfirst($s->sub_status ?? 'none') ?>
                    </span>
                    <div style="font-size:.75rem;color:#64748b;"><?= Helpers::e($s->plan_name ?? 'No plan') ?></div>
                </td>
                <td class="small <?= $expired ? 'text-danger fw-semibold' : ($expiring ? 'text-warning fw-semibold' : '') ?>">
                    <?php if ($s->end_date): ?>
                        <?= Helpers::formatDate($s->end_date) ?>
                        <?php if ($expiring): ?><div style="font-size:.7rem;">Expiring soon</div><?php endif; ?>
                        <?php if ($expired): ?><div style="font-size:.7rem;">Expired</div><?php endif; ?>
                    <?php else: ?>—<?php endif; ?>
                </td>
                <td><?= $s->student_count ?></td>
                <td><?= $s->teacher_count ?></td>
                <td>
                    <span class="badge bg-<?= $s->status === 'active' ? 'success' : ($s->status === 'suspended' ? 'danger' : 'secondary') ?>">
                        <?= ucfirst($s->status) ?>
                    </span>
                </td>
                <td>
                    <div class="d-flex gap-1 flex-wrap">
                        <!-- Edit School -->
                        <a href="<?= Helpers::url('superadmin/schools/edit/' . $s->id) ?>" class="btn btn-sm btn-outline-secondary" title="Edit School">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <!-- Grant Plan -->
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#planModal<?= $s->id ?>" title="Assign Plan">
                            <i class="bi bi-credit-card"></i>
                        </button>
                        <!-- Login As -->
                        <form method="POST" action="<?= Helpers::url('superadmin/login-as/' . $s->id) ?>">
                            <?= Helpers::csrfField() ?>
                            <button class="btn btn-sm btn-outline-info" title="Login as school admin"><i class="bi bi-box-arrow-in-right"></i></button>
                        </form>
                        <!-- Suspend / Activate -->
                        <?php if ($s->status === 'active'): ?>
                        <form method="POST" action="<?= Helpers::url('superadmin/suspend/' . $s->id) ?>" onsubmit="return confirm('Suspend this school?')">
                            <?= Helpers::csrfField() ?>
                            <button class="btn btn-sm btn-outline-danger" title="Suspend"><i class="bi bi-slash-circle"></i></button>
                        </form>
                        <?php else: ?>
                        <form method="POST" action="<?= Helpers::url('superadmin/activate/' . $s->id) ?>">
                            <?= Helpers::csrfField() ?>
                            <button class="btn btn-sm btn-outline-success" title="Activate"><i class="bi bi-check-circle"></i></button>
                        </form>
                        <?php endif; ?>
                    </div>

                    <!-- Plan Modal -->
                    <div class="modal fade" id="planModal<?= $s->id ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content" style="border-radius:14px;">
                                <form method="POST" action="<?= Helpers::url('superadmin/grant-plan/' . $s->id) ?>">
                                    <?= Helpers::csrfField() ?>
                                    <div class="modal-header">
                                        <h6 class="modal-title fw-bold">Assign Plan — <?= Helpers::e($s->name) ?></h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" style="font-size:.83rem;">Plan</label>
                                            <select name="plan_id" class="form-select">
                                                <?php foreach ($plans as $p): ?>
                                                <option value="<?= $p->id ?>" <?= ($s->plan_id ?? 0) == $p->id ? 'selected' : '' ?>>
                                                    <?= Helpers::e($p->name) ?> — <?= Helpers::money($p->price_monthly) ?>/mo
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" style="font-size:.83rem;">Duration (months)</label>
                                            <input type="number" name="months" class="form-control" value="12" min="1" max="36">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Apply Plan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($schools)): ?>
            <tr><td colspan="8" class="text-center py-4 text-muted">No schools registered yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
