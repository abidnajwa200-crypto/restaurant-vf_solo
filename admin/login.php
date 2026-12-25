<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/fonctions.php';
demarrerSession();

if (adminConnecte()) {
    header('Location: index.php');
    exit;
}

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierCsrf();
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';

    $stmt = getPDO()->prepare('SELECT * FROM admins WHERE username = ?');
    $stmt->execute([$user]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($pass, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_user'] = $admin['username'];
        header('Location: index.php');
        exit;
    }
    $erreur = 'Nom d\'utilisateur ou mot de passe incorrect.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion admin | <?= NOM_SITE ?></title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="login card">
    <h1>Connexion admin</h1>
    <?php if ($erreur): ?><p class="erreur"><?= e($erreur) ?></p><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
        <label for="username">Utilisateur</label>
        <input type="text" id="username" name="username" required autofocus>
        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required>
        <p><button class="btn" type="submit">Se connecter</button></p>
    </form>
    <p><a href="../index.php">← Retour au site</a></p>
</div>
</body>
</html>
