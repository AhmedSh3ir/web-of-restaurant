<?php require_once __DIR__ . '/config.php';
$pageTitle = t('contact');
require 'inc/header.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = trim($_POST['name'] ?? '');
    $em = trim($_POST['email'] ?? '');
    $m = trim($_POST['message'] ?? '');
    if ($n === '' || !filter_var($em, FILTER_VALIDATE_EMAIL) || $m === '') $err = t('fill_all');
    else {
        db()->prepare('INSERT INTO messages (name, email, message, created_at) VALUES (?,?,?,?)')->execute([$n, $em, $m, date('Y-m-d H:i:s')]);
        flash(t('msg_sent'));
        redirect('contact.php');
    }
} ?>
<h1 class="title"><?= e(t('contact')) ?></h1>
<form method="post" class="form"><?= csrf_field() ?>
    <?php if ($err): ?><div class="alert err"><?= e($err) ?></div><?php endif; ?>
    <label><?= e(t('full_name')) ?></label><input name="name" required>
    <label><?= e(t('email')) ?></label><input type="email" name="email" required>
    <label><?= e(t('message')) ?></label><textarea name="message" rows="4" required></textarea>
    <button class="btn"><?= e(t('send')) ?></button>
</form>
<?php require 'inc/footer.php'; ?>