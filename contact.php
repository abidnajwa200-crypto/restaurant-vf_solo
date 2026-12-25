<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';
$titrePage = 'Contact';
$envoye = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($nom !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $message !== '') {
        $stmt = getPDO()->prepare('INSERT INTO messages (nom, email, message) VALUES (?, ?, ?)');
        $stmt->execute([$nom, $email, $message]);
        $envoye = true;
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner">
    <span class="eyebrow">ON EST À VOTRE ÉCOUTE</span>
    <h1>Contactez-nous</h1>
    <p>Une question ou une remarque ? Écrivez-nous.</p>
</section>
<section class="contact section">
    <div class="contact-details">
        <h2>Parlons ensemble</h2>
        <p>📍 Casablanca, Maroc</p>
        <p>☎ +212 600 000 000</p>
        <p>✉ contact@violetrestaurant.ma</p>
        <p>🕒 Tous les jours : 12h – 23h</p>
    </div>
    <form method="post" action="contact.php" class="contact-form">
        <?php if ($envoye): ?>
            <p class="success">Merci ! Votre message a bien été envoyé.</p>
        <?php endif; ?>
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" required>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="5" required></textarea>
        <button class="btn" type="submit">Envoyer le message</button>
            </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
