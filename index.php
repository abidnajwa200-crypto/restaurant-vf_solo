<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';

$titrePage = 'Accueil';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="hero-text">
        <span class="eyebrow">BIENVENUE CHEZ NOUS</span>
        <h1>Un moment délicieux<br><span>à chaque bouchée.</span></h1>
        <p>Découvrez une cuisine généreuse, préparée avec soin et servie avec le sourire.</p>
        <a class="btn" href="menu.php">Découvrir le menu</a>
    </div>
    <div class="hero-photo">
        <img src="<?= e(photo('hero.jpg', 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=1200&q=90')) ?>" alt="Table élégante dans un restaurant">
        <div class="photo-note">Fresh • Tasty • Lovely</div>
    </div>
</section>

<section class="section">
    <div class="section-heading">
        <span class="eyebrow">NOTRE SÉLECTION</span>
        <h2>Les favoris du moment</h2>
        <p>Quelques recettes que nos clients adorent.</p>
    </div>
    <div class="cards">
        <?php foreach (getPlats(3) as $plat): ?>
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
    <div class="center"><a class="btn btn-light" href="menu.php">Voir tout le menu</a></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
