<?php
// ── Breadcrumb ────────────────────────────────────────────────
$breadcrumb = [['label' => 'Dashboard', 'url' => '']];
?>

<!-- ── Breadcrumb + Header ── -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold" style="color:#1e293b;">Admin Dashboard</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <span class="badge bg-light text-dark border px-3 py-2" style="font-size:.8rem;">
            <i class="bi bi-calendar3 me-1"></i><?= date('l, d M Y') ?>
        </span>
    </div>
</div>

<?php
// Subscription alert banner
$_dsub = Tenant::subscription();
if ($_dsub):
    $_daysLeft = (int) ceil((strtotime($_dsub->end_date) - time()) / 86400);
    if ($_dsub->status === 'expired' || $_daysLeft <= 0):
?>
<div class="alert alert-danger d-flex align-items-center gap-3 mb-4" role="alert">
    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
    <div class="flex-grow-1">
        <strong>Subscription Expired.</strong> Your school's access has been suspended.
    </div>
    <a href="<?= Helpers::url('billing/plans') ?>" class="btn btn-sm btn-danger">Renew Now</a>
</div>
<?php elseif ($_daysLeft <= 14): ?>
<div class="alert alert-warning d-flex align-items-center gap-3 mb-4" role="alert">
    <i class="bi bi-clock-fill fs-5"></i>
    <div class="flex-grow-1">
        <strong><?= $_daysLeft ?> day<?= $_daysLeft !== 1 ? 's' : '' ?> left</strong> on your
        <strong><?= Helpers::e($_dsub->plan_name ?? '') ?></strong> plan.
        Expires <?= Helpers::formatDate($_dsub->end_date) ?>.
    </div>
    <a href="<?= Helpers::url('billing/plans') ?>" class="btn btn-sm btn-warning">Renew Plan</a>
</div>
<?php endif; endif; ?>

<!-- ═══════════════════════════════
     STAT CARDS — Row 1
═══════════════════════════════ -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#ede9fe;">
                <i class="bi bi-people-fill" style="color:#7c3aed;"></i>
            </div>
            <div>
                <div class="stat-value"><?= number_format($totalStudents) ?></div>
                <div class="stat-label">Total Students</div>
                <div class="stat-change">
                    <a href="<?= Helpers::url('students') ?>" style="color:#7c3aed;font-size:.75rem;">
                        View all <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#ccfbf1;">
                <i class="bi bi-person-video3" style="color:#0d9488;"></i>
            </div>
            <div>
                <div class="stat-value"><?= number_format($totalTeachers) ?></div>
                <div class="stat-label">Total Teachers</div>
                <div class="stat-change">
                    <a href="<?= Helpers::url('teachers') ?>" style="color:#0d9488;font-size:.75rem;">
                        View all <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dbeafe;">
                <i class="bi bi-building" style="color:#2563eb;"></i>
            </div>
            <div>
                <div class="stat-value"><?= $totalClasses ?></div>
                <div class="stat-label">Classes</div>
                <div class="stat-change">
                    <a href="<?= Helpers::url('classes') ?>" style="color:#2563eb;font-size:.75rem;">
                        Manage <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef9c3;">
                <i class="bi bi-book-fill" style="color:#ca8a04;"></i>
            </div>
            <div>
                <div class="stat-value"><?= $totalSubjects ?></div>
                <div class="stat-label">Subjects</div>
                <div class="stat-change">
                    <a href="<?= Helpers::url('subjects') ?>" style="color:#ca8a04;font-size:.75rem;">
                        Manage <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════
     STAT CARDS — Row 2 (Finance + Attendance)
