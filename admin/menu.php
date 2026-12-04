<?php require_once __DIR__ . '/../config.php'; $pageTitle = t('manage_menu'); require '../inc/header.php'; require_admin();
$cats = ['grill','pizza','pasta','salad','dessert','drinks'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        try { db()->prepare('DELETE FROM menu_items WHERE id = ?')->execute([(int)$_POST['delete_id']]); }
        catch (PDOException $ex) { flash('Item is used in existing orders', 'err'); }
    } else {
        $img = preg_replace('/[^A-Za-z0-9_.-]/', '', $_POST['image'] ?? '') ?: 'placeholder.svg';
        $cat = in_array($_POST['category'] ?? '', $cats, true) ? $_POST['category'] : 'grill';
        if (trim($_POST['name_en'] ?? '') === '' || trim($_POST['name_ar'] ?? '') === '' || (float)($_POST['price'] ?? 0) <= 0) flash(t('fill_all'), 'err');
        else db()->prepare('INSERT INTO menu_items (name_en,name_ar,desc_en,desc_ar,price,category,image,is_popular) VALUES (?,?,?,?,?,?,?,0)')
            ->execute([trim($_POST['name_en']), trim($_POST['name_ar']), trim($_POST['desc_en'] ?? ''), trim($_POST['desc_ar'] ?? ''), (float)$_POST['price'], $cat, $img]);
    }
    redirect('menu.php');
}
$items = db()->query('SELECT * FROM menu_items ORDER BY id DESC')->fetchAll(); ?>
<h1 class="title"><?= e(t('manage_menu')) ?></h1>
<form method="post" class="form wide"><?= csrf_field() ?><h3><?= e(t('add_item')) ?></h3>
<label><?= e(t('name_en')) ?></label><input name="name_en" required>
<label><?= e(t('name_ar')) ?></label><input name="name_ar" required>
<label><?= e(t('desc_en')) ?></label><input name="desc_en">
<label><?= e(t('desc_ar')) ?></label><input name="desc_ar">
<label><?= e(t('price')) ?></label><input type="number" step="0.01" min="1" name="price" required>
<label><?= e(t('category')) ?></label><select name="category"><?php foreach ($cats as $c): ?><option value="<?= $c ?>"><?= e(t('cat_' . $c)) ?></option><?php endforeach; ?></select>
<label><?= e(t('image')) ?> (assets/img/)</label><input name="image" placeholder="burger.svg">
<button class="btn"><?= e(t('save')) ?></button></form><br>
<div class="scroll"><table><?php foreach ($items as $i): ?><tr><td><img class="thumb" src="../assets/img/<?= e($i['image']) ?>" alt=""></td><td><?= e(name_of($i)) ?></td><td><?= e(money($i['price'])) ?></td>
<td><form method="post" onsubmit="return confirm('<?= e(t('confirm_delete')) ?>')"><?= csrf_field() ?><button class="btn btn-sm btn-danger" name="delete_id" value="<?= (int)$i['id'] ?>"><?= e(t('delete')) ?></button></form></td></tr><?php endforeach; ?></table></div>
<?php require '../inc/footer.php'; ?>
