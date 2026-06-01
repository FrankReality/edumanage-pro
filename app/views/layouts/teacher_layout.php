<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? Helpers::e($pageTitle) . ' — ' : '' ?><?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg:     #134e4a;
            --sidebar-hover:  #0f3d39;
            --sidebar-active: #0d9488;
            --sidebar-text:   #99f6e4;
            --sidebar-w:      260px;
            --topbar-h:       60px;
            --primary:        #0d9488;
            --primary-lt:     #ccfbf1;
            --body-bg:        #f1f5f9;
            --card-shadow:    0 2px 12px rgba(0,0,0,.07);
        }
        <?php /* Reuse all base styles via include — for brevity we re-declare the shared block */ ?>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--body-bg); margin: 0; overflow-x: hidden; }
        #sidebar { position: fixed; top:0; left:0; width:var(--sidebar-w); height:100vh; background:var(--sidebar-bg); display:flex; flex-direction:column; z-index:1040; transition:transform .3s ease; overflow-y:auto; overflow-x:hidden; }
        #sidebar::-webkit-scrollbar { width: 4px; }
        #sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.15); border-radius: 4px; }
        .sidebar-logo { display:flex; align-items:center; gap:12px; padding:20px 20px 16px; border-bottom:1px solid rgba(255,255,255,.08); text-decoration:none; }
        .sidebar-logo-icon { width:40px; height:40px; background:var(--sidebar-active); border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:20px; color:#fff; flex-shrink:0; }
        .sidebar-logo-text { color:#fff; font-size:1rem; font-weight:700; }
        .sidebar-logo-sub  { color:var(--sidebar-text); font-size:.72rem; }
        .sidebar-section { color:rgba(153,246,228,.4); font-size:.68rem; font-weight:700; letter-spacing:.08em; text-transform:uppercase; padding:18px 20px 6px; }
        .sidebar-nav { list-style:none; margin:0; padding:0 8px; }
        .sidebar-nav li a { display:flex; align-items:center; gap:10px; color:var(--sidebar-text); text-decoration:none; padding:9px 14px; border-radius:8px; font-size:.875rem; transition:background .18s, color .18s; white-space:nowrap; }
        .sidebar-nav li a i { font-size:1.05rem; width:20px; text-align:center; flex-shrink:0; }
        .sidebar-nav li a:hover  { background:var(--sidebar-hover); color:#fff; }
        .sidebar-nav li a.active { background:var(--sidebar-active); color:#fff; }
        .sidebar-user { margin-top:auto; padding:14px 16px; border-top:1px solid rgba(255,255,255,.08); display:flex; align-items:center; gap:10px; }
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
        .topbar-icon-btn { position:relative; width:38px; height:38px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; display:flex; align-items:center; justify-content:center; color:#64748b; text-decoration:none; font-size:1.1rem; transition:background .15s; }
        .topbar-icon-btn:hover { background:var(--primary-lt); color:var(--primary); }
        .topbar-badge { position:absolute; top:-4px; right:-4px; background:#ef4444; color:#fff; font-size:.6rem; font-weight:700; min-width:16px; height:16px; border-radius:99px; display:flex; align-items:center; justify-content:center; padding:0 3px; }
        .topbar-user { display:flex; align-items:center; gap:8px; padding:4px 10px 4px 6px; border:1px solid #e2e8f0; border-radius:10px; cursor:pointer; background:#fff; }
        .topbar-user-avatar { width:32px; height:32px; background:var(--primary); border-radius:8px; display:flex; align-items:center; justify-content:center; color:#fff; font-size:.85rem; font-weight:600; }
        .topbar-user-name { font-size:.82rem; font-weight:600; color:#1e293b; }
        .topbar-user-role { font-size:.7rem; color:#94a3b8; }
        #page-content { padding:24px; flex:1; }
        .card { border:none; border-radius:14px; box-shadow:var(--card-shadow); }
        .card-header { background:#fff; border-bottom:1px solid #f1f5f9; border-radius:14px 14px 0 0 !important; padding:16px 20px; font-weight:600; font-size:.9rem; color:#1e293b; }
        .stat-card { border-radius:14px; padding:20px 22px; display:flex; align-items:center; gap:16px; box-shadow:var(--card-shadow); background:#fff; }
        .stat-icon { width:52px; height:52px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.5rem; flex-shrink:0; }
        .stat-card .stat-value { font-size:1.75rem; font-weight:700; line-height:1; color:#1e293b; }
        .stat-card .stat-label { font-size:.8rem; color:#64748b; margin-top:2px; }
        .table { font-size:.875rem; }
        .table thead th { background:#f8fafc; color:#475569; font-weight:600; font-size:.78rem; text-transform:uppercase; letter-spacing:.04em; border-bottom:1px solid #e2e8f0; padding:10px 16px; }
        .table tbody td { padding:12px 16px; vertical-align:middle; color:#334155; }
        .table tbody tr:hover { background:#f8fafc; }
        .badge { font-size:.73rem; padding:4px 10px; border-radius:20px; font-weight:600; }
        .breadcrumb { font-size:.82rem; }
        .btn-primary { background:var(--primary); border-color:var(--primary); }
        .btn-primary:hover { background:#0b7a70; border-color:#0b7a70; }
        .alert { border-radius:10px; font-size:.875rem; border:none; }
        .alert-success { background:#f0fdf4; color:#15803d; border-left:4px solid #16a34a; }
        .alert-danger   { background:#fef2f2; color:#b91c1c; border-left:4px solid #dc2626; }
        .alert-warning  { background:#fffbeb; color:#92400e; border-left:4px solid #f59e0b; }
        .alert-info     { background:#eff6ff; color:#1d4ed8; border-left:4px solid #3b82f6; }
        .form-control, .form-select { border:1.5px solid #e2e8f0; border-radius:8px; font-size:.875rem; }
        .form-control:focus, .form-select:focus { border-color:var(--primary); box-shadow:0 0 0 3px rgba(13,148,136,.1); }
        #sidebar-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.45); z-index:1035; }
        @media (max-width:991px) { #sidebar { transform:translateX(-100%); } #sidebar.open { transform:translateX(0); } #main-wrapper { margin-left:0; } .topbar-toggle { display:flex; } #sidebar-overlay.visible { display:block; } }
    </style>
</head>
<body>
<div id="sidebar-overlay"></div>

<nav id="sidebar">
    <a href="<?= Helpers::url('dashboard/teacher') ?>" class="sidebar-logo">
        <div class="sidebar-logo-icon"><i class="bi bi-person-video3"></i></div>
        <div>
            <div class="sidebar-logo-text"><?= APP_NAME ?></div>
            <div class="sidebar-logo-sub">Teacher Portal</div>
        </div>
    </a>

    <div class="sidebar-section">Overview</div>
    <ul class="sidebar-nav">
        <li><a href="<?= Helpers::url('dashboard/teacher') ?>" class="<?= Helpers::activeLink('/dashboard/teacher') ?>"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    </ul>

    <div class="sidebar-section">Academic</div>
    <ul class="sidebar-nav">
        <li><a href="<?= Helpers::url('attendance/mark') ?>" class="<?= Helpers::activeLink('/attendance/mark') ?>"><i class="bi bi-clipboard-check"></i> Mark Attendance</a></li>
        <li><a href="<?= Helpers::url('attendance') ?>" class="<?= Helpers::activeLink('/attendance') ?>"><i class="bi bi-calendar-check"></i> Attendance Records</a></li>
        <li><a href="<?= Helpers::url('exams') ?>" class="<?= Helpers::activeLink('/exams') ?>"><i class="bi bi-pencil-square"></i> Exams</a></li>
        <li><a href="<?= Helpers::url('results') ?>" class="<?= Helpers::activeLink('/results') ?>"><i class="bi bi-bar-chart-line"></i> Results</a></li>
        <li><a href="<?= Helpers::url('timetable') ?>" class="<?= Helpers::activeLink('/timetable') ?>"><i class="bi bi-calendar3"></i> My Timetable</a></li>
    </ul>

    <div class="sidebar-section">Communication</div>
    <ul class="sidebar-nav">
        <li><a href="<?= Helpers::url('notifications') ?>"><i class="bi bi-bell"></i> Notifications</a></li>
    </ul>

    <div class="sidebar-user">
        <div class="sidebar-avatar"><?= strtoupper(substr(Auth::name(), 0, 1)) ?></div>
        <div>
            <div class="sidebar-user-name"><?= Helpers::e(Auth::name()) ?></div>
            <div class="sidebar-user-role">Teacher</div>
        </div>
        <div class="sidebar-user-links">
            <a href="<?= Helpers::url('auth/change-password') ?>" title="Settings"><i class="bi bi-gear"></i></a>
            <a href="<?= Helpers::url('auth/logout') ?>" title="Logout"><i class="bi bi-box-arrow-right"></i></a>
        </div>
    </div>
</nav>

<div id="main-wrapper">
    <header id="topbar">
        <button class="topbar-toggle" id="sidebar-toggle"><i class="bi bi-list"></i></button>
        <span class="topbar-title"><?= isset($pageTitle) ? Helpers::e($pageTitle) : 'Teacher Dashboard' ?></span>
        <div class="topbar-right">
            <a href="<?= Helpers::url('notifications') ?>" class="topbar-icon-btn"><i class="bi bi-bell"></i></a>
            <div class="dropdown">
                <div class="topbar-user" data-bs-toggle="dropdown">
                    <div class="topbar-user-avatar"><?= strtoupper(substr(Auth::name(), 0, 1)) ?></div>
                    <div class="d-none d-sm-block">
                        <div class="topbar-user-name"><?= Helpers::e(Auth::name()) ?></div>
                        <div class="topbar-user-role">Teacher</div>
                    </div>
                    <i class="bi bi-chevron-down ms-1" style="font-size:.7rem;color:#94a3b8;"></i>
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius:12px;">
                    <li><a class="dropdown-item" href="<?= Helpers::url('auth/change-password') ?>"><i class="bi bi-shield-lock me-2"></i>Change Password</a></li>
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
        &copy; <?= date('Y') ?> <?= APP_NAME ?> v<?= APP_VERSION ?>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const s=document.getElementById('sidebar'),o=document.getElementById('sidebar-overlay'),t=document.getElementById('sidebar-toggle');
    t.addEventListener('click',()=>s.classList.contains('open')?(s.classList.remove('open'),o.classList.remove('visible')):(s.classList.add('open'),o.classList.add('visible')));
    o.addEventListener('click',()=>{s.classList.remove('open');o.classList.remove('visible');});
    document.querySelectorAll('.alert.alert-dismissible').forEach(a=>{setTimeout(()=>{const b=bootstrap.Alert.getInstance(a);if(b)b.close();},5000);});
</script>
</body>
</html>