═══════════════════════════════ -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dcfce7;">
                <i class="bi bi-cash-stack" style="color:#16a34a;"></i>
            </div>
            <div>
                <div class="stat-value" style="font-size:1.2rem;"><?= Helpers::money((float)($feeStats->total_paid ?? 0)) ?></div>
                <div class="stat-label">Total Collected</div>
                <div class="stat-change" style="color:#16a34a;font-size:.75rem;">
                    Fees paid to date
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fee2e2;">
                <i class="bi bi-exclamation-triangle-fill" style="color:#dc2626;"></i>
            </div>
            <div>
                <div class="stat-value" style="font-size:1.2rem;"><?= Helpers::money((float)($feeStats->total_balance ?? 0)) ?></div>
                <div class="stat-label">Outstanding Balance</div>
                <div class="stat-change">
                    <a href="<?= Helpers::url('fees') ?>" style="color:#dc2626;font-size:.75rem;">
                        <?= ($feeStats->overdue_count ?? 0) ?> overdue <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dcfce7;">
                <i class="bi bi-check-circle-fill" style="color:#16a34a;"></i>
            </div>
            <div>
                <div class="stat-value"><?= $presentToday ?></div>
                <div class="stat-label">Present Today</div>
                <div class="stat-change" style="color:#64748b;font-size:.75rem;"><?= date('d M Y') ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fee2e2;">
                <i class="bi bi-x-circle-fill" style="color:#dc2626;"></i>
            </div>
            <div>
                <div class="stat-value"><?= $absentToday ?></div>
                <div class="stat-label">Absent Today</div>
                <div class="stat-change">
                    <a href="<?= Helpers::url('attendance') ?>" style="color:#dc2626;font-size:.75rem;">
                        View report <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $_planSub = Tenant::subscription(); ?>
<?php if ($_planSub): ?>
<!-- Subscription Info Bar -->
<div class="card mb-4 border-0" style="background:linear-gradient(90deg,#1e1b4b,#312e81);border-radius:12px;">
    <div class="card-body py-3 px-4 d-flex flex-wrap align-items-center gap-3">
        <div class="d-flex align-items-center gap-2 text-white">
            <i class="bi bi-patch-check-fill fs-5 text-warning"></i>
            <span class="fw-semibold"><?= Helpers::e($_planSub->plan_name ?? 'Unknown Plan') ?></span>
            <span class="badge bg-<?= $_planSub->status === 'active' ? 'success' : ($_planSub->status === 'trial' ? 'warning' : 'danger') ?> ms-1">
                <?= ucfirst($_planSub->status) ?>
            </span>
        </div>
        <div class="text-white opacity-75 small d-flex gap-3 flex-wrap">
            <span><i class="bi bi-people me-1"></i>Up to <?= (int)($_planSub->max_students ?? 0) ?> students</span>
            <span><i class="bi bi-calendar3 me-1"></i>Expires <?= Helpers::formatDate($_planSub->end_date) ?></span>
        </div>
        <a href="<?= Helpers::url('billing/plans') ?>" class="btn btn-sm btn-warning ms-auto">
            <i class="bi bi-arrow-up-circle me-1"></i>
            <?= $_planSub->status === 'trial' ? 'Upgrade Plan' : 'Manage Plan' ?>
        </a>
    </div>
</div>
<?php endif; ?>

<!-- ═══════════════════════════════
     CHARTS ROW 1 — Attendance + Fee Donut
═══════════════════════════════ -->
<div class="row g-3 mb-4">
    <!-- Attendance Bar Chart -->
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bar-chart me-2 text-primary"></i>Attendance — Last 7 Days</span>
                <a href="<?= Helpers::url('attendance/report') ?>" class="btn btn-sm btn-outline-secondary" style="font-size:.75rem;">Report</a>
            </div>
            <div class="card-body d-flex align-items-center">
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Fee Collection Donut -->
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-pie-chart me-2 text-success"></i>Fee Collection Status</span>
                <a href="<?= Helpers::url('fees') ?>" class="btn btn-sm btn-outline-secondary" style="font-size:.75rem;">View</a>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <div style="max-width:200px;width:100%;">
                    <canvas id="feeDonutChart"></canvas>
                </div>
                <div class="d-flex gap-3 mt-3 flex-wrap justify-content-center" style="font-size:.78rem;">
                    <span><span style="display:inline-block;width:10px;height:10px;background:#16a34a;border-radius:50%;margin-right:4px;"></span>Collected <?= Helpers::money((float)($feeStats->total_paid ?? 0)) ?></span>
                    <span><span style="display:inline-block;width:10px;height:10px;background:#dc2626;border-radius:50%;margin-right:4px;"></span>Outstanding <?= Helpers::money((float)($feeStats->total_balance ?? 0)) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════
     CHARTS ROW 2 — Monthly Revenue + Subject Performance
