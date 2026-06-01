<?php $pageTitle = 'Platform Dashboard'; ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1e293b;">Platform Overview</h4>
        <p class="text-muted mb-0" style="font-size:.87rem;">All schools, users and activity across <?= APP_NAME ?></p>
    </div>
    <a href="<?= Helpers::url('school/register') ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-building-add me-1"></i>Add School
    </a>
</div>

<!-- Stat cards row 1 -->
<div class="row g-3 mb-3">
    <div class="col-6 col-sm-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eff6ff;"><i class="bi bi-building" style="color:#1d4ed8;"></i></div>
            <div>
                <div class="stat-value"><?= $totalSchools ?></div>
                <div class="stat-label">Total Schools</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-sm-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#f0fdf4;"><i class="bi bi-check-circle" style="color:#16a34a;"></i></div>
            <div>
                <div class="stat-value"><?= $activeSchools ?></div>
                <div class="stat-label">Active Schools</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-sm-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#f5f3ff;"><i class="bi bi-people" style="color:#7c3aed;"></i></div>
            <div>
                <div class="stat-value"><?= $totalStudents ?></div>
                <div class="stat-label">Students</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-sm-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fff7ed;"><i class="bi bi-person-video3" style="color:#ea580c;"></i></div>
            <div>
                <div class="stat-value"><?= $totalTeachers ?></div>
                <div class="stat-label">Teachers</div>
            </div>
        </div>
    </div>
</div>

<!-- Stat cards row 2 -->
<div class="row g-3 mb-4">
    <div class="col-6 col-sm-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fdf2f8;"><i class="bi bi-person-heart" style="color:#db2777;"></i></div>
            <div>
                <div class="stat-value"><?= $totalParents ?></div>
                <div class="stat-label">Parents</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-sm-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#f0fdf4;"><i class="bi bi-currency-exchange" style="color:#059669;"></i></div>
            <div>
                <div class="stat-value"><?= Helpers::money($totalRevenue) ?></div>
                <div class="stat-label">Total Fees Collected</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-sm-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eff6ff;"><i class="bi bi-receipt" style="color:#2563eb;"></i></div>
            <div>
                <div class="stat-value"><?= $activeSubs ?></div>
                <div class="stat-label">Active Subscriptions</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-sm-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fefce8;"><i class="bi bi-exclamation-triangle" style="color:#ca8a04;"></i></div>
            <div>
                <div class="stat-value"><?= $expiringSoon ?></div>
                <div class="stat-label">Expiring in 14 days</div>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════
     CHARTS ROW
