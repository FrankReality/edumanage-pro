<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? Helpers::e($pageTitle) . ' — ' : '' ?>Platform Admin — <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-w:      260px;
            --sidebar-bg:     #0d1b2a;
            --sidebar-hover:  #162435;
            --sidebar-active: #1d4ed8;
            --sidebar-text:   #93c5fd;
            --topbar-h:       60px;
            --primary:        #1d4ed8;
            --primary-lt:     #eff6ff;
            --body-bg:        #f1f5f9;
            --card-shadow:    0 2px 12px rgba(0,0,0,.07);
        }
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--body-bg); margin: 0; overflow-x: hidden; }

        #sidebar { position:fixed; top:0; left:0; width:var(--sidebar-w); height:100vh; background:var(--sidebar-bg); display:flex; flex-direction:column; z-index:1040; transition:transform .3s; overflow-y:auto; overflow-x:hidden; }
        #sidebar::-webkit-scrollbar { width:4px; }
        #sidebar::-webkit-scrollbar-thumb { background:rgba(255,255,255,.12); border-radius:4px; }

        .sidebar-logo { display:flex; align-items:center; gap:12px; padding:20px; border-bottom:1px solid rgba(255,255,255,.07); text-decoration:none; }
        .sidebar-logo-icon { width:40px; height:40px; background:var(--sidebar-active); border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:18px; color:#fff; flex-shrink:0; }
        .sidebar-logo-text { color:#fff; font-size:1rem; font-weight:700; line-height:1.2; }
        .sidebar-logo-sub { color:var(--sidebar-text); font-size:.7rem; }
        .sidebar-section { color:rgba(147,197,253,.35); font-size:.65rem; font-weight:700; letter-spacing:.09em; text-transform:uppercase; padding:16px 20px 5px; }
        .sidebar-nav { list-style:none; margin:0; padding:0 8px; }
        .sidebar-nav li a { display:flex; align-items:center; gap:10px; color:var(--sidebar-text); text-decoration:none; padding:8px 14px; border-radius:8px; font-size:.85rem; transition:background .15s,color .15s; white-space:nowrap; }
        .sidebar-nav li a i { font-size:1rem; width:20px; text-align:center; flex-shrink:0; }
        .sidebar-nav li a:hover  { background:var(--sidebar-hover); color:#fff; }
        .sidebar-nav li a.active { background:var(--sidebar-active); color:#fff; }
        .sidebar-nav .badge { font-size:.68rem; padding:2px 6px; border-radius:20px; margin-left:auto; }
        .sidebar-user { margin-top:auto; padding:14px 16px; border-top:1px solid rgba(255,255,255,.07); display:flex; align-items:center; gap:10px; }
        .sidebar-avatar { width:36px; height:36px; background:var(--sidebar-active); border-radius:50%; display:flex; align-items:center; justify-content:center; color:#fff; font-size:15px; font-weight:600; flex-shrink:0; }
        .sidebar-user-name { color:#fff; font-size:.82rem; font-weight:600; }
        .sidebar-user-role { color:var(--sidebar-text); font-size:.7rem; }
        .sidebar-user-links { margin-left:auto; display:flex; gap:4px; }
        .sidebar-user-links a { color:var(--sidebar-text); font-size:1rem; padding:4px; border-radius:6px; transition:color .15s; }
        .sidebar-user-links a:hover { color:#fff; }

        #main-wrapper { margin-left:var(--sidebar-w); min-height:100vh; display:flex; flex-direction:column; transition:margin-left .3s; }
        #topbar { position:sticky; top:0; height:var(--topbar-h); background:#fff; border-bottom:1px solid #e2e8f0; display:flex; align-items:center; padding:0 24px; gap:12px; z-index:1030; box-shadow:0 1px 4px rgba(0,0,0,.05); }
        .topbar-toggle { background:none; border:none; font-size:1.3rem; color:#64748b; cursor:pointer; padding:4px 6px; border-radius:6px; display:none; }
        .topbar-title { font-size:1rem; font-weight:600; color:#1e293b; }
        .topbar-right { margin-left:auto; display:flex; align-items:center; gap:8px; }
        .topbar-icon-btn { width:38px; height:38px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; display:flex; align-items:center; justify-content:center; color:#64748b; text-decoration:none; font-size:1.1rem; }
        .topbar-icon-btn:hover { background:var(--primary-lt); color:var(--primary); }
        .topbar-user { display:flex; align-items:center; gap:8px; padding:4px 10px 4px 6px; border:1px solid #e2e8f0; border-radius:10px; cursor:pointer; background:#fff; }
        .topbar-user-avatar { width:32px; height:32px; background:var(--primary); border-radius:8px; display:flex; align-items:center; justify-content:center; color:#fff; font-size:.85rem; font-weight:600; }
        .topbar-user-name { font-size:.82rem; font-weight:600; color:#1e293b; }
        .topbar-user-role { font-size:.7rem; color:#94a3b8; }
        #page-content { padding:24px; flex:1; }
        .card { border:none; border-radius:14px; box-shadow:var(--card-shadow); }
        .card-header { background:#fff; border-bottom:1px solid #f1f5f9; border-radius:14px 14px 0 0 !important; padding:16px 20px; font-weight:600; font-size:.9rem; color:#1e293b; }
        .stat-card { border-radius:14px; padding:20px 22px; display:flex; align-items:center; gap:16px; box-shadow:var(--card-shadow); background:#fff; }
        .stat-icon { width:52px; height:52px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.4rem; flex-shrink:0; }
        .stat-value { font-size:1.6rem; font-weight:700; line-height:1; color:#1e293b; }
        .stat-label { font-size:.78rem; color:#64748b; margin-top:2px; }
        .table { font-size:.875rem; }
        .table thead th { background:#f8fafc; color:#475569; font-weight:600; font-size:.75rem; text-transform:uppercase; letter-spacing:.04em; border-bottom:1px solid #e2e8f0; padding:10px 16px; white-space:nowrap; }
        .table tbody td { padding:12px 16px; vertical-align:middle; color:#334155; }
        .table tbody tr:hover { background:#f8fafc; }
        .badge { font-size:.73rem; padding:4px 10px; border-radius:20px; font-weight:600; }
        .btn-primary { background:var(--primary); border-color:var(--primary); }
        .btn-primary:hover { background:#1e40af; border-color:#1e40af; }
        .btn-sm { font-size:.78rem; padding:5px 12px; }
        .alert { border-radius:10px; font-size:.875rem; border:none; }
        .alert-success { background:#f0fdf4; color:#15803d; border-left:4px solid #16a34a; }
        .alert-danger   { background:#fef2f2; color:#b91c1c; border-left:4px solid #dc2626; }
        .alert-warning  { background:#fffbeb; color:#92400e; border-left:4px solid #f59e0b; }
        .alert-info     { background:#eff6ff; color:#1d4ed8; border-left:4px solid #3b82f6; }
        .form-control, .form-select { border:1.5px solid #e2e8f0; border-radius:8px; font-size:.875rem; }
        .form-control:focus, .form-select:focus { border-color:var(--primary); box-shadow:0 0 0 3px rgba(29,78,216,.1); }
        #sidebar-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.45); z-index:1035; }
        @media (max-width:991px) { #sidebar { transform:translateX(-100%); } #sidebar.open { transform:translateX(0); } #main-wrapper { margin-left:0; } .topbar-toggle { display:flex; } #sidebar-overlay.visible { display:block; } }
        /* Platform badge in topbar */
        .platform-badge { background:#eff6ff; color:#1d4ed8; font-size:.7rem; font-weight:700; padding:3px 9px; border-radius:20px; border:1px solid #bfdbfe; }
    </style>
</head>
<body>
<div id="sidebar-overlay"></div>

<nav id="sidebar">
    <a href="<?= Helpers::url('superadmin/dashboard') ?>" class="sidebar-logo">
        <div class="sidebar-logo-icon"><i class="bi bi-globe2"></i></div>
        <div>
            <div class="sidebar-logo-text"><?= APP_NAME ?></div>
            <div class="sidebar-logo-sub">Platform Admin</div>
        </div>
    </a>

    <!-- ── Main ── -->
    <div class="sidebar-section">Platform</div>
    <ul class="sidebar-nav">
        <li><a href="<?= Helpers::url('superadmin/dashboard') ?>" class="<?= Helpers::activeLink('/superadmin/dashboard') ?>"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
        <li><a href="<?= Helpers::url('superadmin/schools') ?>" class="<?= Helpers::activeLink('/superadmin/schools') ?>"><i class="bi bi-building"></i> All Schools</a></li>
        <li><a href="<?= Helpers::url('superadmin/plans') ?>" class="<?= Helpers::activeLink('/superadmin/plans') ?>"><i class="bi bi-layers"></i> Plans</a></li>
        <li><a href="<?= Helpers::url('superadmin/payments') ?>" class="<?= Helpers::activeLink('/superadmin/payments') ?>"><i class="bi bi-credit-card"></i> Subscriptions</a></li>
    </ul>

    <!-- ── People ── -->
    <div class="sidebar-section">People</div>
    <ul class="sidebar-nav">
        <li><a href="<?= Helpers::url('superadmin/users?role=student') ?>" class="<?= Helpers::activeLink('/superadmin/users') ?>"><i class="bi bi-people"></i> Students</a></li>
        <li><a href="<?= Helpers::url('superadmin/teachers') ?>" class="<?= Helpers::activeLink('/superadmin/teachers') ?>"><i class="bi bi-person-video3"></i> Teachers</a></li>
        <li><a href="<?= Helpers::url('superadmin/parents') ?>" class="<?= Helpers::activeLink('/superadmin/parents') ?>"><i class="bi bi-person-heart"></i> Parents</a></li>
        <li><a href="<?= Helpers::url('superadmin/users') ?>" class="<?= Helpers::activeLink('/superadmin/users') ?>"><i class="bi bi-person-badge"></i> All Users</a></li>
    </ul>

    <!-- ── Academic ── -->
    <div class="sidebar-section">Academic</div>
    <ul class="sidebar-nav">
        <li><a href="<?= Helpers::url('classes') ?>" class="<?= Helpers::activeLink('/classes') ?>"><i class="bi bi-building"></i> Classes</a></li>
        <li><a href="<?= Helpers::url('subjects') ?>" class="<?= Helpers::activeLink('/subjects') ?>"><i class="bi bi-book"></i> Subjects</a></li>
        <li><a href="<?= Helpers::url('timetable') ?>" class="<?= Helpers::activeLink('/timetable') ?>"><i class="bi bi-calendar3"></i> Timetable</a></li>
        <li><a href="<?= Helpers::url('attendance') ?>" class="<?= Helpers::activeLink('/attendance') ?>"><i class="bi bi-clipboard-check"></i> Attendance</a></li>
        <li><a href="<?= Helpers::url('exams') ?>" class="<?= Helpers::activeLink('/exams') ?>"><i class="bi bi-pencil-square"></i> Exams</a></li>
        <li><a href="<?= Helpers::url('results') ?>" class="<?= Helpers::activeLink('/results') ?>"><i class="bi bi-bar-chart-line"></i> Results</a></li>
    </ul>

    <!-- ── Finance ── -->
    <div class="sidebar-section">Finance</div>
    <ul class="sidebar-nav">
        <li><a href="<?= Helpers::url('fees') ?>" class="<?= Helpers::activeLink('/fees') ?>"><i class="bi bi-wallet2"></i> Fees &amp; Payments</a></li>
        <li><a href="<?= Helpers::url('billing/plans') ?>" class="<?= Helpers::activeLink('/billing/plans') ?>"><i class="bi bi-receipt"></i> Billing Plans</a></li>
        <li><a href="<?= Helpers::url('billing/history') ?>" class="<?= Helpers::activeLink('/billing/history') ?>"><i class="bi bi-clock-history"></i> Billing History</a></li>
        <li><a href="<?= Helpers::url('superadmin/revenue') ?>" class="<?= Helpers::activeLink('/superadmin/revenue') ?>"><i class="bi bi-graph-up-arrow"></i> Revenue</a></li>
    </ul>

    <!-- ── Monitoring ── -->
    <div class="sidebar-section">Monitoring</div>
    <ul class="sidebar-nav">
        <li><a href="<?= Helpers::url('superadmin/usage') ?>" class="<?= Helpers::activeLink('/superadmin/usage') ?>"><i class="bi bi-activity"></i> Usage Monitor</a></li>
    </ul>

    <!-- ── Communication ── -->
    <div class="sidebar-section">Communication</div>
    <ul class="sidebar-nav">
        <li>
            <a href="<?= Helpers::url('notifications') ?>" class="<?= Helpers::activeLink('/notifications') ?>">
                <i class="bi bi-bell"></i> Notifications
                <?php
                    $saUnread = Database::getInstance()->count('notifications', "`is_read`=0 AND (`recipient_id`=? OR `role_target`='all')", [Auth::id()]);
                    if ($saUnread > 0): ?>
                <span class="badge bg-danger"><?= $saUnread > 99 ? '99+' : $saUnread ?></span>
                <?php endif; ?>
            </a>
        </li>
        <li><a href="<?= Helpers::url('notifications/send') ?>" class="<?= Helpers::activeLink('/notifications/send') ?>"><i class="bi bi-whatsapp"></i> Send Message</a></li>
    </ul>

    <!-- ── Config ── -->
    <div class="sidebar-section">Configuration</div>
    <ul class="sidebar-nav">
        <li><a href="<?= Helpers::url('superadmin/settings') ?>" class="<?= Helpers::activeLink('/superadmin/settings') ?>"><i class="bi bi-gear"></i> Platform Settings</a></li>
        <li><a href="<?= Helpers::url('superadmin/settings?tab=plans') ?>" class="<?= Helpers::activeLink('/superadmin/settings') && ($_GET['tab']??'') === 'plans' ? 'active' : '' ?>"><i class="bi bi-receipt"></i> Manage Plans</a></li>
        <li><a href="<?= Helpers::url('auth/register') ?>"><i class="bi bi-person-plus"></i> Add User</a></li>
        <li><a href="<?= Helpers::url('school/register') ?>"><i class="bi bi-building-add"></i> New School</a></li>
    </ul>

    <div class="sidebar-user">
        <div class="sidebar-avatar"><?= strtoupper(substr(Auth::name(), 0, 1)) ?></div>
        <div>
            <div class="sidebar-user-name"><?= Helpers::e(Auth::name()) ?></div>
            <div class="sidebar-user-role">Super Admin</div>
        </div>
        <div class="sidebar-user-links">
            <a href="<?= Helpers::url('superadmin/settings') ?>" title="Settings"><i class="bi bi-gear"></i></a>
            <a href="<?= Helpers::url('auth/logout') ?>" title="Logout"><i class="bi bi-box-arrow-right"></i></a>
        </div>
    </div>
</nav>

<div id="main-wrapper">
    <header id="topbar">
        <button class="topbar-toggle" id="sidebar-toggle"><i class="bi bi-list"></i></button>
        <span class="topbar-title"><?= isset($pageTitle) ? Helpers::e($pageTitle) : 'Platform Admin' ?></span>
        <span class="platform-badge ms-2">Super Admin</span>
        <div class="topbar-right">
            <a href="<?= Helpers::url('notifications') ?>" class="topbar-icon-btn" title="Notifications">
                <i class="bi bi-bell"></i>
            </a>
            <div class="dropdown">
                <div class="topbar-user" data-bs-toggle="dropdown">
                    <div class="topbar-user-avatar"><?= strtoupper(substr(Auth::name(), 0, 1)) ?></div>
                    <div class="d-none d-sm-block">
                        <div class="topbar-user-name"><?= Helpers::e(Auth::name()) ?></div>
                        <div class="topbar-user-role">Super Admin</div>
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
                    <li><a class="dropdown-item" href="<?= Helpers::url('superadmin/settings') ?>"><i class="bi bi-gear me-2"></i>Platform Settings</a></li>
                    <li><a class="dropdown-item" href="<?= Helpers::url('superadmin/settings?tab=security') ?>"><i class="bi bi-shield-lock me-2"></i>Change Password</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?= Helpers::url('auth/logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </header>

    <main id="page-content">
        <?= Helpers::flashAlert() ?>
        <?= $content ?? '' ?>
    </main>

    <footer class="text-center py-3 border-top" style="font-size:.75rem;color:#94a3b8;background:#fff;">
        &copy; <?= date('Y') ?> <?= APP_NAME ?> v<?= APP_VERSION ?> — Platform Administration
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function(){
    const s=document.getElementById('sidebar'),o=document.getElementById('sidebar-overlay'),t=document.getElementById('sidebar-toggle');
    t.addEventListener('click',()=>s.classList.contains('open')?(s.classList.remove('open'),o.classList.remove('visible')):(s.classList.add('open'),o.classList.add('visible')));
    o.addEventListener('click',()=>{s.classList.remove('open');o.classList.remove('visible');});
    document.querySelectorAll('.alert.alert-dismissible').forEach(a=>{setTimeout(()=>{const b=bootstrap.Alert.getInstance(a);if(b)b.close();},5000);});
})();
</script>
</body>
</html>
