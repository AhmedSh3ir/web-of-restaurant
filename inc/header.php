<?php require_once __DIR__ . '/../config.php'; csrf_check(); $flash = flash(); ?>
<!DOCTYPE html>
<html lang="<?= e($LANG) ?>" dir="<?= e(t('dir')) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(isset($pageTitle) ? $pageTitle . ' | ' : '') . e(t('site')) ?></title>
<script>document.documentElement.setAttribute('data-theme', localStorage.getItem('theme') || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'));</script>
<link rel="stylesheet" href="<?= BASE ?>assets/css/style.css">
</head>
<body>
<header class="nav">
  <div class="container nav-in">
    <a class="brand" href="<?= BASE ?>index.php">🍽️ <?= e(t('site')) ?></a>
    <button class="burger" id="burger" aria-label="menu">☰</button>
    <nav id="links">
      <a href="<?= BASE ?>index.php"><?= e(t('home')) ?></a>
      <a href="<?= BASE ?>menu.php"><?= e(t('menu')) ?></a>
      <a href="<?= BASE ?>reserve.php"><?= e(t('reserve')) ?></a>
      <a href="<?= BASE ?>about.php"><?= e(t('about')) ?></a>
      <a href="<?= BASE ?>contact.php"><?= e(t('contact')) ?></a>
      <?php if (is_admin()): ?><a href="<?= BASE ?>admin/index.php"><?= e(t('admin')) ?></a><?php endif; ?>
      <?php if (is_logged_in()): ?>
        <a href="<?= BASE ?>orders.php"><?= e(t('orders')) ?></a>
        <a href="<?= BASE ?>logout.php"><?= e(t('logout')) ?> (<?= e(explode(' ', $_SESSION['user']['name'])[0]) ?>)</a>
      <?php else: ?>
        <a href="<?= BASE ?>login.php"><?= e(t('login')) ?></a>
        <a class="btn btn-sm" href="<?= BASE ?>register.php"><?= e(t('register')) ?></a>
      <?php endif; ?>
      <a href="<?= BASE ?>cart.php">🛒 <span class="badge"><?= cart_count() ?></span></a>
      <a href="?lang=<?= $LANG === 'ar' ? 'en' : 'ar' ?>" class="pill"><?= e(t('lang_switch')) ?></a>
      <button class="pill" id="themeBtn" title="<?= e(t('theme')) ?>">🌓</button>
    </nav>
  </div>
</header>
<main class="container">
<?php if ($flash): ?><div class="alert <?= e($flash[1]) ?>"><?= e($flash[0]) ?></div><?php endif; ?>
