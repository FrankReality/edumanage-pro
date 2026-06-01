<?php $pageTitle = 'Student Dashboard'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold" style="color:#1e293b;">
            Welcome, <?= Helpers::e(explode(' ', Auth::name())[0]) ?>! &#127891;
        </h4>
        <p class="text-muted mb-0" style="font-size:.87rem;">
            <?= Helpers::e($student->class_name . ' ' . $student->section) ?> |
            <?= Helpers::e($student->year_label) ?> |
            ID: <code><?= Helpers::e($student->student_id) ?></code>
        </p>
    </div>
</div>

<!-- ── Stat Cards ── -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dbeafe;"><i class="bi bi-calendar-check" style="color:#2563eb;"></i></div>
            <div>
                <div class="stat-value"><?= Helpers::attendancePercent($attPresent, $attTotal) ?></div>
                <div class="stat-label">Attendance</div>
                <div style="font-size:.75rem;color:#64748b;"><?= $attPresent ?> / <?= $attTotal ?> days</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#ede9fe;"><i class="bi bi-bar-chart-line" style="color:#7c3aed;"></i></div>
            <div>
                <div class="stat-value"><?= count($recentResults) ?></div>
                <div class="stat-label">Exam Results</div>
                <div style="font-size:.75rem;"><a href="<?= Helpers::url('results/student/'.Auth::id()) ?>" style="color:#7c3aed;">View all</a></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:<?= count($pendingFees) > 0 ? '#fee2e2' : '#dcfce7'; ?>;"><i class="bi bi-credit-card" style="color:<?= count($pendingFees) > 0 ? '#dc2626' : '#16a34a'; ?>;"></i></div>
            <div>
                <div class="stat-value"><?= count($pendingFees) ?></div>
                <div class="stat-label">Pending Fees</div>
                <div style="font-size:.75rem;"><a href="<?= Helpers::url('fees/student/'.Auth::id()) ?>" style="color:<?= count($pendingFees) > 0 ? '#dc2626' : '#16a34a'; ?>;">View fees</a></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef9c3;"><i class="bi bi-clock" style="color:#ca8a04;"></i></div>
            <div>
                <div class="stat-value"><?= count($todaySlots) ?></div>
                <div class="stat-label">Classes Today</div>
                <div style="font-size:.75rem;color:#64748b;"><?= date('l') ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Today's Timetable -->
    <div class="col-md-5">
        <div class="card">
            <div class="card-header"><i class="bi bi-calendar3 me-2 text-primary"></i>Today's Classes</div>
            <div class="card-body p-0">
                <?php if (empty($todaySlots)): ?>
                    <div class="text-center text-muted py-5"><i class="bi bi-emoji-smile" style="font-size:2rem;opacity:.3;"></i><p class="mt-2 mb-0">No classes today — enjoy your day!</p></div>
                <?php else: ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($todaySlots as $slot): ?>
                    <li class="list-group-item border-0 d-flex align-items-center gap-3 py-3">
                        <div class="text-center" style="min-width:52px;">
                            <div style="font-size:.75rem;font-weight:700;color:#2563eb;"><?= substr($slot->start_time, 0, 5) ?></div>
                            <div style="font-size:.65rem;color:#94a3b8;">to <?= substr($slot->end_time, 0, 5) ?></div>
                        </div>
                        <div style="width:3px;height:36px;background:#2563eb;border-radius:3px;"></div>
                        <div>
                            <div style="font-weight:500;font-size:.875rem;"><?= Helpers::e($slot->subject_name) ?></div>
                            <div style="font-size:.77rem;color:#64748b;">
                                <?= Helpers::e($slot->teacher_name) ?> | Room: <?= Helpers::e($slot->room ?: 'TBA') ?>
                            </div>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent Results -->
    <div class="col-md-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bar-chart-line me-2"></i>Recent Results</span>
                <a href="<?= Helpers::url('results/student/'.Auth::id()) ?>" class="btn btn-sm btn-outline-primary">All Results</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentResults)): ?>
                    <div class="text-center text-muted py-5"><i class="bi bi-journal-x" style="font-size:2rem;opacity:.3;"></i><p class="mt-2 mb-0">No results yet</p></div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead><tr><th>Exam</th><th>Subject</th><th>Score</th><th>Grade</th></tr></thead>
                        <tbody>
                            <?php foreach ($recentResults as $r): ?>
                            <tr>
                                <td style="font-weight:500;font-size:.83rem;"><?= Helpers::e($r->exam_name) ?></td>
                                <td style="font-size:.83rem;"><?= Helpers::e($r->subject_name) ?></td>
                                <td><?= $r->marks ?> / <?= $r->total_marks ?></td>
                                <td>
                                    <?php $g = $r->grade ?: Helpers::calculateGrade($r->marks, $r->total_marks); ?>
                                    <span class="badge bg-<?= in_array($g, ['A+','A','B+']) ? 'success' : (in_array($g, ['B','C+','C']) ? 'warning' : 'danger') ?>">
                                        <?= $g ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Pending Fees -->
    <?php if (!empty($pendingFees)): ?>
    <div class="col-12">
        <div class="card border-danger" style="border:1.5px solid #fee2e2 !important;">
            <div class="card-header" style="background:#fef2f2;color:#b91c1c;">
                <i class="bi bi-exclamation-triangle me-2"></i>Pending Fee Payments
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead><tr><th>Fee Type</th><th>Amount Due</th><th>Amount Paid</th><th>Balance</th><th>Status</th><th>Action</th></tr></thead>
                        <tbody>
                            <?php foreach ($pendingFees as $f): ?>
                            <tr>
                                <td style="font-weight:500;"><?= Helpers::e($f->fee_type) ?></td>
                                <td><?= Helpers::money($f->amount_due) ?></td>
                                <td class="text-success"><?= Helpers::money($f->amount_paid) ?></td>
                                <td class="text-danger fw-semibold"><?= Helpers::money($f->balance) ?></td>
                                <td><span class="badge bg-<?= $f->status === 'overdue' ? 'danger' : 'warning' ?>"><?= ucfirst($f->status) ?></span></td>
                                <td><a href="<?= Helpers::url('fees/invoice/' . $f->id) ?>" class="btn btn-sm btn-outline-danger">Pay Now</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
