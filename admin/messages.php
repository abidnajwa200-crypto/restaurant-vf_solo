<?php
require __DIR__ . '/_debut.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierCsrf();
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        getPDO()->prepare('DELETE FROM messages WHERE id = ?')->execute([$id]);
    }
    header('Location: messages.php');
    exit;
}
$messages = getPDO()->query('SELECT * FROM messages ORDER BY created_at DESC, id DESC')->fetchAll();
?>
<div class="card">
    <h1>Messages de contact (<?= count($messages) ?>)</h1>
    <?php foreach ($messages as $m): ?>
        <div class="msg">
            <strong><?= e($m['nom']) ?></strong>
            — <a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a><br>
            <small><?= e($m['created_at']) ?></small>
            <p><?= nl2br(e($m['message'])) ?></p>
            <form method="post" onsubmit="return confirm('Supprimer ce message ?');">
                <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
                <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                <button class="btn btn-danger" type="submit">Supprimer</button>
            </form>
        </div>
    <?php endforeach; ?>
    <?php if (!$messages): ?><p>Aucun message.</p><?php endif; ?>
</div>
<?php require __DIR__ . '/_fin.php'; ?>
