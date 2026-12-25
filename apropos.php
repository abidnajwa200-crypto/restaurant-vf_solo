<?php
require_once __DIR__ . '/includes/config.php';
$titrePage = 'À propos';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner">
    <span class="eyebrow">NOTRE HISTOIRE</span>
    <h1>À propos de nous</h1>
    <p>Un restaurant pensé pour partager de bons moments.</p>
</section>
<section class="about section">
    <img src="<?= e(photo('about.jpg', 'https://images.unsplash.com/photo-1559339352-11d035aa65de?w=1200&q=85')) ?>" alt="Intérieur chaleureux du restaurant">
    <div>
        <span class="eyebrow">VIOLET RESTAURANT</span>
        <h2>La passion du bon goût</h2>
        <p>Violet Restaurant vous accueille dans un cadre moderne et convivial. Notre objectif est simple : proposer des plats délicieux, des produits de qualité et un service attentionné.</p>
        <p>Que ce soit pour un déjeuner entre amis ou un dîner en famille, nous sommes heureux de vous recevoir.</p>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
