<?php require_once __DIR__ . '/config.php';
$pageTitle = t('home');
require 'inc/header.php';
$items = db()->query('SELECT * FROM menu_items WHERE is_popular = 1 ORDER BY id LIMIT 6')->fetchAll(); ?>
<section class="hero">
  <h1><?= e(t('hero_title')) ?></h1>
  <p><?= e(t('hero_sub')) ?></p>
  <a class="btn" href="menu.php"><?= e(t('order_now')) ?></a>
  <a class="btn" href="reserve.php"><?= e(t('book_table')) ?></a>
</section>
<h2><?= e(t('popular')) ?></h2>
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
<p style="text-align:center;margin-top:24px"><a class="btn btn-outline" href="menu.php"><?= e(t('view_menu')) ?></a></p>
<?php require 'inc/footer.php'; ?>