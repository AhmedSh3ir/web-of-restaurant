<?php require_once __DIR__ . '/config.php';
$pageTitle = t('reserve');
require 'inc/header.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_login();
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $g = (int)($_POST['guests'] ?? 0);
    $notes = trim($_POST['notes'] ?? '');
    $d = DateTime::createFromFormat('Y-m-d', $date);
    if (!$d || $d->format('Y-m-d') !== $date || $date < date('Y-m-d') || !preg_match('/^\d\d:\d\d$/', $time) || $g < 1 || $g > 20) $err = t('invalid_date');
    else {
        db()->prepare('INSERT INTO reservations (user_id, res_date, res_time, guests, notes) VALUES (?,?,?,?,?)')
            ->execute([$_SESSION['user']['id'], $date, $time, $g, $notes]);
        flash(t('reserve_done'));
        redirect('reserve.php');
    }
}
$mine = [];
if (is_logged_in()) {
    $st = db()->prepare('SELECT * FROM reservations WHERE user_id = ? ORDER BY res_date DESC, res_time DESC');
    $st->execute([$_SESSION['user']['id']]);
    $mine = $st->fetchAll();
} ?>
<h1 class="title"><?= e(t('reserve')) ?></h1>
<?php if (!is_logged_in()): ?><div class="alert err"><?= e(t('login_first')) ?> <a href="login.php"><?= e(t('login')) ?></a></div><?php else: ?>
    <form method="post" class="form"><?= csrf_field() ?>
        <?php if ($err): ?><div class="alert err"><?= e($err) ?></div><?php endif; ?>
        <label><?= e(t('date')) ?></label><input type="date" name="date" min="<?= date('Y-m-d') ?>" required>
        <label><?= e(t('time')) ?></label><input type="time" name="time" value="19:00" required>
        <label><?= e(t('guests')) ?></label><input type="number" name="guests" min="1" max="20" value="2" required>
        <label><?= e(t('notes')) ?></label><textarea name="notes" rows="2"></textarea>
        <button class="btn"><?= e(t('book_table')) ?></button>
    </form>
    <?php if ($mine): ?><h2><?= e(t('my_reservations')) ?></h2>
        <div class="scroll">
            <table>
                <tr>
                    <th><?= e(t('date')) ?></th>
                    <th><?= e(t('time')) ?></th>
                    <th><?= e(t('guests')) ?></th>
                </tr>
                <?php foreach ($mine as $r): ?><tr>
                        <td><?= e($r['res_date']) ?></td>
                        <td><?= e(substr($r['res_time'], 0, 5)) ?></td>
                        <td><?= (int)$r['guests'] ?></td>
                    </tr><?php endforeach; ?>
            </table>
        </div><?php endif;
                                                                                                                                endif;
                                                                                                                                require 'inc/footer.php'; ?>