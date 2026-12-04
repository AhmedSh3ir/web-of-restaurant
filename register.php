<?php require_once __DIR__ . '/config.php';
$pageTitle = t('register');
require 'inc/header.php';
$err = '';
$name = $email = $phone = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $p1 = $_POST['password'] ?? '';
    $p2 = $_POST['password2'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $err = t('fill_all');
    elseif (strlen($p1) < 6) $err = t('pass_short');
    elseif ($p1 !== $p2) $err = t('pass_mismatch');
    else {
        $c = db()->prepare('SELECT id FROM users WHERE email = ?');
        $c->execute([$email]);
        if ($c->fetch()) $err = t('email_used');
        else {
            db()->prepare('INSERT INTO users (name, email, phone, password, role) VALUES (?,?,?,?,?)')
                ->execute([$name, $email, $phone, password_hash($p1, PASSWORD_DEFAULT), 'customer']);
            $id = db()->lastInsertId();
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => $id, 'name' => $name, 'role' => 'customer'];
            flash(t('welcome') . ' ' . $name);
            redirect('index.php');
        }
    }
} ?>
<form method="post" class="form"><?= csrf_field() ?><h1 class="title"><?= e(t('register')) ?></h1>
    <?php if ($err): ?><div class="alert err"><?= e($err) ?></div><?php endif; ?>
    <label><?= e(t('full_name')) ?></label><input name="name" value="<?= e($name) ?>" required>
    <label><?= e(t('email')) ?></label><input type="email" name="email" value="<?= e($email) ?>" required>
    <label><?= e(t('phone')) ?></label><input name="phone" value="<?= e($phone) ?>">
    <label><?= e(t('password')) ?></label><input type="password" name="password" required minlength="6">
    <label><?= e(t('confirm_password')) ?></label><input type="password" name="password2" required>
    <button class="btn"><?= e(t('register')) ?></button>
    <p><?= e(t('have_account')) ?> <a href="login.php"><?= e(t('login')) ?></a></p>
</form>
<?php require 'inc/footer.php'; ?>