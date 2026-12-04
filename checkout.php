<?php require_once 'config.php';
csrf_check();
if (!is_logged_in()) {
    flash(t('login_first'), 'err');
    redirect('login.php');
}
$cart = $_SESSION['cart'] ?? [];
if (!$cart) redirect('cart.php');
$ids = array_map('intval', array_keys($cart));
$in = implode(',', array_fill(0, count($ids), '?'));
$st = db()->prepare("SELECT * FROM menu_items WHERE id IN ($in)");
$st->execute($ids);
$items = $st->fetchAll();
$total = 0;
foreach ($items as $i) $total += $i['price'] * $cart[$i['id']];
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $addr = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    if ($addr === '' || $phone === '') {
        $err = t('fill_all');
    } else {
        $pdo = db();
        $pdo->beginTransaction();
        $pdo->prepare('INSERT INTO orders (user_id, address, phone, notes, total, status, created_at) VALUES (?,?,?,?,?,?,?)')
            ->execute([$_SESSION['user']['id'], $addr, $phone, $notes, $total, 'pending', date('Y-m-d H:i:s')]);
        $oid = $pdo->lastInsertId();
        $ins = $pdo->prepare('INSERT INTO order_items (order_id, item_id, qty, price) VALUES (?,?,?,?)');
        foreach ($items as $i) $ins->execute([$oid, $i['id'], $cart[$i['id']], $i['price']]);
        $pdo->commit();
        $_SESSION['cart'] = [];
        flash(t('order_done'));
        redirect('orders.php');
    }
}
$pageTitle = t('checkout');
require 'inc/header.php'; ?>
<h1 class="title"><?= e(t('checkout')) ?></h1>
<form method="post" class="form wide"><?= csrf_field() ?>
    <?php if ($err): ?><div class="alert err"><?= e($err) ?></div><?php endif; ?>
    <p><strong><?= e(t('total')) ?>: <?= e(money($total)) ?></strong></p>
    <label><?= e(t('address')) ?> *</label><textarea name="address" rows="2" required></textarea>
    <label><?= e(t('phone')) ?> *</label><input name="phone" required pattern="[0-9+ ]{8,15}">
    <label><?= e(t('notes')) ?></label><textarea name="notes" rows="2"></textarea>
    <button class="btn"><?= e(t('place_order')) ?></button>
</form>
<?php require 'inc/footer.php'; ?>