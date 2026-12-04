<?php require_once __DIR__ . '/../config.php'; $pageTitle = t('dashboard'); require '../inc/header.php'; require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $s = $_POST['status'] ?? ''; if (in_array($s, ['pending','preparing','delivered','cancelled'], true))
        db()->prepare('UPDATE orders SET status = ? WHERE id = ?')->execute([$s, (int)$_POST['order_id']]);
    redirect('index.php');
}
$orders = db()->query('SELECT o.*, u.name AS uname FROM orders o JOIN users u ON u.id = o.user_id ORDER BY o.id DESC')->fetchAll();
$res = db()->query('SELECT r.*, u.name AS uname FROM reservations r JOIN users u ON u.id = r.user_id ORDER BY r.res_date DESC, r.res_time DESC')->fetchAll();
$msgs = db()->query('SELECT * FROM messages ORDER BY id DESC')->fetchAll(); ?>
<h1 class="title"><?= e(t('dashboard')) ?></h1>
<p><a class="btn" href="menu.php"><?= e(t('manage_menu')) ?></a></p>
<h2><?= e(t('orders')) ?></h2><div class="scroll"><table>
<tr><th>#</th><th><?= e(t('customer')) ?></th><th><?= e(t('phone')) ?></th><th><?= e(t('address')) ?></th><th><?= e(t('total')) ?></th><th><?= e(t('status')) ?></th></tr>
<?php foreach ($orders as $o): ?><tr><td><?= (int)$o['id'] ?></td><td><?= e($o['uname']) ?></td><td><?= e($o['phone']) ?></td><td><?= e($o['address']) ?></td><td><?= e(money($o['total'])) ?></td>
<td><form method="post" class="row"><?= csrf_field() ?><input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>"><select name="status">
<?php foreach (['pending','preparing','delivered','cancelled'] as $s): ?><option value="<?= $s ?>" <?= $o['status'] === $s ? 'selected' : '' ?>><?= e(t($s)) ?></option><?php endforeach; ?></select>
<button class="btn btn-sm"><?= e(t('save')) ?></button></form></td></tr><?php endforeach; ?></table></div>
<h2><?= e(t('reservations')) ?></h2><div class="scroll"><table>
<tr><th><?= e(t('customer')) ?></th><th><?= e(t('date')) ?></th><th><?= e(t('time')) ?></th><th><?= e(t('guests')) ?></th></tr>
<?php foreach ($res as $r): ?><tr><td><?= e($r['uname']) ?></td><td><?= e($r['res_date']) ?></td><td><?= e(substr($r['res_time'],0,5)) ?></td><td><?= (int)$r['guests'] ?></td></tr><?php endforeach; ?></table></div>
<h2><?= e(t('messages')) ?></h2><div class="scroll"><table>
<?php foreach ($msgs as $m): ?><tr><td><?= e($m['name']) ?><br><small><?= e($m['email']) ?></small></td><td><?= e($m['message']) ?></td><td><?= e($m['created_at']) ?></td></tr><?php endforeach; ?></table></div>
<?php require '../inc/footer.php'; ?>
