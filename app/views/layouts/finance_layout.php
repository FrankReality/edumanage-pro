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
            --sidebar-w:      260px;
            --sidebar-bg:     #064e3b;
            --sidebar-hover:  #065f46;
            --sidebar-active: #059669;
            --sidebar-text:   #a7f3d0;
            --topbar-h:       60px;
            --primary:        #059669;
            --primary-lt:     #d1fae5;
            --body-bg:        #f0fdf4;
            --card-shadow:    0 2px 12px rgba(0,0,0,.07);
        }
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--body-bg); margin: 0; overflow-x: hidden; }

        #sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-w); height: 100vh;
            background: var(--sidebar-bg);
            display: flex; flex-direction: column;
            z-index: 1040; transition: transform .3s ease;
            overflow-y: auto; overflow-x: hidden;
        }
        #sidebar::-webkit-scrollbar { width: 4px; }
        #sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.15); border-radius: 4px; }

        .sidebar-logo {
            display: flex; align-items: center; gap: 12px;
            padding: 20px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,.08);
            text-decoration: none;
        }
        .sidebar-logo-icon {
            width: 40px; height: 40px; background: var(--sidebar-active);
            border-radius: 10px; display: flex; align-items: center; justify-content: center;
            font-size: 20px; color: #fff; flex-shrink: 0;
        }
        .sidebar-logo-text { color: #fff; font-size: 1rem; font-weight: 700; line-height: 1.2; }
        .sidebar-logo-sub  { color: var(--sidebar-text); font-size: .72rem; font-weight: 400; }
        .sidebar-section   { color: rgba(167,243,208,.4); font-size: .68rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; padding: 18px 20px 6px; }
        .sidebar-nav       { list-style: none; margin: 0; padding: 0 8px; }
        .sidebar-nav li a  { display: flex; align-items: center; gap: 10px; color: var(--sidebar-text); text-decoration: none; padding: 9px 14px; border-radius: 8px; font-size: .875rem; transition: background .18s, color .18s; white-space: nowrap; }
        .sidebar-nav li a i { font-size: 1.05rem; width: 20px; text-align: center; flex-shrink: 0; }
        .sidebar-nav li a:hover  { background: var(--sidebar-hover); color: #fff; }
        .sidebar-nav li a.active { background: var(--sidebar-active); color: #fff; }

        /* Role chip */
        .role-chip {
            display: inline-block; padding: 2px 10px;
            border-radius: 20px; font-size: .68rem; font-weight: 700;
            letter-spacing: .04em; text-transform: uppercase;
            background: var(--sidebar-active); color: #fff; margin-left: auto;
        }

        .sidebar-user {
            margin-top: auto; padding: 14px 16px;
            border-top: 1px solid rgba(255,255,255,.08);
            display: flex; align-items: center; gap: 10px;
        }
        .sidebar-avatar { width: 36px; height: 36px; background: var(--sidebar-active); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 15px; font-weight: 600; flex-shrink: 0; }
        .sidebar-user-name  { color: #fff; font-size: .82rem; font-weight: 600; }
        .sidebar-user-role  { color: var(--sidebar-text); font-size: .7rem; }
        .sidebar-user-links { margin-left: auto; display: flex; gap: 4px; }
        .sidebar-user-links a { color: var(--sidebar-text); font-size: 1rem; padding: 4px; border-radius: 6px; transition: color .15s; }
        .sidebar-user-links a:hover { color: #fff; }

        #main-wrapper { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; transition: margin-left .3s ease; }

        #topbar { position: sticky; top: 0; height: var(--topbar-h); background: #fff; border-bottom: 1px solid #d1fae5; display: flex; align-items: center; padding: 0 24px; gap: 12px; z-index: 1030; box-shadow: 0 1px 4px rgba(0,0,0,.05); }
        .topbar-toggle { background: none; border: none; font-size: 1.3rem; color: #64748b; cursor: pointer; padding: 4px 6px; border-radius: 6px; display: none; }
        .topbar-title { font-size: 1rem; font-weight: 600; color: #1e293b; }
        .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 8px; }
        .topbar-icon-btn { position: relative; width: 38px; height: 38px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #64748b; text-decoration: none; font-size: 1.1rem; transition: background .15s; }
        .topbar-icon-btn:hover { background: var(--primary-lt); color: var(--primary); }
        .topbar-badge { position: absolute; top: -4px; right: -4px; background: #ef4444; color: #fff; font-size: .6rem; font-weight: 700; min-width: 16px; height: 16px; border-radius: 99px; display: flex; align-items: center; justify-content: center; padding: 0 3px; }
        .topbar-user { display: flex; align-items: center; gap: 8px; padding: 4px 10px 4px 6px; border: 1px solid #e2e8f0; border-radius: 10px; cursor: pointer; background: #fff; transition: background .15s; }
        .topbar-user:hover { background: #f8fafc; }
        .topbar-user-avatar { width: 32px; height: 32px; background: var(--primary); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: .85rem; font-weight: 600; }
        .topbar-user-name { font-size: .82rem; font-weight: 600; color: #1e293b; }
        .topbar-user-role { font-size: .7rem; color: #94a3b8; text-transform: capitalize; }

        #page-content { padding: 24px; flex: 1; }

        .card { border: none; border-radius: 14px; box-shadow: var(--card-shadow); }
        .card-header { background: #fff; border-bottom: 1px solid #f1f5f9; border-radius: 14px 14px 0 0 !important; padding: 16px 20px; font-weight: 600; font-size: .9rem; color: #1e293b; }

        .stat-card { border-radius: 14px; padding: 20px 22px; display: flex; align-items: center; gap: 16px; box-shadow: var(--card-shadow); background: #fff; }
        .stat-icon { width: 52px; height: 52px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0; }
        .stat-card .stat-value { font-size: 1.75rem; font-weight: 700; line-height: 1; color: #1e293b; }
        .stat-card .stat-label { font-size: .8rem; color: #64748b; margin-top: 2px; }

        .table { font-size: .875rem; }
        .table thead th { background: #f8fafc; color: #475569; font-weight: 600; font-size: .78rem; text-transform: uppercase; letter-spacing: .04em; border-bottom: 1px solid #e2e8f0; padding: 10px 16px; white-space: nowrap; }
        .table tbody td { padding: 12px 16px; vertical-align: middle; color: #334155; }
        .table tbody tr:hover { background: #f8fafc; }
        .table tbody tr:last-child td { border-bottom: none; }

        .badge { font-size: .73rem; padding: 4px 10px; border-radius: 20px; font-weight: 600; }
        .breadcrumb { font-size: .82rem; }
        .breadcrumb-item + .breadcrumb-item::before { color: #94a3b8; }
        .breadcrumb-item a { color: #64748b; text-decoration: none; }
        .breadcrumb-item a:hover { color: var(--primary); }
        .breadcrumb-item.active { color: #1e293b; font-weight: 500; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: #047857; border-color: #047857; }
        .btn-sm { font-size: .78rem; padding: 5px 12px; }
        .alert { border-radius: 10px; font-size: .875rem; border: none; }
        .alert-success { background: #f0fdf4; color: #15803d; border-left: 4px solid #16a34a; }
        .alert-danger   { background: #fef2f2; color: #b91c1c; border-left: 4px solid #dc2626; }
        .alert-warning  { background: #fffbeb; color: #92400e; border-left: 4px solid #f59e0b; }
        .alert-info     { background: #eff6ff; color: #1d4ed8; border-left: 4px solid #3b82f6; }
        .pagination { font-size: .85rem; }
        .page-link { border-radius: 8px; border-color: #e2e8f0; color: #475569; margin: 0 2px; }
        .page-link:hover { background: var(--primary-lt); color: var(--primary); border-color: var(--primary); }
        .page-item.active .page-link { background: var(--primary); border-color: var(--primary); }
        .form-control, .form-select { border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: .875rem; }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(5,150,105,.1); }
        #sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.45); z-index: 1035; }
        @media (max-width: 991px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.open { transform: translateX(0); }
            #main-wrapper { margin-left: 0; }
            .topbar-toggle { display: flex; }
            #sidebar-overlay.visible { display: block; }
        }
    </style>
    <?php if (isset($extraCss)) echo $extraCss; ?>
</head>
<body>

<div id="sidebar-overlay"></div>

<nav id="sidebar">
    <!-- Logo -->
    <a href="<?= Helpers::url(Auth::role() === 'bursar' ? 'bursar/dashboard' : 'accountant/dashboard') ?>" class="sidebar-logo">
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
        <div class="sidebar-logo-icon"><i class="bi bi-cash-coin"></i></div>
        <?php endif; ?>
        <div>
            <div class="sidebar-logo-text"><?= APP_NAME ?></div>
            <div class="sidebar-logo-sub"><?= Helpers::e(Tenant::name()) ?></div>
        </div>
    </a>

    <?php if (Auth::role() === 'bursar'): ?>
    <!-- ── BURSAR SIDEBAR ── -->
    <div class="sidebar-section">Overview</div>
    <ul class="sidebar-nav">
        <li><a href="<?= Helpers::url('bursar/dashboard') ?>" class="<?= Helpers::activeLink('/bursar/dashboard') ?>"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    </ul>
    <div class="sidebar-section">Fees &amp; Payments</div>
    <ul class="sidebar-nav">
        <li><a href="<?= Helpers::url('fees') ?>" class="<?= Helpers::activeLink('/fees') ?>"><i class="bi bi-wallet2"></i> All Fees</a></li>
        <li><a href="<?= Helpers::url('fees/structures') ?>" class="<?= Helpers::activeLink('/fees/structures') ?>"><i class="bi bi-list-ul"></i> Fee Structures</a></li>
    </ul>
    <div class="sidebar-section">Students</div>
    <ul class="sidebar-nav">
        <li><a href="<?= Helpers::url('students') ?>" class="<?= Helpers::activeLink('/students') ?>"><i class="bi bi-people"></i> Students</a></li>
    </ul>

    <?php else: ?>
    <!-- ── ACCOUNTANT SIDEBAR ── -->
    <div class="sidebar-section">Overview</div>
    <ul class="sidebar-nav">
        <li><a href="<?= Helpers::url('accountant/dashboard') ?>" class="<?= Helpers::activeLink('/accountant/dashboard') ?>"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    </ul>
    <div class="sidebar-section">Payroll</div>
    <ul class="sidebar-nav">
        <li><a href="<?= Helpers::url('accountant/salary') ?>" class="<?= Helpers::activeLink('/accountant/salary') ?>"><i class="bi bi-cash-stack"></i> Salary Records</a></li>
        <li><a href="<?= Helpers::url('accountant/salary/create') ?>" class="<?= Helpers::activeLink('/accountant/salary/create') ?>"><i class="bi bi-plus-circle"></i> Add Payroll</a></li>
    </ul>
    <div class="sidebar-section">Petty Cash</div>
    <ul class="sidebar-nav">
        <li><a href="<?= Helpers::url('accountant/petty-cash') ?>" class="<?= Helpers::activeLink('/accountant/petty-cash') ?>"><i class="bi bi-journal-text"></i> Cash Book</a></li>
    </ul>
    <div class="sidebar-section">Reports</div>
    <ul class="sidebar-nav">
        <li><a href="<?= Helpers::url('fees') ?>" class="<?= Helpers::activeLink('/fees') ?>"><i class="bi bi-wallet2"></i> Fee Summary</a></li>
    </ul>
    <?php endif; ?>

    <div class="sidebar-section">Account</div>
    <ul class="sidebar-nav">
        <li><a href="<?= Helpers::url('settings?tab=security') ?>"><i class="bi bi-shield-lock"></i> Change Password</a></li>
    </ul>

    <!-- Bottom user -->
    <div class="sidebar-user">
        <div class="sidebar-avatar"><?= strtoupper(substr(Auth::name(), 0, 1)) ?></div>
        <div>
            <div class="sidebar-user-name"><?= Helpers::e(Auth::name()) ?></div>
            <div class="sidebar-user-role"><?= ucfirst(Auth::role() ?? '') ?></div>
        </div>
        <div class="sidebar-user-links">
            <a href="<?= Helpers::url('auth/logout') ?>" title="Logout"><i class="bi bi-box-arrow-right"></i></a>
        </div>
    </div>
</nav>

<div id="main-wrapper">
    <header id="topbar">
        <button class="topbar-toggle" id="sidebar-toggle"><i class="bi bi-list"></i></button>
        <span class="topbar-title"><?= isset($pageTitle) ? Helpers::e($pageTitle) : 'Dashboard' ?></span>
        <div class="topbar-right">
            <a href="<?= Helpers::url('notifications') ?>" class="topbar-icon-btn" title="Notifications">
                <i class="bi bi-bell"></i>
            </a>
            <div class="dropdown">
                <div class="topbar-user" data-bs-toggle="dropdown">
                    <div class="topbar-user-avatar"><?= strtoupper(substr(Auth::name(), 0, 1)) ?></div>
                    <div class="d-none d-sm-block">
                        <div class="topbar-user-name"><?= Helpers::e(Auth::name()) ?></div>
                        <div class="topbar-user-role"><?= ucfirst(Auth::role() ?? '') ?></div>
                    </div>
                    <i class="bi bi-chevron-down ms-1" style="font-size:.7rem;color:#94a3b8;"></i>
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius:12px;min-width:190px;">
                    <li>
                        <div class="px-3 py-2 border-bottom">
                            <div style="font-size:.82rem;font-weight:600;"><?= Helpers::e(Auth::name()) ?></div>
                            <div style="font-size:.73rem;color:#64748b;"><?= Helpers::e(Auth::email()) ?></div>
                        </div>
                    </li>
                    <li><a class="dropdown-item" href="<?= Helpers::url('settings?tab=security') ?>"><i class="bi bi-shield-lock me-2"></i>Change Password</a></li>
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
        &copy; <?= date('Y') ?> <?= APP_NAME ?> &mdash; <?= ucfirst(Auth::role() ?? 'Finance') ?> Portal
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function(){
    const sb = document.getElementById('sidebar');
    const ov = document.getElementById('sidebar-overlay');
    const tg = document.getElementById('sidebar-toggle');
    tg.addEventListener('click', () => sb.classList.toggle('open') || ov.classList.toggle('visible'));
    ov.addEventListener('click', () => { sb.classList.remove('open'); ov.classList.remove('visible'); });
    document.querySelectorAll('.alert.alert-dismissible').forEach(a => {
        setTimeout(() => { const i = bootstrap.Alert.getInstance(a); if(i) i.close(); }, 5000);
    });
})();
</script>
<?php if (isset($extraJs)) echo $extraJs; ?>
</body>
</html>