═══════════════════════════════ -->
<div class="row g-3 mb-4">
    <!-- Monthly Fee Collection Line -->
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-graph-up me-2 text-success"></i>Monthly Fee Collection — Last 6 Months
            </div>
            <div class="card-body d-flex align-items-center">
                <canvas id="feeLineChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Subject Performance Horizontal Bar -->
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bar-chart-steps me-2 text-purple" style="color:#7c3aed;"></i>Avg Score by Subject</span>
                <a href="<?= Helpers::url('results') ?>" class="btn btn-sm btn-outline-secondary" style="font-size:.75rem;">Results</a>
            </div>
            <div class="card-body d-flex align-items-center">
                <?php if (empty($subjLabels)): ?>
                <div class="text-center text-muted w-100 py-4" style="font-size:.85rem;">
                    <i class="bi bi-bar-chart-line" style="font-size:2rem;opacity:.3;"></i>
                    <p class="mt-2 mb-0">No exam results yet</p>
                </div>
                <?php else: ?>
                <canvas id="subjChart"></canvas>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════
     QUICK ACTIONS
═══════════════════════════════ -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header"><i class="bi bi-lightning me-2 text-warning"></i>Quick Actions</div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <a href="<?= Helpers::url('students/create') ?>" class="btn btn-outline-primary w-100 text-start btn-sm">
                            <i class="bi bi-person-plus me-1"></i>Add Student
                        </a>
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <a href="<?= Helpers::url('teachers/create') ?>" class="btn btn-outline-success w-100 text-start btn-sm">
                            <i class="bi bi-person-video3 me-1"></i>Add Teacher
                        </a>
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <a href="<?= Helpers::url('attendance/mark') ?>" class="btn btn-outline-info w-100 text-start btn-sm">
                            <i class="bi bi-clipboard-check me-1"></i>Attendance
                        </a>
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <a href="<?= Helpers::url('exams/create') ?>" class="btn btn-outline-warning w-100 text-start btn-sm">
                            <i class="bi bi-pencil-square me-1"></i>Create Exam
                        </a>
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <a href="<?= Helpers::url('fees/structures/create') ?>" class="btn btn-outline-danger w-100 text-start btn-sm">
                            <i class="bi bi-credit-card me-1"></i>Fee Structure
                        </a>
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <a href="<?= Helpers::url('students/import') ?>" class="btn btn-outline-secondary w-100 text-start btn-sm">
                            <i class="bi bi-upload me-1"></i>Import Students
                        </a>
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <a href="#" class="btn btn-outline-secondary w-100 text-start btn-sm" data-bs-toggle="modal" data-bs-target="#notifModal">
                            <i class="bi bi-bell me-1"></i>Notify
                        </a>
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <a href="<?= Helpers::url('billing/plans') ?>" class="btn btn-outline-dark w-100 text-start btn-sm">
                            <i class="bi bi-receipt me-1"></i>Subscription
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════
     RECENT STUDENTS + NOTIFICATIONS
