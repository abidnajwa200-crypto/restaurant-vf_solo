<?php
$pageCourante = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titrePage ?? 'Accueil') ?> | <?= NOM_SITE ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar">
    <a class="logo" href="index.php"><span>V</span> Violet Restaurant</a>
    <nav>
        <?php foreach ($menu as $fichier => $libelle): ?>
            <a href="<?= $fichier ?>" class="<?= $fichier === $pageCourante ? 'actif' : '' ?>">
                <?= $libelle ?>
            </a>
        <?php endforeach; ?>
    </nav>
</header>
<main>
