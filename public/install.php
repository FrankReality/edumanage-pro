<?php
// ============================================================
// public/install.php
// One-time setup wizard — creates admin account + verifies DB
// DELETE THIS FILE after setup is complete!
// ============================================================

define('SCHOOL_ROOT', dirname(__DIR__));
require_once SCHOOL_ROOT . '/config/config.php';

// ── Security: block if admin already exists ───────────────────
$pdo = null;
$dbOk = false;
$errors = [];
$success = [];

try {
    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', DB_HOST, DB_PORT, DB_NAME, DB_CHARSET);
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
    ]);
    $dbOk = true;

    // Check if admin already exists
    $adminExists = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn() > 0;

} catch (PDOException $e) {
    $errors[] = "Database connection failed: " . $e->getMessage();
    $errors[] = "Please check DB_HOST, DB_USER, DB_PASS in config/config.php";
    $errors[] = "Also ensure you imported database/school_db.sql via phpMyAdmin";
    $adminExists = false;
}

// ── Process form ──────────────────────────────────────────────
$installed = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $dbOk && !$adminExists) {
    $fullName  = trim($_POST['full_name']   ?? '');
    $username  = trim($_POST['username']    ?? '');
    $email     = trim($_POST['email']       ?? '');
    $password  = $_POST['password']         ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';

    if (empty($fullName) || empty($username) || empty($email) || empty($password)) {
        $errors[] = "All fields are required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }
    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters.";
    }
    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

        try {
            // Remove placeholder admin if any
            $pdo->exec("DELETE FROM users WHERE username = 'admin' AND role = 'admin'");

            $stmt = $pdo->prepare(
                "INSERT INTO users (username, email, password_hash, role, full_name, status)
                 VALUES (?, ?, ?, 'admin', ?, 'active')"
            );
            $stmt->execute([$username, $email, $hash, $fullName]);

            $installed = true;
            $success[] = "Admin account created successfully!";
            $success[] = "Username: <strong>" . htmlspecialchars($username) . "</strong>";
            $success[] = "You can now <a href='" . BASE_URL . "/auth/login'>log in here</a>.";
            $success[] = "<strong style='color:#dc2626;'>DELETE this install.php file now!</strong>";

        } catch (PDOException $e) {
            $errors[] = "Failed to create admin: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install — <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background:#f1f5f9; font-family:'Segoe UI',system-ui,sans-serif; }
        .install-card { max-width:560px; margin:60px auto; padding:0; border:none; border-radius:16px; box-shadow:0 8px 32px rgba(0,0,0,.1); }
        .install-header { background:linear-gradient(135deg,#4f46e5,#3730a3); color:#fff; padding:32px; border-radius:16px 16px 0 0; text-align:center; }
        .install-header .icon { width:64px;height:64px;background:rgba(255,255,255,.15);border-radius:16px;display:inline-flex;align-items:center;justify-content:center;font-size:28px;margin-bottom:12px; }
        .install-body { background:#fff; padding:32px; border-radius:0 0 16px 16px; }
        .form-control, .form-select { border:1.5px solid #e2e8f0; border-radius:8px; font-size:.875rem; padding:10px 14px; }
        .form-control:focus { border-color:#4f46e5; box-shadow:0 0 0 3px rgba(79,70,229,.1); }
        .btn-install { background:linear-gradient(135deg,#4f46e5,#3730a3); border:none; border-radius:8px; padding:12px; font-weight:600; color:#fff; width:100%; }
        .form-label { font-size:.85rem; font-weight:600; color:#475569; }
        .step { display:flex; align-items:center; gap:10px; padding:8px 12px; border-radius:8px; font-size:.85rem; margin-bottom:4px; }
        .step.ok { background:#f0fdf4; color:#16a34a; }
        .step.fail { background:#fef2f2; color:#dc2626; }
    </style>
</head>
<body>
<div class="container">
    <div class="install-card card">
        <div class="install-header">
            <div class="icon"><i class="bi bi-mortarboard-fill"></i></div>
            <h4 class="mb-1"><?= APP_NAME ?></h4>
            <p class="mb-0 opacity-75">Installation Wizard</p>
        </div>
        <div class="install-body">

            <!-- Status checks -->
            <h6 class="fw-bold mb-3">System Check</h6>
            <div class="step <?= $dbOk ? 'ok' : 'fail' ?>">
                <i class="bi bi-<?= $dbOk ? 'check-circle-fill' : 'x-circle-fill' ?>"></i>
                Database connection (<?= DB_NAME ?>@<?= DB_HOST ?>)
            </div>
            <?php if ($dbOk): ?>
            <div class="step ok">
                <i class="bi bi-check-circle-fill"></i>
                PHP <?= PHP_VERSION ?> running
            </div>
            <div class="step ok">
                <i class="bi bi-check-circle-fill"></i>
                PDO MySQL extension available
            </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
            <div class="alert alert-danger mt-3">
                <?php foreach ($errors as $e): ?>
                    <div><?= $e ?></div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
            <div class="alert alert-success mt-3">
                <?php foreach ($success as $s): ?>
                    <div><?= $s ?></div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if ($adminExists): ?>
            <div class="alert alert-warning mt-3">
                <i class="bi bi-shield-lock me-2"></i>
                <strong>Already installed.</strong> An admin account exists.<br>
                <a href="<?= BASE_URL ?>/auth/login" class="btn btn-sm btn-primary mt-2">Go to Login</a>
                <br><br>
                <strong style="color:#dc2626;">Delete this install.php file for security!</strong>
            </div>

            <?php elseif ($dbOk && !$installed): ?>

            <hr class="my-4">
            <h6 class="fw-bold mb-3">Create Admin Account</h6>

            <form method="POST" novalidate>
                <div class="mb-3">
                    <label class="form-label">Full Name *</label>
                    <input type="text" class="form-control" name="full_name"
                           value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>"
                           placeholder="e.g. John Mensah" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label">Username *</label>
                        <input type="text" class="form-control" name="username"
                               value="<?= htmlspecialchars($_POST['username'] ?? 'admin') ?>"
                               required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Email *</label>
                        <input type="email" class="form-control" name="email"
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                               placeholder="admin@school.com" required>
                    </div>
                </div>
                <div class="row g-2 mb-4">
                    <div class="col-6">
                        <label class="form-label">Password * (min 8 chars)</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Confirm Password *</label>
                        <input type="password" class="form-control" name="confirm_password" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-install">
                    <i class="bi bi-rocket-takeoff me-2"></i>Install &amp; Create Admin
                </button>
            </form>

            <?php endif; ?>

            <p class="text-center text-muted mt-4 mb-0" style="font-size:.75rem;">
                After installation, delete <code>public/install.php</code> for security.
            </p>
        </div>
    </div>
</div>
</body>
</html>
