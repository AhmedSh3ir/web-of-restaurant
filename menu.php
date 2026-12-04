<?php require_once __DIR__ . '/config.php';
$pageTitle = t('menu');
require 'inc/header.php';
$cats = ['grill', 'pizza', 'pasta', 'salad', 'dessert', 'drinks'];
$cat = $_GET['cat'] ?? 'all';
$q = trim($_GET['q'] ?? '');
$sql = 'SELECT * FROM menu_items WHERE 1=1';
$args = [];
if (in_array($cat, $cats, true)) {
  $sql .= ' AND category = ?';
  $args[] = $cat;
}
if ($q !== '') {
  $sql .= ' AND (name_en LIKE ? OR name_ar LIKE ?)';
  $args[] = "%$q%";
  $args[] = "%$q%";
}
$st = db()->prepare($sql . ' ORDER BY id');
$st->execute($args);
$items = $st->fetchAll(); ?>
<h1 class="title"><?= e(t('menu')) ?></h1>
<div class="tabs">
  <a class="<?= $cat === 'all' ? 'on' : '' ?>" href="menu.php"><?= e(t('all')) ?></a>
  <?php foreach ($cats as $c): ?><a class="<?= $cat === $c ? 'on' : '' ?>" href="menu.php?cat=<?= $c ?>"><?= e(t('cat_' . $c)) ?></a><?php endforeach; ?>
</div>
<form method="get" class="row" style="margin-bottom:20px">
  <?php if ($cat !== 'all'): ?><input type="hidden" name="cat" value="<?= e($cat) ?>"><?php endif; ?>
  <input name="q" value="<?= e($q) ?>" placeholder="<?= e(t('search')) ?>"><button class="btn"><?= e(t('search')) ?></button>
</form>
<?php if (!$items): ?><p><?= e(t('no_results')) ?></p><?php endif; ?>
<div class="grid">
  <?php foreach ($items as $it): ?>
    <div class="card">
      <img src="assets/img/<?= e($it['image']) ?>" alt="<?= e(name_of($it)) ?>">
      <div class="body">
        <h3><?= e(name_of($it)) ?></h3>
        <p><?= e(desc_of($it)) ?></p>
        <div class="row"><span class="price"><?= e(money($it['price'])) ?></span>
          <form method="post" action="cart.php"><?= csrf_field() ?><input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?= (int)$it['id'] ?>"><button class="btn btn-sm"><?= e(t('add_to_cart')) ?></button></form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php require 'inc/footer.php'; ?>