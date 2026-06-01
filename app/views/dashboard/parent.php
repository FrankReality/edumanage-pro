<?php $pageTitle = 'Parent Dashboard'; ?>

<div class="mb-4">
    <h4 class="mb-1 fw-bold" style="color:#1e293b;">Parent Overview</h4>
    <p class="text-muted mb-0" style="font-size:.87rem;">Monitor your child's academic progress</p>
</div>

<?php if (empty($children)): ?>
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-person-x" style="font-size:3rem;color:#cbd5e1;"></i>
        <h5 class="mt-3">No children linked to your account</h5>
        <p class="text-muted">Please contact the school administrator to link your child's account.</p>
    </div>
</div>
<?php else: ?>

<div class="row g-3">
    <?php foreach ($children as $child):
        $stats = $childStats[$child->id];
    ?>
    <div class="col-md-6">
        <div class="card">
            <!-- Child header -->
            <div class="card-header" style="background:linear-gradient(135deg,#431407,#7c2d12);color:#fff;border-radius:14px 14px 0 0 !important;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:44px;height:44px;background:rgba(255,255,255,.2);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.2rem;font-weight:700;">
                        <?= strtoupper(substr($child->full_name, 0, 1)) ?>
                    </div>
                    <div>
                        <div style="font-weight:700;"><?= Helpers::e($child->full_name) ?></div>
                        <div style="font-size:.78rem;opacity:.8;"><?= Helpers::e($child->class_name . ' ' . $child->section) ?></div>
                    </div>
                    <span class="badge ms-auto" style="background:rgba(255,255,255,.2);">
                        <?= Helpers::e($child->student_id) ?>
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-2 mb-3">
                    <div class="col-4 text-center p-2" style="background:#f8fafc;border-radius:10px;">
                        <div style="font-size:1.2rem;font-weight:700;color:#0d9488;"><?= $stats['att_percent'] ?></div>
                        <div style="font-size:.72rem;color:#64748b;">Attendance</div>
                    </div>
                    <div class="col-4 text-center p-2" style="background:#f8fafc;border-radius:10px;">
                        <div style="font-size:1.2rem;font-weight:700;color:<?= $stats['balance'] > 0 ? '#dc2626' : '#16a34a' ?>;">
                            <?= $stats['balance'] > 0 ? Helpers::money($stats['balance']) : 'Paid' ?>
                        </div>
                        <div style="font-size:.72rem;color:#64748b;">Fee Balance</div>
                    </div>
                    <div class="col-4 text-center p-2" style="background:#f8fafc;border-radius:10px;">
                        <?php if ($stats['last_result']): ?>
                        <div style="font-size:1.2rem;font-weight:700;color:#7c3aed;"><?= $stats['last_result']->grade ?? '—' ?></div>
                        <div style="font-size:.72rem;color:#64748b;">Last Grade</div>
                        <?php else: ?>
                        <div style="font-size:1.2rem;font-weight:700;color:#94a3b8;">—</div>
                        <div style="font-size:.72rem;color:#64748b;">No results</div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($stats['last_result']): ?>
                <div class="p-2 rounded-3 mb-3" style="background:#f8fafc;font-size:.8rem;">
                    <strong>Last exam:</strong> <?= Helpers::e($stats['last_result']->exam_name) ?>
                    — <?= Helpers::e($stats['last_result']->subject_name) ?>
                    — Score: <?= $stats['last_result']->marks ?>
                </div>
                <?php endif; ?>

                <div class="d-flex gap-2">
                    <a href="<?= Helpers::url('parent/results/' . $child->id) ?>" class="btn btn-sm btn-outline-primary flex-fill">
                        <i class="bi bi-bar-chart-line me-1"></i>Results
                    </a>
                    <a href="<?= Helpers::url('parent/attendance/' . $child->id) ?>" class="btn btn-sm btn-outline-success flex-fill">
                        <i class="bi bi-calendar-check me-1"></i>Attendance
                    </a>
                    <a href="<?= Helpers::url('parent/fees') ?>" class="btn btn-sm btn-outline-<?= $stats['balance'] > 0 ? 'danger' : 'secondary' ?> flex-fill">
                        <i class="bi bi-credit-card me-1"></i>Fees
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