═══════════════════════════════ -->
<div class="row g-3">
    <!-- Recent Students -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-people me-2"></i>Recently Added Students</span>
                <a href="<?= Helpers::url('students') ?>" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>ID</th>
                                <th>Class</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentStudents)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">No students yet</td></tr>
                            <?php else: ?>
                            <?php foreach ($recentStudents as $s): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width:32px;height:32px;background:#ede9fe;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#7c3aed;font-weight:600;font-size:.8rem;flex-shrink:0;">
                                            <?= strtoupper(substr($s->full_name, 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div style="font-weight:500;font-size:.85rem;"><?= Helpers::e($s->full_name) ?></div>
                                            <div style="font-size:.73rem;color:#94a3b8;"><?= Helpers::e($s->email) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><code style="font-size:.78rem;"><?= Helpers::e($s->student_id) ?></code></td>
                                <td><?= Helpers::e($s->class_name . ' ' . $s->section) ?></td>
                                <td>
                                    <span class="badge bg-<?= $s->status === 'active' ? 'success' : 'secondary' ?>-subtle text-<?= $s->status === 'active' ? 'success' : 'secondary' ?> border border-<?= $s->status === 'active' ? 'success' : 'secondary' ?>-subtle">
                                        <?= ucfirst($s->status) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= Helpers::url('students/show/' . $s->id) ?>" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Notifications panel -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bell me-2 text-warning"></i>Recent Notifications</span>
                <?php if ($unreadCount > 0): ?>
                    <span class="badge bg-danger"><?= $unreadCount ?></span>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <?php if (empty($notifications)): ?>
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-bell-slash" style="font-size:2rem;opacity:.3;"></i>
                        <p class="mt-2 mb-0" style="font-size:.85rem;">No new notifications</p>
                    </div>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($notifications as $n): ?>
                        <li class="list-group-item border-0 py-3 px-3">
                            <div class="d-flex gap-2">
                                <div style="width:32px;height:32px;border-radius:8px;background:<?= match($n->type) {
                                    'success' => '#dcfce7', 'warning' => '#fef9c3',
                                    'danger'  => '#fee2e2', default   => '#dbeafe'
                                } ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <i class="bi bi-<?= match($n->type) {
                                        'success' => 'check-circle-fill text-success',
                                        'warning' => 'exclamation-triangle-fill text-warning',
                                        'danger'  => 'x-circle-fill text-danger',
                                        default   => 'info-circle-fill text-primary'
                                    } ?>" style="font-size:.85rem;"></i>
                                </div>
                                <div>
                                    <div style="font-size:.83rem;font-weight:600;"><?= Helpers::e($n->title) ?></div>
                                    <div style="font-size:.75rem;color:#64748b;"><?= Helpers::truncate($n->message, 60) ?></div>
                                    <div style="font-size:.7rem;color:#94a3b8;"><?= Helpers::formatDatetime($n->created_at) ?></div>
                                </div>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="p-2 border-top text-center">
                        <a href="<?= Helpers::url('notifications') ?>" style="font-size:.8rem;" class="text-decoration-none text-primary">
                            View all notifications <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ── Recent Payments ── -->
<?php if (!empty($recentPayments)): ?>
<div class="row g-3 mt-0">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-cash-stack me-2 text-success"></i>Recent Payments</span>
                <a href="<?= Helpers::url('fees') ?>" class="btn btn-sm btn-outline-success">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr><th>Student</th><th>Amount</th><th>Method</th><th>Date</th><th>Reference</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentPayments as $p): ?>
                            <tr>
                                <td style="font-weight:500;"><?= Helpers::e($p->student_name) ?></td>
                                <td class="text-success fw-semibold"><?= Helpers::money($p->amount) ?></td>
                                <td><span class="badge bg-light text-dark border"><?= ucfirst(str_replace('_', ' ', $p->payment_method)) ?></span></td>
                                <td><?= Helpers::formatDate($p->payment_date) ?></td>
                                <td><code style="font-size:.75rem;"><?= Helpers::e($p->transaction_ref ?: 'N/A') ?></code></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ── Send Notification Modal ── -->
