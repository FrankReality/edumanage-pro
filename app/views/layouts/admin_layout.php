<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? Helpers::e($pageTitle) . ' — ' : '' ?><?= APP_NAME ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-w:      260px;
            --sidebar-bg:     #1e1b4b;
            --sidebar-hover:  #312e81;
            --sidebar-active: #4f46e5;
            --sidebar-text:   #c7d2fe;
            --topbar-h:       60px;
            --primary:        #4f46e5;
            --primary-lt:     #ede9fe;
            --body-bg:        #f1f5f9;
            --card-shadow:    0 2px 12px rgba(0,0,0,.07);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--body-bg);
            margin: 0;
            overflow-x: hidden;
        }

        /* ═══════════════════════════════
           SIDEBAR
        ═══════════════════════════════ */
        #sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            z-index: 1040;
            transition: transform .3s ease;
            overflow-y: auto;
            overflow-x: hidden;
        }
        #sidebar::-webkit-scrollbar { width: 4px; }
        #sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.15); border-radius: 4px; }

        /* Logo */
        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,.08);
            text-decoration: none;
        }
        .sidebar-logo-icon {
            width: 40px; height: 40px;
            background: var(--sidebar-active);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; color: #fff;
            flex-shrink: 0;
        }
        .sidebar-logo-text { color: #fff; font-size: 1rem; font-weight: 700; line-height: 1.2; }
        .sidebar-logo-sub  { color: var(--sidebar-text); font-size: .72rem; font-weight: 400; }

        /* Section labels */
        .sidebar-section {
            color: rgba(199,210,254,.4);
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            padding: 18px 20px 6px;
        }

        /* Nav links */
        .sidebar-nav { list-style: none; margin: 0; padding: 0 8px; }
        .sidebar-nav li a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--sidebar-text);
            text-decoration: none;
            padding: 9px 14px;
            border-radius: 8px;
            font-size: .875rem;
            transition: background .18s, color .18s;
            white-space: nowrap;
        }
        .sidebar-nav li a i { font-size: 1.05rem; width: 20px; text-align: center; flex-shrink: 0; }
        .sidebar-nav li a:hover  { background: var(--sidebar-hover); color: #fff; }
        .sidebar-nav li a.active { background: var(--sidebar-active); color: #fff; }

        /* Badge in sidebar */
        .sidebar-nav .badge { font-size: .7rem; padding: 2px 7px; border-radius: 20px; margin-left: auto; }

        /* User card at bottom */
        .sidebar-user {
            margin-top: auto;
            padding: 14px 16px;
            border-top: 1px solid rgba(255,255,255,.08);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar-avatar {
            width: 36px; height: 36px;
            background: var(--sidebar-active);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            flex-shrink: 0;
        }
        .sidebar-user-name  { color: #fff; font-size: .82rem; font-weight: 600; }
        .sidebar-user-role  { color: var(--sidebar-text); font-size: .7rem; }
        .sidebar-user-links { margin-left: auto; display: flex; gap: 4px; }
        .sidebar-user-links a {
            color: var(--sidebar-text); font-size: 1rem;
            padding: 4px; border-radius: 6px; transition: color .15s;
        }
        .sidebar-user-links a:hover { color: #fff; }

        /* ═══════════════════════════════
           MAIN CONTENT WRAPPER
        ═══════════════════════════════ */
        #main-wrapper {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left .3s ease;
        }

        /* ═══════════════════════════════
           TOPBAR
        ═══════════════════════════════ */
        #topbar {
            position: sticky;
            top: 0;
            height: var(--topbar-h);
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            padding: 0 24px;
            gap: 12px;
            z-index: 1030;
            box-shadow: 0 1px 4px rgba(0,0,0,.05);
        }
        .topbar-toggle {
            background: none; border: none;
            font-size: 1.3rem; color: #64748b;
            cursor: pointer; padding: 4px 6px;
            border-radius: 6px;
            display: none;
        }
        .topbar-title { font-size: 1rem; font-weight: 600; color: #1e293b; }
        .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 8px; }

        /* Notification bell */
        .topbar-icon-btn {
            position: relative;
            width: 38px; height: 38px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: #64748b;
            text-decoration: none;
            font-size: 1.1rem;
            transition: background .15s;
        }
        .topbar-icon-btn:hover { background: var(--primary-lt); color: var(--primary); }
        .topbar-badge {
            position: absolute; top: -4px; right: -4px;
            background: #ef4444; color: #fff;
            font-size: .6rem; font-weight: 700;
            min-width: 16px; height: 16px;
            border-radius: 99px;
            display: flex; align-items: center; justify-content: center;
            padding: 0 3px;
        }

        /* User dropdown in topbar */
        .topbar-user {
            display: flex; align-items: center; gap: 8px;
            padding: 4px 10px 4px 6px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            cursor: pointer;
            background: #fff;
            transition: background .15s;
        }
        .topbar-user:hover { background: #f8fafc; }
        .topbar-user-avatar {
            width: 32px; height: 32px;
            background: var(--primary);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: .85rem; font-weight: 600;
        }
        .topbar-user-name { font-size: .82rem; font-weight: 600; color: #1e293b; }
        .topbar-user-role { font-size: .7rem; color: #94a3b8; text-transform: capitalize; }

        /* ═══════════════════════════════
           PAGE CONTENT
        ═══════════════════════════════ */
        #page-content {
            padding: 24px;
            flex: 1;
        }

        /* ── Cards ── */
        .card {
            border: none;
            border-radius: 14px;
            box-shadow: var(--card-shadow);
        }
        .card-header {
            background: #fff;
            border-bottom: 1px solid #f1f5f9;
            border-radius: 14px 14px 0 0 !important;
            padding: 16px 20px;
            font-weight: 600;
            font-size: .9rem;
            color: #1e293b;
        }

        /* ── Stat cards ── */
        .stat-card {
            border-radius: 14px;
            padding: 20px 22px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--card-shadow);
            background: #fff;
        }
        .stat-icon {
            width: 52px; height: 52px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }
        .stat-card .stat-value { font-size: 1.75rem; font-weight: 700; line-height: 1; color: #1e293b; }
        .stat-card .stat-label { font-size: .8rem; color: #64748b; margin-top: 2px; }
        .stat-card .stat-change { font-size: .75rem; margin-top: 4px; }

        /* ── Tables ── */
        .table { font-size: .875rem; }
        .table thead th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            border-bottom: 1px solid #e2e8f0;
            padding: 10px 16px;
            white-space: nowrap;
        }
        .table tbody td { padding: 12px 16px; vertical-align: middle; color: #334155; }
        .table tbody tr:hover { background: #f8fafc; }
        .table tbody tr:last-child td { border-bottom: none; }

        /* ── Badges ── */
        .badge { font-size: .73rem; padding: 4px 10px; border-radius: 20px; font-weight: 600; }

        /* ── Breadcrumb ── */
        .breadcrumb { font-size: .82rem; }
        .breadcrumb-item + .breadcrumb-item::before { color: #94a3b8; }
        .breadcrumb-item a { color: #64748b; text-decoration: none; }
        .breadcrumb-item a:hover { color: var(--primary); }
        .breadcrumb-item.active { color: #1e293b; font-weight: 500; }

        /* ── Buttons ── */
        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }
        .btn-primary:hover { background: #4338ca; border-color: #4338ca; }
        .btn-sm { font-size: .78rem; padding: 5px 12px; }

        /* ── Overlay when sidebar open on mobile ── */
        #sidebar-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,.45);
            z-index: 1035;
        }

        /* ═══════════════════════════════
           RESPONSIVE
        ═══════════════════════════════ */
        @media (max-width: 991px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.open { transform: translateX(0); }
            #main-wrapper { margin-left: 0; }
            .topbar-toggle { display: flex; }
            #sidebar-overlay.visible { display: block; }
        }

        /* ── Alerts ── */
        .alert { border-radius: 10px; font-size: .875rem; border: none; }
        .alert-success { background: #f0fdf4; color: #15803d; border-left: 4px solid #16a34a; }
        .alert-danger   { background: #fef2f2; color: #b91c1c; border-left: 4px solid #dc2626; }
        .alert-warning  { background: #fffbeb; color: #92400e; border-left: 4px solid #f59e0b; }
        .alert-info     { background: #eff6ff; color: #1d4ed8; border-left: 4px solid #3b82f6; }

        /* ── Pagination ── */
        .pagination { font-size: .85rem; }
        .page-link { border-radius: 8px; border-color: #e2e8f0; color: #475569; margin: 0 2px; }
        .page-link:hover { background: var(--primary-lt); color: var(--primary); border-color: var(--primary); }
        .page-item.active .page-link { background: var(--primary); border-color: var(--primary); }

        /* ── Form controls ── */
        .form-control, .form-select {
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-size: .875rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79,70,229,.1);
        }
        .input-group-text {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            color: #94a3b8;
        }
    </style>
    <?php if (isset($extraCss)) echo $extraCss; ?>
</head>
<body>

<!-- ── Sidebar overlay (mobile) ── -->
<div id="sidebar-overlay"></div>

<!-- ═══════════════════════════════
     SIDEBAR
═══════════════════════════════ -->
<nav id="sidebar">
    <!-- Logo -->
    <a href="<?= Helpers::url('dashboard/admin') ?>" class="sidebar-logo">
        <?php
        $_schoolLogo = null;
        $_sid = Auth::schoolId() ?? Tenant::id();
        if ($_sid) {
            $_sc = Database::getInstance()->selectOne('SELECT logo FROM schools WHERE id=? LIMIT 1', [$_sid]);
            $_schoolLogo = $_sc->logo ?? null;
        }
        if ($_schoolLogo): ?>
        <img src="<?= Helpers::imgUrl($_schoolLogo) ?>" alt="Logo"
             style="width:40px;height:40px;object-fit:contain;border-radius:10px;background:#fff;padding:3px;flex-shrink:0;">
        <?php else: ?>
        <div class="sidebar-logo-icon"><i class="bi bi-mortarboard-fill"></i></div>
        <?php endif; ?>
        <div>
            <div class="sidebar-logo-text"><?= APP_NAME ?></div>
            <div class="sidebar-logo-sub"><?= Helpers::e(Tenant::name()) ?></div>
        </div>
    </a>

    <!-- ── Main ── -->
    <div class="sidebar-section">Main</div>
    <ul class="sidebar-nav">
        <li>
            <a href="<?= Helpers::url('dashboard/admin') ?>" class="<?= Helpers::activeLink('/dashboard/admin') ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
    </ul>

    <!-- ── People ── -->
    <div class="sidebar-section">People</div>
    <ul class="sidebar-nav">
        <li>
            <a href="<?= Helpers::url('students') ?>" class="<?= Helpers::activeLink('/students') ?>">
                <i class="bi bi-people"></i> Students
            </a>
        </li>
        <li>
            <a href="<?= Helpers::url('teachers') ?>" class="<?= Helpers::activeLink('/teachers') ?>">
                <i class="bi bi-person-video3"></i> Teachers
            </a>
        </li>
    </ul>

    <!-- ── Academic ── -->
    <div class="sidebar-section">Academic</div>
    <ul class="sidebar-nav">
        <li>
            <a href="<?= Helpers::url('classes') ?>" class="<?= Helpers::activeLink('/classes') ?>">
                <i class="bi bi-building"></i> Classes
            </a>
        </li>
        <li>
            <a href="<?= Helpers::url('subjects') ?>" class="<?= Helpers::activeLink('/subjects') ?>">
                <i class="bi bi-book"></i> Subjects
            </a>
        </li>
        <li>
            <a href="<?= Helpers::url('timetable') ?>" class="<?= Helpers::activeLink('/timetable') ?>">
                <i class="bi bi-calendar3"></i> Timetable
            </a>
        </li>
        <li>
            <a href="<?= Helpers::url('attendance') ?>" class="<?= Helpers::activeLink('/attendance') ?>">
                <i class="bi bi-clipboard-check"></i> Attendance
            </a>
        </li>
        <li>
            <a href="<?= Helpers::url('exams') ?>" class="<?= Helpers::activeLink('/exams') ?>">
                <i class="bi bi-pencil-square"></i> Exams
            </a>
        </li>
        <li>
            <a href="<?= Helpers::url('results') ?>" class="<?= Helpers::activeLink('/results') ?>">
                <i class="bi bi-bar-chart-line"></i> Results
            </a>
        </li>
    </ul>

    <!-- ── Finance ── -->
    <div class="sidebar-section">Finance</div>
    <ul class="sidebar-nav">
        <li>
            <a href="<?= Helpers::url('fees') ?>" class="<?= Helpers::activeLink('/fees') ?>">
                <i class="bi bi-wallet2"></i> Fees &amp; Payments
            </a>
        </li>
        <?php if (Auth::hasRole('admin') || Auth::isSuperAdmin()): ?>
        <li>
            <a href="<?= Helpers::url('billing/plans') ?>" class="<?= Helpers::activeLink('/billing/plans') ?>">
                <i class="bi bi-receipt"></i> Subscription
                <?php
                $_sub = Tenant::subscription();
                if ($_sub && $_sub->end_date <= date('Y-m-d', strtotime('+14 days'))
                    && $_sub->status !== 'expired'): ?>
                <span class="badge bg-warning text-dark">Renew</span>
                <?php endif; ?>
            </a>
        </li>
        <li>
            <a href="<?= Helpers::url('billing/history') ?>" class="<?= Helpers::activeLink('/billing/history') ?>">
                <i class="bi bi-clock-history"></i> Billing History
            </a>
        </li>
        <?php endif; ?>
    </ul>

    <!-- ── Communication ── -->
    <div class="sidebar-section">Communication</div>
    <ul class="sidebar-nav">
        <li>
            <a href="<?= Helpers::url('notifications') ?>" class="<?= Helpers::activeLink('/notifications') ?>">
                <i class="bi bi-bell"></i> Notifications
                <?php
                    $unread = Database::getInstance()->count('notifications',
                        "(`recipient_id` = ? OR `role_target` = 'admin' OR `role_target` = 'all') AND `is_read` = 0",
                        [Auth::id()]
                    );
                    if ($unread > 0): ?>
                    <span class="badge bg-danger"><?= $unread > 99 ? '99+' : $unread ?></span>
                <?php endif; ?>
            </a>
        </li>
        <li>
            <a href="<?= Helpers::url('notifications/send') ?>" class="<?= Helpers::activeLink('/notifications/send') ?>">
                <i class="bi bi-whatsapp"></i> Send Message
            </a>
        </li>
        <li>
            <a href="<?= Helpers::url('auth/register') ?>">
                <i class="bi bi-person-plus"></i> Add User
            </a>
        </li>
    </ul>

    <!-- ── System ── -->
    <div class="sidebar-section">System</div>
    <ul class="sidebar-nav">
        <li>
            <a href="<?= Helpers::url('settings') ?>" class="<?= Helpers::activeLink('/settings') ?>">
                <i class="bi bi-gear"></i> Settings
            </a>
        </li>
    </ul>

    <!-- ── Bottom user card ── -->
    <div class="sidebar-user">
        <div class="sidebar-avatar"><?= strtoupper(substr(Auth::name(), 0, 1)) ?></div>
        <div>
            <div class="sidebar-user-name"><?= Helpers::e(Auth::name()) ?></div>
            <div class="sidebar-user-role"><?= Helpers::e(ucfirst(Auth::role() ?? 'Admin')) ?></div>
        </div>
        <div class="sidebar-user-links">
            <a href="<?= Helpers::url('settings') ?>" title="Settings"><i class="bi bi-gear"></i></a>
            <a href="<?= Helpers::url('auth/logout') ?>" title="Logout"><i class="bi bi-box-arrow-right"></i></a>
        </div>
    </div>
</nav>

<!-- ═══════════════════════════════
     MAIN WRAPPER
═══════════════════════════════ -->
<div id="main-wrapper">

    <!-- TOPBAR -->
    <header id="topbar">
        <button class="topbar-toggle" id="sidebar-toggle" aria-label="Toggle sidebar">
            <i class="bi bi-list"></i>
        </button>

        <span class="topbar-title">
            <?= isset($pageTitle) ? Helpers::e($pageTitle) : 'Dashboard' ?>
        </span>

        <div class="topbar-right">
            <!-- Notifications -->
            <a href="<?= Helpers::url('notifications') ?>" class="topbar-icon-btn" title="Notifications">
                <i class="bi bi-bell"></i>
                <?php if (($unread ?? 0) > 0): ?>
                    <span class="topbar-badge"><?= $unread > 9 ? '9+' : $unread ?></span>
                <?php endif; ?>
            </a>

            <!-- User dropdown -->
            <div class="dropdown">
                <div class="topbar-user" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="topbar-user-avatar"><?= strtoupper(substr(Auth::name(), 0, 1)) ?></div>
                    <div class="d-none d-sm-block">
                        <div class="topbar-user-name"><?= Helpers::e(Auth::name()) ?></div>
                        <div class="topbar-user-role">Admin</div>
                    </div>
                    <i class="bi bi-chevron-down ms-1" style="font-size:.7rem;color:#94a3b8;"></i>
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius:12px;min-width:200px;">
                    <li>
                        <div class="px-3 py-2 border-bottom">
                            <div style="font-size:.82rem;font-weight:600;"><?= Helpers::e(Auth::name()) ?></div>
                            <div style="font-size:.73rem;color:#64748b;"><?= Helpers::e(Auth::email()) ?></div>
                        </div>
                    </li>
                    <li>
                        <a class="dropdown-item" href="<?= Helpers::url('settings') ?>">
                            <i class="bi bi-gear me-2"></i>Settings
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="<?= Helpers::url('settings?tab=security') ?>">
                            <i class="bi bi-shield-lock me-2"></i>Change Password
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-danger" href="<?= Helpers::url('auth/logout') ?>">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <!-- PAGE CONTENT -->
    <main id="page-content">
        <?= Helpers::flashAlert() ?>
        <?= $content ?? '' ?>
    </main>

    <footer class="text-center py-3 border-top" style="font-size:.75rem;color:#94a3b8;background:#fff;">
        &copy; <?= date('Y') ?> <?= APP_NAME ?> v<?= APP_VERSION ?> &mdash; All rights reserved
    </footer>

</div><!-- /main-wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function() {
    const sidebar  = document.getElementById('sidebar');
    const overlay  = document.getElementById('sidebar-overlay');
    const toggle   = document.getElementById('sidebar-toggle');

    function openSidebar() {
        sidebar.classList.add('open');
        overlay.classList.add('visible');
    }
    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('visible');
    }

    toggle.addEventListener('click', function() {
        sidebar.classList.contains('open') ? closeSidebar() : openSidebar();
    });
    overlay.addEventListener('click', closeSidebar);

    // Auto-dismiss alerts after 5 seconds
    document.querySelectorAll('.alert.alert-dismissible').forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = bootstrap.Alert.getInstance(alert);
            if (bsAlert) bsAlert.close();
        }, 5000);
    });
})();
</script>
<?php if (isset($extraJs)) echo $extraJs; ?>
</body>
</html>
