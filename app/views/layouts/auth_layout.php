<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> — <?= isset($pageTitle) ? Helpers::e($pageTitle) : 'Login' ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary:    #4f46e5;
            --primary-dk: #3730a3;
            --accent:     #06b6d4;
            --bg:         #f1f5f9;
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        /* ── Split layout ── */
        .auth-wrapper {
            display: flex;
            width: 100%;
            max-width: 960px;
            min-height: 560px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(79,70,229,.18);
            margin: 24px;
        }

        /* ── Left panel (branding) ── */
        .auth-brand {
            flex: 1;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dk) 60%, #1e1b4b 100%);
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        .auth-brand::before {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: rgba(255,255,255,.06);
            top: -80px; right: -80px;
        }
        .auth-brand::after {
            content: '';
            position: absolute;
            width: 200px; height: 200px;
            border-radius: 50%;
            background: rgba(255,255,255,.04);
            bottom: -40px; left: -40px;
        }
        .auth-brand .logo-icon {
            width: 64px; height: 64px;
            background: rgba(255,255,255,.15);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 30px;
            margin-bottom: 24px;
        }
        .auth-brand h1 { font-size: 1.9rem; font-weight: 700; margin-bottom: 10px; }
        .auth-brand p  { opacity: .8; font-size: .95rem; line-height: 1.6; }

        .auth-feature {
            display: flex; align-items: center; gap: 12px;
            margin-top: 16px; font-size: .88rem; opacity: .85;
        }
        .auth-feature i { font-size: 1.1rem; color: #a5b4fc; }

        /* ── Right panel (form) ── */
        .auth-form {
            flex: 1;
            background: #fff;
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .auth-form h2 { font-size: 1.5rem; font-weight: 700; color: #1e293b; margin-bottom: 6px; }
        .auth-form .subtitle { color: #64748b; font-size: .9rem; margin-bottom: 28px; }

        /* ── Form inputs ── */
        .form-control, .form-select {
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: .9rem;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79,70,229,.12);
        }
        .input-group-text {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px 0 0 10px;
            color: #94a3b8;
        }
        .input-group .form-control { border-radius: 0 10px 10px 0; }

        .form-label { font-size: .85rem; font-weight: 600; color: #475569; margin-bottom: 6px; }

        /* ── Submit button ── */
        .btn-auth {
            background: linear-gradient(135deg, var(--primary), var(--primary-dk));
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            font-size: .95rem;
            color: #fff;
            width: 100%;
            transition: opacity .2s, transform .1s;
        }
        .btn-auth:hover  { opacity: .92; color: #fff; }
        .btn-auth:active { transform: scale(.98); }

        /* ── Alert ── */
        .alert { border-radius: 10px; font-size: .88rem; border: none; }
        .alert-danger  { background: #fef2f2; color: #b91c1c; }
        .alert-success { background: #f0fdf4; color: #15803d; }
        .alert-warning { background: #fffbeb; color: #92400e; }

        /* ── Mobile responsive ── */
        @media (max-width: 640px) {
            .auth-brand { display: none; }
            .auth-wrapper { border-radius: 0; margin: 0; min-height: 100vh; }
            .auth-form { padding: 40px 24px; }
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <!-- Left branding panel -->
        <div class="auth-brand">
            <div class="logo-icon"><i class="bi bi-mortarboard-fill"></i></div>
            <h1><?= APP_NAME ?></h1>
            <p>A complete school management solution designed for modern education.</p>

            <div class="auth-feature mt-4">
                <i class="bi bi-people-fill"></i>
                <span>Manage students, teachers &amp; parents</span>
            </div>
            <div class="auth-feature">
                <i class="bi bi-calendar-check-fill"></i>
                <span>Track attendance &amp; timetables</span>
            </div>
            <div class="auth-feature">
                <i class="bi bi-graph-up-arrow"></i>
                <span>Results, exams &amp; fee management</span>
            </div>
            <div class="auth-feature">
                <i class="bi bi-shield-lock-fill"></i>
                <span>Role-based secure access control</span>
            </div>
        </div>

        <!-- Right form panel -->
        <div class="auth-form">
            <?= Helpers::flashAlert() ?>
            <?php $errors = Session::get('form_errors', []); Session::remove('form_errors'); ?>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger mb-3">
                    <strong><i class="bi bi-exclamation-circle"></i> Please fix these errors:</strong>
                    <ul class="mb-0 mt-1 ps-3">
                        <?php foreach ($errors as $e): ?>
                            <li><?= Helpers::e($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?= $content ?? '' ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password visibility
        document.querySelectorAll('.toggle-password').forEach(btn => {
            btn.addEventListener('click', function() {
                const input = document.getElementById(this.dataset.target);
                if (!input) return;
                const isText = input.type === 'text';
                input.type = isText ? 'password' : 'text';
                this.querySelector('i').className = isText ? 'bi bi-eye' : 'bi bi-eye-slash';
            });
        });
    </script>
</body>
</html>