<div class="modal fade" id="notifModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow" style="border-radius:16px;">
            <form method="POST" action="<?= Helpers::url('notifications/send') ?>">
                <?= Helpers::csrfField() ?>
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-bell me-2"></i>Send Notification</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Send To</label>
                        <select class="form-select" name="role_target" required>
                            <option value="all">Everyone</option>
                            <option value="teacher">All Teachers</option>
                            <option value="student">All Students</option>
                            <option value="parent">All Parents</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Title</label>
                        <input type="text" class="form-control" name="title" required maxlength="150" placeholder="Notification title">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Message</label>
                        <textarea class="form-control" name="message" rows="4" required placeholder="Write your message here..."></textarea>
                    </div>
                    <div class="mb-1">
                        <label class="form-label fw-semibold">Type</label>
                        <select class="form-select" name="type">
                            <option value="info">Info</option>
                            <option value="success">Success</option>
                            <option value="warning">Warning</option>
                            <option value="danger">Urgent</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-send me-1"></i>Send</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const chartDefaults = {
    responsive: true,
    maintainAspectRatio: true,
    plugins: { legend: { labels: { font: { size: 12 }, boxWidth: 12 } } }
};

// ── Attendance Bar ────────────────────────────────────────
new Chart(document.getElementById('attendanceChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($chartDays) ?>,
        datasets: [
            { label:'Present', data:<?= json_encode($chartPresent) ?>, backgroundColor:'rgba(22,163,74,.75)', borderRadius:5 },
            { label:'Absent',  data:<?= json_encode($chartAbsent)  ?>, backgroundColor:'rgba(220,38,38,.75)', borderRadius:5 }
        ]
    },
    options: { ...chartDefaults, scales: {
        y: { beginAtZero:true, grid:{ color:'rgba(0,0,0,.05)' }, ticks:{ precision:0 } },
        x: { grid:{ display:false } }
    }}
});

// ── Fee Collection Donut ──────────────────────────────────
new Chart(document.getElementById('feeDonutChart'), {
    type: 'doughnut',
    data: {
        labels: ['Collected','Outstanding'],
        datasets: [{
            data: [<?= (float)($feeStats->total_paid ?? 0) ?>, <?= max(0, (float)($feeStats->total_balance ?? 0)) ?>],
            backgroundColor: ['#16a34a','#dc2626'],
            hoverOffset: 6,
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: true,
        cutout: '68%',
        plugins: { legend: { display: false }, tooltip: { callbacks: {
            label: ctx => ' GH₵ ' + ctx.parsed.toLocaleString(undefined,{minimumFractionDigits:2})
        }}}
    }
});

// ── Monthly Fee Collection Line ───────────────────────────
new Chart(document.getElementById('feeLineChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode($feeMonths) ?>,
        datasets: [{
            label: 'Collected (GH₵)',
            data:  <?= json_encode($feeCollected) ?>,
            fill: true,
            borderColor: '#16a34a',
            backgroundColor: 'rgba(22,163,74,.1)',
            tension: 0.4,
            pointBackgroundColor: '#16a34a',
            pointRadius: 4,
            borderWidth: 2,
        }]
    },
    options: { ...chartDefaults, scales: {
        y: { beginAtZero:true, grid:{ color:'rgba(0,0,0,.05)' }, ticks:{ callback: v => 'GH₵'+v.toLocaleString() } },
        x: { grid:{ display:false } }
    }}
});

// ── Subject Performance Horizontal Bar ────────────────────
<?php if (!empty($subjLabels)): ?>
new Chart(document.getElementById('subjChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($subjLabels) ?>,
        datasets: [{
            label: 'Avg %',
            data:  <?= json_encode($subjAvg) ?>,
            backgroundColor: <?= json_encode(array_map(fn($v) => $v >= 70 ? 'rgba(22,163,74,.75)' : ($v >= 50 ? 'rgba(234,179,8,.75)' : 'rgba(220,38,38,.75)'), $subjAvg)) ?>,
            borderRadius: 5,
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true, maintainAspectRatio: true,
        plugins: { legend: { display:false } },
        scales: {
            x: { beginAtZero:true, max:100, grid:{ color:'rgba(0,0,0,.05)' }, ticks:{ callback: v => v+'%' } },
            y: { grid:{ display:false }, ticks:{ font:{ size:11 } } }
        }
    }
});
<?php endif; ?>
</script>
