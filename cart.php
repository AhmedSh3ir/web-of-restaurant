<?php require_once 'config.php';
csrf_check();
$cart = &$_SESSION['cart'];
if (!is_array($cart)) $cart = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['remove_id'])) {
        unset($cart[(int)$_POST['remove_id']]);
        redirect('cart.php');
    }
    $a = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    if ($a === 'add' && $id > 0) {
        $cart[$id] = ($cart[$id] ?? 0) + 1;
        flash(t('added'));
        redirect($_SERVER['HTTP_REFERER'] ?? 'menu.php');
    }
    if ($a === 'update') {
        foreach ($_POST['qty'] ?? [] as $pid => $q) {
            $q = (int)$q;
            if ($q <= 0) unset($cart[(int)$pid]);
            else $cart[(int)$pid] = min($q, 50);
        }
    }
    if ($a === 'remove') unset($cart[$id]);
    redirect('cart.php');
}
$pageTitle = t('cart');
require 'inc/header.php';
$rows = [];
$total = 0;
if ($cart) {
    $ids = array_map('intval', array_keys($cart));
    $in = implode(',', array_fill(0, count($ids), '?'));
    $st = db()->prepare("SELECT * FROM menu_items WHERE id IN ($in)");
    $st->execute($ids);
    foreach ($st->fetchAll() as $r) {
        $r['qty'] = $cart[$r['id']];
        $r['line'] = $r['qty'] * $r['price'];
        $total += $r['line'];
        $rows[] = $r;
    }
} ?>
<h1 class="title"><?= e(t('cart')) ?></h1>
<?php if (!$rows): ?><p><?= e(t('empty_cart')) ?></p><a class="btn" href="menu.php"><?= e(t('menu')) ?></a>
<?php else: ?>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="update">
        <div class="scroll">
            <table>
                <tr>
                    <th></th>
                    <th><?= e(t('item')) ?></th>
                    <th><?= e(t('price')) ?></th>
                    <th><?= e(t('qty')) ?></th>
                    <th><?= e(t('total')) ?></th>
                    <th></th>
                </tr>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><img class="thumb" src="assets/img/<?= e($r['image']) ?>" alt=""></td>
                        <td><?= e(name_of($r)) ?></td>
                        <td><?= e(money($r['price'])) ?></td>
                        <td><input type="number" min="0" max="50" name="qty[<?= (int)$r['id'] ?>]" value="<?= (int)$r['qty'] ?>"></td>
                        <td><?= e(money($r['line'])) ?></td>
                        <td><button class="btn btn-sm btn-danger" name="remove_id" value="<?= (int)$r['id'] ?>"><?= e(t('remove')) ?></button></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
        <p class="total"><strong><?= e(t('total')) ?>: <?= e(money($total)) ?></strong></p>
        <div class="row"><button class="btn btn-outline"><?= e(t('update')) ?></button><a class="btn" href="checkout.php"><?= e(t('checkout')) ?></a></div>
    </form>
<?php endif;
require 'inc/footer.php'; ?>