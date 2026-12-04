<?php require_once __DIR__ . '/config.php';
$pageTitle = t('login');
require 'inc/header.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $st = db()->prepare('SELECT * FROM users WHERE email = ?');
    $st->execute([$email]);
    $u = $st->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u['id'], 'name' => $u['name'], 'role' => $u['role']];
        flash(t('welcome') . ' ' . $u['name']);
        redirect($u['role'] === 'admin' ? 'admin/index.php' : 'index.php');
    }
    $err = t('login_failed');
} ?>
<form method="post" class="form"><?= csrf_field() ?><h1 class="title"><?= e(t('login')) ?></h1>
    <?php if ($err): ?><div class="alert err"><?= e($err) ?></div><?php endif; ?>
    <label><?= e(t('email')) ?></label><input type="email" name="email" required>
    <label><?= e(t('password')) ?></label><input type="password" name="password" required>
    <button class="btn"><?= e(t('login')) ?></button>
    <p><?= e(t('no_account')) ?> <a href="register.php"><?= e(t('register')) ?></a></p>
</form>
<?php require 'inc/footer.php'; ?>