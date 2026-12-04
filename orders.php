<?php require_once __DIR__ . '/config.php';
$pageTitle = t('orders');
require 'inc/header.php';
require_login();
$st = db()->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC');
$st->execute([$_SESSION['user']['id']]);
$orders = $st->fetchAll();
$it = db()->prepare('SELECT oi.qty, oi.price, m.name_en, m.name_ar FROM order_items oi JOIN menu_items m ON m.id = oi.item_id WHERE oi.order_id = ?'); ?>
<h1 class="title"><?= e(t('orders')) ?></h1>
<?php if (!$orders): ?><p><?= e(t('empty_cart')) ?></p><?php endif; ?>
<?php foreach ($orders as $o): $it->execute([$o['id']]); ?>
    <div class="card" style="margin-bottom:16px">
        <div class="body">
            <div class="row"><strong><?= e(t('order')) ?> #<?= (int)$o['id'] ?></strong><span class="status"><?= e(t($o['status'])) ?></span></div>
            <small><?= e($o['created_at']) ?></small>
            <ul><?php foreach ($it->fetchAll() as $r): ?><li><?= e(name_of($r)) ?> × <?= (int)$r['qty'] ?> - <?= e(money($r['price'] * $r['qty'])) ?></li><?php endforeach; ?></ul>
            <strong><?= e(t('total')) ?>: <?= e(money($o['total'])) ?></strong>
        </div>
    </div>
<?php endforeach;
require 'inc/footer.php'; ?>