<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> - <?= e(APP_NAME) ?></title>
  <link rel="icon" href="<?= e(asset('img/favicon.png')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<header class="topbar">
  <div class="topbar-isi">
    <a class="brand" href="<?= e(url()) ?>">
      <img src="<?= e(asset('img/logo.png')) ?>" alt="" width="40" height="40">
      <span><?= e(APP_NAME) ?></span>
    </a>
    <nav></nav>
    <div class="user-box">
      <?php if (Auth::check()): ?>
        <span class="nama-user"><?= e(Auth::user()['nama']) ?> <small><?= e(Auth::user()['role']) ?></small></span>
        <form method="post" action="<?= e(url('auth/logout')) ?>">
          <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
          <button class="btn btn-kecil btn-garis">Logout</button>
        </form>
      <?php else: ?>
        <a class="btn btn-kecil btn-garis" href="<?= e(url('auth/login')) ?>">Login</a>
      <?php endif; ?>
    </div>
  </div>
</header>
<div class="layout">
  <?php include __DIR__ . "/sidebar.php"; ?>
  <main>
    <?php foreach (getFlash() as [$type, $msg]): ?>
      <div class="alert alert-<?= e($type) ?>"><?= e($msg) ?></div>
    <?php endforeach; ?>
