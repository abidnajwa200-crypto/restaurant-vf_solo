<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';

$titrePage = 'Notre menu';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner">
    <span class="eyebrow">FAIT AVEC AMOUR</span>
    <h1>Notre menu</h1>
    <p>Des plats savoureux pour toutes les envies.</p>
</section>
<section class="section menu-section">
    <div class="cards">
        <?php foreach (getPlats() as $plat): ?>
            <article class="food-card">
                <img src="<?= e($plat['image']) ?>" alt="<?= e($plat['nom']) ?>">
                <div class="food-info">
                    <span class="category"><?= e($plat['categorie']) ?></span>
                    <h3><?= e($plat['nom']) ?></h3>
                    <p><?= e($plat['description']) ?></p>
                    <strong><?= formaterPrix($plat['prix']) ?></strong>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
