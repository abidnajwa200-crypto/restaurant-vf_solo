<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/fonctions.php';
exigerAdmin();

// Chemin d'une image pour l'admin (les images locales sont dans ../pics/)
function imageAdmin(string $img): string {
    return preg_match('#^https?://#', $img) ? $img : '../' . $img;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | <?= NOM_SITE ?></title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="bar">
    <strong>⚙ Admin — <?= e(NOM_SITE) ?></strong>
    <nav>
        <a href="index.php">Plats</a>
        <a href="messages.php">Messages</a>
        <a href="../index.php" target="_blank">Voir le site</a>
        <a href="logout.php">Déconnexion (<?= e($_SESSION['admin_user'] ?? '') ?>)</a>
    </nav>
</div>
<div class="wrap">
