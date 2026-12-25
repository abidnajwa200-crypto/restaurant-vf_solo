<?php
require __DIR__ . '/_debut.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$plat = ['nom' => '', 'categorie' => '', 'prix' => '', 'description' => '', 'image' => ''];

if ($id > 0) {
    $stmt = getPDO()->prepare('SELECT * FROM plats WHERE id = ?');
    $stmt->execute([$id]);
    $trouve = $stmt->fetch();
    if (!$trouve) {
        http_response_code(404);
        exit('Plat introuvable.');
    }
    $plat = $trouve;
}

$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierCsrf();
    $plat['nom'] = trim($_POST['nom'] ?? '');
    $plat['categorie'] = trim($_POST['categorie'] ?? '');
    $plat['prix'] = trim($_POST['prix'] ?? '');
    $plat['description'] = trim($_POST['description'] ?? '');
    $urlImage = trim($_POST['image_url'] ?? '');

    if ($plat['nom'] === '') $erreurs[] = 'Le nom est obligatoire.';
    if ($plat['categorie'] === '') $erreurs[] = 'La catégorie est obligatoire.';
    if (!is_numeric($plat['prix']) || $plat['prix'] < 0) $erreurs[] = 'Le prix doit être un nombre positif.';
    if ($urlImage !== '' && !preg_match('#^https?://#i', $urlImage)) $erreurs[] = 'L\'URL de l\'image doit commencer par http:// ou https://.';

   
    $image = $plat['image'];
    if ($urlImage !== '') {
        $image = $urlImage;
    }
    if (!empty($_FILES['image_file']['name']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $autorises = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['image_file']['tmp_name']);
        if (!isset($autorises[$mime])) {
            $erreurs[] = 'Image : formats acceptés JPG, PNG ou WEBP.';
        } elseif ($_FILES['image_file']['size'] > 2 * 1024 * 1024) {
            $erreurs[] = 'Image : 2 Mo maximum.';
        } else {
            $nomFichier = 'plat_' . bin2hex(random_bytes(8)) . '.' . $autorises[$mime];
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], __DIR__ . '/../pics/' . $nomFichier)) {
                $image = 'pics/' . $nomFichier;
            } else {
                $erreurs[] = 'Impossible d\'enregistrer l\'image dans pics/.';
            }
        }
    }

    if (!$erreurs) {
        $pdo = getPDO();
        if ($id > 0) {
            $pdo->prepare('UPDATE plats SET nom=?, categorie=?, prix=?, description=?, image=? WHERE id=?')
                ->execute([$plat['nom'], $plat['categorie'], $plat['prix'], $plat['description'], $image, $id]);
            $_SESSION['flash'] = 'Plat modifié avec succès.';
        } else {
            $pdo->prepare('INSERT INTO plats (nom, categorie, prix, description, image) VALUES (?,?,?,?,?)')
                ->execute([$plat['nom'], $plat['categorie'], $plat['prix'], $plat['description'], $image]);
            $_SESSION['flash'] = 'Plat ajouté avec succès.';
        }
        header('Location: index.php');
        exit;
    }
}
?>
<div class="card">
    <h1><?= $id > 0 ? 'Modifier le plat' : 'Ajouter un plat' ?></h1>
    <?php foreach ($erreurs as $err): ?><p class="erreur"><?= e($err) ?></p><?php endforeach; ?>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
        <input type="hidden" name="id" value="<?= $id ?>">

        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" value="<?= e($plat['nom']) ?>" required>

        <label for="categorie">Catégorie</label>
        <input type="text" id="categorie" name="categorie" value="<?= e($plat['categorie']) ?>"
               placeholder="Burgers, Pizzas, Desserts..." required>

        <label for="prix">Prix (DH)</label>
        <input type="number" id="prix" name="prix" step="0.01" min="0" value="<?= e($plat['prix']) ?>" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="3" maxlength="255"><?= e($plat['description']) ?></textarea>

        <label for="image_file">Image (upload JPG/PNG/WEBP, 2 Mo max)</label>
        <input type="file" id="image_file" name="image_file" accept="image/jpeg,image/png,image/webp">

        <label for="image_url">... ou URL d'une image</label>
        <input type="text" id="image_url" name="image_url" value="<?= preg_match('#^https?://#', $plat['image']) ? e($plat['image']) : '' ?>">

        <?php if ($plat['image']): ?>
            <p>Image actuelle : <br><img src="<?= e(imageAdmin($plat['image'])) ?>" alt="" style="width:160px;border-radius:8px"></p>
        <?php endif; ?>

        <p>
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn btn-light" href="index.php">Annuler</a>
        </p>
    </form>
</div>
<?php require __DIR__ . '/_fin.php'; ?>
