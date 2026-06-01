<?php $pageTitle = 'Teacher Dashboard'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold" style="color:#1e293b;">
            Good <?= date('G') < 12 ? 'Morning' : (date('G') < 17 ? 'Afternoon' : 'Evening') ?>,
            <?= Helpers::e(explode(' ', Auth::name())[0]) ?> &#128075;
        </h4>
        <p class="text-muted mb-0" style="font-size:.87rem;"><?= date('l, d F Y') ?></p>
    </div>
</div>

<!-- ── Stats ── -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#ccfbf1;"><i class="bi bi-building" style="color:#0d9488;"></i></div>
            <div>
                <div class="stat-value"><?= count($myClasses) ?></div>
                <div class="stat-label">My Classes</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dbeafe;"><i class="bi bi-book" style="color:#2563eb;"></i></div>
            <div>
                <div class="stat-value"><?= count($mySubjects) ?></div>
                <div class="stat-label">Subjects</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dcfce7;"><i class="bi bi-clipboard-check" style="color:#16a34a;"></i></div>
            <div>
                <div class="stat-value"><?= $markedToday ?></div>
                <div class="stat-label">Marked Today</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef9c3;"><i class="bi bi-pencil-square" style="color:#ca8a04;"></i></div>
            <div>
                <div class="stat-value"><?= count($upcomingExams) ?></div>
                <div class="stat-label">Upcoming Exams</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Today's Schedule -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-clock me-2 text-primary"></i>Today's Schedule</div>
            <div class="card-body p-0">
                <?php if (empty($todaySlots)): ?>
                    <div class="text-center text-muted py-5"><i class="bi bi-calendar-x" style="font-size:2rem;opacity:.3;"></i><p class="mt-2 mb-0">No classes today</p></div>
                <?php else: ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($todaySlots as $slot): ?>
                    <li class="list-group-item border-0 d-flex align-items-center gap-3 py-3">
                        <div class="text-center" style="min-width:52px;">
                            <div style="font-size:.75rem;font-weight:700;color:#0d9488;"><?= substr($slot->start_time, 0, 5) ?></div>
                            <div style="font-size:.65rem;color:#94a3b8;">to <?= substr($slot->end_time, 0, 5) ?></div>
                        </div>
                        <div style="width:3px;height:36px;background:#0d9488;border-radius:3px;"></div>
                        <div>
                            <div style="font-weight:500;font-size:.875rem;"><?= Helpers::e($slot->subject_name) ?></div>
                            <div style="font-size:.77rem;color:#64748b;"><?= Helpers::e($slot->class_name . ' ' . $slot->section) ?> | Room: <?= Helpers::e($slot->room ?: 'N/A') ?></div>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- My Classes -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-people me-2"></i>My Classes</span>
                <a href="<?= Helpers::url('attendance/mark') ?>" class="btn btn-sm btn-primary">Mark Attendance</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($myClasses)): ?>
                    <div class="text-center text-muted py-5"><i class="bi bi-building-x" style="font-size:2rem;opacity:.3;"></i><p class="mt-2 mb-0">No classes assigned yet</p></div>
                <?php else: ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($myClasses as $cls): ?>
                    <li class="list-group-item border-0 d-flex align-items-center justify-content-between py-3 px-3">
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:36px;height:36px;background:#ccfbf1;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#0d9488;font-size:1rem;">
                                <i class="bi bi-building"></i>
                            </div>
                            <div>
                                <div style="font-weight:500;font-size:.875rem;"><?= Helpers::e($cls->class_name . ' ' . $cls->section) ?></div>
                                <div style="font-size:.75rem;color:#64748b;"><?= $cls->student_count ?> students</div>
                            </div>
                        </div>
                        <a href="<?= Helpers::url('attendance/mark?class_id=' . $cls->id) ?>" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-clipboard-check me-1"></i>Attend
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Upcoming Exams -->
    <?php if (!empty($upcomingExams)): ?>
    <div class="col-12">
        <div class="card">
            <div class="card-header"><i class="bi bi-pencil-square me-2 text-warning"></i>Upcoming Exams</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead><tr><th>Exam</th><th>Subject</th><th>Class</th><th>Date</th><th>Total Marks</th><th>Action</th></tr></thead>
                        <tbody>
                            <?php foreach ($upcomingExams as $e): ?>
                            <tr>
                                <td style="font-weight:500;"><?= Helpers::e($e->exam_name) ?></td>
                                <td><?= Helpers::e($e->subject_name) ?></td>
                                <td><?= Helpers::e($e->class_name) ?></td>
                                <td><?= Helpers::formatDate($e->exam_date) ?></td>
                                <td><?= $e->total_marks ?></td>
                                <td>
                                    <a href="<?= Helpers::url('results/enter/' . $e->id) ?>" class="btn btn-sm btn-outline-primary">Enter Marks</a>
                                </td>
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
