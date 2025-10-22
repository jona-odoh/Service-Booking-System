<?php require_once __DIR__ . '/../functions.php'; ?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? APP_NAME) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= APP_URL ?>/assets/style.css" rel="stylesheet">
</head><body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= APP_URL ?>/index.php"><?= e(APP_NAME) ?></a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/services.php">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/book.php">Book Now</a></li>
        <?php if (is_logged_in()): ?><li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/my_bookings.php">My Bookings</a></li><?php endif; ?>
        <?php if (is_admin()): ?><li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/admin/index.php">Admin</a></li><?php endif; ?>
      </ul>
      <ul class="navbar-nav">
        <?php if (!is_logged_in()): ?>
          <li class="nav-item"><a class="btn btn-outline-light btn-sm me-2" href="<?= APP_URL ?>/login.php">Login</a></li>
          <li class="nav-item"><a class="btn btn-primary btn-sm" href="<?= APP_URL ?>/register.php">Register</a></li>
        <?php else: ?>
          <li class="nav-item"><span class="navbar-text text-white-50 me-2">Hi, <?= e(current_user()['name']) ?></span></li>
          <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="<?= APP_URL ?>/logout.php">Logout</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main class="container my-4">
  <?php if ($m=get_flash('success')): ?><div class="alert alert-success"><?= e($m) ?></div><?php endif; ?>
  <?php if ($m=get_flash('error')): ?><div class="alert alert-danger"><?= e($m) ?></div><?php endif; ?>
