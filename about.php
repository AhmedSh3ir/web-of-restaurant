<?php require_once __DIR__ . '/config.php';
$pageTitle = t('about');
require 'inc/header.php'; ?>
<h1 class="title"><?= e(t('about_title')) ?></h1>
<div class="card"><img src="assets/img/hero.svg" alt="" style="height:260px">
    <div class="body">
        <p style="color:var(--text)"><?= e(t('about_text')) ?></p>
        <p><strong><?= e(t('hours')) ?>:</strong> <?= e(t('hours_val')) ?></p>
        <p><strong><?= e(t('location')) ?>:</strong> <?= e(t('location_val')) ?></p>
    </div>
</div>
<?php require 'inc/footer.php'; ?>