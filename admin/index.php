<?php
require __DIR__ . '/_debut.php';
$plats = getPlats();
$nbMessages = (int)getPDO()->query('SELECT COUNT(*) FROM messages')->fetchColumn();
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>
<div class="card">
    <div class="top-actions">
        <h1>Gestion des plats (<?= count($plats) ?>)</h1>
        <a class="btn" href="plat_form.php">+ Ajouter un plat</a>
    </div>
    <?php if ($flash): ?><p class="succes"><?= e($flash) ?></p><?php endif; ?>
    <p>📬 <a href="messages.php"><?= $nbMessages ?> message(s) reçu(s)</a></p>
    <table>
        <tr><th>Image</th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Actions</th></tr>
        <?php foreach ($plats as $p): ?>
            <tr>
                <td><?php if ($p['image']): ?><img src="<?= e(imageAdmin($p['image'])) ?>" alt=""><?php endif; ?></td>
                <td><?= e($p['nom']) ?></td>
                <td><?= e($p['categorie']) ?></td>
                <td><?= formaterPrix($p['prix']) ?></td>
                <td>
                    <a class="btn btn-light" href="plat_form.php?id=<?= (int)$p['id'] ?>">Modifier</a>
                    <form class="inline" method="post" action="plat_supprimer.php"
                          onsubmit="return confirm('Supprimer ce plat ?');">
                        <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
                        <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                        <button class="btn btn-danger" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$plats): ?><tr><td colspan="5">Aucun plat pour le moment.</td></tr><?php endif; ?>
    </table>
</div>
<?php require __DIR__ . '/_fin.php'; ?>
