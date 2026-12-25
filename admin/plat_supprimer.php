<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/fonctions.php';
exigerAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
verifierCsrf();

$id = (int)($_POST['id'] ?? 0);
if ($id > 0) {
    getPDO()->prepare('DELETE FROM plats WHERE id = ?')->execute([$id]);
    $_SESSION['flash'] = 'Plat supprimé.';
}
header('Location: index.php');
exit;
