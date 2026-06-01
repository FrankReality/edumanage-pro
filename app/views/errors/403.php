<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Access Denied | <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .error-box { text-align: center; padding: 60px 40px; background: #fff; border-radius: 12px;
                     box-shadow: 0 4px 24px rgba(0,0,0,0.08); max-width: 480px; width: 100%; }
        .error-code { font-size: 96px; font-weight: 700; color: #fd7e14; line-height: 1; }
    </style>
</head>
<body>
    <div class="error-box">
        <div class="error-code">403</div>
        <h2 class="mt-3 mb-2">Access Denied</h2>
        <p class="text-muted">You do not have permission to access this page.</p>
        <a href="<?= BASE_URL ?>" class="btn btn-warning mt-3">&#8592; Go to Home</a>
    </div>
</body>
</html>
