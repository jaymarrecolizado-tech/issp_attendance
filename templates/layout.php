<?php
declare(strict_types=1);
$t = $title ?? 'App';
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title><?php echo e($t); ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?php echo e($baseUrl); ?>">Attendance</a>
    <div>
      <a class="btn btn-link" href="<?php echo e($baseUrl); ?>?route=register">Pre-Register</a>
      <a class="btn btn-link" href="<?php echo e($baseUrl); ?>?route=admin">Admin</a>
      <a class="btn btn-link" href="<?php echo e($baseUrl); ?>?route=organizer">Organizer</a>
      <?php if (Auth::user()) { ?>
      <a class="btn btn-outline-secondary" href="<?php echo e($baseUrl); ?>?route=logout">Logout</a>
      <?php } else { ?>
      <a class="btn btn-primary" href="<?php echo e($baseUrl); ?>?route=login">Login</a>
      <?php } ?>
    </div>
  </div>
  <input type="hidden" id="csrfToken" value="<?php echo e(csrf_token()); ?>" />
  <input type="hidden" id="baseUrl" value="<?php echo e($baseUrl); ?>" />
</nav>
<div class="container py-4">
<?php require __DIR__ . '/' . $view . '.php'; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>