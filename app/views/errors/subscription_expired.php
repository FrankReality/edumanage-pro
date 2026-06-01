<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Subscription Expired — <?= APP_NAME ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5 text-center">
  <div class="card border-0 shadow-sm mx-auto" style="max-width:520px">
    <div class="card-body p-5">
      <i class="bi bi-exclamation-triangle-fill text-warning" style="font-size:3rem"></i>
      <h3 class="fw-bold mt-3">Subscription Expired</h3>
      <p class="text-muted">
        Your school's subscription has expired or is inactive.<br>
        Please contact your platform administrator to renew.
      </p>
      <?php if (isset($sub) && $sub): ?>
        <div class="alert alert-warning text-start">
          <strong>Plan:</strong> <?= Helpers::e($sub->plan_name ?? 'N/A') ?><br>
          <strong>Expired:</strong> <?= Helpers::formatDate($sub->end_date) ?>
        </div>
      <?php endif; ?>
      <a href="<?= Helpers::url('auth/logout') ?>" class="btn btn-primary">Log Out</a>
    </div>
  </div>
</div>
</body>
</html>
