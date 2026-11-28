<?php require_once __DIR__ . '/auth.php';
$u = $_SESSION['user'] ?? null; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'JobConnect Portal') ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
 <div class="container">
  <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/index.php">JobConnect</a>
  <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="nav">
   <ul class="navbar-nav ms-auto align-items-lg-center">
    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php">Jobs</a></li>
    <?php if (!$u): ?>
      <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/login.php">Login</a></li>
      <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/register.php">Register</a></li>
      <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/login.php">Admin</a></li>
    <?php else: ?>
      <li class="nav-item"><a class="nav-link" href="<?= BASE_URL . '/' . $u['role'] ?>/dashboard.php">Dashboard</a></li>
      <li class="nav-item"><span class="nav-link text-warning"><?= e($u['name']) ?> (<?= e($u['role']) ?>)</span></li>
      <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/logout.php">Logout</a></li>
    <?php endif; ?>
   </ul>
  </div>
 </div>
</nav>
<div class="container pb-5">
<?= flash() ?>
