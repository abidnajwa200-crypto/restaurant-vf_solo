<?php
require_once __DIR__ . '/db.php';

function formaterPrix($prix) {
    return number_format((float)$prix, 2, ',', ' ') . ' DH';
}

function e($texte) {
    return htmlspecialchars((string)$texte, ENT_QUOTES, 'UTF-8');
}


function photo(string $fichier, string $secours): string {
    return is_file(__DIR__ . '/../pics/' . $fichier) ? 'pics/' . $fichier : $secours;
}

function getPlats(?int $limite = null): array {
    $sql = 'SELECT * FROM plats ORDER BY id';
    if ($limite !== null) {
        $sql .= ' LIMIT ' . (int)$limite;
    }
    return getPDO()->query($sql)->fetchAll();
}


function demarrerSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function adminConnecte(): bool {
    demarrerSession();
    return !empty($_SESSION['admin_id']);
}

function exigerAdmin() {
    if (!adminConnecte()) {
        header('Location: login.php');
        exit;
    }
}

function tokenCsrf(): string {
    demarrerSession();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verifierCsrf() {
    demarrerSession();
    $token = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
        http_response_code(403);
        exit('Requête invalide (CSRF).');
    }
}