═══════════════════════════════ -->
<div class="row g-4 mb-4">
    <!-- Subscription Status Donut -->
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-pie-chart me-2 text-primary"></i>Subscription Status</div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <div style="max-width:180px;width:100%;">
                    <canvas id="subDonut"></canvas>
                </div>
                <div class="mt-3 d-flex flex-column gap-1" style="font-size:.75rem;">
                    <span><span style="display:inline-block;width:10px;height:10px;background:#16a34a;border-radius:2px;margin-right:5px;"></span>Active: <?= $subActive ?></span>
                    <span><span style="display:inline-block;width:10px;height:10px;background:#f59e0b;border-radius:2px;margin-right:5px;"></span>Trial: <?= $subTrial ?></span>
                    <span><span style="display:inline-block;width:10px;height:10px;background:#dc2626;border-radius:2px;margin-right:5px;"></span>Expired: <?= $subExpired ?></span>
                    <span><span style="display:inline-block;width:10px;height:10px;background:#94a3b8;border-radius:2px;margin-right:5px;"></span>No Sub: <?= $subSuspended ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly School Signups -->
    <div class="col-sm-6 col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-building-add me-2 text-success"></i>New Schools / Month</div>
            <div class="card-body d-flex align-items-center">
                <canvas id="signupChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Monthly Subscription Revenue -->
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-graph-up-arrow me-2 text-warning"></i>Subscription Revenue / Month</div>
            <div class="card-body d-flex align-items-center">
                <canvas id="revChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Schools table -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-building me-2 text-primary"></i>Schools</span>
                <a href="<?= Helpers::url('superadmin/schools') ?>" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>School</th><th>Plan</th><th>Students</th><th>Status</th><th>Expires</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach (array_slice($schools, 0, 8) as $s):
                        $expired = $s->end_date && $s->end_date < date('Y-m-d');
                        $expiring14 = $s->end_date && !$expired && $s->end_date <= date('Y-m-d', strtotime('+14 days'));
                    ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?= Helpers::e($s->name) ?></div>
                            <small class="text-muted"><?= Helpers::e($s->email) ?></small>
                        </td>
                        <td><small><?= Helpers::e($s->plan_name ?? 'None') ?></small></td>
                        <td><?= $s->student_count ?></td>
                        <td>
                            <span class="badge bg-<?= $s->status === 'active' ? 'success' : 'danger' ?>">
                                <?= ucfirst($s->status) ?>
                            </span>
                        </td>
                        <td class="small <?= $expired ? 'text-danger' : ($expiring14 ? 'text-warning' : '') ?>">
                            <?= $s->end_date ? Helpers::formatDate($s->end_date) : '—' ?>
                        </td>
                        <td>
                            <form method="POST" action="<?= Helpers::url('superadmin/login-as/' . $s->id) ?>" class="d-inline">
                                <?= Helpers::csrfField() ?>
                                <button class="btn btn-sm btn-outline-info" title="Login as admin"><i class="bi bi-box-arrow-in-right"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Quick actions + plan breakdown -->
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-lightning me-2 text-warning"></i>Quick Actions</div>
            <div class="card-body p-3 d-grid gap-2">
                <a href="<?= Helpers::url('school/register') ?>" class="btn btn-outline-primary btn-sm text-start">
                    <i class="bi bi-building-add me-2"></i>Register New School
                </a>
                <a href="<?= Helpers::url('superadmin/users') ?>" class="btn btn-outline-secondary btn-sm text-start">
                    <i class="bi bi-people me-2"></i>View All Users
                </a>
                <a href="<?= Helpers::url('superadmin/parents') ?>" class="btn btn-outline-secondary btn-sm text-start">
                    <i class="bi bi-person-heart me-2"></i>View All Parents
                </a>
                <a href="<?= Helpers::url('notifications/send') ?>" class="btn btn-outline-success btn-sm text-start">
                    <i class="bi bi-whatsapp me-2"></i>Send Broadcast
                </a>
                <a href="<?= Helpers::url('settings') ?>" class="btn btn-outline-secondary btn-sm text-start">
                    <i class="bi bi-gear me-2"></i>Platform Settings
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="bi bi-layers me-2 text-primary"></i>Plans in Use</div>
            <div class="card-body p-3">
                <?php foreach ($plans as $p): ?>
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span style="font-size:.85rem;"><?= Helpers::e($p->name) ?></span>
                    <span class="badge bg-primary"><?= $p->school_count ?? 0 ?> schools</span>
                </div>
                <?php endforeach; ?>
                <?php if (empty($plans)): ?>
                <p class="text-muted mb-0" style="font-size:.85rem;">No plans configured</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
// ── Subscription Status Donut ─────────────────────────────
new Chart(document.getElementById('subDonut'), {
    type: 'doughnut',
    data: {
        labels: ['Active','Trial','Expired','No Sub'],
        datasets: [{
            data: [<?= (int)$subActive ?>, <?= (int)$subTrial ?>, <?= (int)$subExpired ?>, <?= (int)$subSuspended ?>],
            backgroundColor: ['#16a34a','#f59e0b','#dc2626','#94a3b8'],
            borderWidth: 2, borderColor: '#fff', hoverOffset: 5
        }]
    },
    options: {
        cutout: '65%', responsive: true, maintainAspectRatio: true,
        plugins: { legend: { display: false } }
    }
});

// ── New Schools Per Month ─────────────────────────────────
new Chart(document.getElementById('signupChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($signupLabels) ?>,
        datasets: [{
            label: 'New Schools',
            data:  <?= json_encode($signupCounts) ?>,
            backgroundColor: 'rgba(29,78,216,.7)',
            borderRadius: 5
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero:true, ticks:{ precision:0 }, grid:{ color:'rgba(0,0,0,.05)' } },
            x: { grid:{ display:false } }
        }
    }
});

// ── Monthly Subscription Revenue ──────────────────────────
new Chart(document.getElementById('revChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode($revLabels) ?>,
        datasets: [{
            label: 'Revenue (GH₵)',
            data:  <?= json_encode($revAmounts) ?>,
            fill: true,
            borderColor: '#f59e0b',
            backgroundColor: 'rgba(245,158,11,.1)',
            tension: 0.4,
            pointBackgroundColor: '#f59e0b',
            pointRadius: 4,
            borderWidth: 2
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: true,
        plugins: { legend: { display:false } },
        scales: {
            y: { beginAtZero:true, grid:{ color:'rgba(0,0,0,.05)' }, ticks:{ callback: v => 'GH₵'+v.toLocaleString() } },
            x: { grid:{ display:false } }
        }
    }
});
</script>
